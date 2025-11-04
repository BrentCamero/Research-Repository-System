<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class StudentRegistrationApproved extends Notification
{
    use Queueable;

    public function __construct()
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
            ->subject('Your Account Has Been Approved - Alaminos Research Repository')
            ->greeting('Hello ' . $notifiable->name . '!')
            ->line('Your student registration has been approved by your teacher.')
            ->line('You can now login to the system and start submitting your research papers.')
            ->action('Login to Your Account', url('/login'))
            ->line('Thank you for joining our research community!')
            ->salutation('Alaminos Research Repository');
    }
}