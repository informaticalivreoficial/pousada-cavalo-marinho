@component('mail::layout')

{{-- Header --}}
@slot('header')
    @component('mail::header', ['url' => config('app.url')])
        <!-- header here -->
    @endcomponent
@endslot
{{-- Body --}}
    <div style="width:100%; padding:10px;">        
        <div style="background:#ffefa4; overflow:hidden; padding:15px;">                        
            <div style="float:left; font:20px Trebuchet MS, Arial, Helvetica, sans-serif; color:#574802; font-weight:bold; text-align:right;">
                #Nova Avaliação Enviada
            </div>
            <div style="float:right; font:16px Trebuchet MS, Arial, Helvetica, sans-serif; color:#574802; font-weight:bold;">
                Enviada @php echo date('d/m/Y'); @endphp
            </div>                        
        </div>
        <div style="background:#FFF; font:16px Trebuchet MS, Arial, Helvetica, sans-serif; color:#333; line-height:150%;">       
            <h1 style="font-size:20px; color:#000; background:#F4F4F4; padding:10px;">Dados da Avaliação</h1>
            <p style="padding-left:10px;">
                <strong>Nome: </strong><strong style="color:#09F;">{{ $nome }}</strong>
                <br />
                <strong>E-mail: </strong><strong style="color:#09F;">{{ $email }}</strong> 
                <br /> 
                <strong>Check out: </strong><strong style="color:#09F;">{{ $checkout }}</strong>                                    
            </p>

            @if(!empty($questoes))
                <h1 style="font-size:20px; color:#000; background:#F4F4F4; padding:10px;">Respostas</h1>
                <table style="width:100%; border-collapse:collapse;">
                    @foreach($questoes as $pergunta => $resposta)
                        <tr>
                            <td style="padding:6px 10px; border-bottom:1px solid #eee;"><strong>{{ $pergunta }}</strong></td>
                            <td style="padding:6px 10px; border-bottom:1px solid #eee; color:#09F;">{{ $resposta }}</td>
                        </tr>
                    @endforeach
                </table>
            @endif

            @if(!empty($manutencao))
                <h1 style="font-size:20px; color:#000; background:#F4F4F4; padding:10px;">Manutenção</h1>
                <p style="padding-left:10px; color:#09F;">{{ $manutencao }}</p>
            @endif

            @if(!empty($mensagem))
                <h1 style="font-size:20px; color:#000; background:#F4F4F4; padding:10px;">Depoimento</h1>
                <p style="padding-left:10px; color:#09F;">{{ $mensagem }}</p>
            @endif

            <p style="padding-left:10px;"><a href="{{route('login')}}">Clique aqui para gerenciar as avaliações! </a></p>
        </div> 
    </div>
{{-- Footer --}}
@slot('footer')
    @component('mail::footer')
        <div style="width:100%; margin:20px 0; text-align:center; font-size:10px;"><pre>Sistema de consultas desenvolvido por {{env('DESENVOLVEDOR')}} <br> <a href="mailto:{{env('DESENVOLVEDOR_EMAIL')}}">{{env('DESENVOLVEDOR_EMAIL')}}</a></pre></div>
    @endcomponent
@endslot

@endcomponent