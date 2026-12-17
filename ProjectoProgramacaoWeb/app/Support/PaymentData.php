<?php

namespace App\Support;

class PaymentData
# Lida com o instanciamento dos dados de cartão simulados
{
    public string $holder;

    public string $number;

    public string $expiry;

    public string $cvc;

    public string $method;

    public function __construct( 
        string $holder,
        string $number,
        string $expiry,
        string $cvc,
        string $method = 'card',
    ) {
        $this->holder = $holder;
        $this->number = $number;
        $this->expiry = $expiry;
        $this->cvc = $cvc;
        $this->method = $method;
    }

    public function last4(): string
    # função para guardar os ultimos digitos de pagamento
    {
        $digits = preg_replace('/\D+/', '', $this->number) ?? '';

        return substr(str_pad($digits, 4, '0', STR_PAD_LEFT), -4);
    }
}
