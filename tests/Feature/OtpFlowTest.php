<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\UserInvitation;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use App\Mail\OtpMail;
use Illuminate\Foundation\Testing\RefreshDatabase;

class OtpFlowTest extends TestCase
{
    use RefreshDatabase;

    protected $invite;

    protected function setUp(): void
    {
        parent::setUp();
        $this->invite = UserInvitation::factory()->create([
            'email' => 'otp' . rand(1000, 9999) . '@example.com',
            'first_name' => 'Bob',
            'last_name' => 'Johnson',
        ]);
    }

    public function test_send_otp_email()
    {
        Mail::fake();

        $response = $this->getJson('/api/send-otp?email=' . $this->invite->email);

        $response->assertStatus(200)
                 ->assertJson(['status' => true]);

        Mail::assertSent(OtpMail::class);
    }

    public function test_verify_correct_otp()
    {
        $otp = 123456;
        Cache::put('otp_'.$this->invite->email, $otp, now()->addMinutes(5));

        $response = $this->getJson('/api/verify-otp?email='.$this->invite->email.'&otp='.$otp);

        $response->assertStatus(200)
                 ->assertJson(['status' => true]);
    }

    public function test_verify_incorrect_otp_returns_error()
    {
        Cache::put('otp_'.$this->invite->email, 123456, now()->addMinutes(5));

        $response = $this->getJson('/api/verify-otp?email='.$this->invite->email.'&otp=999999');

        $response->assertStatus(422)
                 ->assertJson(['status' => false]);
    }
}
