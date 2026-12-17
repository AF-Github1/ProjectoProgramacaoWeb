<?php

namespace App\Support;

class PriceQuote
# Lida com o instanciamento do objecto de preço do aluguer criado em PricingCalculator.php
{
    public int $days;

    public array $lines;

    public float $subtotal;

    public float $discount;

    public float $delivery;

    public float $total;

    public function __construct(
        int $days,
        array $lines,
        float $subtotal,
        float $discount,
        float $delivery,
        float $total,
    ) {
        $this->days = $days;
        $this->lines = $lines;
        $this->subtotal = $subtotal;
        $this->discount = $discount;
        $this->delivery = $delivery;
        $this->total = $total;
    }

    public function toArray(): array
    # return dos valores do preço de aluguer
    {
        return [
            'days' => $this->days,
            'lines' => $this->lines,
            'subtotal' => $this->subtotal,
            'discount' => $this->discount,
            'delivery' => $this->delivery,
            'total' => $this->total,
        ];
    }
}
