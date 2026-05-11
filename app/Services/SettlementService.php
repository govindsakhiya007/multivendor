<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\User;
use App\Models\Settlement;

use Throwable;

class SettlementService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function processSettlement(User $agent): Settlement
    {
        return DB::transaction(function () use ($agent) {
            
            // Lock Wallet
            $wallet = $agent->wallet()
                ->lockForUpdate()
                ->first();

            if (!$wallet) {
                throw new \Exception(
                    'Wallet not found'
                );
            }

            // Check Empty Balance
            if ($wallet->pending_balance <= 0) {
                throw new \Exception(
                    'No pending balance'
                );
            }

            $amount = $wallet->pending_balance;

            // Pending -> Available
            $wallet->pending_balance -= $amount;
            $wallet->available_balance += $amount;
            $wallet->save();

            // Create Settlement
            $settlement = Settlement::create([
                'agent_id' => $agent->id,
                'amount' => $amount,
                'status' => 'completed',
                'processed_date' => now()
            ]);

            // Create transaction
            app(TransactionService::class)->create([
                'wallet_id' => $wallet->id,
                'amount' => $amount,
                'type' => 'settlement',
                'status' => 'completed',
                'reference_id' => $settlement->id,
                'reference_type' => 'settlement',
            ]);

            return $settlement;
        });
    }
}
