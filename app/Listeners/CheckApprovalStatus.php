<?php

namespace App\Listeners;

use Illuminate\Auth\Events\Attempting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Validation\ValidationException;

class CheckApprovalStatus
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(Attempting $event)
    {
        $user = \App\Models\User::where('email', $event->credentials['email'])->first();
        
        if ($user && $user->role === 'student' && $user->registration_status !== 'approved') {
            throw ValidationException::withMessages([
                'email' => ['Your account is pending approval. Please wait for teacher approval.'],
            ]);
        }
    }
}
