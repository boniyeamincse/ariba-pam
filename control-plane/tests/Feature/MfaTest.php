<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA;
use Tests\TestCase;

class MfaTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_initiate_mfa_setup()
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/mfa/setup');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'secret',
                'qr_code_url'
            ]);
    }

    public function test_user_can_verify_and_enable_mfa()
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        // Mock 2FA generation to match a secret
        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();
        $validOtp = $google2fa->getCurrentOtp($secret);

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/mfa/verify', [
                    'secret' => $secret,
                    'otp' => $validOtp,
                ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'MFA enabled successfully.']);

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'google2fa_secret' => $secret,
        ]);
    }

    public function test_invalid_otp_fails_verification()
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $google2fa = new Google2FA();
        $secret = $google2fa->generateSecretKey();

        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
        ])->postJson('/api/mfa/verify', [
                    'secret' => $secret,
                    'otp' => '123456', // Invalid OTP
                ]);

        $response->assertStatus(400);
    }
}
