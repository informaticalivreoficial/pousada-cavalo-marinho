<?php

namespace App\Mail\Web;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Markdown;

class ReservaSend extends Mailable
{
    use Queueable, SerializesModels;

    private $data;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct(array $data)
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->replyTo($this->data['reply_email'], $this->data['reply_name'])
            ->to($this->data['siteemail'], $this->data['sitename'])
            ->cc('reservas@pousadacavalomarinho.com.br')
            ->bcc('suporte@informaticalivre.com.br')
            ->from($this->data['siteemail'], $this->data['sitename'])
            ->subject('✔️ Pré-reserva: ' . $this->data['reply_name'])
            ->markdown('emails.reserva', [
                'nome' => $this->data['reply_name'],
                'email' => $this->data['reply_email'],
                'cpf' => $this->data['cpf'] ?? null,
                'rg' => $this->data['rg'] ?? null,
                'nasc' => $this->data['nasc'] ?? null,
                'whatsapp' => $this->data['whatsapp'],
                'cep' => $this->data['cep'] ?? null,
                'rua' => $this->data['rua'] ?? null,
                'bairro' => $this->data['bairro'] ?? null,
                'num' => $this->data['num'] ?? null,
                'estado' => $this->data['estado'],
                'cidade' => $this->data['cidade'],
                'empresa_nome' => $this->data['empresa_nome'] ?? null,
                'empresa_cnpj' => $this->data['empresa_cnpj'] ?? null,
                'empresa_telefone' => $this->data['empresa_telefone'] ?? null,
                'checkin' => $this->data['checkin'],
                'checkout' => $this->data['checkout'],
                'adultos' => $this->data['adultos'],
                'criancas' => $this->data['criancas'],
                //'ocupacao' => $this->data['ocupacao'],
                'codigo' => $this->data['codigo'],
                'apartamento' => $this->data['apartamento']
        ]);
    }
}
