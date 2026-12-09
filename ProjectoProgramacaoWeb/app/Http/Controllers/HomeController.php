<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Equipment;
use App\Models\Location;
use App\Services\AvailabilityService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(AvailabilityService $availability): View
    {
        $categories = Category::withCount('equipment')
            ->orderBy('name')
            ->get();

        $today = today();
        $unavailablePins = $availability->unavailablePins($today, $today)->all();

        $featuredEquipment = Equipment::with(['specification', 'category', 'location'])
            ->when($unavailablePins !== [], fn ($q) => $q->whereNotIn('pin', $unavailablePins))
            ->orderBy('pin')
            ->take(8)
            ->get();

        if ($featuredEquipment->count() < 8) {
            $existingPins = $featuredEquipment->pluck('pin')->all();
            $fallback = Equipment::with(['specification', 'category', 'location'])
                ->when($existingPins !== [], fn ($q) => $q->whereNotIn('pin', $existingPins))
                ->orderBy('pin')
                ->take(8 - $featuredEquipment->count())
                ->get();
            $featuredEquipment = $featuredEquipment->concat($fallback);
        }

        $equipmentStatuses = [];
        foreach ($featuredEquipment as $unit) {
            $equipmentStatuses[$unit->pin] = $availability->currentStatus($unit);
        }

        $warehouses = Location::warehouses()
            ->orderBy('name')
            ->get();

        return view('home', [
            'categories' => $categories,
            'featuredEquipment' => $featuredEquipment,
            'equipmentStatuses' => $equipmentStatuses,
            'warehouses' => $warehouses,
        ]);
    }
}
