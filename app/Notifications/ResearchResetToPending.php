<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ResearchPaper;

class ResearchResetToPending extends Notification
{
    use Queueable;

    public function __construct(public ResearchPaper $researchPaper)
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Research Paper Reset to Pending - ' . $this->researchPaper->title)
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('A research paper from your school has been reset to pending status by an administrator.')
            ->line('**Research Details:**')
            ->line('- Title: ' . $this->researchPaper->title)
            ->line('- Student: ' . $this->researchPaper->user->name)
            ->line('- School: ' . $this->researchPaper->user->school->name)
            ->line('**Action Required:** Please review this research paper again.')
            ->action('Review Research Paper', route('teacher.research.show', $this->researchPaper))
            ->line('Thank you for your attention to this matter.');
    }
}