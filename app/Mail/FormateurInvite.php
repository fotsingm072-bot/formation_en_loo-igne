<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class FormateurInvite extends Mailable
{
    use Queueable, SerializesModels;

    public $token;
    public $email;

    public function __construct($token, $email)
    {
        $this->token = $token;
        $this->email = $email;
    }

    public function build()
    {
        return $this->subject('Invitation à devenir formateur')
                    ->view('emails.formateur_invite')
                    ->with([
                        'token' => $this->token,
                        'email' => $this->email,
                    ]);
    }
}
