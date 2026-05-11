<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\Order;
use App\Models\Commission;

use Throwable;

class CommissionService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function processCommission(Order $order): void
    {
        // Check if agent exit
        if (!$order->agent_id) {
            return;
        }
        \Log::info("Agent ID: {$order->agent_id} found for Order ID: {$order->id}");

        // Prevent Duplicate Commission
        $exists = Commission::where(
            'order_id',
            $order->id
        )->exists();

        \Log::info("Commission already exists for Order ID: {$order->id}: " . ($exists ? 'Yes' : 'No'));

        if ($exists) {
            return;
        }

        \Log::info("Calculating commission for Order ID: {$order->id}");

        DB::transaction(function () use ($order) {
            $agent = $order->agent;

            // Commission Calculation
            $commissionAmount = (
                $order->total_amount
                * $agent->commission_rate
            ) / 100;

            // Create Commission
            $commission = Commission::create([
                'order_id' => $order->id,
                'agent_id' => $agent->id,
                'commission_rate' => $agent->commission_rate,
                'commission_amount' => $commissionAmount,
                'status' => 'pending'
            ]);

            // Credit Agent Wallet
            app(WalletService::class)->credit(
                userId: $agent->id,
                amount: $commission->commission_amount,
                referenceType: 'commission',
                referenceId: $commission->id
            );

            \Log::info("Commission created for Order ID: {$order->id}");
        });
    }
}
