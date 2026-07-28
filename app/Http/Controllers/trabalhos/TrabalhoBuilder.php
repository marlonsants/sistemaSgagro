<?php

namespace App\Http\Controllers\trabalhos;

use Illuminate\Http\Request;
use Illuminate\Database\QueryException;
use App\Http\Controllers\Controller;
use App\Model\Trabalho;
use App\Model\Pessoa;
use App\Model\Autores;



class TrabalhoBuilder extends Controller
{
    public function build(Request $request)
{
    $trabalho = $request->except(['_token']);

    // status 4 = PDF não enviado
    $trabalho['status_id'] = 4;
    $trabalho['evento_id'] = session('evento_id');

    $autores = $trabalho['autores'];

    try {

        // Primeira tentativa: salva o texto original
        $insert = Trabalho::create($trabalho);

    } catch (QueryException $e) {

        // Erro 1366 = Incorrect string value
        if (isset($e->errorInfo[1]) && $e->errorInfo[1] == 1366) {

            if (isset($trabalho['resumo'])) {
                $trabalho['resumo'] = $this->normalizarTexto($trabalho['resumo']);
            }

            if (isset($trabalho['abstract'])) {
                $trabalho['abstract'] = $this->normalizarTexto($trabalho['abstract']);
            }

            // Tenta novamente após normalizar os caracteres
            $insert = Trabalho::create($trabalho);

        } else {
            throw $e;
        }
    }

    if ($insert) {

        $trabalho_id = $insert->id;
        $evento_id = $request->session()->get('evento_id');

        foreach ($autores as $autor) {

            $autoresArray = [
                'trabalho_id'    => $trabalho_id,
                'pessoa_id'      => $autor['id'],
                'ordemDeAutoria' => $autor['ordem'],
                'evento_id'      => $evento_id
            ];

            Autores::create($autoresArray);
        }

        return redirect('autor/trabalhos/listar');
    }
}

/**
 * Substitui caracteres Unicode incompatíveis com bancos latin1.
 */
private function normalizarTexto($texto)
{
    return strtr($texto, [

        // Expoentes
        '⁰' => '^0',
        '¹' => '^1',
        '²' => '^2',
        '³' => '^3',
        '⁴' => '^4',
        '⁵' => '^5',
        '⁶' => '^6',
        '⁷' => '^7',
        '⁸' => '^8',
        '⁹' => '^9',

        // Subscritos
        '₀' => '_0',
        '₁' => '_1',
        '₂' => '_2',
        '₃' => '_3',
        '₄' => '_4',
        '₅' => '_5',
        '₆' => '_6',
        '₇' => '_7',
        '₈' => '_8',
        '₉' => '_9',

        // Símbolos matemáticos
        '⁻' => '-',
        '⁺' => '+',
        '×' => 'x',
        '÷' => '/',

        // Comparações
        '≤' => '<=',
        '≥' => '>=',

        // Letras gregas mais comuns
        'μ' => 'u',
        'α' => 'alpha',
        'β' => 'beta',
        'γ' => 'gamma',
        'δ' => 'delta',
    ]);
}

	

}
