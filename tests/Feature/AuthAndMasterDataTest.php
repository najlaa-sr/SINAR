<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndMasterDataTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $role): User
    {
        return User::factory()->create([
            'email' => $role . '@sinar.test',
            'password' => Hash::make('password123'),
            'role' => $role,
        ]);
    }

    public function test_unauthenticated_user_gets_401_on_master_endpoints(): void
    {
        $this->getJson('/api/categories')->assertStatus(401);
        $this->getJson('/api/locations')->assertStatus(401);
    }

    public function test_petugas_cannot_create_category_or_location_and_gets_403(): void
    {
        $petugas = $this->createUserWithRole('petugas');
        Sanctum::actingAs($petugas);

        $this->getJson('/api/categories')->assertOk();
        $this->getJson('/api/locations')->assertOk();

        $this->postJson('/api/categories', [
            'code' => 'TST',
            'name' => 'Kategori Uji',
        ])->assertStatus(403);

        $this->postJson('/api/locations', [
            'code' => 'LOC-T',
            'name' => 'Lokasi Uji',
            'floor_or_building' => 'Lantai 1',
        ])->assertStatus(403);
    }

    public function test_admin_gets_422_when_required_fields_are_missing(): void
    {
        $admin = $this->createUserWithRole('admin');
        Sanctum::actingAs($admin);

        $this->postJson('/api/categories', [])->assertStatus(422)
            ->assertJsonValidationErrors(['code', 'name']);

        $this->postJson('/api/locations', [])->assertStatus(422)
            ->assertJsonValidationErrors(['code', 'name', 'floor_or_building']);
    }

    public function test_admin_can_crud_category(): void
    {
        $admin = $this->createUserWithRole('admin');
        Sanctum::actingAs($admin);

        $createRes = $this->postJson('/api/categories', [
            'code' => 'RIG',
            'name' => 'Rig & Stabilizer',
            'description' => 'Gimbal dan tripod',
        ]);
        $createRes->assertStatus(201);

        $categoryId = $createRes->json('data.id') ?? $createRes->json('id');

        $this->putJson("/api/categories/{$categoryId}", [
            'code' => 'RIG',
            'name' => 'Rig & Stabilizer Pro',
            'description' => 'Gimbal, tripod, dan monopod',
        ])->assertOk();

        $this->deleteJson("/api/categories/{$categoryId}")->assertOk();
    }

    public function test_admin_can_crud_location(): void
    {
        $admin = $this->createUserWithRole('admin');
        Sanctum::actingAs($admin);

        $createRes = $this->postJson('/api/locations', [
            'code' => 'STD-A',
            'name' => 'Studio A Utama',
            'floor_or_building' => 'Lantai 1',
            'description' => 'Ruang pemotretan utama',
        ]);
        $createRes->assertStatus(201);

        $locationId = $createRes->json('data.id') ?? $createRes->json('id');

        $this->putJson("/api/locations/{$locationId}", [
            'code' => 'STD-A',
            'name' => 'Studio A Utama Baru',
            'floor_or_building' => 'Lantai 2',
            'description' => 'Ruang pemotretan dan video',
        ])->assertOk();

        $this->deleteJson("/api/locations/{$locationId}")->assertOk();
    }
}
