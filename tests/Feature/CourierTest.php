<?php

namespace Tests\Feature;

use App\Models\Courier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use Illuminate\Support\Str;

class CourierTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // Create 20 couriers for testing pagination and filters
        Courier::factory()->count(20)->create();
    }

    /** @test */
    public function it_lists_couriers_with_pagination_and_default_sorting(): void
    {
        $response = $this->getJson('/api/couriers');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => [
                        'id', 'name', 'phone', 'email', 'level', 'status', 'created_at', 'updated_at'
                    ]
                ],
                'links',
                'meta'
            ])
            ->assertJsonCount(10, 'data')
            ->assertJsonPath('meta.per_page', 10);

        // Verify default sorting by name ascending
        $couriers = Courier::orderBy('name', 'asc')->limit(10)->get();
        $response->assertJsonFragment(['name' => $couriers->first()->name]);
        $response->assertJsonFragment(['name' => $couriers->last()->name]);
    }

    /** @test */
    public function it_can_sort_couriers_by_latest_created_at(): void
    {
        $response = $this->getJson('/api/couriers?sort=latest');

        $response->assertOk()
            ->assertJsonCount(10, 'data');

        // Verify sorting by created_at descending
        $couriers = Courier::orderBy('created_at', 'desc')->limit(10)->get();
        $response->assertJsonFragment(['id' => $couriers->first()->id]);
        $response->assertJsonFragment(['id' => $couriers->last()->id]);
    }

    /** @test */
    public function it_can_search_couriers_by_name(): void
    {
        // Create a specific courier to search for
        Courier::factory()->create(['name' => 'John Doe']);
        Courier::factory()->create(['name' => 'Jane Smith']);

        $response = $this->getJson('/api/couriers?search=John');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonFragment(['name' => 'John Doe']);
    }

    /** @test */
    public function it_can_filter_couriers_by_level(): void
    {
        Courier::factory()->create(['level' => 1]);
        Courier::factory()->create(['level' => 2]);
        Courier::factory()->create(['level' => 3]);
        Courier::factory()->create(['level' => 4]);

        $response = $this->getJson('/api/couriers?level=2,3');

        $response->assertOk()
            ->assertJsonCount(2, 'data'); // Should contain couriers with level 2 and 3
    }

    /** @test */
    public function it_shows_a_specific_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->getJson("/api/couriers/{$courier->id}");

        $response->assertOk()
            ->assertJson([
                'data' => [
                    'id' => $courier->id,
                    'name' => $courier->name,
                ]
            ]);
    }

    /** @test */
    public function it_returns_404_if_courier_not_found(): void
    {
        $response = $this->getJson('/api/couriers/' . Str::uuid());

        $response->assertNotFound();
    }

    /** @test */
    public function it_stores_a_new_courier(): void
    {
        $data = [
            'name' => 'New Courier',
            'phone' => '1234567890',
            'email' => 'new@example.com',
            'level' => 1,
            'status' => true,
        ];

        $response = $this->postJson('/api/couriers', $data);

        $response->assertCreated()
            ->assertJson([
                'data' => $data
            ]);

        $this->assertDatabaseHas('couriers', [
            'name' => 'New Courier',
            'email' => 'new@example.com',
        ]);
    }

    /** @test */
    public function it_validates_required_fields_on_store(): void
    {
        $response = $this->postJson('/api/couriers', []);

        $response->assertJsonValidationErrors(['name', 'phone', 'email', 'level']);
        $response->assertStatus(422);
    }

    /** @test */
    public function it_validates_unique_email_on_store(): void
    {
        Courier::factory()->create(['email' => 'existing@example.com']);

        $data = [
            'name' => 'Another Courier',
            'phone' => '0987654321',
            'email' => 'existing@example.com', // Duplicate email
            'level' => 1,
        ];

        $response = $this->postJson('/api/couriers', $data);

        $response->assertJsonValidationErrors(['email']);
        $response->assertStatus(422);
    }

    /** @test */
    public function it_validates_level_range_on_store(): void
    {
        $data = [
            'name' => 'Courier Level',
            'phone' => '1111111111',
            'email' => 'level@example.com',
            'level' => 6, // Invalid level
        ];

        $response = $this->postJson('/api/couriers', $data);

        $response->assertJsonValidationErrors(['level']);
        $response->assertStatus(422);
    }

    /** @test */
    public function it_updates_an_existing_courier(): void
    {
        $courier = Courier::factory()->create();

        $updatedData = [
            'name' => 'Updated Name',
            'phone' => '9998887776',
            'email' => 'updated@example.com',
            'level' => 5,
            'status' => false,
        ];

        $response = $this->putJson("/api/couriers/{$courier->id}", $updatedData);

        $response->assertOk()
            ->assertJson([
                'data' => $updatedData
            ]);

        $this->assertDatabaseHas('couriers', [
            'id' => $courier->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    /** @test */
    public function it_validates_unique_email_on_update(): void
    {
        $courier1 = Courier::factory()->create(['email' => 'first@example.com']);
        $courier2 = Courier::factory()->create(['email' => 'second@example.com']);

        $updatedData = [
            'name' => 'Courier 1',
            'phone' => $courier1->phone,
            'email' => 'second@example.com', // Try to use courier2's email
            'level' => 1,
        ];

        $response = $this->putJson("/api/couriers/{$courier1->id}", $updatedData);

        $response->assertJsonValidationErrors(['email']);
        $response->assertStatus(422);
    }

    /** @test */
    public function it_deletes_a_courier(): void
    {
        $courier = Courier::factory()->create();

        $response = $this->deleteJson("/api/couriers/{$courier->id}");

        $response->assertNoContent(); // 204 No Content

        $this->assertDatabaseMissing('couriers', [
            'id' => $courier->id,
        ]);
    }
}
