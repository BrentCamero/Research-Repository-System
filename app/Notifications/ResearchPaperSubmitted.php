<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ResearchPaper;

class ResearchPaperSubmitted extends Notification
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
            ->subject('Research Paper Submitted Successfully')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your research paper **"' . $this->researchPaper->title . '"** has been submitted successfully.')
            ->line('It is now pending review by your teacher.')
            ->line('**Submission Details:**')
            ->line('- Title: ' . $this->researchPaper->title)
            ->line('- Submitted: ' . $this->researchPaper->created_at->format('F j, Y g:i A'))
            ->line('- Status: Pending Review')
            ->action('View Submission', route('research.show', $this->researchPaper))
            ->line('You will be notified once your teacher reviews your paper.')
            ->salutation('Alaminos Research Repository');
    }
}