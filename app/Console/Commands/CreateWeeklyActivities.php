<?php
namespace App\Console\Commands;

use App\Http\Services\EmployeeServices;
use App\Models\ActivitySection;
use Carbon\CarbonInterface;
use Illuminate\Console\Command;
use App\Models\Activity;
use App\Models\ActivityUserAssignment;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;

class CreateWeeklyActivities extends Command
{
    protected $signature = 'activities:create-weekly';
    protected $description = 'Create weekly activity and assign to all users';

    public function handle()
    {
        $this->checkPreviousWeekSubmissions();


        // Week 1: Tomorrow's Monday to Sunday (ongoing week starting tomorrow)
        $week1Start = Carbon::now()->addDay()->startOfWeek(CarbonInterface::MONDAY);
        $week1End   = $week1Start->copy()->endOfWeek(CarbonInterface::SUNDAY);

        // Week 2: Week after that (upcoming week)
        $week2Start = $week1Start->copy()->addWeek();
        $week2End   = $week2Start->copy()->endOfWeek(CarbonInterface::SUNDAY);

        $this->createActivityIfNotExists($week1Start, $week1End);
        $this->createActivityIfNotExists($week2Start, $week2End);
    }

    protected function checkPreviousWeekSubmissions(): void
    {
        $lastWeekStart = now()->startOfWeek(CarbonInterface::MONDAY)->subWeek();
        $lastWeekEnd = $lastWeekStart->copy()->endOfWeek(CarbonInterface::SUNDAY);

        $activity = Activity::where('start_date', $lastWeekStart->toDateString())
            ->where('end_date', $lastWeekEnd->toDateString())
            ->first();

        if (!$activity) {
            $this->warn("No activity found for last week {$lastWeekStart->toDateString()} - {$lastWeekEnd->toDateString()}");
            return;
        }

        $users = User::whereNotIn('status', [0])->get();

        foreach ($users as $user) {
            if($user->can('performance-activity-submit')) {
                $hasSubmitted = ActivityUserAssignment::where('activity_id', $activity->id)
                    ->where('user_id', $user->id)
                    ->whereNotNull('submitted_at')
                    ->exists();

                if (!$hasSubmitted) {
                    $this->info("User {$user->name} did not submit last week's report. Creating dashboard reminder...");
                    $this->createDashboardTodoIfReportNotSubmit($user);
                }
            }
        }
    }


    protected function createActivityIfNotExists(Carbon $start, Carbon $end): void
    {
        $startStr = $start->toDateString();
        $endStr = $end->toDateString();

        $exists = Activity::where('start_date', $startStr)
            ->where('end_date', $endStr)
            ->exists();

        if ($exists) {
            $this->warn("Activity for {$startStr} - {$endStr} already exists.");
            return;
        }

        $title = $start->format('M j') . ' - ' . $end->format('M j, Y');

        $activity = Activity::create([
            'title' => $title,
            'start_date' => $startStr,
            'end_date' => $endStr,
            'is_archived' => false,
        ]);

        $users = User::whereNotIn('status', [0])->get();

        $defaultSections = [
            'Plan for the Week',
            'Tasks Completed',
            'Worked With (Team)',
            'Outcomes / Achievements',
            'Learnings',
            'Ongoing Work',
            'Customer Impact / Product Improvement',
            'Next Week’s Plan',
            'Metrics',
        ];

        foreach ($users as $user) {
            if($user->can('performance-activity-submit')) {
                ActivityUserAssignment::create([
                    'activity_id' => $activity->id,
                    'user_id' => $user->id,
                    'assigned_at' => now(),
                ]);
            }
        }

        foreach ($users as $user) {
            if ($user->can('performance-activity-submit')) {
                $assignment = ActivityUserAssignment::create([
                    'activity_id' => $activity->id,
                    'user_id' => $user->id,
                    'assigned_at' => now(),
                ]);

                // Create each section if not exists
                foreach ($defaultSections as $sectionTitle) {
                    $section = ActivitySection::whereRaw('LOWER(title) = ?', [strtolower($sectionTitle)])
                        ->where('user_id', $user->id)
                        ->where('assignment_id', $assignment->id)
                        ->first();

                    if (! $section) {
                        ActivitySection::create([
                            'title' => $sectionTitle,
                            'user_id' => $user->id,
                            'assignment_id' => $assignment->id,
                        ]);
                    }
                }
            }
        }

        $this->info("Created activity '{$title}' with default sections for dates: {$startStr} - {$endStr}");
    }

    protected function createDashboardTodoIfReportNotSubmit($user): void
    {

        $todos = new EmployeeServices();
        $todos->createTodo([
            'question' => 'Submit your weekly report',
            'user' => $user,
            'display' => 'dashboard',
        ]);
    }
}
