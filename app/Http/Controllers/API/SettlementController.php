<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Settlement;
use App\Jobs\ProcessSettlementJob;

class SettlementController extends Controller
{
    // Admin can view all settlements, while agents can only view their own settlements
    public function index(Request $request)
    {
        try {
            $settlements = Settlement::query()
                ->latest()
                ->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $settlements
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // Agents can view their own settlements
    public function getUserSettlements(Request $request)
    {
        try {
            $settlements = Settlement::query()
                ->where('agent_id', $request->user()->id)
                ->latest()
                ->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $settlements
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // Admin can trigger settlement processing
    public function processSettlement(Request $request)
    {
        try {
            ProcessSettlementJob::dispatch()->onQueue('settlement');

            return response()->json([
                'success' => true,
                'message' => 'Settlement processing has been triggered. It may take a few minutes to complete.'
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
}
