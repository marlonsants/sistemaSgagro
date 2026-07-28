<?php

use App\Mail\TrabalhoAprovadoMail;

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
}
