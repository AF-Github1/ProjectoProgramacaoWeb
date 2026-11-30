<?php

namespace App\Support;

readonly class PaymentData
{
    public function __construct(
        public string $holder,
        public string $number,
        public string $expiry,
        public string $cvc,
        public string $method = 'card',
    ) {}

    public function last4(): string
    {
        $digits = preg_replace('/\D+/', '', $this->number) ?? '';

        return substr(str_pad($digits, 4, '0', STR_PAD_LEFT), -4);
    }
}
