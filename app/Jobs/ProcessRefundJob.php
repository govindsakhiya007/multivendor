<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;

use App\Services\RefundService;
use Throwable;

class ProcessRefundJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public readonly int $orderId,
        public readonly float $refundAmount
    ) {
        $this->onQueue('refund');
    }

    /**
     * Execute the job.
     */
    public function handle(RefundService $refundService): void
    {
        $refundService->refund(
            orderId: $this->orderId,
            refundAmount: $this->refundAmount
        );
    }

    // Failed Job
    public function failed(
        Throwable $exception
    ): void {
        report($exception);
    }
}
