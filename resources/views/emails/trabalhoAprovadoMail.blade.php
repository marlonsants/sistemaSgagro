<div style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <p>Olá, <strong>{{ $autor->nome }}</strong>!</p>

    <p>
		<strong>Parabéns!</strong> Temos a satisfação de informar que o seu trabalho
        <strong>"{{ $trabalho->titulo }}"</strong> foi <strong>aprovado</strong> para apresentação no
        <strong>{{ $evento->nome_evento }}</strong>.
    </p>

    <p>
        Sua dedicação e contribuição foram reconhecidas pela Comissão Científica, e ficaremos muito felizes em contar com a sua participação no evento.
    </p>

    <p>
        Para confirmar sua participação, é necessário realizar sua inscrição até
        <strong>{{ date('d/m/Y', strtotime($evento->fim_inscricoes)) }}</strong>.
        <strong>Não deixe para a última hora!</strong>
    </p>

    <p>
        <a href="{{ $evento->link_inscricao }}"
           style="background:#28a745;color:#fff;padding:10px 18px;text-decoration:none;border-radius:4px;font-weight:bold;">
            Confirmar minha inscrição
        </a>
    </p>

    <p>
        Estamos ansiosos para recebê-lo(a) no <strong>{{ $evento->nome_evento }}</strong> e compartilhar esse importante momento de troca de conhecimento e experiências.
    </p>

    <p>
        Atenciosamente,<br>
        <strong>Comissão Técnica do SGAgro</strong>
    </p>
</div>