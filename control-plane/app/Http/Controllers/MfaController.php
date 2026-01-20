<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use PragmaRX\Google2FA\Google2FA;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class MfaController extends Controller
{
    /**
     * Generate a secret key and QR code for the user.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function setup()
    {
        $user = auth('api')->user();
        $google2fa = new Google2FA();

        // Generate secret key
        $secret = $google2fa->generateSecretKey();

        // Save temporary secret (in real app, use cache/session for intermediate step)
        // For simplicity in this phase, we update user immediately but mark as unverified logic in client
        // Or better: Just return secret and let client confirm with an OTP.

        // Here we just return the secret and QR code URL for the frontend to display
        $qrCodeUrl = $google2fa->getQRCodeUrl(
            config('app.name'),
            $user->email,
            $secret
        );

        return response()->json([
            'secret' => $secret,
            'qr_code_url' => $qrCodeUrl
        ]);
    }

    /**
     * Verify the OTP and enable MFA for the user.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verify(Request $request)
    {
        $request->validate([
            'secret' => 'required|string',
            'otp' => 'required|digits:6',
        ]);

        $google2fa = new Google2FA();
        $valid = $google2fa->verifyKey($request->secret, $request->otp);

        if ($valid) {
            $user = auth('api')->user();
            $user->google2fa_secret = $request->secret;
            $user->save();

            return response()->json(['message' => 'MFA enabled successfully.']);
        }

        return response()->json(['error' => 'Invalid OTP'], 400);
    }
}
