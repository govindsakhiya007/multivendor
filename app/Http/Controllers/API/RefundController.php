<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Refund;
use App\Jobs\ProcessRefundJob;
use App\Http\Requests\Refunds\CreateRefundRequest;

class RefundController extends Controller
{
    // Admin can view all refunds, while agents can only view their own refunds
    public function index(Request $request)
    {
        try {
            $refunds = Refund::query()
                ->latest()
                ->paginate(20);

            return response()->json([
                'success' => true,
                'data' => $refunds
            ]);
        } catch(\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ]);
        }
    }

    // Agents can view their own refunds
    public function show(Refund $refund)
    {
        $refund->load('order');

        return response()->json([
            'success' => true,
            'data' => $refund
        ]);
    }

    // Agents can request refunds for their orders
    public function store(CreateRefundRequest $request)
    {
        try {
            $data = $request->Validated();

            ProcessRefundJob::dispatch(
                orderId: $data['order_id'],
                refundAmount: $data['refund_amount']
            )->onQueue('refund');

            return response()->json([
                'success' => true,
                'message' => 'Refund queued successfully.'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
