<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use App\Models\StockMutation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockMutationController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = StockMutation::with([
            'item',
            'user',
            'supplier',
            'fromLocation',
            'toLocation',
        ]);

        if ($request->filled('item_id')) {
            $query->where('item_id', $request->integer('item_id'));
        }

        if ($request->filled('type')) {
            $query->where('type', $request->string('type'));
        }

        if ($request->filled('start_date')) {
            $query->whereDate('mutation_date', '>=', $request->date('start_date'));
        }

        if ($request->filled('end_date')) {
            $query->whereDate('mutation_date', '<=', $request->date('end_date'));
        }

        $mutations = $query->latest('mutation_date')->latest('id')->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Data mutasi stok berhasil diambil.',
            'data' => $mutations,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'reference_no' => ['required', 'string', 'max:100', 'unique:stock_mutations,reference_no'],
            'item_id' => ['required', 'exists:items,id'],
            'user_id' => ['nullable', 'exists:users,id'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'from_location_id' => ['nullable', 'exists:locations,id'],
            'to_location_id' => ['nullable', 'exists:locations,id'],
            'type' => ['required', 'in:in,out,transfer,adjustment,masuk,keluar,pindah'],
            'quantity' => ['required', 'integer', 'min:1'],
            'mutation_date' => ['required', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $mutation = DB::transaction(function () use ($validated, $request) {
            /** @var Item $item */
            $item = Item::lockForUpdate()->findOrFail($validated['item_id']);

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
            }

            $item->save();

            return StockMutation::create([
                ...$validated,
                'user_id' => $validated['user_id'] ?? $request->user()?->id,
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