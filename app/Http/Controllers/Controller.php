<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Item::with(['category', 'location']);

        if ($request->filled('search')) {
            $search = $request->string('search');
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->integer('category_id'));
        }

        if ($request->filled('location_id')) {
            $query->where('location_id', $request->integer('location_id'));
        }

        if ($request->boolean('low_stock')) {
            $query->whereColumn('stock', '<=', 'minimum_stock');
        }

        $items = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Data barang berhasil diambil.',
            'data' => $items,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'sku' => ['required', 'string', 'max:100', 'unique:items,sku'],
            'name' => ['required', 'string', 'max:255'],
            'unit' => ['required', 'string', 'max:50'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
            'condition' => ['nullable', 'string', 'max:100'],
        ]);

        $item = Item::create([
            ...$validated,
            'stock' => $validated['stock'] ?? 0,
            'minimum_stock' => $validated['minimum_stock'] ?? 0,
        ]);

        return response()->json([
            'message' => 'Barang berhasil ditambahkan.',
            'data' => $item->load(['category', 'location']),
        ], 201);
    }

    public function show(Item $item): JsonResponse
    {
        return response()->json([
            'message' => 'Detail barang berhasil diambil.',
            'data' => $item->load(['category', 'location', 'mutations']),
        ]);
    }

    public function update(Request $request, Item $item): JsonResponse
    {
        $validated = $request->validate([
            'category_id' => ['nullable', 'exists:categories,id'],
            'location_id' => ['nullable', 'exists:locations,id'],
            'sku' => ['sometimes', 'required', 'string', 'max:100', 'unique:items,sku,' . $item->id],
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'unit' => ['sometimes', 'required', 'string', 'max:50'],
            'stock' => ['sometimes', 'integer', 'min:0'],
            'minimum_stock' => ['sometimes', 'integer', 'min:0'],
            'condition' => ['nullable', 'string', 'max:100'],
        ]);

        $item->update($validated);

        return response()->json([
            'message' => 'Barang berhasil diperbarui.',
            'data' => $item->fresh(['category', 'location']),
        ]);
    }

    public function destroy(Item $item): JsonResponse
    {
        $item->delete();

        return response()->json([
            'message' => 'Barang berhasil dihapus.',
        ]);
    }
}