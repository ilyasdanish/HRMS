<?php

namespace App\Console\Commands;

use App\Http\Services\EmployeeServices;
use App\Http\Services\PublicFunctions;
use Illuminate\Console\Command;
use App\Models\Employee;
use App\Models\Region;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class CheckEmployeeDocumentExpiries extends Command
{
    protected $signature = 'notify:document-expiry';
    protected $description = 'Notify HR/manager about upcoming employee document expirations by region timezone';

    public function handle()
    {
        $employeeServices = new EmployeeServices();
        $publicFunctions = new PublicFunctions();


        $expiryFields = [
            'passport_expiry' => 'Passport',
            'national_id_expiry' => 'ID Card',
            'labour_card_expiry'=> 'Labour Card',
            'license_expiry'=> 'Driving License',
            'visa_expiry'=> 'Visa Card',
            'labour_contract_expiry'=> 'Labour Contract',
            'policy_expiry'=> 'Insurance Policy',
        ];

        $regions = Region::all();
        $nowUtc = now();

        foreach ($regions as $region) {
            $regionTime = $nowUtc->copy()->setTimezone($region->timezone);

            // Check if current region time is 09:00 AM
            if ($regionTime->format('H:i') !== '09:00') {
                continue;
            }

            $regionEmployees = $employeeServices->getEmployeesByRegion($region->id);

            $expiredDocumentEmployeeNotifications = [];

            foreach ($regionEmployees as $employee) {
                $expiringDocs = [];
                $metaFields = $employee->meta_fields;
                $employeeEmail = $metaFields['company_email'] ?? ($metaFields['email'] ?? null);

                foreach (array_keys($expiryFields) as $field) {
                    if (!empty($metaFields[$field])) {
                        $expiryDate = Carbon::parse($metaFields[$field]);
                        $daysLeft = $regionTime->diffInDays($expiryDate, false);

                        // If already expired, notify daily
                        if ($daysLeft < 0) {
                            $expiringDocs[$field] = $expiryDate->toDateString();
                            continue;
                        }

                        // Upcoming expiry notifications
                        if ($daysLeft <= 30) {
                            // Notify daily
                            $expiringDocs[$field] = $expiryDate->toDateString();
                        } elseif ($daysLeft <= 60 && $daysLeft % 3 === 0) {
                            // Notify every 3 days
                            $expiringDocs[$field] = $expiryDate->toDateString();
                        } elseif ($daysLeft <= 90 && $daysLeft % 5 === 0) {
                            // Notify every 5 days
                            $expiringDocs[$field] = $expiryDate->toDateString();
                        }

                    }
                }

                if (!empty($expiringDocs)) {
                    $expiredDocumentEmployeeNotifications[] = [
                        'employee' => $employee,
                        'employeeEmail' => $employeeEmail,
                        'expiring_docs' => $expiringDocs
                    ];

                    // Notify employee if passport or license is among expiring
                    $employeeDocsToNotify = [];

                    foreach ($expiringDocs as $doc => $date) {
                        if (in_array($doc, ['passport_expiry', 'license_expiry'])) {
                            $employeeDocsToNotify[$doc] = $date;
                        }
                    }

                    if (!empty($employeeDocsToNotify)) {
                        // You can replace this with your custom mailable class if needed
                        $html = "<h2 class=\"card-title\">Dear {$employee->full_name},</h2>";
                        $html .= "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Document Expirations</h4>";
                        $html .= "<p class=\"card-text\">The following document(s) are expiring or have expired:</p>";
                        $html .= "<ul>";
                        foreach ($employeeDocsToNotify as $type => $date) {
                            $label = $expiryFields[$type] ?? ucfirst(str_replace('_', ' ', $type));
                            $html .= "<li><strong>{$label}</strong>: {$date}</li>";
                        }
                        $html .= "</ul><p class=\"card-text\">Please renew and send to HR the updated copy as soon as possible.</p>";

                        $publicFunctions->createNotification([
                            'title' => 'Your Document Expiry Reminder',
                            'type' => 'alert',
                            'content' => $html,
                            'timestamp' => now(),
                            'user' => $employee->full_name,
                            'user_email' => $employeeEmail,
                            'actions' => []
                        ]);

                        $employeeServices->createTodo([
                            'question' => "Please update your expired/nearly expire documents",
                            'user' => $employee->user,
                            'display' => 'dashboard',
                        ]);

                        $publicFunctions->sendNotification(
                            $employeeEmail,
                            "Your Document Expiry Reminder",
                            ['content' => $html]
                        );
                    }
                }
            }

            if (!empty($expiredDocumentEmployeeNotifications)) {
                $notifiers = [];

                foreach ($regionEmployees as $hr) {
                    if (!$hr->status) continue;
                    $user = $hr->user;
                    if ($user && $user->can('employee-document-notification')) {
                        $notifiers[] = $user;
                    }
                }

                if (!empty($notifiers)) {
                    foreach ($notifiers as $receiver) {
                        $notificationData = [];
                        $notificationData[] = "<h2 class=\"card-title\">Dear {$receiver->name},</h2>";
                        $notificationData[] = "<h4 class=\"card-text card-subtitle mb-2 text-muted\">Upcoming Document Expirations</h4>";

                        foreach ($expiredDocumentEmployeeNotifications as $item) {
                            $notificationData[] = "<h5 class=\"card-text\">{$item['employee']->employment_id} {$item['employee']->full_name} ({$item['employeeEmail']})</h5>";
                            $notificationData[] = "<ul>";
                            foreach ($item['expiring_docs'] as $doc => $date) {
                                $docLabel = $expiryFields[$doc] ?? ucfirst(str_replace('_', ' ', $doc));
                                $notificationData[] = "<li><strong>{$docLabel}</strong>: {$date}</li>";

                                $employeeServices->createTodo([
                                    'question' => "Renew/Update <span class='text-primary'>{$docLabel}</span> due on <span class='text-primary'>{$date}</span> for <span class='text-primary'>{$item['employee']->full_name}</span>",
                                    'user' => $receiver,
                                    'display' => 'dashboard',
                                ]);
                            }
                            $notificationData[] = "</ul>";
                        }

                        $htmlContent = implode('', $notificationData);

                        // Send in-app or email notification
                        $publicFunctions->createNotification([
                            'title' => "Upcoming Document Expirations",
                            'type' => 'alert',
                            'content' => $htmlContent,
                            'timestamp' => now(),
                            'user' => $receiver->name,
                            'user_email' => $receiver->email,
                            'actions' => []
                        ]);



                        $publicFunctions->sendNotification(
                            $receiver->email,
                            "Upcoming Document Expirations",
                            ['content' => $htmlContent]
                        );
                    }
                }
            }
        }

        $this->info('Document expiry check completed.');
    }
}
