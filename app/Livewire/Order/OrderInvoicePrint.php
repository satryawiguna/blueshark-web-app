<?php

namespace App\Livewire\Order;

use App\Models\Order;
use Livewire\Component;

class OrderInvoicePrint extends Component
{
    public $order, $customer, $tax_rate;

    public function render()
    {
        // app('debugbar')?->disable();
        return view('livewire.order.order-invoice-print')
            ->extends('components.layouts.print-layout')
            ->section('content');
    }

    public function mount($id)
    {
        $this->order = Order::where('id', $id)->first();
        /* if order is empty */
        if (!$this->order) {
            abort(404);
        }

        $this->customer = $this->order->customer;
        $this->tax_rate = env('TAX_RATE', 0);
    }
}
