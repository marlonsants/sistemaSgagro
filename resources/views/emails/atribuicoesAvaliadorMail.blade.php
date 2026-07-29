<div style="font-family: Arial, sans-serif; color: #333; line-height: 1.6;">
    <p>Olá, <strong>{{ $avaliador->nome }}</strong>!</p>

    <p>
        Informamos que novos trabalhos foram atribuídos a você para avaliação no evento
        <strong>{{ $evento->nome_evento }}</strong>.
    </p>

    <p>Os trabalhos disponíveis são:</p>

    @foreach($trabalhos as $trabalho)
        <div style="border:1px solid #e5e5e5; border-left:4px solid #2c7be5; border-radius:6px; padding:14px 16px; margin-bottom:12px; background:#fafafa;">

            <div style="font-size:12px; color:#777; text-transform:uppercase; font-weight:bold; margin-bottom:6px;">
                Trabalho {{ $loop->iteration }}
            </div>

            <div style="font-size:16px; font-weight:bold; color:#222; margin-bottom:10px;">
                {{ $trabalho->titulo }}
            </div>

            <table cellpadding="0" cellspacing="0" style="font-size:14px; color:#555;">
                @if(!empty($trabalho->area))
                <tr>
                    <td style="font-weight:bold; padding-right:8px;">Área:</td>
                    <td>{{ $trabalho->area }}</td>
                </tr>
                @endif

                @if(!empty($trabalho->categoria))
                <tr>
                    <td style="font-weight:bold; padding-right:8px;">Categoria:</td>
                    <td>{{ $trabalho->categoria }}</td>
                </tr>
                @endif
            </table>

        </div>
    @endforeach

    <p>
        Para iniciar as avaliações, acesse o sistema utilizando o botão abaixo:
    </p>

    <p style="text-align:center; margin:25px 0;">
        <a href="{{ url('/login') }}"
           style="display:inline-block;padding:12px 26px;background:#2c7be5;color:#fff;text-decoration:none;border-radius:4px;font-weight:bold;">
            Acessar o Sistema
        </a>
    </p>

    <p>
        Após o login, acesse o menu <strong>Trabalhos Atribuídos</strong> para consultar os artigos e registrar suas avaliações.
    </p>

    <p>
        Agradecemos por sua colaboração e dedicação, fundamentais para garantir a qualidade científica do
        <strong>{{ $evento->nome_evento }}</strong>.
    </p>

    <p>
        Atenciosamente,<br>
        <strong>Comissão Técnica do SGAgro</strong>
    </p>
</div>