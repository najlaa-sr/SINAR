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
            $query->search($validated['search']);
        }

        // Prioritaskan stok terkecil jika memfilter stok menipis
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
}