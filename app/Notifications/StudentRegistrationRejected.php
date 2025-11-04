<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentRegistrationRejected extends Notification
{
    use Queueable;

    public function __construct(public $notes = '')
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
            ->subject('Registration Update - Alaminos Research Repository')
            ->greeting('Hello ' . $notifiable->name . ',')
            ->line('Your student registration has been reviewed and requires attention.');

        if ($this->notes) {
            $message->line('**Teacher Feedback:** ' . $this->notes);
        }

        return $message->line('Please contact your teacher or school administrator for more information.');
    }
}