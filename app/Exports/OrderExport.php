<?php

namespace App\Exports;

use App\Models\Order;
use App\Models\PromoSolo;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class OrderExport implements FromCollection, WithHeadings
{
    public $date_range, $status;

    public function __construct()
    {
        // $this->date_range = $date_range;
        // $this->status = $status;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $from_date = Carbon::createFromFormat('d/m/Y', substr($this->date_range, 0, 10))->startOfDay();
        $to_date = Carbon::createFromFormat('d/m/Y', substr($this->date_range, 13))->endOfDay();

        $orders = Order::with(['customer', 'extension'])->whereBetween('created_at', [$from_date, $to_date]);

        // if ($this->status != 'all') {
        //     $orders = $orders->where('status', $this->status);
        // }

        $orders =  $orders->get();

        return $orders->map(function ($order) {
            return [
                Carbon::parse($order->created_at)->format('d M Y'),
                Carbon::parse($order->created_at)->format('H:i'),
                $order->order_number,
                $order->customer_name,
                $order->customer_phone_no,
                $order->customer_nric,
                $order->total_discount,
                $order->surcharge_amount_w_tax,
                $order->tax_rate,
                $order->total_wo_tax,
                $order->total_tax,
                $order->total_w_tax,
                $order->paymentAmount(),
                $order->paymentStatus,
                $order->orderStatus,
                $order->mariicas_qr_code,
                $order->extension?->delivery_address ? $order->extension?->delivery_address . ', ' . $order->extension?->delivery_state . ', '  . $order->extension?->delivery_postcode : '',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Date',
            'Time',
            'Order Number',
            'Name',
            'Phone Number',
            'NRIC',
            'Total Discount (RM)',
            'Surcharge Amount (RM)',
            'Tax Rate',
            'Total Without Tax (RM)',
            'Total Tax (RM)',
            'Total With Tax (RM)',
            'Paid Amount (RM)',
            'Payment Status',
            'Order Status',
            'Marii Cas QR Code',
            'Delivery Address',
        ];
    }
}
