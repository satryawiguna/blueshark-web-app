<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\PromoSolo;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class PromoSoloBroadcastMessageJob implements ShouldQueue
{
    use Queueable, InteractsWithQueue, Queueable, SerializesModels;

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
        $promo_solo = new PromoSolo();
        $promo_solo->sendBroadcastMessage($this->order, $this->template);
    }
}
