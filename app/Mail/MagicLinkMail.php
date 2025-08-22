<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class MagicLinkMail extends Mailable
{
    use Queueable, SerializesModels;

    public $token,$name;

    /**
     * Create a new message instance.
     */
    public function __construct($token,$name)
    {
        $this->token = $token;
        $this->name = $name;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        $magicLink = url('/api/magic-link/user?token=' . $this->token);

        return $this->subject('Your Magic Login Link')
                    ->markdown('emails.magic_link', [
                        'magicLink' => $magicLink,
                        'name'=>$this->name
                    ]);
    }
}
