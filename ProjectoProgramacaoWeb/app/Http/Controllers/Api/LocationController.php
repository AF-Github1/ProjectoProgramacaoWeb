<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocationRequest;
use App\Http\Resources\LocationResource;
use App\Models\Admin;
use App\Models\Location;
use App\Services\AdminActionLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Cache;

class LocationController extends Controller
{
    public function __construct(
        private readonly AdminActionLogger $logger,
    ) {}

    public function index(Request $request): AnonymousResourceCollection
    {
        $isAdmin = $request->user('sanctum') instanceof Admin;

        $locations = Location::query()
            ->when(! $isAdmin, fn ($q) => $q->warehouses())
            ->when($isAdmin && filled($request->query('type')), fn ($q) => $q->where('type', (string) $request->query('type')))
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return LocationResource::collection($locations);
    }

    public function show(Location $location): LocationResource
    {
        return new LocationResource($location->load('technician'));
    }

    public function store(LocationRequest $request): JsonResponse
    {
        $data = $request->validated();
        if ($data['type'] !== 'technician') {
            $data['id_technician'] = null;
        }
        $data['id_user'] = null;

        $location = Location::create($data);
        Cache::forget('footer.warehouses');

        $this->logger->log(
            $request->user(),
            "API: Criou o local \"{$location->name}\" (#{$location->id_location})."
        );

        return (new LocationResource($location))
            ->response()
            ->setStatusCode(201);
    }

    public function update(LocationRequest $request, Location $location): LocationResource|JsonResponse
    {
        if ($location->type === 'worksite') {
            return response()->json(['message' => 'Obras de clientes não podem ser editadas por este endpoint.'], 422);
        }

        $data = $request->validated();
        if ($data['type'] !== 'technician') {
            $data['id_technician'] = null;
        }

        $location->update($data);
        Cache::forget('footer.warehouses');

        $this->logger->log(
            $request->user(),
            "API: Atualizou o local \"{$location->name}\" (#{$location->id_location})."
        );

        return new LocationResource($location);
    }

    public function destroy(Request $request, Location $location): JsonResponse
    {
        if ($location->type === 'worksite') {
            return response()->json(['message' => 'Obras de clientes não podem ser eliminadas por este endpoint.'], 422);
        }

        if ($location->equipment()->exists()) {
            return response()->json([
                'message' => 'Não é possível eliminar o local porque existem equipamentos alocados.',
            ], 422);
        }

        $id = $location->id_location;
        $name = $location->name ?? $location->address;
        $location->delete();
        Cache::forget('footer.warehouses');

        $this->logger->log(
            $request->user(),
            "API: Eliminou o local \"{$name}\" (#{$id})."
        );

        return response()->json(['message' => 'Local eliminado com sucesso.']);
    }
}
