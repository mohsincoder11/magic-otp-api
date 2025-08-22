<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\WellnessInterest;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WellnessTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        WellnessInterest::factory()->count(5)->create();
    }

    public function test_get_wellness_interests()
    {
        $response = $this->getJson('/api/wellness-interests');

        $response->assertStatus(200)
                 ->assertJsonStructure(['status', 'msg', 'data']);
    }

    public function test_save_wellness_interests()
    {
        $ids = WellnessInterest::pluck('id')->take(3)->toArray();

        $response = $this->postJson('/api/wellness-interests', [
            'interest_ids' => $ids
        ]);

        $response->assertStatus(200)
                 ->assertJson(['status' => true]);
    }

    public function test_validation_fails_if_no_interests_selected()
    {
        $response = $this->postJson('/api/wellness-interests', []);

        $response->assertStatus(422)
                 ->assertJson(['status' => false]);
    }
}
