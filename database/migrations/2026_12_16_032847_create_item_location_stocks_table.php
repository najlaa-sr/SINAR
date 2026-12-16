<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('item_location_stocks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->foreignId('location_id')->constrained('locations')->restrictOnDelete();
            $table->unsignedInteger('quantity')->default(0);
            $table->timestamps();

            $table->unique(['item_id', 'location_id']);
        });

        $items = DB::table('items')->select('id', 'location_id', 'stock')->get();

        foreach ($items as $item) {
            DB::table('item_location_stocks')->insert([
                'item_id' => $item->id,
                'location_id' => $item->location_id,
                'quantity' => $item->stock,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('item_location_stocks');
    }
};
