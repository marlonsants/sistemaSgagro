<?php

namespace App\Http\Controllers\usuarios;

use App\Mail\registerMail;
use App\Mail\PasswordResetMail;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
// use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Model\Pessoa;
use App\Model\Eventos_acesso_id;
use App\Model\Adm_evento;
use App\Model\Perguntas;
use App\Model\Documentos_pessoas;


class PessoasController extends Controller
{

    private $pessoa;
    private $eventos_acesso_id;
    private $adm_evento;

    public function __construct(Pessoa $pessoa, Eventos_acesso_id $eventos_acesso_id, adm_evento $adm_evento)
    {
        $this->pessoa = $pessoa;
        $this->eventos_acesso_id = $eventos_acesso_id;
        $this->adm_evento = $adm_evento;
    }

    public function novaSenha()
    {
        $perguntas = Perguntas::getPerguntas();
        return view('/site/nova_senha', compact('perguntas'));
    }


    public function getPerguntaEmail(Request $request)
    {
        $perguntas = $this->pessoa->getPerguntaEmail($request->email);
        return $perguntas;
    }

    public function solicitarRecuperacaoSenha(Request $request)
    {
        $email = trim($request->input('email'));
        $mensagem = 'Se o e-mail estiver cadastrado, enviaremos um link para redefinição de senha.';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return redirect('/nova_senha')->with('password_reset_message', $mensagem);
        }

        $pessoa = $this->pessoa->where('email', $email)->first();

        if ($pessoa) {
            $token = bin2hex(random_bytes(32));

            DB::table('password_resets_pessoas')->where('email', $email)->delete();
            DB::table('password_resets_pessoas')->insert([
                'email' => $email,
                'token' => hash('sha256', $token),
                'created_at' => Carbon::now(),
            ]);

            Mail::to($pessoa->email)->send(new PasswordResetMail(
                $pessoa,
                route('senha.reset', ['token' => $token])
            ));
        }

