<?php

namespace App\Exports;

use App\Models\PromoSolo;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class PromoSoloExport implements FromCollection, WithHeadings
{
    public $date_range, $status;

    public function __construct($date_range,)
    {
        $this->date_range = $date_range;
        // $this->status = $status;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        $from_date = Carbon::createFromFormat('d/m/Y', substr($this->date_range, 0, 10))->startOfDay();
        $to_date = Carbon::createFromFormat('d/m/Y', substr($this->date_range, 13))->endOfDay();

        $promo_solo = PromoSolo::with(['customer', 'order'])->whereBetween('created_at', [$from_date, $to_date]);

        // if ($this->status != 'all') {
        //     $promo_solo = $promo_solo->where('status', $this->status);
        // }

        $promo_solo =  $promo_solo->get();

        return $promo_solo->map(function ($promo) {
            return [
                Carbon::parse($promo->created_at)->format('d M Y'),
                Carbon::parse($promo->created_at)->format('H:i'),
                $promo->order?->order_number,
                $promo->customer?->name,
                $promo->customer?->phone_no,
                $promo->customer?->extension?->nric,
                $promo->channel_source,
                $promo->has_marii_cas_rebate == 1 ? 'Yes' : ($promo->has_marii_cas_rebate == -1 ? 'No' : ''),
                $promo->has_upload_marii_cas == 1 ? 'Yes' : ($promo->has_upload_marii_cas == 0 ? 'No' : ''),
                $promo->marii_cas_approved == 1 ? 'Approved' : ($promo->marii_cas_approved == -1 ? 'Rejected' : ''),
                $promo->customer_agreement == 1 ? 'Yes' : "",
                $promo->send_counter_offer == 1 ? 'Yes' : "",
                $promo->accept_counter_offer == 1 ? 'Yes' : "",
                $promo->productColour(),
                round($promo->total_payable, 2),
                $promo->delivery_address ? $promo->delivery_address . ', ' . $promo->delivery_state . ', '  . $promo->delivery_postcode : '',
                $promo->status == 1 ? 'Completed' : 'Pending',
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
            'Channel Source',
            'Has Marii Cas Rebate',
            'Has Upload Marii Cas',
            'Marii Cas Approved',
            'Customer Agreement',
            'Send Counter Offer',
            'Accept Counter Offer',
            'Product Colour',
            'Total Payable (RM)',
            'Delivery Address',
            'Status',
        ];
    }
}
