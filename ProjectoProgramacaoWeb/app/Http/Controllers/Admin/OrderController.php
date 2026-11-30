<?php

namespace App\Http\Controllers\Admin;

use App\Facades\Rentals;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ResolveOrderRequest;
use App\Models\Order;
use App\Models\Technician;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $type = $request->query('type');
        $status = $request->query('status');

        $query = Order::query()
            ->with(['client', 'rental', 'technicians', 'leadTechnician'])
            ->orderByDesc('id');

        if (in_array($type, ['support', 'extension'], true)) {
            $query->where('type', $type);
        }

        if (in_array($status, ['pending', 'approved', 'completed', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(15)->withQueryString();

        return view('admin.orders.index', [
            'orders' => $orders,
            'filters' => [
                'type' => $type,
                'status' => $status,
            ],
        ]);
    }

    public function show(Order $order): View
    {
        $order->load(['client', 'rental.equipment.specification', 'rental.destination', 'technicians', 'leadTechnician']);

        $assignedIds = $order->technicians->pluck('id_technician')->all();

        $technicians = Technician::query()
            ->with('baseLocation')
            ->where(function ($q) use ($assignedIds): void {
                $q->where('status', 1);
                if ($assignedIds !== []) {
                    $q->orWhereIn('id_technician', $assignedIds);
                }
            })
            ->orderBy('name')
            ->get();

        return view('admin.orders.show', [
            'order' => $order,
            'technicians' => $technicians,
            'assignedIds' => $assignedIds,
        ]);
    }

    public function update(ResolveOrderRequest $request, Order $order): RedirectResponse
    {
        $validated = $request->validated();
        $technicianIds = $order->type === 'support'
            ? array_map('intval', $validated['technicians'] ?? [])
            : null;

        Rentals::resolveOrder(
            order: $order,
            status: (string) $validated['status'],
            by: $request->user('admin'),
            technicianIds: $technicianIds,
        );

        return redirect()
            ->route('admin.orders.show', $order)
            ->with('success', 'Pedido atualizado e ação registada no histórico.');
    }
}
