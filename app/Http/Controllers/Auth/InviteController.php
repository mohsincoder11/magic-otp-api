<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\UserInvitation;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Validator;
use App\Mail\MagicLinkMail;


class InviteController extends Controller
{
    public function invite(Request $request)
    {

        $validator = Validator::make($request->all(), [
            'first_name' => 'required|string',
            'last_name'  => 'required|string',
            'email'      => 'required|email',
        ]);
        if ($validator->fails()) {
            // Flatten all errors into one string separated by newlines
            $errors = implode("\n", $validator->errors()->all());

            return response()->json([
                'status'=>false,
                'errors' => $errors
            ], 422);
        }

        $token = Str::random(64);

       $invitation = UserInvitation::updateOrCreate(
        ['email' => $request->email],
        [
            'first_name'       => $request->first_name,
            'last_name'        => $request->last_name,
            'token'            => $token,
            'token_expires_at' => now()->addMinutes(15),
            'status'           => 'pending',
        ]
    );
        $name=$request->first_name.' '.$request->last_name;
        // TODO: send Magic Link email
         Mail::to($invitation->email)->send(new MagicLinkMail($token,$name));

        return response()->json([
            'status' => true,
            'data'   => [], 
            'msg'    => 'Invitation sent successfully'
        ], 200);
    }
}
