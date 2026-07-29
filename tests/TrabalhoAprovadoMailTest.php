<?php

use App\Mail\TrabalhoAprovadoMail;
use App\Mail\AtribuicoesAvaliadorMail;

class TrabalhoAprovadoMailTest extends TestCase
{
    public function testUsesConfiguredSenderAndApprovalTemplate()
    {
        $autor = (object) array('nome' => 'Autor Teste', 'email' => 'autor@example.com');
        $trabalho = (object) array('titulo' => 'Trabalho Teste');
        $evento = (object) array(
            'nome_evento' => 'Evento Teste',
            'fim_inscricoes' => '2026-12-31',
            'link_inscricao' => 'https://example.com/inscricao'
        );

        $mail = new TrabalhoAprovadoMail($autor, $trabalho, $evento);
        $mail->build();

        $this->assertEquals('system4college@gmail.com', $mail->from[0]['address']);
        $this->assertEquals('Trabalho aprovado - Evento Teste', $mail->subject);
        $this->assertEquals('emails.trabalhoAprovadoMail', $mail->view);
    }

    public function testUsesEvaluatorAssignmentTemplateAndSubject()
    {
        $avaliador = (object) array('nome' => 'Avaliador Teste', 'email' => 'avaliador@example.com');
        $trabalhos = array((object) array('titulo' => 'Trabalho Atribuído'));
        $evento = (object) array('nome_evento' => 'Evento Teste');

        $mail = new AtribuicoesAvaliadorMail($avaliador, $trabalhos, $evento);
        $mail->build();

        $this->assertEquals('system4college@gmail.com', $mail->from[0]['address']);
        $this->assertEquals('Trabalhos atribuídos para avaliação - Evento Teste', $mail->subject);
        $this->assertEquals('emails.atribuicoesAvaliadorMail', $mail->view);
    }
}
