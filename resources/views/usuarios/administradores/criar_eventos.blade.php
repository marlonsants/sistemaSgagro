
@extends('/usuarios/administradores/header')

@section("conteudo")
@push('scripts')
    <script src="/js/uploadLogo.js"></script>
@endpush
<div class="row">
	<div class="col-md-12">
	@if(Session::has('msg'))
	<div class="alert alert-success text-center"><p><b>{{Session::get('msg')}}</b></p></div>
	@endif	
	@if(Session::has('erro'))
	<div class="alert alert-success text-center"><p><b>{{Session::get('erro')}}</b></p></div>
	@endif	
		<h3 class="text-center  text-info">Informações do Evento </h3>
		<hr>
		 @if(isset($evento))
		    <form id="formEvento" action="{{url('administrador/editar/evento', $evento->id)}}" enctype="multipart/form-data" method="POST" accept-charset="utf-8">
		    {!!method_field('PUT')!!}
	    @else
		<form id="formEvento" action="/administrador/eventos/novo/cadastrar" enctype="multipart/form-data" method="post" accept-charset="utf-8" class="form-group">
		@endif	
			{!!csrf_field()!!}
			
			<div class="col-md-12">

				<div class="row">
					
					<div class="col-md-4">
						<label>Nome do evento</label>
						<input type="text" value="{{$evento->nome_evento or old('nome_evento')}}" name="nome_evento" placeholder="Nome do Evento" class="form-control">
					</div>
					<div class="col-md-4">
						<label>Instituição</label>
						<input type="text" value="{{$evento->instituicao or old('instituicao')}}" name="instituicao" placeholder="Instituição do Evento" class="form-control">
					</div>
					<div class="col-md-4">
						<label>Endereço de realização</label>
						<input type="text" value="{{$evento->local_evento or old('local_evento')}}" name="local_evento" placeholder="Endereço completo do Evento" class="form-control">
					</div>
				</div>

				<div class="row">	
					
					<div class="col-md-4">	
						<label>Logo do evento</label>
						<div class="panel panel-default">
							<div class="panel panel-body">
								@if(isset($evento->logo_id) && $evento->logo_id != null )
									<img id="imgLogoEvento" style=" min-width:150px; min-height:100px; max-width:150px; max-height:100px; width: auto; height: auto;" class="img-responsive"  src="{{asset('images/logoDosEventos/'.$evento->logo_id) }}" >
									{{-- {{asset('storage/app/public/logoDosEventos/'.$evento->logo_id) }}									 --}}
									{{-- {{asset('images')}}/logoDosEventos/{{$evento->logo_id}} --}}
									{{-- {{ public_path('images\logoDosEventos\\'.$evento->logo_id) }}" --}}
								
								@endif	
							</div>
							<div class="panel panel-footer" style="height: 50px">
								<input class="btn btn-info form-control" type="file" id="logoEvento"  name="logoEvento">		
							</div>
								
								
										
						</div>	
						
					</div>

				</div>

				@if(isset($evento))
				<div class="row margin-top-20">
					<div class="col-md-6">
						<label>Arquivo com a programação do evento</label>
						<input class="form-control" type="file" id="arquivoProgramacao" accept="application/pdf">
						<p id="arquivoProgramacaoAtual" class="help-block">
							@if($evento->arquivo_programacao)
								<a href="{{ url('administrador/editar/evento/'.$evento->id.'/programacao/arquivo') }}" target="_blank">Visualizar arquivo atual</a>
							@endif
						</p>
					</div>

					<div class="col-md-6">
						<label>E-mail para teste</label>
						<input type="email" id="emailTesteProgramacao" class="form-control" placeholder="email@exemplo.com">
						<div class="margin-top-20">
							<button type="button" id="enviarEmailTesteProgramacao" class="btn btn-info acaoProgramacao">Enviar e-mail com a programação para teste</button>
							<button type="button" id="enviarEmailAutoresProgramacao" class="btn btn-primary acaoProgramacao">Enviar e-mail com a programação para os autores aprovados</button>
						</div>
						<p id="mensagemProgramacao" class="help-block"></p>
					</div>
					@endif

				</div>

				<div class="row">
					<div class="col-md-12">
						<label>Tema</label>		
						<textarea style="min-height:150px; height: auto;" name="tema" placeholder="Tema do Evento" class="form-control" rows="5">{{$evento->tema or old('tema')}}</textarea>
					</div>
				</div>

			</div>

			<div class="col-md-12">
				<br><h3 class="text-center margin-top-20 text-info ">Regras</h3>
				<hr>
				<div class="row">
					<div class="col-md-4">
						<label>Máximo de trabalhos por autor</label>
						<input type="number" value="{{$evento->num_trab_autor or old('num_trab_autor')}}" name="num_trab_autor" placeholder="Máximo de Trabalhos por Autor" class="form-control">
					</div>
					<div class="col-md-4">
						<label>Máximo de autores por trabalho</label>
						<input type="number" value="{{$evento->max_autores or old('max_autores')}}" name="max_autores" placeholder="Máximo de autores por Trabalho" class="form-control">
					</div>
					<div class="col-md-4">
						<label>Máximo de trabalhos por avaliador</label>
						<input type="number" value="{{$evento->num_trab_avaliador or old('num_trab_avaliador')}}" name="num_trab_avaliador" placeholder="Máximo de trabalhos por Avaliador" class="form-control">
					</div>

					<div class="col-md-6">
						<label>Máximo de avaliadores por trabalho</label>
						<input type="number" value="{{$evento->max_avaliadores_trabalhos or old('max_avaliadores_trabalhos')}}" name="max_avaliadores_trabalhos" placeholder="Máximo de avaliadores por trabalho" class="form-control">
					</div>
					<div class="col-md-6">
						<label>Nota maxima do trabalho</label>
						<input value="{{$evento->max_nota_trabalhos or old('max_nota_trabalhos')}}" type="number" name="max_nota_trabalhos" placeholder="Nota maxima do trabalho" class="form-control">
					</div>				
				</div>
			</div>


			<div class="col-md-12">
				<br><h3 class="text-center margin-top-20 text-info">Datas</h3>
				<hr>
				<div class="row">
					<div class="col-md-3">
						<label for="">Início das Submissões</label>
						<input type="date" value="{{$evento->inicio_submissao or old('inicio_submissao')}}" name="inicio_submissao" placeholder="Início das Submissões" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="">Fim das Submissões</label>
						<input type="date" value="{{$evento->fim_submissao or old('fim_submissao')}}" name="fim_submissao" placeholder="Fim das Submissões" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="">Início das Avaliações</label>
						<input type="date" value="{{$evento->inicio_avaliacoes or old('inicio_avaliacoes')}}" name="inicio_avaliacoes" placeholder="Início das Avaliações" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="">Fim das Avaliações</label>
						<input type="date" value="{{$evento->fim_avaliacoes or old('fim_avaliacoes')}}" name="fim_avaliacoes" placeholder="Fim das Avaliações" class="form-control">
					</div>					
				</div>
			</div>

			<div class="col-md-12 margin-top-20">
				<div class="row">
					<div class="col-md-3">
						<label for="">Início das Incrições</label>
						<input type="date" value="{{$evento->inicio_inscricoes or old('inicio_inscricoes')}}" name="inicio_inscricoes" placeholder="Início das Incrições" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="">Fim das Incrições</label>
						<input type="date" value="{{$evento->fim_inscricoes or old('fim_inscricoes')}}" name="fim_inscricoes" placeholder="Fim das Incrições" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="">Início do Evento</label>
						<input type="date" value="{{$evento->inicio_evento or old('inicio_evento')}}" name="inicio_evento" placeholder="Início do Evento" class="form-control">
					</div>
					<div class="col-md-3">
						<label for="">Fim do Evento</label>
						<input type="date" value="{{$evento->fim_evento or old('fim_evento')}}" name="fim_evento" placeholder="Fim do Evento" class="form-control">
					</div>
				</div>
			</div>

			<div class="col-md-12 margin-top-20">
				<label for="">Link para inscrição</label>
				<input type="url" value="{{$evento->link_inscricao or old('link_inscricao')}}" name="link_inscricao" placeholder="https://exemplo.com/inscricao" class="form-control" required>
			</div>

			<div class="col-md-6 col-md-offset-3 margin-top-20">
				<input type="submit" name="cadastrar" class="btn btn-info form-control" value="Cadastrar">	
			</div>
		</form>
	</div>
</div><br>

<script type="text/javascript">
  $('#novoevento').addClass('active');
  $('#formEvento').submit(function(){
  	window.location.reload(true);
  });

	@if(isset($evento))
	(function(){
		var urlBaseProgramacao = '{{ url('administrador/editar/evento', $evento->id) }}/programacao';
		var tokenProgramacao = $("input[name='_token']").first().val();
		var chaveEnvioAutores = 'programacaoAutores_{{ $evento->id }}';

		function mensagemProgramacao(mensagem, erro){
			$('#mensagemProgramacao')
				.removeClass('text-success text-danger')
				.addClass(erro ? 'text-danger' : 'text-success')
				.text(mensagem);
		}

		function erroProgramacao(xhr){
			var resposta = xhr.responseJSON || {};
			var mensagem = resposta.erro || 'Ocorreu um erro ao processar a solicitação.';
			if(resposta.arquivo_programacao){
				mensagem = resposta.arquivo_programacao[0];
			}
			if(resposta.email_teste){
				mensagem = resposta.email_teste[0];
			}
			mensagemProgramacao(mensagem, true);
		}

		function iniciarEnvioEmail($botao){
			$('.acaoProgramacao').prop('disabled', true);
			$botao.data('texto-original', $botao.html());
			$botao.html('<span class="glyphicon glyphicon-refresh"></span> Enviando...');
			mensagemProgramacao('Enviando e-mail, aguarde...', false);
		}

		function finalizarEnvioEmail($botao){
			$botao.html($botao.data('texto-original'));
			$('.acaoProgramacao').prop('disabled', false);
		}

		$('#arquivoProgramacao').on('change', function(){
			if(!this.files.length){
				return;
			}

			var dados = new FormData();
			dados.append('_token', tokenProgramacao);
			dados.append('arquivo_programacao', this.files[0]);
			mensagemProgramacao('Enviando arquivo...', false);
			$.ajax({
				url: urlBaseProgramacao,
				type: 'POST',
				data: dados,
				processData: false,
				contentType: false,
				success: function(resposta){
					mensagemProgramacao(resposta.msg, false);
					$('#arquivoProgramacaoAtual').html('<a href="' + resposta.url + '" target="_blank">Visualizar arquivo atual</a>');
				},
				error: erroProgramacao
			});
		});

		$('#enviarEmailTesteProgramacao').on('click', function(){
			var $botao = $(this);
			$.ajax({
				url: urlBaseProgramacao + '/email-teste',
				type: 'POST',
				data: {_token: tokenProgramacao, email_teste: $('#emailTesteProgramacao').val()},
				beforeSend: function(){ iniciarEnvioEmail($botao); },
				success: function(resposta){ mensagemProgramacao(resposta.msg, false); },
				error: erroProgramacao,
				complete: function(){ finalizarEnvioEmail($botao); }
			});
		});

		$('#enviarEmailAutoresProgramacao').on('click', function(){
			var $botao = $(this);
			var estado = {offset: 0, enviados: 0, falhas: 0};
			var tentativas = 0;
			try{
				var estadoSalvo = localStorage.getItem(chaveEnvioAutores);
				if(estadoSalvo){ estado = JSON.parse(estadoSalvo); }
			}catch(e){}

			function enviarProximoAutor(offset){
				$.ajax({
					url: urlBaseProgramacao + '/email-autores',
					type: 'POST',
					data: {_token: tokenProgramacao, offset: offset},
					success: function(resposta){
						tentativas = 0;
						estado.enviados += resposta.enviados;
						estado.falhas += resposta.falhas;
						estado.offset = resposta.proximo_offset;
						try{ localStorage.setItem(chaveEnvioAutores, JSON.stringify(estado)); }catch(e){}
						if(resposta.concluido){
							var mensagem = estado.enviados + ' e-mail(s) enviado(s) com sucesso.';
							if(estado.falhas){ mensagem += ' ' + estado.falhas + ' falha(s).'; }
							mensagemProgramacao(mensagem, estado.falhas > 0);
							try{ localStorage.removeItem(chaveEnvioAutores); }catch(e){}
							finalizarEnvioEmail($botao);
							return;
						}

						mensagemProgramacao('Enviando e-mail ' + (resposta.proximo_offset + 1) + ' de ' + resposta.total + ', aguarde...', false);
						setTimeout(function(){ enviarProximoAutor(resposta.proximo_offset); }, 1500);
					},
					error: function(xhr){
						if((xhr.status == 0 || xhr.status == 503 || xhr.status == 504) && tentativas < 5){
							tentativas++;
							var espera = tentativas * 5000;
							mensagemProgramacao('Servidor indisponivel. Nova tentativa em ' + (espera / 1000) + ' segundos...', false);
							setTimeout(function(){ enviarProximoAutor(offset); }, espera);
							return;
						}
						erroProgramacao(xhr);
						finalizarEnvioEmail($botao);
					}
				});
			}

			iniciarEnvioEmail($botao);
			if(estado.offset > 0){
				mensagemProgramacao('Retomando o envio no e-mail ' + (estado.offset + 1) + ', aguarde...', false);
			}
			enviarProximoAutor(estado.offset);
		});
	})();
	@endif
  
  
</script>
@stop
