<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('wallet_id')
                ->constrained('wallets')
                ->cascadeOnDelete();
            $table->decimal('amount', 18, 2);
            $table->enum('type', [
                'credit',
                'debit',
                'refund',
                'commission',
                'settlement',
                'withdrawal',
                'reversal',
            ]);
            $table->string('status')->default('pending'); // pending, completed, reversed
            $table->unsignedBigInteger('reference_id'); // Order ID or Refund ID
            $table->string('reference_type'); // 'payout', 'commission', 'refund', 'withdrawal'
            $table->uuid('uuid')->unique(); // Prevents duplicate processing
            $table->timestamps();

            $table->index([
                'wallet_id',
                'reference_type',
                'reference_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
