<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class MagicLinkController extends Controller
{
    public function getUserByToken(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'token' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'data'   => [],
                'msg'    => implode("\n", $validator->errors()->all()),
            ], 422);
        }

        $invite = UserInvitation::where('token', $request->token)->first();

        if (!$invite) {
            return response()->json([
                'status' => false,
                'data'   => [],
                'msg'    => 'Invalid or expired token',
            ], 422);
        }

        return response()->json([
            'status' => true,
            'data'   => [
                'first_name' => $invite->first_name,
                'last_name'  => $invite->last_name,
                'email'      => $invite->email,
            ],
            'msg'    => 'User details fetched successfully',
        ], 200);
    }
}
