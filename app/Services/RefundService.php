<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\Order;
use App\Models\Refund;

class RefundService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function refund(
        int $orderId,
        float $refundAmount
    ): Refund {

        return DB::transaction(function () use (
            $orderId,
            $refundAmount
        ) {

            // Lock the records
            $order = Order::lockForUpdate()
                ->findOrFail($orderId);

            // Validate Refund Amount
            if ($refundAmount <= 0) {
                throw new \Exception(
                    'Invalid refund amount'
                );
            }

            if ($refundAmount > $order->total_amount) {
                throw new \Exception(
                    'Refund exceeds order amount'
                );
            }

            // Create refund amount
            $refund = Refund::create([
                'order_id' => $order->id,
                'refund_amount' => $refundAmount,
                'status' => 'completed'
            ]);

            // Calculate commission and save refund
            if ($order->agent_id) {
                $commission = (
                    $refundAmount
                    * $order->agent->commission_rate
                ) / 100;

                $wallet = $order->agent->wallet;

                $wallet->decrement(
                    'available_balance',
                    $commission
                );
            }

            $order->status = 'refunded';
            $order->save();

            // Create transaction
            app(TransactionService::class)
                ->create([
                'wallet_id' => $wallet->id,
                'amount' => $refundAmount,
                'type' => 'refund',
                'status' => 'completed',
                'reference_id' => $refund->id,
                'reference_type' => 'refund',
            ]);

            return $refund;
        });
    }
}
