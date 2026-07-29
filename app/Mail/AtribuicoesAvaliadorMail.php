<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AtribuicoesAvaliadorMail extends Mailable
{
    use Queueable, SerializesModels;

    public $avaliador;
    public $trabalhos;
    public $evento;

    public function __construct($avaliador, $trabalhos, $evento)
    {
        $this->avaliador = $avaliador;
        $this->trabalhos = $trabalhos;
        $this->evento = $evento;
    }

    public function build()
    {
        return $this->from('system4college@gmail.com', 'SGAgro')
            ->subject('Trabalhos atribuídos para avaliação - '.$this->evento->nome_evento)
            ->view('emails.atribuicoesAvaliadorMail');
    }
}
