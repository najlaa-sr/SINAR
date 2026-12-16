<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Item;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ItemController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'low_stock'   => ['nullable', 'boolean'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'location_id' => ['nullable', 'integer', 'exists:locations,id'],
            'search'      => ['nullable', 'string', 'max:100'],
            'per_page'    => ['nullable', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Item::with(['category', 'location']);

        if (!empty($validated['low_stock'])) {
            $query->lowStock();
        }

        if (!empty($validated['category_id'])) {
            $query->where('category_id', $validated['category_id']);
        }

        if (!empty($validated['location_id'])) {
            $query->where('location_id', $validated['location_id']);
        }

        if (!empty($validated['search'])) {
            $query->search(trim((string) $validated['search']));
        }

        if (!empty($validated['low_stock'])) {
            $query->orderBy('stock', 'asc')->orderBy('name', 'asc');
        } else {
            $query->latest();
        }

        $perPage = $validated['per_page'] ?? 15;
        $items = $query->paginate($perPage);

        return response()->json([
            'status'  => 'success',
            'message' => !empty($validated['low_stock'])
                ? 'Daftar barang stok menipis berhasil diambil'
                : 'Daftar barang berhasil diambil',
            'data'    => $items,
        ], 200);
    }

    public function show(int $id): JsonResponse
    {
        try {
            $item = Item::with(['category', 'location'])->findOrFail($id);

            return response()->json([
                'status'  => 'success',
                'message' => 'Detail barang berhasil diambil',
                'data'    => $item,
            ], 200);
        } catch (ModelNotFoundException) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barang tidak ditemukan',
            ], 404);
        }
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'sku'           => ['required', 'string', 'max:50', 'unique:items,sku'],
            'name'          => ['required', 'string', 'max:150'],
            'unit'          => ['nullable', 'string', 'max:30'],
            'category_id'   => ['required', 'integer', 'exists:categories,id'],
            'location_id'   => ['required', 'integer', 'exists:locations,id'],
            'stock'         => ['nullable', 'integer', 'min:0'],
            'minimum_stock' => ['nullable', 'integer', 'min:0'],
            'condition'     => ['nullable', 'string', 'max:50'],
        ]);

        try {
            $item = Item::create([
                'sku'           => trim($validated['sku']),
                'name'          => trim($validated['name']),
                'unit'          => isset($validated['unit']) ? trim($validated['unit']) : 'unit',
                'category_id'   => $validated['category_id'],
                'location_id'   => $validated['location_id'],
                'stock'         => $validated['stock'] ?? 0,
                'minimum_stock' => $validated['minimum_stock'] ?? 0,
                'condition'     => isset($validated['condition']) ? trim($validated['condition']) : 'baik',
            ]);

            $item->load(['category', 'location']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Barang berhasil ditambahkan',
                'data'    => $item,
            ], 201);
        } catch (QueryException) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal menyimpan data barang',
            ], 500);
        }
    }

    public function update(Request $request, int $id): JsonResponse
    {
        try {
            $item = Item::findOrFail($id);

            $validated = $request->validate([
                'sku'           => ['sometimes', 'required', 'string', 'max:50', "unique:items,sku,{$item->id}"],
                'name'          => ['sometimes', 'required', 'string', 'max:150'],
                'unit'          => ['sometimes', 'required', 'string', 'max:30'],
                'category_id'   => ['sometimes', 'required', 'integer', 'exists:categories,id'],
                'location_id'   => ['sometimes', 'required', 'integer', 'exists:locations,id'],
                'stock'         => ['sometimes', 'integer', 'min:0'],
                'minimum_stock' => ['sometimes', 'integer', 'min:0'],
                'condition'     => ['sometimes', 'required', 'string', 'max:50'],
            ]);

            foreach (['sku', 'name', 'unit', 'condition'] as $field) {
                if (isset($validated[$field])) {
                    $validated[$field] = trim($validated[$field]);
                }
            }

            $item->update($validated);
            $item->load(['category', 'location']);

            return response()->json([
                'status'  => 'success',
                'message' => 'Data barang berhasil diperbarui',
                'data'    => $item,
            ], 200);
        } catch (ModelNotFoundException) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barang tidak ditemukan',
            ], 404);
        } catch (QueryException) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Gagal memperbarui data barang',
            ], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $item = Item::findOrFail($id);
            $item->delete();

            return response()->json([
                'status'  => 'success',
                'message' => 'Barang berhasil dihapus',
            ], 200);
        } catch (ModelNotFoundException) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barang tidak ditemukan',
            ], 404);
        } catch (QueryException) {
            return response()->json([
                'status'  => 'error',
                'message' => 'Barang tidak dapat dihapus karena masih digunakan pada data lain',
            ], 409);
        }
    }
}