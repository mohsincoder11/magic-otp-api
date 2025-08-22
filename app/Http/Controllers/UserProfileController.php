<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class UserProfileController extends Controller
{
    public function saveProfile(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'password'         => 'required|string|min:8',
            'dob'              => 'required|date',
            'contact_number'   => 'required|string',
            'confirmation_flag' => 'required|boolean',
        ]);
         // Return standard API response if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'msg' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        $user = $request->user();
        $user->update([
            'password'        => Hash::make($request->password),
            'dob'             => $request->dob,
            'contact_number'  => $request->contact_number,
            'is_confirmed'    => $request->confirmation_flag,
        ]);

        return response()->json([
                'status'  => true,
                'msg' => 'Profile updated successfully']);
    }
}
