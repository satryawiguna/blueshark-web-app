<?php

namespace App\Exports;

use App\Models\CompletedOrderReport;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class CompleteOrderReportExport implements FromCollection, WithHeadings
{
    public $date_range;

    public function __construct($date_range)
    {
        $this->date_range = $date_range;
    }
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $from_date = Carbon::createFromFormat('d/m/Y', substr($this->date_range, 0, 10))->startOfDay();
        $to_date = Carbon::createFromFormat('d/m/Y', substr($this->date_range, 13))->endOfDay();

        $orders = CompletedOrderReport::whereBetween('date', [$from_date, $to_date]);

        $orders =  $orders->get();

        return $orders->map(function ($order) {
            return [
                Carbon::parse($order->date)->format('d M Y'),
                $order->customer_name,
                $order->customer_phone_no,
                $order->email,
                $order->colour,
                $order->address,
                $order->state,
                $order->postcode,
                $order->payment_mode,
                $order->payment_reference
            ];
        });
    }


    public function headings(): array
    {
        return [
            'Date',
            'Customer Name',
            'Customer Phone No',
            'Customer Email',
            'Colour',
            'Address',
            'State',
            'Postcode',
            'Payment Channel',
            'Transaction Referrence No.',
        ];
    }
}
