<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

use App\Models\Wallet;
use App\Models\Transaction;

class WalletService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function credit(
        int $userId,
        float $amount,
        string $referenceType,
        int $referenceId
    ): void {
        DB::transaction(function () use (
            $userId,
            $amount,
            $referenceType,
            $referenceId
        ) {
            // Row-Level Lock
            $wallet = Wallet::where('user_id', $userId)
                ->lockForUpdate()
                ->first();

            // Create Wallet if not
            if (!$wallet) {
                $wallet = Wallet::create([
                    'user_id' => $userId,
                    'available_balance' => 0,
                    'pending_balance' => 0,
                    'hold_balance' => 0,
                ]);
            }

            // Update Balance
            $wallet->increment(
                'pending_balance',
                $amount
            );

            // Create transaction
            app(TransactionService::class)
                ->create([
                    'wallet_id' => $wallet->id,
                    'amount' => $amount,
                    'type' => 'credit',
                    'status' => 'completed',
                    'reference_id' => $referenceId,
                    'reference_type' => $referenceType
                ]);

                \Log::info("Credited {$amount} to User ID: {$userId} for Reference Type: {$referenceType}, Reference ID: {$referenceId}");
        });
    }

    public function debit(
        int $userId,
        float $amount,
        string $referenceType,
        int $referenceId
    ): void {

        DB::transaction(function () use (
            $userId,
            $amount,
            $referenceType,
            $referenceId
        ) {

            // Lock Wallet
            $wallet = Wallet::query()
                ->where('user_id', $userId)
                ->lockForUpdate()
                ->firstOrFail();

            // Check for Negative Balance
            if (
                $wallet->available_balance < $amount
            ) {
                throw new \Exception(
                    'Insufficient balance'
                );
            }

            // Debit Wallet
            $wallet->decrement(
                'available_balance',
                $amount
            );

            // Create transaction
            app(TransactionService::class)
                ->create([
                    'wallet_id' => $wallet->id,
                    'amount' => $amount,
                    'type' => 'debit',
                    'status' => 'completed',
                    'reference_id' => $referenceId,
                    'reference_type' => $referenceType,
                ]);

                \log::info("Debited {$amount} from User ID: {$userId} for Reference Type: {$referenceType}, Reference ID: {$referenceId}");
        });
    }
}