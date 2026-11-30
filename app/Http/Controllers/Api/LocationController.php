<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLocationRequest;
use App\Http\Requests\UpdateLocationRequest;
use App\Models\Location;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class LocationController extends Controller
{
    public function index(): JsonResponse
    {
        $locations = Location::orderBy('id')->get();

        return response()->json([
            'message' => 'Daftar lokasi berhasil diambil.',
            'data' => $locations,
        ], 200);
    }

    public function store(StoreLocationRequest $request): JsonResponse
    {
        $location = Location::create($request->validated());

        return response()->json([
            'message' => 'Lokasi berhasil ditambahkan.',
            'data' => $location,
        ], 201);
    }

    public function show(string $id): JsonResponse
    {
        $location = Location::find($id);

        if (! $location) {
            return response()->json([
                'message' => 'Lokasi tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'message' => 'Detail lokasi berhasil diambil.',
            'data' => $location,
        ], 200);
    }

    public function update(UpdateLocationRequest $request, string $id): JsonResponse
    {
        $location = Location::find($id);

        if (! $location) {
            return response()->json([
                'message' => 'Lokasi tidak ditemukan.',
            ], 404);
        }

        $location->update($request->validated());

        return response()->json([
            'message' => 'Lokasi berhasil diperbarui.',
            'data' => $location->fresh(),
        ], 200);
    }

    public function destroy(string $id): JsonResponse
    {
        $location = Location::find($id);

        if (! $location) {
            return response()->json([
                'message' => 'Lokasi tidak ditemukan.',
            ], 404);
        }

        $isUsedInItems = Schema::hasTable('items')
            && Schema::hasColumn('items', 'location_id')
            && DB::table('items')->where('location_id', $location->id)->exists();

        $isUsedInMutations = Schema::hasTable('stock_mutations')
            && DB::table('stock_mutations')
                ->where(function ($query) use ($location) {
                    if (Schema::hasColumn('stock_mutations', 'from_location_id')) {
                        $query->orWhere('from_location_id', $location->id);
                    }
                    if (Schema::hasColumn('stock_mutations', 'to_location_id')) {
                        $query->orWhere('to_location_id', $location->id);
                    }
                    if (Schema::hasColumn('stock_mutations', 'location_id')) {
                        $query->orWhere('location_id', $location->id);
                    }
                })
                ->exists();

        if ($isUsedInItems || $isUsedInMutations) {
            return response()->json([
                'message' => 'Lokasi tidak dapat dihapus karena masih digunakan oleh data barang atau mutasi stok.',
            ], 422);
        }

        $location->delete();

        return response()->json([
            'message' => 'Lokasi berhasil dihapus.',
        ], 200);
    }
}