<?php

namespace App\Services;

use App\Models\Transaction;

class TransactionService
{
    /**
     * Create a new class instance.
     */
    public function __construct()
    {
        //
    }

    public function create(array $data): Transaction
    {
        return Transaction::create([
            'wallet_id' => $data['wallet_id'],
            'amount' => $data['amount'],
            'type' => $data['type'],
            'status' => $data['status'],
            'reference_id' => $data['reference_id'],
            'reference_type' => $data['reference_type']
        ]);
    }
}
