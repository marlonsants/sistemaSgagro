<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class PasswordResetMail extends Mailable
{
    use Queueable, SerializesModels;

    public $pessoa;
    public $resetUrl;

    public function __construct($pessoa, $resetUrl)
    {
        $this->pessoa = $pessoa;
        $this->resetUrl = $resetUrl;
    }

    public function build()
    {
        return $this->from(config('mail.from.address'), config('mail.from.name'))
            ->subject('Recuperação de senha - SGAgro')
            ->view('emails.passwordResetMail');
    }
}
