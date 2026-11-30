<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EquipmentRequest;
use App\Models\Category;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Specification;
use App\Services\AdminActionLogger;
use App\Services\AvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EquipmentController extends Controller
{
    public function __construct(
        private readonly AdminActionLogger $logger,
    ) {}

    public function index(Request $request, AvailabilityService $availability): View
    {
        $q = trim((string) $request->query('q', ''));

        $equipment = Equipment::query()
            ->with(['specification', 'category', 'location'])
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(function ($sub) use ($q, $like): void {
                    $sub->where('description', 'like', $like)
                        ->orWhereHas('specification', fn ($s) => $s->where('name', 'like', $like)->orWhere('brand', 'like', $like));
                    if (ctype_digit($q)) {
                        $sub->orWhere('pin', (int) $q);
                    }
                });
            })
            ->orderBy('pin')
            ->paginate(15)
            ->withQueryString();

        $statuses = [];
        foreach ($equipment as $unit) {
            $statuses[$unit->pin] = $availability->currentStatus($unit);
        }

        return view('admin.inventory.equipment.index', [
            'equipment' => $equipment,
            'statuses' => $statuses,
            'q' => $q,
        ]);
    }

    public function create(): View
    {
        return view('admin.inventory.equipment.create', [
            'specifications' => Specification::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'warehouses' => Location::warehouses()->orderBy('name')->get(),
        ]);
    }

    public function store(EquipmentRequest $request): RedirectResponse
    {
        $equipment = Equipment::create($request->validated());

        $this->logger->log(
            $request->user('admin'),
            "Criou o equipamento PIN {$equipment->pin}."
        );

        return redirect()
            ->route('admin.equipment.index')
            ->with('success', "Equipamento PIN #{$equipment->pin} criado com sucesso.");
    }

    public function show(Equipment $equipment, AvailabilityService $availability): View
    {
        $equipment->load(['specification', 'category', 'location']);

        $rentalHistory = $equipment->rentals()
            ->with('client')
            ->orderByDesc('rental_date')
            ->orderByDesc('id_record')
            ->get();

        $statusHistory = $equipment->statusRecords()
            ->orderByDesc('start_date')
            ->orderByDesc('id_status_record')
            ->get();

        return view('admin.inventory.equipment.show', [
            'equipment' => $equipment,
            'currentStatus' => $availability->currentStatus($equipment),
            'rentalHistory' => $rentalHistory,
            'statusHistory' => $statusHistory,
        ]);
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.inventory.equipment.edit', [
            'equipment' => $equipment,
            'specifications' => Specification::orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'warehouses' => Location::warehouses()->orderBy('name')->get(),
        ]);
    }

    public function update(EquipmentRequest $request, Equipment $equipment): RedirectResponse
    {
        $equipment->update($request->validated());

        $this->logger->log(
            $request->user('admin'),
            "Atualizou o equipamento PIN {$equipment->pin}."
        );

        return redirect()
            ->route('admin.equipment.index')
            ->with('success', "Equipamento PIN #{$equipment->pin} atualizado com sucesso.");
    }

    public function destroy(Request $request, Equipment $equipment): RedirectResponse
    {
        $hasNonTerminal = $equipment->rentals()
            ->whereIn('rental_record.order_status', [
                RentalStatus::PendingPayment->value,
                RentalStatus::Reserved->value,
                RentalStatus::Active->value,
            ])
            ->exists();

        if ($hasNonTerminal) {
            return redirect()
                ->route('admin.equipment.index')
                ->with('error', "Não é possível eliminar o equipamento PIN #{$equipment->pin} porque possui alugueres ativos, reservados ou pendentes.");
        }

        $pin = $equipment->pin;
        $equipment->delete();

        $this->logger->log(
            $request->user('admin'),
            "Eliminou o equipamento PIN {$pin}."
        );

        return redirect()
            ->route('admin.equipment.index')
            ->with('success', "Equipamento PIN #{$pin} eliminado com sucesso.");
    }
}
