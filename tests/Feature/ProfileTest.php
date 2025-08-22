<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Illuminate\Foundation\Testing\RefreshDatabase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        Sanctum::actingAs($this->user);
    }

    public function test_update_user_profile_success()
    {
        $response = $this->postJson('/api/user/profile', [
            'password' => 'Password123',
            'dob' => '1990-01-01',
            'contact_number' => '1234567890',
            'confirmation_flag' => true,
        ]);

        $response->assertStatus(200)
                 ->assertJson(['status' => true]);

        $this->assertDatabaseHas('users', [
            'id' => $this->user->id,
            'contact_number' => '1234567890',
        ]);
    }

    public function test_validation_fails_if_required_fields_missing()
    {
        $response = $this->postJson('/api/user/profile', []);

        $response->assertStatus(422)
                 ->assertJson(['status' => false]);
    }
}
