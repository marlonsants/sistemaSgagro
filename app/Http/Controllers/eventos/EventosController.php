<?php 

namespace App\Http\Controllers\eventos;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Model\Evento;
use App\Model\Eventos_acesso_id;
use App\Model\Nivelacesso;
use App\Model\Area;
use App\Model\Avaliadores;
use App\Model\Adm_evento;
use App\Model\Pessoa;
use DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use App\Mail\ProgramacaoEventoMail;


class EventosController extends Controller
{
	private $evento;
	private $eventos_acesso_id;

	static public  function uploadLogoDoEvento(Request $request, $evento_id){
		// dd($request->all());
		$fileSource = $request->file('logoEvento');
		// dd($fileSource);
		$evento = Evento::find($evento_id);
		$logoIdOld = $evento->logo_id; 

		if($fileSource->isValid()){
			// $destinationPath = public_path().DIRECTORY_SEPARATOR.'images/logoDosEventos';
			// versão local
			// $destinationPath = $_SERVER['DOCUMENT_ROOT'].'\images\logoDosEventos';
			// versão servidor 
			$destinationPath = $_SERVER['DOCUMENT_ROOT'].'images/logoDosEventos';
			// dd($destinationPath);
			$type = $fileSource->getMimeType();
			$size = $fileSource->getSize();
			$extensao = $fileSource->extension();
			$id = uniqid(rand());
			$fileName = $id.'.'.$extensao;
			// dd($fileName); 
			$fileError = $fileSource->getError();

			if($fileError == 0){
								
				// verifica se já existia uma logo salva para esse evento, caso exista apaga
				if(isset($logoIdOld)) {
					unlink($destinationPath.'/'.$logoIdOld);
				}
				// faz upload da iamgem 
				$upload = $fileSource->move($destinationPath,$fileName);
				
				Evento::where('id',$evento_id)->update(['logo_id' => $fileName]);
			}
			else
			{
				$message = 'O arquivo selecionado não é uma imagem, selecione uma imagem e tente novamente';
			}

			
		}else{
			$message = 'Ocorreu um erro ao enviar o arquivo, verifique a integridade do arquivo e tente novamente, caso aconteça novamente entre em contato com a equipe de suporte atraves do email: system4college@gmail.com';
		}	
	}

	public function editar(){
		$evento = Evento::find(session('evento_id'));
		$verificaAdm = Eventos_acesso_id::select('pessoa_id')
						->where('acesso_id',4)
						->where('evento_id',session('evento_id') )
						->get();
		if(!empty($verificaAdm[0]) ){
			return view('.usuarios.administradores.criar_eventos',compact('evento'));	
		}else{
			return redirect()->back();
		}				

		
	}

	public function editarEvento(Request $request, $id){
		$this->validarInscricao($request);
		$dados = $request->all();
		$evento = Evento::find($id);
		$update = $evento->update($dados);

		try
		{	
			if($request->file('logoEvento') != null )
			{
				EventosController::uploadLogoDoEvento($request,$id);
			}
		}		
		catch (Exception  $e)
		{
			session()->flash('erro', "erro ao salvar a logo {$e->getMessage()}");
			return redirect('/administrador/editarEvento');
		}

		if($update){

			session()->put('evento_nome', $dados['nome_evento']);
			session()->flash('msg', 'Informações alteradas com sucesso');
			return redirect('/administrador/editarEvento');
		}else{
			session()->flash('erro', 'Erro ao alterar as informações do evento');
			return redirect('/administrador/editarEvento');
		}
	}

	public function __construct(Evento $evento,Eventos_acesso_id $eventos_acesso_id ){
		$this->evento = $evento;
		$this->eventos_acesso_id = $eventos_acesso_id;
		
	}

	public function getEvento($id){
		$evento = $this->evento->find($id);
		
		return $evento;
	}

