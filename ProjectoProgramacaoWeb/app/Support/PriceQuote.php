<?php

namespace App\Support;

readonly class PriceQuote
{
    /**
     * @param  array<int, array{pin: int, name: string, daily: float, subtotal: float, discount: float, delivery: float, total: float}>  $lines
     */
    public function __construct(
        public int $days,
        public array $lines,
        public float $subtotal,
        public float $discount,
        public float $delivery,
        public float $total,
    ) {}

    /**
     * @return array{days: int, lines: array<int, array{pin: int, name: string, daily: float, subtotal: float, discount: float, delivery: float, total: float}>, subtotal: float, discount: float, delivery: float, total: float}
     */
    public function toArray(): array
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
