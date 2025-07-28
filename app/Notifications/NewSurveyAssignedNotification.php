<?php

namespace App\Notifications;

use App\Models\CompanySurvey;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NewSurveyAssignedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    protected CompanySurvey $survey;

    public function __construct(CompanySurvey $survey)
    {
        $this->survey = $survey;
    }

    public function via($notifiable)
    {
        return ['mail', 'database'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('New Survey Assigned')
            ->line("You have a new survey: {$this->survey->title}")
            ->action('Fill Out Survey', url("/surveys/{$this->survey->id}/fill"));
    }

    public function toArray($notifiable)
    {
        return [
            'survey_id' => $this->survey->id,
            'title' => $this->survey->title,
        ];
    }
}
