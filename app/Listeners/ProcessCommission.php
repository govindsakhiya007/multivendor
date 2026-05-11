<?php

namespace App\Listeners;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

use App\Events\OrderCreated;
use App\Services\CommissionService;

use Throwable;

class ProcessCommission implements ShouldQueue
{
    use InteractsWithQueue;

    // Queue Configuration
    public string $queue = 'commission';
    public int $tries = 3;
    public int $timeout = 30;

    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(OrderCreated $event): void
    {
        \Log::info("Processing commission for Order ID: {$event->order->id}");
        try {
            app(CommissionService::class)->processCommission($event->order);
        } catch (Throwable $e) {
            \Log::error("Failed to process commission for Order ID: {$event->order->id}. Error: {$e->getMessage()}");
            report($e);

            throw $e;
        }
    }
}
