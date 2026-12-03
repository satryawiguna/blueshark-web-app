<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;

/**
 * @tags 01. Dashboard
 */
class DashboardController extends Controller
{
    /**
     * Dashboard informations.
     * 
     * @response array{ code: 200, data: array{  order: array{ order_no: 'demo1-0001', order_date: '28 Oct 24, 10:12', created_date: '28 Oct 24, 10:12', status: "1" } } }
     */
    public function dashboard(Request $request)
    {
        $validator = Validator::make($request->all(), [
            /**
             * @example +60123456789
             */
            'phone_no' => 'required|string|max:254',

        ]);

        if ($validator->fails()) return $this->errorMessageResponseWithCode($validator->errors()->first());

        // Data orders.
        $orders = $this->getOrders($request->phone_no);

        Log::info("=== User Orders ===");
        Log::info($orders);

        if (!$orders || $orders->isEmpty()) {
            $data['orders'] = [];
        } else {
            foreach ($orders as $order) {
                $data['orders'][] = [
                    'order_no' => $order->order_number,
                    'order_date' => $order->created_at->format('d M Y, H:i'),
                    'status_id' => $order->status,
                    'status' => $order->orderStatus,
                    'payment_status' => $order->paymentStatus,
                    'payment_amount' => number_format($order->paymentAmount(), 2),
                    'bike' => [
                        'name' => $order->bikes->first()?->name,
                        'code' => $order->bikes->first()?->code,
                        'price' => $order->bikes->first()?->price,
                        'image' => $order->bikes->first()?->bike->images()->first()?->image_path ? asset('storage/' . $order->bikes->first()->bike->images()->first()?->image_path) : null
                    ]
                ];
            }
        }

        return $this->dataResponseWithCode($data);
    }

    public function getOrders($phone_no)
    {
        $user = User::where('phone_no', $phone_no)->first();

        if (!$user) {
            return null;
        }

        $orders = Order::with(['customer', 'bikes', 'accessories', 'payments'])->where('customer_id', $user->id)->where('status', '!=', -1);

        $orders = $orders->latest()->get();

        return $orders;
    }
}
