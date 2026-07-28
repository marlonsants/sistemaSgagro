<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class TrabalhoAprovadoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $autor;
    public $trabalho;
    public $evento;

    public function __construct($autor, $trabalho, $evento)
    {
        $this->autor = $autor;
        $this->trabalho = $trabalho;
        $this->evento = $evento;
    }

    public function build()
    {
        return $this->from('system4college@gmail.com', 'SGAgro')
            ->subject('Trabalho aprovado - '.$this->evento->nome_evento)
            ->view('emails.trabalhoAprovadoMail');
    }
}
