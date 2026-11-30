<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\LocationRequest;
use App\Models\Location;
use App\Models\Technician;
use App\Services\AdminActionLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\View\View;

class LocationController extends Controller
{
    public function __construct(
        private readonly AdminActionLogger $logger,
    ) {}

    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));
        $type = $request->query('type');

        $locations = Location::query()
            ->with(['technician', 'owner'])
            ->withCount('equipment')
            ->when($q !== '', function ($query) use ($q): void {
                $like = '%'.$q.'%';
                $query->where(fn ($sub) => $sub->where('name', 'like', $like)->orWhere('address', 'like', $like));
            })
            ->when(in_array($type, ['warehouse', 'technician', 'worksite'], true), fn ($query) => $query->where('type', $type))
            ->orderBy('type')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inventory.locations.index', [
            'locations' => $locations,
            'q' => $q,
            'type' => $type,
        ]);
    }

    public function create(): View
    {
        return view('admin.inventory.locations.create', [
            'technicians' => Technician::orderBy('name')->get(),
        ]);
    }

    public function store(LocationRequest $request): RedirectResponse
    {
        $data = $request->validated();
        if ($data['type'] !== 'technician') {
            $data['id_technician'] = null;
        }
        $data['id_user'] = null;

        $location = Location::create($data);
        Cache::forget('footer.warehouses');

        $this->logger->log(
            $request->user('admin'),
            "Criou o local \"{$location->name}\" ({$location->type}, #{$location->id_location})."
        );

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Local \"{$location->name}\" criado com sucesso.");
    }

    public function show(Location $location): View
    {
        $location->load(['technician', 'owner', 'equipment.specification']);

        return view('admin.inventory.locations.show', [
            'location' => $location,
        ]);
    }

    public function edit(Location $location): View|RedirectResponse
    {
        if ($location->type === 'worksite') {
            return redirect()
                ->route('admin.locations.index')
                ->with('error', 'As obras pertencem aos clientes e são apenas de consulta nesta área.');
        }

        return view('admin.inventory.locations.edit', [
            'location' => $location,
            'technicians' => Technician::orderBy('name')->get(),
        ]);
    }

    public function update(LocationRequest $request, Location $location): RedirectResponse
    {
        if ($location->type === 'worksite') {
            return redirect()
                ->route('admin.locations.index')
                ->with('error', 'As obras pertencem aos clientes e não podem ser editadas aqui.');
        }

        $data = $request->validated();
        if ($data['type'] !== 'technician') {
            $data['id_technician'] = null;
        }

        $location->update($data);
        Cache::forget('footer.warehouses');

        $this->logger->log(
            $request->user('admin'),
            "Atualizou o local \"{$location->name}\" (#{$location->id_location})."
        );

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Local \"{$location->name}\" atualizado com sucesso.");
    }

    public function destroy(Request $request, Location $location): RedirectResponse
    {
        if ($location->type === 'worksite') {
            return redirect()
                ->route('admin.locations.index')
                ->with('error', 'As obras pertencem aos clientes e não podem ser eliminadas aqui.');
        }

        if ($location->equipment()->exists()) {
            return redirect()
                ->route('admin.locations.index')
                ->with('error', "Não é possível eliminar o local \"{$location->name}\" porque existem equipamentos alocados neste local.");
        }

        $name = $location->name ?? $location->address;
        $id = $location->id_location;
        $location->delete();
        Cache::forget('footer.warehouses');

        $this->logger->log(
            $request->user('admin'),
            "Eliminou o local \"{$name}\" (#{$id})."
        );

        return redirect()
            ->route('admin.locations.index')
            ->with('success', "Local \"{$name}\" eliminado com sucesso.");
    }
}
