<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Location;
use App\Models\StockMutation;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MutationController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'item_id'     => ['nullable', 'integer', 'exists:items,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'type'        => ['nullable', Rule::in(['masuk', 'keluar', 'pindah'])],
            'search'      => ['nullable', 'string', 'max:100'],
            'start_date'  => ['nullable', 'date'],
            'end_date'    => ['nullable', 'date', 'after_or_equal:start_date'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $mutations = StockMutation::query()
            ->with(['item', 'user', 'supplier', 'fromLocation', 'toLocation'])
            ->byType($validated['type'] ?? null)
            ->when(
                $validated['item_id'] ?? null,
                fn ($query, $itemId) => $query->where('item_id', $itemId)
            )
            ->when(
                $validated['location_id'] ?? null,
                function ($query, $locationId) {
                    $query->where(function ($q) use ($locationId) {
                        $q->where('from_location_id', $locationId)
                            ->orWhere('to_location_id', $locationId);
                    });
                }
            )
            ->when(
                $validated['search'] ?? null,
                function ($query, $search) {
                    $query->where(function ($q) use ($search) {
                        $q->where('reference_no', 'like', "%{$search}%")
                            ->orWhere('notes', 'like', "%{$search}%")
                            ->orWhereHas('item', function ($itemQuery) use ($search) {
                                $itemQuery->where('name', 'like', "%{$search}%")
                                    ->orWhere('sku', 'like', "%{$search}%");
                            });
                    });
                }
            )
            ->when(
                $validated['start_date'] ?? null,
                fn ($query, $date) => $query->whereDate('mutation_date', '>=', $date)
            )
            ->when(
                $validated['end_date'] ?? null,
                fn ($query, $date) => $query->whereDate('mutation_date', '<=', $date)
            )
            ->latest('mutation_date')
            ->paginate($validated['per_page'] ?? 15)
            ->withQueryString();

        $items = Item::orderBy('name')->get(['id', 'name', 'sku']);
        $locations = Location::orderBy('name')->get(['id', 'name']);

        return view('mutations.index', compact('mutations', 'items', 'locations', 'validated'));
    }
}
