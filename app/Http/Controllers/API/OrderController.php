<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

use App\Http\Requests\Orders\CreateOrderRequest;
use App\Services\OrderService;

use App\Models\Order;

class OrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $orders = Order::query()
            ->with([
                'customer:id,name',
                'vendor:id,name,commission_rate',
                'agent:id,name,commission_rate',
                'commission',
                'commission.order:id,agent_id,total_amount,status,paid_at,is_settled',
                'commission.agent:id,name'
            ])
            ->latest()
            ->paginate(20);

        return response()->json([
            'success' => true,
            'data' => $orders
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(
        CreateOrderRequest $request,
        OrderService $service
    ) {
        try {
            // Create order
            $order = $service->create($request->validated());

            return response()->json([
                'status' => true,
                'message' => 'Order created successfully',
                'data'   => $order->load(['vendor:id,name,commission_rate', 'agent:id,name,commission_rate',])
            ], 200);

        } catch (\Exception $e) {
            \Log::error("Order Creation Failed: " . $e->getMessage());

            return response()->json([
                'status'  => false,
                'message' => 'Could not process order. Please try again. '. $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Order $order)
    {
        $order->load([
            'customer:id,name',
            'vendor:id,name,commission_rate',
            'agent:id,name,commission_rate',
            'commission',
            'commission.order:id,agent_id,total_amount,status,paid_at,is_settled',
            'commission.agent:id,name'
        ]);

        return response()->json([
            'success' => true,
            'data' => $order
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function updateStatus(
        Request $request,
        Order $order
    ) {
        // Validation
        $validated = $request->validate([
            'status' => [
                'required',
                'in:pending,paid,completed,refunded'
            ],
        ]);

        // Update status
        $order->update([
            'status' => $validated['status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Order status updated successfully.',
            'data' => $order
        ]);
    }
}
