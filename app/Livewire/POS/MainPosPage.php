<?php

namespace App\Livewire\POS;

use Livewire\Attributes\Layout;
use Livewire\Component;

class MainPosPage extends Component
{

    // #[Layout('layouts.pos')]
    public function render()
    {
        return view('livewire.pos.main-pos-page');
    }
}
