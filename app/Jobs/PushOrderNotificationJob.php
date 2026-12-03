<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use App\Services\BroadcastService;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;

class PushOrderNotificationJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    private $order;

    private $template;
    /**
     * Create a new job instance.
     */
    public function __construct(Order $order, $template)
    {
        $this->order = $order;
        $this->template = $template;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        BroadcastService::broadcast($this->order, $this->template);
    }
}
