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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->constrained('users');
            $table->foreignId('vendor_id')->constrained('users');
            $table->foreignId('agent_id')->nullable()->constrained('users');

            $table->decimal('total_amount', 15, 2);
            $table->string('status')->default('pending'); // pending, paid, completed, refunded
            $table->boolean('is_settled')->default(false); // Flag for the Auto-Settlement Job
            
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->uuid('uuid')->unique();
            $table->timestamps();

            $table->index([
                'vendor_id',
                'agent_id',
                'status'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
