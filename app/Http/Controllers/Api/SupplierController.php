<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = Supplier::query();

        if ($request->filled('search')) {
            $search = trim((string) $request->string('search'));

            if ($search !== '') {
                $escapedSearch = addcslashes($search, '%_\\');

                $query->where(function ($q) use ($escapedSearch) {
                    $q->where('name', 'like', "%{$escapedSearch}%")
                        ->orWhere('code', 'like', "%{$escapedSearch}%");
                });
            }
        }

        $suppliers = $query->latest()->paginate($request->integer('per_page', 15));

        return response()->json([
            'message' => 'Data pemasok berhasil diambil.',
            'data' => $suppliers,
        ]);
    }

    public function store(StoreSupplierRequest $request): JsonResponse
    {
        $supplier = Supplier::create($request->validated());

        return response()->json([
            'message' => 'Pemasok berhasil ditambahkan.',
            'data' => $supplier,
        ], 201);
    }

    public function show(int $id): JsonResponse
    {
        $supplier = Supplier::find($id);

        if (! $supplier) {
            return response()->json([
                'message' => 'Data pemasok tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail pemasok berhasil diambil.',
            'data' => $supplier,
        ]);
    }

    public function update(UpdateSupplierRequest $request, int $id): JsonResponse
    {
        $supplier = Supplier::find($id);

        if (! $supplier) {
            return response()->json([
                'message' => 'Data pemasok tidak ditemukan.',
            ], 404);
        }

        $supplier->update($request->validated());

        return response()->json([
            'message' => 'Data pemasok berhasil diperbarui.',
            'data' => $supplier->fresh(),
        ]);
    }

    public function destroy(int $id): JsonResponse
    {
        $supplier = Supplier::find($id);

        if (! $supplier) {
            return response()->json([
                'message' => 'Data pemasok tidak ditemukan.',
            ], 404);
        }

        try {
            $supplier->delete();

            return response()->json([
                'message' => 'Data pemasok berhasil dihapus.',
            ]);
        } catch (QueryException $e) {
            return response()->json([
                'message' => 'Pemasok tidak dapat dihapus karena masih terkait riwayat mutasi stok.',
            ], 409);
        }
    }
}