<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\UserInvitation;
use Illuminate\Support\Facades\Mail;
use App\Mail\MagicLinkMail;
use Illuminate\Support\Str;
use Illuminate\Foundation\Testing\RefreshDatabase;

class MagicLinkTest extends TestCase
{
    use RefreshDatabase;

    protected $invite;

    protected function setUp(): void
    {
        parent::setUp();
        $this->invite = UserInvitation::factory()->create([
            'email' => rand(0000,9999).'magic@example.com',
            'first_name' => 'Alice',
            'last_name' => 'Smith',
        ]);
    }

    public function test_invite_sends_magic_link_email()
    {
        Mail::fake();

        $response = $this->postJson('/api/invite', [
            'email' => $this->invite->email,
            'first_name' => $this->invite->first_name,
            'last_name' => $this->invite->last_name,
        ]);

        $response->assertStatus(200)
                 ->assertJson(['status' => true]);

        Mail::assertSent(MagicLinkMail::class);
    }

    public function test_retrieve_user_details_with_valid_magic_token()
    {
        $token = Str::random(32);
        $this->invite->update([
            'token' => $token,
            'token_expires_at' => now()->addMinutes(15)
        ]);

        $response = $this->getJson("/api/magic-link/user?token={$token}");

        $response->assertStatus(200)
                 ->assertJsonPath('data.email', $this->invite->email);
    }

    public function test_invalid_magic_token_returns_error()
    {
        $response = $this->getJson("/api/magic-link/user?token=invalid");

        $response->assertStatus(422)
                 ->assertJson(['status' => false]);
    }
}
