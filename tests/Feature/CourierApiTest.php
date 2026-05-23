<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_paginates_and_sorts_couriers_by_name_by_default(): void
    {
        Courier::factory()->create(['name' => 'Charlie Express']);
        Courier::factory()->create(['name' => 'Alice Runner']);
        Courier::factory()->create(['name' => 'Bob Courier']);

        $response = $this->getJson('/api/couriers?per_page=2');

        $response
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('per_page', 2)
            ->assertJsonPath('total', 3)
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Alice Runner')
            ->assertJsonPath('data.1.name', 'Bob Courier');
    }

    public function test_index_can_sort_couriers_by_registration_date(): void
    {
        Courier::factory()->create([
            'name' => 'Old Courier',
            'created_at' => now()->subDays(2),
        ]);
        Courier::factory()->create([
            'name' => 'Newest Courier',
            'created_at' => now(),
        ]);
        Courier::factory()->create([
            'name' => 'Middle Courier',
            'created_at' => now()->subDay(),
        ]);

        $response = $this->getJson('/api/couriers?sort=registered_at');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.name', 'Newest Courier')
            ->assertJsonPath('data.1.name', 'Middle Courier')
            ->assertJsonPath('data.2.name', 'Old Courier');
    }

    public function test_index_search_matches_all_name_terms_partially(): void
    {
        Courier::factory()->create(['name' => 'Budiono Hadi Agung']);
        Courier::factory()->create(['name' => 'Budi Santoso']);
        Courier::factory()->create(['name' => 'Agung Prasetyo']);

        $response = $this->getJson('/api/couriers?search=budi+agung');

        $response
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Budiono Hadi Agung');
    }

    public function test_index_can_filter_couriers_by_multiple_levels(): void
    {
        Courier::factory()->create(['name' => 'Level One', 'level' => 1]);
        Courier::factory()->create(['name' => 'Level Two', 'level' => 2]);
        Courier::factory()->create(['name' => 'Level Three', 'level' => 3]);
        Courier::factory()->create(['name' => 'Level Four', 'level' => 4]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.name', 'Level Three')
            ->assertJsonPath('data.1.name', 'Level Two');
    }

    public function test_store_validates_input_and_persists_courier(): void
    {
        $payload = $this->validPayload();

        $response = $this->postJson('/api/couriers', $payload);

        $response
            ->assertCreated()
            ->assertJsonPath('name', 'Budi Agung')
            ->assertJsonPath('level', 3)
            ->assertJsonPath('is_active', true);

        $this->assertDatabaseHas('couriers', [
            'name' => 'Budi Agung',
            'email' => 'budi.agung@example.test',
            'level' => 3,
        ]);
    }

    public function test_store_rejects_invalid_payload(): void
    {
        $response = $this->postJson('/api/couriers', [
            'name' => '',
            'email' => 'not-an-email',
            'phone_number' => 'abc',
            'vehicle_type' => 'spaceship',
            'vehicle_plate_number' => '',
            'level' => 6,
            'service_area' => '',
            'joined_at' => 'tomorrow',
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'email',
                'phone_number',
                'vehicle_type',
                'vehicle_plate_number',
                'level',
                'service_area',
                'joined_at',
            ]);
    }

    public function test_show_returns_courier_data(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Sinta Courier',
            'level' => 4,
        ]);

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response
            ->assertOk()
            ->assertJsonPath('id', $courier->id)
            ->assertJsonPath('name', 'Sinta Courier')
            ->assertJsonPath('level', 4);
    }

    public function test_update_validates_input_and_persists_changes(): void
    {
        $courier = Courier::factory()->create([
            'name' => 'Original Name',
            'level' => 1,
        ]);

        $response = $this->patchJson("/api/couriers/{$courier->id}", [
            'name' => 'Updated Courier',
            'level' => 5,
            'is_active' => false,
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('name', 'Updated Courier')
            ->assertJsonPath('level', 5)
            ->assertJsonPath('is_active', false);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Updated Courier',
            'level' => 5,
            'is_active' => false,
        ]);
    }

    public function test_update_rejects_invalid_or_duplicate_values(): void
    {
        $existing = Courier::factory()->create(['email' => 'used@example.test']);
        $courier = Courier::factory()->create();

        $response = $this->patchJson("/api/couriers/{$courier->id}", [
            'email' => $existing->email,
            'level' => 0,
        ]);

        $response->assertUnprocessable()
            ->assertJsonValidationErrors(['email', 'level']);
    }

    public function test_destroy_deletes_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertNoContent();

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Budi Agung',
            'email' => 'budi.agung@example.test',
            'phone_number' => '+6281234567890',
            'vehicle_type' => 'motorcycle',
            'vehicle_plate_number' => 'B 1234 AG',
            'level' => 3,
            'service_area' => 'Jakarta Selatan',
            'joined_at' => now()->toDateString(),
            'is_active' => true,
        ];
    }
}
