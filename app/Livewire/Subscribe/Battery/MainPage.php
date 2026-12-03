<?php

namespace App\Livewire\Subscribe\Battery;

use Livewire\Attributes\Layout;
use Livewire\Component;

class MainPage extends Component
{
    #[Layout('layouts.subscription')]
    public function render()
    {
        return view('livewire.subscribe.battery.main-page');
    }
}
