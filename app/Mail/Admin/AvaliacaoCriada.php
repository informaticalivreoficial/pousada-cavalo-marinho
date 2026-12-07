<?php

namespace App\Mail\Admin;

use App\Services\ConfigService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AvaliacaoCriada extends Mailable
{
    use Queueable, SerializesModels;

    private $data, $configService;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data, $configService)
    {
        $this->data = $data;
        $this->configService = $configService;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->replyTo($this->configService->email, $this->configService->nomedosite)
            ->to($this->configService->email, $this->configService->nomedosite)
            ->from($this->configService->email, $this->configService->nomedosite)
            ->subject('📢 Avaliação: ' . $this->data['name'])
            ->markdown('emails.avaliacao-send', [
                'nome' => $this->data['name'],
                'email' => $this->data['email'],
                'checkout' => $this->data['checkout'],
                'mensagem' => $this->data['content'] ?? null,
                'manutencao' => $this->data['questao_7_content'] ?? null,
                'questoes' => $this->resumoQuestoes()
        ]);
    }

    private function resumoQuestoes(): array
    {
        $escala = [4 => 'Excelente', 3 => 'Bom', 2 => 'Suficiente', 1 => 'Ruim', 0 => 'Péssimo'];
        $simNao = [1 => 'Sim', 0 => 'Não'];

        $resumo = [];
        $notas = [
            1 => 'Limpeza (quarto)',
            2 => 'Limpeza (banheiro)',
            3 => 'Quarto - geral',
            4 => 'Eficiência (colaboradores)',
            5 => 'Simpatia (colaboradores)',
            6 => 'Cortesia (colaboradores)',
        ];

        foreach ($notas as $indice => $label) {
            $valor = $this->data["questao_{$indice}"] ?? null;
            if ($valor !== null && $valor !== '') {
                $resumo[$label] = $escala[(int) $valor] ?? $valor;
            }
        }

        $simNaoLabels = [
            7 => 'Quarto em bom funcionamento',
            8 => 'Manutenção eficiente',
            9 => 'Ficaria novamente',
            10 => 'Recomendaria',
        ];

        foreach ($simNaoLabels as $indice => $label) {
            $valor = $this->data["questao_{$indice}"] ?? null;
            if ($valor !== null && $valor !== '') {
                $resumo[$label] = $simNao[(int) $valor] ?? $valor;
            }
        }

        if (!empty($this->data['questao_11'])) {
            $resumo['Como efetuou a reserva'] = $this->data['questao_11'];
        }

        return $resumo;
    }
}
