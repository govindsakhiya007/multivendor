<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

use App\Models\User;
use App\Models\Wallet;

class WalletController extends Controller
{
    // Get the authenticated user's wallet
    public function getAuthUserWallet()
    {
        try {
            $wallet = Wallet::query()
                ->where('user_id', Auth::id())
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $wallet
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found for the authenticated user.'
            ], 404);
        }
    }

    // Get transactions for the authenticated user's wallet
    public function getAuthUserTransactions()
    {
        try {
            $wallet = Wallet::query()
                ->where('user_id', Auth::id())
                ->firstOrFail();

            $transactions = $wallet->transactions()->latest()->get();

            return response()->json([
                'success' => true,
                'data' => $transactions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found for the authenticated user.'
            ], 404);
        }
    }

    public function show(User $user)
    {
        try {
            $wallet = Wallet::query()
                ->where('user_id', $user->id)
                ->firstOrFail();

            return response()->json([
                'success' => true,
                'data' => $wallet
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Wallet not found for the specified user.'
            ], 404);
        }
    }
}
