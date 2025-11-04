<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class TeacherAccountCreated extends Notification
{
    use Queueable;

    public function __construct(public $name, public $email, public $password, public $schoolName)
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
            ->subject('Your Teacher Account Has Been Created - Alaminos Research Repository')
            ->greeting('Welcome to Alaminos Research Repository, ' . $this->name . '!')
            ->line('Your teacher account has been created by the system administrator.')
            ->line('**Your Login Credentials:**')
            ->line('- **Email:** ' . $this->email)
            ->line('- **Password:** ' . $this->password)
            ->line('- **School:** ' . $this->schoolName)
            ->line('**Important Security Notice:**')
            ->line('Please change your password immediately after your first login for security.')
            ->action('Login to Your Account', url('/login'))
            ->line('As a teacher, you will be able to:')
            ->line('✓ Review and approve student registrations')
            ->line('✓ Evaluate research paper submissions') 
            ->line('✓ Manage students from your school')
            ->line('Thank you for joining our educational community!');
    }
}