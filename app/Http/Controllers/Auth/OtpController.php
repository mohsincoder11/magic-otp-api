<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\OtpMail;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;

class OtpController extends Controller
{
    public function verifyEmail(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'msg' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $invite = UserInvitation::where('email', $request->email)->first();

        if (!$invite) {
            return response()->json([
                'status'  => false,
                'msg' => 'User not found',
            ], 404);
        }

        return response()->json([
            'status'     => true,
            'message'    => 'User invitation found',
            'data'       => [
                'first_name' => $invite->first_name,
                'last_name'  => $invite->last_name,
                'email'      => $invite->email,
            ]
        ], 200);
    }

    public function sendOtp(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'msg' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $otp = rand(100000, 999999);
        Cache::put('otp_' . $request->email, $otp, now()->addMinutes(5));

        Mail::to($request->email)->send(new OtpMail($otp));

        return response()->json([
            'status'  => true,
            'msg' => 'OTP sent successfully',
        ], 200);
    }

    public function verifyOtp(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'otp'   => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'msg' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $cached = Cache::get('otp_' . $request->email);

        if ($cached && $cached == $request->otp) {
            Cache::forget('otp_' . $request->email);
            return response()->json([
                'status'  => true,
                'msg' => 'OTP verified successfully',
            ], 200);
        }

        return response()->json([
            'status'  => false,
            'msg' => 'Invalid OTP',
        ], 422);
    }
}
