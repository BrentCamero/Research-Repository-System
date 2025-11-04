<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ResearchPaper;

class ResearchPaperApproved extends Notification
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
            ->subject('Research Paper Approved - ' . $this->researchPaper->title)
            ->greeting('Congratulations ' . $notifiable->name . '!')
            ->line('Your research paper **"' . $this->researchPaper->title . '"** has been approved.')
            ->line('It is now visible to other students and teachers in the research repository.')
            ->action('View Your Research', route('research.show', $this->researchPaper))
            ->line('Thank you for contributing to our research community!')
            ->salutation('Alaminos Research Repository');
    }
}