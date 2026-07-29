@extends('/site/header')

@section('conteudo')
<body class="body-cinza">
    <div class="row">
        <div class="col-xs-12 col-md-6 col-md-offset-3 box-login">
            <div class="panel panel-default panel-body borda-0px sombra">
                <h3 class="text-center">Criar nova senha</h3>

                @if(session('password_reset_error'))
                    <div class="alert alert-danger">{{ session('password_reset_error') }}</div>
                @endif

                <form action="{{ route('senha.redefinir') }}" method="POST">
                    {!! csrf_field() !!}
                    <input type="hidden" name="token" value="{{ $token }}">
                    <input required type="password" name="senha" class="form-control margin-top-10" placeholder="Nova senha">
                    <input required type="password" name="confirmar_senha" class="form-control margin-top-10" placeholder="Confirme a senha">
                    <input type="submit" class="btn btn-primary form-control margin-top-10" value="Salvar nova senha">
                </form>
            </div>
        </div>
    </div>
@stop
