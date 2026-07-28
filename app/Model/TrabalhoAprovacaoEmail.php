<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;

class TrabalhoAprovacaoEmail extends Model
{
    protected $table = 'trabalho_aprovacao_emails';

    protected $fillable = array('trabalho_id', 'pessoa_id', 'email', 'status', 'erro', 'tentativas', 'enviado_em');

    public static function possuiFalha($trabalhoId)
    {
        return static::where('trabalho_id', $trabalhoId)->where('status', 'falhou')->exists();
    }
}
