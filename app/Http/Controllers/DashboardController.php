<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockMutation;

class DashboardController extends Controller
{
    public function index()
    {
        $summary = [
            'total_items'     => Item::count(),
            'low_stock_items' => Item::whereColumn('stock', '<=', 'minimum_stock')->count(),
            'mutations_today' => StockMutation::whereDate('mutation_date', today())->count(),
            'masuk_month'     => (int) StockMutation::byType('masuk')
                ->whereYear('mutation_date', now()->year)
                ->whereMonth('mutation_date', now()->month)
                ->sum('quantity'),
            'keluar_month'    => (int) StockMutation::byType('keluar')
                ->whereYear('mutation_date', now()->year)
                ->whereMonth('mutation_date', now()->month)
                ->sum('quantity'),
            'pindah_month'    => (int) StockMutation::byType('pindah')
                ->whereYear('mutation_date', now()->year)
                ->whereMonth('mutation_date', now()->month)
                ->sum('quantity'),
        ];

        $recentMutations = StockMutation::with(['item', 'user', 'fromLocation', 'toLocation'])
            ->latest('mutation_date')
            ->limit(5)
            ->get();

        $locationsCount = Location::count();

        return view('dashboard.index', compact(
            'summary',
            'recentMutations',
            'locationsCount'
        ));
    }
}
