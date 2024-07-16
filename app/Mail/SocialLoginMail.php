<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SocialLoginMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $password;

    public function __construct($user, $password)
    {
        $this->user = $user;
        $this->password = $password;
    }

    public function build()
    {
        return $this->from('your-email@example.com', 'Your Name')
                    ->subject('Registration Confirmation')
                    ->view('emails.registration')
                    ->with([
                        'user' => $this->user,
                        'password' => $this->password,
                    ]);
    }
}
