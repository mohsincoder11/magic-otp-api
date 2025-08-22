<?php

namespace App\Http\Controllers;

use App\Models\WellnessInterest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WellnessController extends Controller
{
    public function index()
    {
        $interests = WellnessInterest::all();

        return response()->json([
            'status'  => true,
            'msg' => 'Wellness interests retrieved successfully',
            'data'    => $interests
        ], 200);
    }

    // POST /api/wellness-interests
    public function store(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'interest_ids'   => 'required|array',
            'interest_ids.*' => 'exists:wellness_interests,id', // ensure valid IDs
        ]);

        // Return standard API response if validation fails
        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'msg' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }

        // Sync wellness interests with user
        $request->user()->wellnessInterests()->sync($request->interest_ids);

        return response()->json([
            'status'  => true,
            'msg' => 'Wellness interests saved successfully',
            'data'    => $request->interest_ids
        ], 200);
    }
}