	//cria um novo evento 
	public function novoEvento(Request $request){
		$this->validarInscricao($request);
		$evento = $request->except('cadastrar', '_token');
		$insert = Evento::create($evento);
		$eventoAcessoArray = array('pessoa_id' => session('id') , 'evento_id' => $insert->id, 'acesso_id' => 4);
		// cria um adm_master
		$insertAcessos = Eventos_acesso_id::create($eventoAcessoArray);
		//verifica se os registros foram cadastrados com sucesso 
		if($insert && $insertAcessos){
			// insere a logo do evento
			try
			{	
				if($request->file('logoEvento') != null )
				{
					EventosController::uploadLogoDoEvento($request,$insert->id);
				}
			}		
			catch (Exception  $e)
			{
				session()->flash('msg', "erro ao salvar a logo <br> {$e->getMessage()}");
				return redirect('/administrador/editarEvento');
			}

			return	redirect('/eventos');	//redireciona o administrador pra a tela de escolha do evento
		}else{
			echo"ERRO AO SALVAR";
		}
	}

	public function uploadArquivoProgramacao(Request $request, $id){
		$evento = $this->eventoDaSessao($id);
		if(!$evento){
			return response()->json(array('erro' => 'Evento nao encontrado.'), 404);
		}

		$this->validate($request, array(
			'arquivo_programacao' => 'required|file|mimes:pdf|max:10240'
		));

		$arquivo = $request->file('arquivo_programacao');
		$diretorio = $this->diretorioProgramacoes();
		if(!File::exists($diretorio)){
			File::makeDirectory($diretorio, 0755, true);
		}

		$nomeArquivo = uniqid('programacao_'.$evento->id.'_').'.pdf';
		$arquivo->move($diretorio, $nomeArquivo);
		$caminho = 'files/programacoes_eventos/'.$nomeArquivo;
		$caminhoAntigo = $evento->arquivo_programacao;
		$evento->arquivo_programacao = $caminho;
		$evento->save();

		if($caminhoAntigo && $caminhoAntigo != $caminho){
			$arquivoAntigo = $this->caminhoFisicoProgramacao($caminhoAntigo);
			if(File::exists($arquivoAntigo)){
				File::delete($arquivoAntigo);
			}
		}

		return response()->json(array(
			'msg' => 'Arquivo da programacao salvo com sucesso.',
			'url' => url('administrador/editar/evento/'.$evento->id.'/programacao/arquivo')
		));
	}

	public function visualizarArquivoProgramacao($id){
		$evento = $this->eventoDaSessao($id);
		if(!$evento || !$this->arquivoProgramacaoExiste($evento)){
			abort(404);
		}

		return response()->file($this->caminhoFisicoProgramacao($evento->arquivo_programacao), array(
			'Content-Type' => 'application/pdf',
			'Content-Disposition' => 'inline; filename="programacao-do-evento.pdf"'
		));
	}

	public function enviarProgramacaoEmailTeste(Request $request, $id){
		$this->validate($request, array('email_teste' => 'required|email'));
		$evento = $this->eventoDaSessao($id);
		if(!$evento){
			return response()->json(array('erro' => 'Evento nao encontrado.'), 404);
		}

		try{
			$this->enviarProgramacao($request->email_teste, null, $evento);
			return response()->json(array('msg' => 'E-mail de teste enviado com sucesso.'));
		}catch(\Exception $e){
			return response()->json(array('erro' => 'Nao foi possivel enviar o e-mail de teste: '.$e->getMessage()), 422);
		}
	}

	public function enviarProgramacaoEmailAutores(Request $request, $id){
		$evento = $this->eventoDaSessao($id);
		if(!$evento){
			return response()->json(array('erro' => 'Evento nao encontrado.'), 404);
		}

		if(!$this->arquivoProgramacaoExiste($evento)){
			return response()->json(array('erro' => 'Envie o arquivo da programacao antes de disparar os e-mails.'), 422);
		}

		$offset = max(0, (int) $request->get('offset', 0));
		$total = $this->autoresParaProgramacao($evento->id)->get()->count();
		$autores = $this->autoresParaProgramacao($evento->id)
			->orderBy('pessoas.email')
			->skip($offset)
			->take(1)
			->get();

		$enviados = 0;
		$falhas = 0;
		foreach($autores as $autor){
			if(!filter_var($autor->email, FILTER_VALIDATE_EMAIL)){
				$falhas++;
				continue;
			}

			try{
				$this->enviarProgramacao($autor->email, $autor, $evento);
				$enviados++;
			}catch(\Exception $e){
				$falhas++;
			}
		}

		return response()->json(array(
			'enviados' => $enviados,
			'falhas' => $falhas,
			'total' => $total,
			'proximo_offset' => $offset + $autores->count(),
			'concluido' => ($offset + $autores->count()) >= $total
		));
	}

