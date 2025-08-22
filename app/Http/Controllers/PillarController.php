<?php

namespace App\Http\Controllers;

use App\Models\WellbeingPillar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;


class PillarController extends Controller
{
    public function index()
    {
        $pillars = WellbeingPillar::all();

        return response()->json([
            'status'  => true,
            'msg' => 'Wellbeing pillars retrieved successfully',
            'data'    => $pillars
        ], 200);
    }

    // POST /api/wellbeing-pillars
    public function store(Request $request)
    {
        // Validate input
        $validator = Validator::make($request->all(), [
            'pillar_ids' => 'required|array|size:3',
        ]);
          if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'msg' => 'Validation failed',
                'errors'  => $validator->errors()
            ], 422);
        }


        // Sync pillars with user
        $request->user()->wellbeingPillars()->sync($request->pillar_ids);

        // Mark registration complete
        $request->user()->update(['registration_complete' => true]);

        return response()->json([
            'status'  => true,
            'msg' => 'Wellbeing pillars saved and registration complete',
        ], 200);
    }
}
