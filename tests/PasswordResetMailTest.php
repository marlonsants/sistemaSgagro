<?php

use App\Mail\PasswordResetMail;

class PasswordResetMailTest extends TestCase
{
    public function testBuildsPasswordResetMessage()
    {
        $pessoa = (object) array(
            'nome' => 'Pessoa Teste',
            'email' => 'pessoa@example.com',
        );

        $mail = new PasswordResetMail($pessoa, 'http://localhost/nova_senha/token');
        $mail->build();

        $this->assertEquals('Recuperação de senha - SGAgro', $mail->subject);
        $this->assertEquals('emails.passwordResetMail', $mail->view);
        $this->assertEquals('http://localhost/nova_senha/token', $mail->resetUrl);
    }
}
