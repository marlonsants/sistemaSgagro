<div style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    @if($autor)
        <p>Ol&aacute;, <strong>{{ $autor->nome }}</strong>!</p>
    @endif

    <p><strong>O {{ $evento->nome_evento }} est&aacute; chegando e a programa&ccedil;&atilde;o j&aacute; est&aacute; dispon&iacute;vel!</strong></p>

    <p>Preparamos dois dias de muito conte&uacute;do, conex&atilde;o e troca de experi&ecirc;ncias entre academia e mercado, reunindo pesquisadores, estudantes, profissionais e lideran&ccedil;as do agroneg&oacute;cio.</p>

    <p>&#127919; Para voc&ecirc; se organizar e aproveitar ao m&aacute;ximo o evento, confira os links no documento anexo.</p>

    @if($evento->inicio_evento && $evento->fim_evento)
        <p>&#128197; {{ date('d/m/Y', strtotime($evento->inicio_evento)) }} a {{ date('d/m/Y', strtotime($evento->fim_evento)) }}@if($evento->local_evento) | {{ $evento->local_evento }}@endif</p>
    @endif

    <p>Salve os links, organize sua agenda e venha viver conosco essa experi&ecirc;ncia de conhecimento, di&aacute;logo e conex&atilde;o.</p>

    <p>&#128153;&#128154; <strong>{{ $evento->nome_evento }}</strong></p>

    @if($evento->tema)
        <p>{{ $evento->tema }}</p>
    @endif

    <p>Nos vemos no {{ $evento->nome_evento }}!</p>
</div>
