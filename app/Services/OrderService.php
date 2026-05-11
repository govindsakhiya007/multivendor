<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

use App\Models\Order;
use App\Events\OrderCreated;

class OrderService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        
    }

    public function create(array $data): Order {
        return DB::transaction(function () use ($data) {
            // Create the Order
            $order = Order::create([
                'customer_id'       => Auth::id(),
                'vendor_id'         => $data['vendor_id'],
                'agent_id'          => $data['agent_id'] ?? null,
                'total_amount'      => $data['amount'],
                'status'            => 'paid',
                'paid_at'           => now(),
            ]);

           // Dispatch Commission Processing
            OrderCreated::dispatch($order);

            return $order;
        });
    }
}
