<?php

namespace App\Http\Controllers\Admin;

use App\Enums\RentalStatus;
use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\RentalRecord;
use App\Services\DashboardStats;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(Request $request, DashboardStats $stats): View
    {
        $fleet = $stats->fleetCounts();
        $counts = $stats->statusCounts(null);
        $revenue = $stats->revenueSummary();
        $usage = $stats->usageByMonth(null, 12);
        $spend = $stats->spendByMonth(null, 12);
        $topCategories = $stats->topCategoriesByEquipmentDays(5, 12);

        $search = $request->query('q');
        $sort = $request->query('sort', 'name');
        $dir = $request->query('dir', 'asc');
        $clients = $stats->clientSummaries($search, $sort, $dir, 10);

        $overdueRentals = RentalRecord::query()
            ->with(['client', 'equipment.specification'])
            ->where('order_status', RentalStatus::Active->value)
            ->whereDate('max_return_date', '<', today()->toDateString())
            ->orderBy('max_return_date')
            ->limit(5)
            ->get();

        $pendingOrders = Order::query()
            ->with(['client', 'rental', 'technicians'])
            ->where('status', 'pending')
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        $usageChartConfig = [
            'type' => 'line',
            'data' => [
                'labels' => $usage['labels'],
                'datasets' => [
                    [
                        'label' => 'Dias-equipamento (global)',
                        'data' => $usage['equipment_days'],
                        'borderColorToken' => '--color-brand-600',
                        'backgroundColorToken' => '--color-brand-500',
                        'backgroundAlpha' => 0.15,
                        'fill' => true,
                        'tension' => 0.25,
                        'borderWidth' => 2,
                        'yAxisID' => 'y',
                    ],
                    [
                        'label' => 'Alugueres iniciados',
                        'data' => $usage['rentals'],
                        'borderColorToken' => '--color-secondary',
                        'backgroundColorToken' => '--color-secondary',
                        'backgroundAlpha' => 0.08,
                        'fill' => false,
                        'tension' => 0.25,
                        'borderWidth' => 2,
                        'borderDash' => [5, 5],
                        'yAxisID' => 'y1',
                    ],
                ],
            ],
            'options' => [
                'interaction' => ['mode' => 'index', 'intersect' => false],
                'scales' => [
                    'y' => [
                        'type' => 'linear',
                        'position' => 'left',
                        'beginAtZero' => true,
                        'title' => ['display' => true, 'text' => 'Dias-equipamento'],
                    ],
                    'y1' => [
                        'type' => 'linear',
                        'position' => 'right',
                        'beginAtZero' => true,
                        'grid' => ['drawOnChartArea' => false],
                        'ticks' => ['precision' => 0],
                        'title' => ['display' => true, 'text' => 'Alugueres'],
                    ],
                ],
            ],
        ];

        $revenueChartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $spend['labels'],
                'datasets' => [
                    [
                        'label' => 'Receita mensal (€)',
                        'data' => $spend['amounts'],
                        'backgroundColorToken' => '--color-brand-500',
                        'backgroundAlpha' => 0.85,
                        'borderColorToken' => '--color-brand-700',
                        'borderWidth' => 1,
                    ],
                ],
            ],
            'options' => [
                'scales' => [
                    'y' => [
                        'beginAtZero' => true,
                        'title' => ['display' => true, 'text' => 'Euros (€)'],
                    ],
                ],
            ],
        ];

        $topCategoriesChartConfig = [
            'type' => 'bar',
            'data' => [
                'labels' => $topCategories['labels'],
                'datasets' => [
                    [
                        'label' => 'Dias-equipamento (12 meses)',
                        'data' => $topCategories['equipment_days'],
                        'backgroundColorToken' => '--color-secondary',
                        'backgroundAlpha' => 0.85,
                        'borderColorToken' => '--color-brand-500',
                        'borderWidth' => 2,
                    ],
                ],
            ],
            'options' => [
                'indexAxis' => 'y',
                'scales' => [
                    'x' => [
                        'beginAtZero' => true,
                        'ticks' => ['precision' => 0],
                    ],
                ],
            ],
        ];

        return view('admin.dashboard', [
            'fleet' => $fleet,
            'counts' => $counts,
            'revenue' => $revenue,
            'usage' => $usage,
            'spend' => $spend,
            'topCategories' => $topCategories,
            'clients' => $clients,
            'search' => $search,
            'sort' => $sort,
            'dir' => $dir,
            'overdueRentals' => $overdueRentals,
            'pendingOrders' => $pendingOrders,
            'usageChartConfig' => $usageChartConfig,
            'revenueChartConfig' => $revenueChartConfig,
            'topCategoriesChartConfig' => $topCategoriesChartConfig,
        ]);
    }
}
