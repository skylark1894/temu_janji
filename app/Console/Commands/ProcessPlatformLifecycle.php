<?php

namespace App\Console\Commands;

use App\Services\OrderService;
use App\Services\SubscriptionService;
use Illuminate\Console\Command;

class ProcessPlatformLifecycle extends Command
{
    protected $signature = 'app:process-platform-lifecycle';

    protected $description = 'Expire unpaid orders after 24h (BR-07) and process vendor subscription expirations & downgrades (BM Sec 8)';

    public function handle(OrderService $orderService, SubscriptionService $subscriptionService): int
    {
        $expiredOrders = $orderService->expireUnpaidOrders();
        $subSummary = $subscriptionService->processLifecycle();

        $this->info("Expired orders (>24h): {$expiredOrders}");
        $this->info("Subscriptions moved to grace period: {$subSummary['moved_to_grace']}");
        $this->info("Scheduled downgrades applied: {$subSummary['applied_pending']}");
        $this->info("Grace expired -> downgraded to Free: {$subSummary['downgraded_to_free']}");

        return self::SUCCESS;
    }
}
