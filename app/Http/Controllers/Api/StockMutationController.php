<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\ItemLocationStock;
use App\Models\StockMutation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StockMutationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'item_id' => ['nullable', 'integer', 'exists:items,id'],
            'type' => ['nullable', Rule::in(['masuk', 'keluar', 'pindah'])],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $mutations = StockMutation::query()
            ->with(['item', 'user', 'supplier', 'fromLocation', 'toLocation'])
            ->when(
                $validated['item_id'] ?? null,
                fn ($query, $itemId) => $query->where('item_id', $itemId)
            )
            ->when(
                $validated['type'] ?? null,
                fn ($query, $type) => $query->where('type', $type)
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
            ->paginate($validated['per_page'] ?? 15);

        return response()->json([
            'message' => 'Daftar mutasi stok berhasil diambil.',
            'data' => $mutations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate
            'reference_no' => ['required', 'string', 'max:100', 'unique:stock_mutations,reference_no'],
            'item_id' => ['required', 'exists:items,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'from_location_id' => ['nullable', 'exists:locations,id'],
            'to_location_id' => ['nullable', 'exists:locations,id'],
            'type' => ['required', 'in:in,out,transfer,adjustment,masuk,keluar,pindah'],
=======
            'reference_no' => [
                'required',
                'string',
                'max:50',
                Rule::unique('stock_mutations', 'reference_no'),
            ],
            'item_id' => ['required', 'integer', 'exists:items,id'],
            'supplier_id' => ['nullable', 'integer', 'exists:suppliers,id'],
            'type' => ['required', Rule::in(['masuk', 'keluar', 'pindah'])],
            'from_location_id' => [
                'nullable',
                'required_if:type,keluar,pindah',
                'integer',
                'exists:locations,id',
            ],
            'to_location_id' => [
                'nullable',
                'required_if:type,masuk,pindah',
                'integer',
                'exists:locations,id',
            ],
>>>>>>> origin/main
            'quantity' => ['required', 'integer', 'min:1'],
            'mutation_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        if (
            $validated['type'] === 'pindah'
            && (int) $validated['from_location_id'] === (int) $validated['to_location_id']
        ) {
            throw ValidationException::withMessages([
                'to_location_id' => [
                    'Lokasi asal dan lokasi tujuan harus berbeda.',
                ],
            ]);
        }
            $type = $validated['type'];
            $qty = (int) $validated['quantity'];
            $maxStock = $item->max_stock ?? null;

            if (in_array($type, ['in', 'masuk'], true)) {
                $newStock = $item->stock + $qty;
                if ($maxStock !== null && $newStock > (int) $maxStock) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Stok barang melebihi batas maksimum ({$maxStock})."],
                    ]);
                }
                $item->stock = $newStock;
                if (!empty($validated['to_location_id'])) {
                    $item->location_id = $validated['to_location_id'];
                }
            } elseif (in_array($type, ['out', 'keluar'], true)) {
                if ($item->stock < $qty) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Stok barang tidak mencukupi (stok tersedia: {$item->stock})."],
                    ]);
                }
                $item->stock -= $qty;
                if (!empty($validated['from_location_id'])) {
                    $item->location_id = $validated['from_location_id'];
                }
            } elseif (in_array($type, ['transfer', 'pindah'], true)) {
                if ($item->stock < $qty) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Stok barang tidak mencukupi untuk pemindahan (stok tersedia: {$item->stock})."],
                    ]);
                }
                if (!empty($validated['to_location_id'])) {
                    $item->location_id = $validated['to_location_id'];
                }
            } elseif ($type === 'adjustment') {
                if ($maxStock !== null && $qty > (int) $maxStock) {
                    throw ValidationException::withMessages([
                        'quantity' => ["Jumlah penyesuaian melebihi batas maksimum stok ({$maxStock})."],
                    ]);
                }
                $item->stock = $qty;
                if (!empty($validated['to_location_id'])) {
                    $item->location_id = $validated['to_location_id'];
                }
=======
        $mutation = DB::transaction(function () use ($request, $validated): StockMutation {
            $item = Item::query()
                ->whereKey($validated['item_id'])
                ->lockForUpdate()
                ->firstOrFail();

            $quantity = (int) $validated['quantity'];

            if ($validated['type'] === 'masuk') {
                $destination = ItemLocationStock::query()->firstOrCreate(
                    [
                        'item_id' => $item->id,
                        'location_id' => $validated['to_location_id'],
                    ],
                    ['quantity' => 0]
                );

                $destination = ItemLocationStock::query()
                    ->whereKey($destination->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $destination->quantity += $quantity;
                $destination->save();

                $item->stock += $quantity;
                $item->save();
            } elseif ($validated['type'] === 'keluar') {
                $source = ItemLocationStock::query()
                    ->where('item_id', $item->id)
                    ->where('location_id', $validated['from_location_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $source || $source->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => [
                            'Stok di lokasi asal tidak mencukupi.',
                        ],
                    ]);
                }

                $source->quantity -= $quantity;
                $source->save();

                $item->stock -= $quantity;
                $item->save();
            } elseif ($validated['type'] === 'pindah') {
                $source = ItemLocationStock::query()
                    ->where('item_id', $item->id)
                    ->where('location_id', $validated['from_location_id'])
                    ->lockForUpdate()
                    ->first();

                if (! $source || $source->quantity < $quantity) {
                    throw ValidationException::withMessages([
                        'quantity' => [
                            'Stok di lokasi asal tidak mencukupi untuk transfer.',
                        ],
                    ]);
                }

                $destination = ItemLocationStock::query()->firstOrCreate(
                    [
                        'item_id' => $item->id,
                        'location_id' => $validated['to_location_id'],
                    ],
                    ['quantity' => 0]
                );

                $destination = ItemLocationStock::query()
                    ->whereKey($destination->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $source->quantity -= $quantity;
                $source->save();

                $destination->quantity += $quantity;
                $destination->save();
>>>>>>> origin/main
            }

            return StockMutation::query()->create([
                ...$validated,
                'user_id' => $request->user()->id,
            ]);
        });

        return response()->json([
            'message' => 'Mutasi stok berhasil dicatat.',
            'data' => $mutation->load([
                'item',
                'user',
                'supplier',
                'fromLocation',
                'toLocation',
            ]),
        ], 201);
    }

    public function show(StockMutation $stockMutation): JsonResponse
    {
        return response()->json([
            'message' => 'Detail mutasi stok berhasil diambil.',
            'data' => $stockMutation->load([
                'item',
                'user',
                'supplier',
                'fromLocation',
                'toLocation',
            ]),
        ]);
    }
}
