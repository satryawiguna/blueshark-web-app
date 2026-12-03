<?php

namespace App\Livewire\POS;

use App\Models\Product;
use Livewire\Component;
use Spatie\LivewireWizard\Components\StepComponent;

class ItemPage extends StepComponent
{
    public $products;
    public $search;

    public function mount()
    {
        $this->products = Product::with(['images'])->get();
    }
    public function render()
    {
        return view('livewire.pos.item-page');
    }

    public function stepInfo(): array
    {
        return [
            'label' => "Item"
        ];
    }
}