	private function autoresParaProgramacao($eventoId){
		return DB::table('autores')
			->join('pessoas', 'pessoas.id', '=', 'autores.pessoa_id')
			->join('trabalhos', 'trabalhos.id', '=', 'autores.trabalho_id')
			->select(DB::raw('MIN(pessoas.nome) as nome'), 'pessoas.email')
			->where('autores.evento_id', $eventoId)
			->where('trabalhos.evento_id', $eventoId)
			->where('trabalhos.status_id', 1)
			->whereNotNull('pessoas.email')
			->groupBy('pessoas.email');
	}

	private function eventoDaSessao($id){
		if((int) session('evento_id') !== (int) $id){
			return null;
		}

		return Evento::find($id);
	}

	private function arquivoProgramacaoExiste($evento){
		return !empty($evento->arquivo_programacao) && File::exists($this->caminhoFisicoProgramacao($evento->arquivo_programacao));
	}

	private function diretorioProgramacoes(){
		return $this->raizPublicaDoServidor().DIRECTORY_SEPARATOR.'files'.DIRECTORY_SEPARATOR.'programacoes_eventos';
	}

	private function caminhoFisicoProgramacao($caminho){
		$caminho = ltrim($caminho, '/\\');
		$caminhoPublico = $this->raizPublicaDoServidor().DIRECTORY_SEPARATOR.str_replace('/', DIRECTORY_SEPARATOR, $caminho);
		if(File::exists($caminhoPublico)){
			return $caminhoPublico;
		}

		return public_path($caminho);
	}

	private function raizPublicaDoServidor(){
		if(!empty($_SERVER['DOCUMENT_ROOT'])){
			return rtrim($_SERVER['DOCUMENT_ROOT'], '/\\');
		}

		return public_path();
	}

	private function enviarProgramacao($email, $autor, $evento){
		if(!$this->arquivoProgramacaoExiste($evento)){
			throw new \Exception('Arquivo da programacao nao encontrado.');
		}

		Mail::to($email)->send(new ProgramacaoEventoMail(
			$autor,
			$evento,
			$this->caminhoFisicoProgramacao($evento->arquivo_programacao)
		));
	}

	private function validarInscricao(Request $request){
		$this->validate($request, array(
			'link_inscricao' => 'required|url',
			'fim_inscricoes' => 'required|date'
		));
	}

	public function listarEventos(){
		$eventos = $this->evento->where('visible',true)->get();

		return view('usuarios/escolher_evento',compact('eventos'));
	}

	public function acessarEvento($id, Request $request){
		$evento_id = $id;

		$pessoa_id = session()->get('id');
		
		if($evento_id != '0'){
			$acesso = Eventos_acesso_id::getAcessoNoEvento($pessoa_id,$evento_id );
			
			if(isset($acesso[0]) && $acesso[0]->acesso_id != 0 ){

				$termo = Eventos_acesso_id::verificaTermoAceito($pessoa_id,$evento_id );

				

				if(isset($termo[0]) && $termo[0]->concorda_termos == '1'){
					
					$request->session()->put('acesso_id',$acesso[0]->acesso_id);
					$request->session()->put('evento_id',$evento_id);
					$request->session()->put('autenticado',true);
					switch ($acesso[0]->acesso_id) {
						case 1:
						return redirect('/autor/trabalhos/listar');
						break;
						case 2:
							return Evento::verificarInicioDaAvaliacao();
						break;	
						case 3:
						return redirect('/administrador/analise/completa');
						break;		
						case 4:
						return redirect('/administrador/analise/completa');
						break;		
					}

				}else{
					$request->session()->put('evento_id',$evento_id);
					$request->session()->put('acesso_id',$acesso[0]->acesso_id);
					return redirect('/termo_compromisso');
				}
			}else{			
				$request->session()->put('evento_id',$evento_id);
				return redirect('/definir_acesso');
			}

		}else{
			return redirect()->back();
		}
	}



}
