<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Foundation\Bus\Dispatchable;

use App\Models\User;
use App\Services\SettlementService;

use Throwable;

class ProcessSettlementJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 120;

    /**
     * Create a new job instance.
     */
    public function __construct()
    {
        $this->onQueue('settlement');
    }

    /**
     * Execute the job.
     */
    public function handle(SettlementService $settlementService): void
    {
        \Log::info('Starting settlement processing job...');
        // Process settlements for all active agents with pending balance
        User::query()
            ->where('role', 'agent')
            ->where('is_active', true)
            ->whereHas('wallet', function ($query) {
                $query->where('pending_balance', '>', 0);
            })
            ->chunkById(100, function ($agents)
                use ($settlementService) {
                foreach ($agents as $agent) {
                    try {
                        $settlementService->processSettlement($agent);
                    } catch (Throwable $e) {
                        \Log::error('Error processing settlement for agent ' . $agent->id . ': ' . $e->getMessage());
                        report($e);
                    }
                }
            });
    }

    // Failed Job
    public function failed(
        Throwable $exception
    ): void {
        \Log::error('Settlement processing job failed: ' . $exception->getMessage());
        report($exception);
    }
}