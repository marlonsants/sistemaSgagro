<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ProgramacaoEventoMail extends Mailable
{
    use Queueable, SerializesModels;

    public $autor;
    public $evento;
    public $arquivo;

    public function __construct($autor, $evento, $arquivo)
    {
        $this->autor = $autor;
        $this->evento = $evento;
        $this->arquivo = $arquivo;
    }

    public function build()
    {
        return $this->from('system4college@gmail.com', 'SGAgro')
			->subject('Programacao do evento - '.$this->evento->nome_evento)
            ->view('emails.programacaoEventoMail')
            ->attach($this->arquivo, array(
                'as' => 'programacao-do-evento.pdf',
                'mime' => 'application/pdf'
            ));
    }
}
