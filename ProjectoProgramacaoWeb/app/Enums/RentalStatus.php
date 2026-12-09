<?php

namespace App\Enums;

enum RentalStatus: string
# enum para o estado do registo de aluguer, que define a situação actual do aluguer
{
    case PendingPayment = 'pending_payment';
    case Reserved = 'reserved';
    case Active = 'active';
    case Returned = 'returned';
    case Cancelled = 'cancelled';

    public function label(): string
    # Devolução de estado de aluguer
    {
        return match ($this) {
            self::PendingPayment => 'Pagamento pendente',
            self::Reserved => 'Reservado',
            self::Active => 'Ativo',
            self::Returned => 'Devolvido',
            self::Cancelled => 'Cancelado',
        };
    }

    public static function blockingValues(): array
    {
        return [
            self::Reserved->value,
            self::Active->value,
        ];
    }
}