        return redirect('/nova_senha')->with('password_reset_message', $mensagem);
    }

    public function formularioNovaSenha($token)
    {
        $reset = $this->tokenValido($token);

        if (!$reset) {
            return redirect('/nova_senha')->with('password_reset_error', 'Este link é inválido ou expirou. Solicite uma nova recuperação.');
        }

        return view('/site/redefinir_senha', compact('token'));
    }

    public function redefinirSenha(Request $request)
    {
        $token = $request->input('token');
        $senha = (string) $request->input('senha');

        if (strlen($senha) < 6 || $senha !== $request->input('confirmar_senha')) {
            return redirect()->back()->withInput()->with('password_reset_error', 'Informe senhas iguais com no mínimo 6 caracteres.');
        }

        $reset = $this->tokenValido($token);

        if (!$reset) {
            return redirect('/nova_senha')->with('password_reset_error', 'Este link é inválido ou expirou. Solicite uma nova recuperação.');
        }

        $atualizado = DB::table('pessoas')
            ->where('email', $reset->email)
            ->update(['senha' => md5($senha)]);

        DB::table('password_resets_pessoas')
            ->where('id', $reset->id)
            ->update(['used_at' => Carbon::now()]);

        return redirect('/login/' . ($atualizado ? '1' : '0'));
    }

    private function tokenValido($token)
    {
        if (!$token) {
            return null;
        }

        return DB::table('password_resets_pessoas')
            ->where('token', hash('sha256', $token))
            ->whereNull('used_at')
            ->where('created_at', '>=', Carbon::now()->subMinutes(60))
            ->first();
    }

    public function alteraSenha(Request $request)
    {

        $select = $this->pessoa
            ->where('email', $request->usuario)
            //->where('cpf', $request->CPF)
            //->where('rg', $request->rg)
            ->where(DB::raw("upper(TRIM(resposta_seguranca))"),strtoupper(trim($request->resposta)))
            ->select('senha')
            ->get();
        if (!empty($select[0])) {

            if ($select[0]->senha != md5($request->senha)) {
                $update = DB::table('pessoas')
                    ->where('email', $request->usuario)
                   // ->where('cpf', $request->CPF)
                   // ->where('rg', $request->rg)
                    ->where(DB::raw("upper(TRIM(resposta_seguranca))"), strtoupper(trim($request->resposta)))
                    ->update(array(
                        'senha' => md5($request->senha)
                    ));
                return redirect("/login/$update");

            } else {
                return redirect("/login/3");
            }
        } else {
            return redirect("/login/4");
        }
    }

    //Função para cadastro de Pessoas
    public function cadastrar(Request $request)
    {

        $pessoa = $request->except(['_token', 'confirmarSenha', 'cadastrar']); //Request dados do Formulário

        $pessoa['senha'] = md5($pessoa['senha']); //Criptografar Senha
        $pessoa['status'] = 'A'; //Ativo

        // Mail::to($pessoa['email'])->send(new registerMail($pessoa));

        $insert = $this->pessoa->create($pessoa); //Salvar dados no Banco

        if ($insert) {
            //cria um array com as informãções do documento e insere no banco de dados
            $doc = array('numero' => $pessoa['numero_doc'], 'tipo_documento_id' => $pessoa['tipo_doc'], 'pessoa_id' => $insert->id);
            Documentos_pessoas::SetDocumento($doc);

            return redirect('/login/5');
        } else {
            return redirect()->back()->withInput($request->except('_token'));
        }
    }

    public function editar()
    {
        $pessoa = $this->pessoa->find(session('id'));
        // echo '<pre>'; 
        // echo var_dump($pessoa);
        // echo var_dump(session('id'));
        // echo '</pre>';
        return view('.site.cadastrar', compact('pessoa'));
    }

    public function editarPessoa(Request $request, $id)
    {
        $dados = $request->all();

        echo '<pre>'; 
        echo var_dump($dados);
        echo '</pre>';
        $pessoa = $this->pessoa->find($id);
        $update = $pessoa->update($dados);
        
        $doc = array('numero' => $dados['numero_doc'], 'tipo_documento_id' => $dados['tipo_doc']);
        
        $update = DB::table('documentos_pessoas')
        ->where('pessoa_id', $id)
        ->update($doc);

        $acesso = Eventos_acesso_id::getAcessoNoEvento(session('id'), session('evento_id'));
        $acesso = $acesso[0]->acesso_id;
        if ($update) {

            session()->put('pessoa_nome', $dados['nome']);
            if ($acesso == 1) {
                return redirect('/autor/trabalhos/listar');
            } elseif ($acesso == 2) {
                return redirect('/avaliador/trabalhos');
            } elseif ($acesso == 3) {
                return redirect('/administrador/analise/completa');
            } elseif ($acesso == 4) {
                return redirect('/administrador/analise/completa');
            }

        } else {
            return redirect()->back();
        }
    }


    public function verificaDocumentoCadastrado($numero_doc)
    {

        $result = Documentos_pessoas::
        where('numero', '=', $numero_doc)
            ->get();
        return Response::json($result);

    }

    public function verificaEmailCadastrado($email)
    {
        $result = $this->pessoa
            ->where('email', $email)
            ->get();

        return Response::json($result);
    }


    // busca as informações de um usuario na tabela pessoas
    public function buscaPessoa($id)
    {


        $pessoa = $this->pessoa->select('pessoas.id', 'nome','sobrenome', 'email', 'instituicao', 'titulo', 'cidade', 'estado', 'pais', 'celular', 'telefone', 'dt.descricao', 'doc.numero')
            ->join('documentos_pessoas as doc', 'doc.pessoa_id', 'pessoas.id')
            ->join('documentos_tipos as dt', 'doc.tipo_documento_id', 'dt.id')
            ->where('pessoas.id', $id)->get();

        if ($pessoa) {
            return response::json($pessoa);
        } else {
            return response::json('erro');

        }


    }

    public function confirmar($email)
    {
        $update = DB::table('pessoas')
            ->where('email', $email)
            ->update(array(
                'confirmado' => 1
            ));
        if ($update) {
            return redirect("/login/6");
        } else {
            return redirect("/login/7");
        }
        return redirect('/login');
    }
}

