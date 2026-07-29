<?php

namespace App\Http\Controllers\trabalhos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Atribuicoes_avaliacoes;
use App\Model\Notas;
use App\Model\Trabalho;
use App\Model\User;
use App\Model\Evento;
use App\Mail\AtribuicoesAvaliadorMail;
use Illuminate\Support\Facades\Mail;
use DB;

class AtribuicoesController extends Controller
{
  public function insereAtribuicao()
  {
    $criteriosToSave = array(
      'evento_id' => session('evento_id'),
      'pessoa_id' => $_POST['id_avaliador'],
      'trabalho_id' => $_POST['id_artigo'],
      'status_id' => '1'
      );

    return Atribuicoes_avaliacoes::create($criteriosToSave);    
  }

  public function deleteAtribuicao()
  { 
    $trabalho_id = $_POST['id_artigo'];
    $avaliador_id = $_POST['id_avaliador'];

    $deleteAtribuicao = Atribuicoes_avaliacoes::where('trabalho_id',$trabalho_id)
    ->where('evento_id',session('evento_id'))
    ->where('pessoa_id',$avaliador_id)
    ->delete();

    if($deleteAtribuicao){
      // deleta as notas que o avaliador atribuiu ao trabalho
      Notas::deleteNota($trabalho_id,$avaliador_id);
      // se a quantidade de avaliadores for menor do que 1 atribui o status aguardando avaliação
      if( Atribuicoes_avaliacoes::qtddDeAvaliacoesDoTrabalho($trabalho_id) < 1 ){
        Trabalho::alterarStatus($trabalho_id,5);
      }
      return $deleteAtribuicao;
    }
    

   
  }

  public function totalAtribuicoesAvaliador()
  {
    return Atribuicoes_avaliacoes::where('evento_id',session('evento_id'))
    ->where('pessoa_id',$_POST['id_avaliador'])
    ->count();
  }

  public function buscaTrabalhosAtribuirAvaliador()
  {

    
    $trabalhos = Trabalho::buscarTrabalhosParaAtribuicoes();

    return $trabalhos;


  }

  public function enviarNotificacaoAvaliador(Request $request)
  {
    $eventoId = session('evento_id');
    $pessoaId = $request->input('pessoa_id');

    $avaliador = DB::table('avaliadores')
      ->join('pessoas', 'pessoas.id', '=', 'avaliadores.pessoa_id')
      ->where('avaliadores.evento_id', $eventoId)
      ->where('avaliadores.pessoa_id', $pessoaId)
      ->where('avaliadores.status', 1)
      ->select('pessoas.id', 'pessoas.nome', 'pessoas.email')
      ->first();

    if (!$avaliador) {
      return response()->json(array(
        'success' => false,
        'message' => 'Avaliador não encontrado para o evento atual.'
      ), 404);
    }

    $trabalhos = DB::table('atribuicoes_avaliacoes')
      ->join('trabalhos', 'trabalhos.id', '=', 'atribuicoes_avaliacoes.trabalho_id')
      ->join('areas', 'areas.id', '=', 'trabalhos.area_id')
      ->join('categorias', 'categorias.id', '=', 'trabalhos.categoria_id')
      ->where('atribuicoes_avaliacoes.evento_id', $eventoId)
      ->where('atribuicoes_avaliacoes.pessoa_id', $pessoaId)
      ->select('trabalhos.id', 'trabalhos.titulo', 'areas.nome as area', 'categorias.nome as categoria')
      ->orderBy('trabalhos.titulo')
      ->get();

    if (count($trabalhos) === 0) {
      return response()->json(array(
        'success' => false,
        'message' => 'Este avaliador não possui trabalhos atribuídos.'
      ), 422);
    }

    $evento = Evento::find($eventoId);
    Mail::to($avaliador->email)->send(new AtribuicoesAvaliadorMail($avaliador, $trabalhos, $evento));

    return response()->json(array(
      'success' => true,
      'message' => 'Notificação enviada com sucesso para '.$avaliador->nome.'.'
    ));
  }


}
