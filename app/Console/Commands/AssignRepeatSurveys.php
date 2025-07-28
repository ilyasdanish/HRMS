<?php

namespace App\Console\Commands;

use App\Http\Services\EmployeeServices;
use App\Models\CompanySurvey;
use App\Models\SurveyUserAssignment;
use App\Models\User;
use Illuminate\Console\Command;

class AssignRepeatSurveys extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'surveys:assign-repeat';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Assign repeated surveys based on schedule';

    protected EmployeeServices $employeeServices;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $surveys = CompanySurvey::whereNotNull('repeat_period')->where('status', 1)->where('sent_to_employee', 1)->get();
        $today = now();

        foreach ($surveys as $survey) {
            $users = User::whereNotIn('status', [0])->get(); // Or filter to specific roles

            foreach ($users as $user) {
                $last = $survey->assignments()
                    ->where('user_id', $user->id)
                    ->orderByDesc('assigned_at')
                    ->first();

                $nextDue = match ($survey->repeat_period) {
                    'daily' => optional($last?->assigned_at)->addDay(),
                    'weekly' => optional($last?->assigned_at)->addWeek(),
                    'fortnightly' => optional($last?->assigned_at)->addWeeks(2),
                    'monthly' => optional($last?->assigned_at)->addMonth(),
                    'yearly' => optional($last?->assigned_at)->addYear(),
                    'tenure' => null, // handled separately or skipped
                    default => null,
                };

                if (!$last || $today->gte($nextDue)) {
                    $batch = ($last?->repeat_batch ?? 0) + 1;

                    $assignment = SurveyUserAssignment::create([
                        'survey_id' => $survey->id,
                        'user_id' => $user->id,
                        'assigned_at' => $today,
                        'due_date' => $today->addDays($survey->visibility_days ?? 7),
                        'repeat_batch' => $batch,
                    ]);

                    // Optionally notify the user
                    //$user->notify(new NewSurveyAssignedNotification($survey));

//                    $todos = new EmployeeServices();
//                    $todos->createTodo([
//                        'question' => 'New Survey Assigned <a href="' . url("/dashboard/surveys/{$assignment->uuid}/fill") . '">'.$survey->title.'</a>',
//                        'user' => $user,
//                        'display' => 'dashboard',
//                    ]);
                }
            }
        }

        $this->info('Repeat surveys assigned successfully.');
    }
}
