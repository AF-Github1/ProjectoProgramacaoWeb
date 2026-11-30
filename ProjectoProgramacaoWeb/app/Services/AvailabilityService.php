<?php

namespace App\Services;

use App\Enums\RentalStatus;
use App\Models\Equipment;
use App\Models\RentalRecord;
use App\Models\StatusRecord;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AvailabilityService
{
    public function isAvailable(
        Equipment $equipment,
        CarbonInterface $from,
        CarbonInterface $until,
        ?int $ignoreRecordId = null
    ): bool {
        $hasBlockingRental = RentalRecord::query()
            ->blocking()
            ->overlapping($from, $until)
            ->when($ignoreRecordId !== null, fn ($q) => $q->where('rental_record.id_record', '!=', $ignoreRecordId))
            ->whereHas('equipment', fn ($q) => $q->where('equipment.pin', $equipment->pin))
            ->exists();

        if ($hasBlockingRental) {
            return false;
        }

        $hasStatusBlock = StatusRecord::query()
            ->where('pin', $equipment->pin)
            ->activeBetween($from->copy()->startOfDay(), $until->copy()->endOfDay())
            ->exists();

        return ! $hasStatusBlock;
    }

    /**
     * @return Collection<int, int>
     */
    public function unavailablePins(
        CarbonInterface $from,
        CarbonInterface $until,
        ?int $ignoreRecordId = null
    ): Collection {
        $fromDate = $from->copy()->startOfDay()->toDateString();
        $toDate = $until->copy()->startOfDay()->toDateString();

        $rentalPins = DB::table('equipment_order')
            ->join('rental_record', 'equipment_order.id_record', '=', 'rental_record.id_record')
            ->whereIn('rental_record.order_status', RentalStatus::blockingValues())
            ->whereDate('rental_record.rental_date', '<=', $toDate)
            ->whereDate('rental_record.max_return_date', '>=', $fromDate)
            ->when($ignoreRecordId !== null, fn ($q) => $q->where('rental_record.id_record', '!=', $ignoreRecordId))
            ->distinct()
            ->pluck('equipment_order.pin');

        $statusPins = StatusRecord::query()
            ->activeBetween($from->copy()->startOfDay(), $until->copy()->endOfDay())
            ->distinct()
            ->pluck('pin');

        return $rentalPins
            ->merge($statusPins)
            ->map(fn ($pin): int => (int) $pin)
            ->unique()
            ->values();
    }

    public function currentStatus(Equipment $equipment): string
    {
        $today = now()->startOfDay();

        $inMaintenance = StatusRecord::query()
            ->where('pin', $equipment->pin)
            ->activeBetween($today, $today->copy()->endOfDay())
            ->exists();

        if ($inMaintenance) {
            return 'maintenance';
        }

        $isRented = RentalRecord::query()
            ->blocking()
            ->overlapping($today, $today)
            ->whereHas('equipment', fn ($q) => $q->where('equipment.pin', $equipment->pin))
            ->exists();

        if ($isRented) {
            return 'rented';
        }

        return 'available';
    }

    public function currentStatusLabel(Equipment $equipment): string
    {
        return self::statusLabel($this->currentStatus($equipment));
    }

    public static function statusLabel(string $status): string
    {
        return match ($status) {
            'available' => 'Disponível',
            'rented' => 'Alugado',
            'maintenance' => 'Em manutenção',
            default => $status,
        };
    }
}
