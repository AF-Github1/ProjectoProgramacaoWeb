<?php

namespace App\Http\Controllers\Api;

use App\Builders\EquipmentSearchBuilder;
use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\EquipmentRequest;
use App\Http\Requests\CatalogFilterRequest;
use App\Http\Resources\EquipmentResource;
use App\Models\Equipment;
use App\Services\AdminActionLogger;
use App\Services\AvailabilityService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EquipmentController extends Controller
{
    public function __construct(
        private readonly AdminActionLogger $logger,
    ) {}

    public function index(CatalogFilterRequest $request, AvailabilityService $availability): AnonymousResourceCollection
    {
        $validated = $request->validated();

        $equipment = EquipmentSearchBuilder::new($availability)
            ->search($validated['q'] ?? null)
            ->inCategory(isset($validated['category']) ? (int) $validated['category'] : null)
            ->atLocation(isset($validated['location']) ? (int) $validated['location'] : null)
            ->availableBetween($validated['from'] ?? null, $validated['until'] ?? null)
            ->sortBy($validated['sort'] ?? null)
            ->paginate(15)
            ->withQueryString();

        return EquipmentResource::collection($equipment);
    }

    public function show(Equipment $equipment): EquipmentResource
    {
        return new EquipmentResource($equipment->load(['specification', 'category', 'location']));
    }

    public function store(EquipmentRequest $request): JsonResponse
    {
        $equipment = Equipment::create($request->validated());
        $equipment->load(['specification', 'category', 'location']);

        $this->logger->log(
            $request->user(),
            "API: Criou o equipamento PIN {$equipment->pin}."
        );

        return (new EquipmentResource($equipment))
            ->response()
            ->setStatusCode(201);
    }

    public function update(EquipmentRequest $request, Equipment $equipment): EquipmentResource
    {
        $equipment->update($request->validated());
        $equipment->load(['specification', 'category', 'location']);

        $this->logger->log(
            $request->user(),
            "API: Atualizou o equipamento PIN {$equipment->pin}."
        );

        return new EquipmentResource($equipment);
    }

    public function destroy(Request $request, Equipment $equipment): JsonResponse
    {
        $hasNonTerminal = $equipment->rentals()
            ->whereIn('rental_record.order_status', [
                RentalStatus::PendingPayment->value,
                RentalStatus::Reserved->value,
                RentalStatus::Active->value,
            ])
            ->exists();

        if ($hasNonTerminal) {
            return response()->json([
                'message' => 'Não é possível eliminar o equipamento porque possui alugueres ativos, reservados ou pendentes.',
            ], 422);
        }

        $pin = $equipment->pin;
        $equipment->delete();

        $this->logger->log(
            $request->user(),
            "API: Eliminou o equipamento PIN {$pin}."
        );

        return response()->json(['message' => 'Equipamento eliminado com sucesso.']);
    }
}
