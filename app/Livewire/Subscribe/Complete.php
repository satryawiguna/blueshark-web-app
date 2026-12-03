<?php

namespace App\Livewire\Subscribe;

use Livewire\Component;
use App\Models\Subscription;
use Livewire\Attributes\Layout;

class Complete extends Component
{
    public $subscription_code;
    public $subscription;

    public function mount($subscription_code)
    {
       $this->subscription_code = $subscription_code;
       $this->subscription = $this->getSubscription($subscription_code);
    }

    private function getSubscription($subscription_code)
    {
        return Subscription::where('code', $subscription_code)->firstOrFail();
    }
    
    #[Layout('layouts.subscription')]
    public function render()
    {
        return view('livewire.subscribe.complete');
    }
}
