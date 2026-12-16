<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StockMutationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private int $itemId;

    private int $sourceLocationId;

    private int $destinationLocationId;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
        $this->admin->forceFill(['role' => 'admin'])->save();

        Sanctum::actingAs($this->admin);

        $categoryId = DB::table('categories')->insertGetId([
            'code' => 'CAT-TEST',
            'name' => 'Kategori Test',
            'description' => 'Data untuk pengujian',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->sourceLocationId = DB::table('locations')->insertGetId([
            'code' => 'LOC-A',
            'name' => 'Gudang A',
            'floor_or_building' => 'Lantai 1',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->destinationLocationId = DB::table('locations')->insertGetId([
            'code' => 'LOC-B',
            'name' => 'Gudang B',
            'floor_or_building' => 'Lantai 2',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->itemId = DB::table('items')->insertGetId([
            'category_id' => $categoryId,
            'location_id' => $this->sourceLocationId,
            'sku' => 'ITEM-TEST-001',
            'name' => 'Laptop Test',
            'unit' => 'unit',
            'stock' => 10,
            'minimum_stock' => 1,
            'condition' => 'baik',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('item_location_stocks')->insert([
            [
                'item_id' => $this->itemId,
                'location_id' => $this->sourceLocationId,
                'quantity' => 10,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'item_id' => $this->itemId,
                'location_id' => $this->destinationLocationId,
                'quantity' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function test_admin_can_transfer_part_of_item_stock_between_locations(): void
    {
        $response = $this->postJson('/api/stock-mutations', [
            'reference_no' => 'MUT-TRANSFER-001',
            'item_id' => $this->itemId,
            'type' => 'pindah',
            'from_location_id' => $this->sourceLocationId,
            'to_location_id' => $this->destinationLocationId,
            'quantity' => 4,
            'mutation_date' => '2026-12-16 09:00:00',
            'notes' => 'Pemindahan sebagian stok untuk pengujian',
        ]);

        $response->assertCreated();

        $this->assertDatabaseHas('item_location_stocks', [
            'item_id' => $this->itemId,
            'location_id' => $this->sourceLocationId,
            'quantity' => 6,
        ]);

        $this->assertDatabaseHas('item_location_stocks', [
            'item_id' => $this->itemId,
            'location_id' => $this->destinationLocationId,
            'quantity' => 6,
        ]);

        // Total stok barang tetap sama karena hanya dipindahkan lokasi.
        $this->assertDatabaseHas('items', [
            'id' => $this->itemId,
            'stock' => 10,
        ]);

        $this->assertDatabaseHas('stock_mutations', [
            'reference_no' => 'MUT-TRANSFER-001',
            'item_id' => $this->itemId,
            'type' => 'pindah',
            'quantity' => 4,
            'from_location_id' => $this->sourceLocationId,
            'to_location_id' => $this->destinationLocationId,
            'user_id' => $this->admin->id,
        ]);
    }

    public function test_transfer_is_rejected_with_http_422_when_source_stock_is_insufficient(): void
    {
        $response = $this->postJson('/api/stock-mutations', [
            'reference_no' => 'MUT-TRANSFER-002',
            'item_id' => $this->itemId,
            'type' => 'pindah',
            'from_location_id' => $this->sourceLocationId,
            'to_location_id' => $this->destinationLocationId,
            'quantity' => 11,
            'mutation_date' => '2026-12-16 09:00:00',
            'notes' => 'Pengujian stok tidak mencukupi',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['quantity']);

        // Kegagalan validasi tidak boleh mengubah stok atau membuat mutasi.
        $this->assertDatabaseHas('item_location_stocks', [
            'item_id' => $this->itemId,
            'location_id' => $this->sourceLocationId,
            'quantity' => 10,
        ]);

        $this->assertDatabaseHas('item_location_stocks', [
            'item_id' => $this->itemId,
            'location_id' => $this->destinationLocationId,
            'quantity' => 2,
        ]);

        $this->assertDatabaseHas('items', [
            'id' => $this->itemId,
            'stock' => 10,
        ]);

        $this->assertDatabaseMissing('stock_mutations', [
            'reference_no' => 'MUT-TRANSFER-002',
        ]);
    }
}
