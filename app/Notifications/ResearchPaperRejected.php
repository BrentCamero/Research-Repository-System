<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\ResearchPaper;

class ResearchPaperRejected extends Notification
{
    use Queueable;

    public function __construct(public ResearchPaper $researchPaper, public $feedback = '')
    {
        //
    }

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $message = (new MailMessage)
            ->subject('Research Paper Needs Revision - ' . $this->researchPaper->title)
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your research paper **"' . $this->researchPaper->title . '"** requires some revisions before it can be approved.');

        if ($this->feedback) {
            $message->line('**Teacher Feedback:**')
                   ->line($this->feedback);
        }

        return $message->action('View Research Details', route('research.show', $this->researchPaper))
                      ->line('Please make the necessary changes and resubmit your paper.');
    }
}