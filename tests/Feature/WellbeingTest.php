<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\WellbeingPillar;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class WellbeingTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);

        WellbeingPillar::factory()->count(5)->create();
    }

    public function test_get_wellbeing_pillars()
    {
        $response = $this->getJson('/api/wellbeing-pillars');

        $response->assertStatus(200)
                 ->assertJsonStructure(['status', 'msg', 'data']);
    }

    public function test_save_exactly_3_pillars()
    {
        $ids = WellbeingPillar::pluck('id')->take(3)->toArray();

        $response = $this->postJson('/api/wellbeing-pillars', [
            'pillar_ids' => $ids
        ]);

        $response->assertStatus(200)
                 ->assertJson(['status' => true]);
    }

    public function test_validation_fails_if_not_3_pillars()
    {
        $ids = WellbeingPillar::pluck('id')->take(2)->toArray();

        $response = $this->postJson('/api/wellbeing-pillars', [
            'pillar_ids' => $ids
        ]);

        $response->assertStatus(422)
                 ->assertJson(['status' => false]);
    }
}
