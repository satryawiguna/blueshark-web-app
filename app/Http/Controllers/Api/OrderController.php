<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

/**
 * @tags 02. Order
 */
class OrderController extends Controller
{
    /**
     * List customer purchases.
     */
    public function listOrder(Request $request)
    {
        $validator = Validator::make($request->all(), [
            /**
             * @example +60123456789
             */
            'phone_no' => ['required', 'string', 'max:254'],
            // /**
            //  * @example null
            //  */
            // 'order_numbers' => ['nullable', 'array'],
        ]);

        if ($validator->fails()) return $this->errorMessageResponseWithCode($validator->errors()->first());

        $data = [];

        // Data orders.
        $orders = $this->getOrders($request->phone_no);

        // return $this->dataResponseWithCode($orders->toArray());

        if (!$orders) {
            $data['purchases'] = [];
        } else {
            foreach ($orders as $order) {
                if ($order->bikes->count() > 0) {
                    foreach ($order->bikes as $bike) {
                        $purchase_data = [
                            'order_no' => $order->order_number,
                            'order_date' => $order->created_at->format('d M Y | H:i'),
                            'product_details_id' => strval($bike->id),
                            'product_name' => $bike->name,
                            'product_code' => $bike->code,
                            'product_price' => $bike->price,
                            'product_total_w_tax' => $bike->total_w_tax,
                            'product_quantity' => strval($bike->quantity),
                            'product_image' => $bike->bike->images()->first()?->image_path ? asset('storage/' . $bike->bike->images()->first()?->image_path) : null
                        ];

                        $data['purchases'][] = $purchase_data;
                    }
                }

                if ($order->accessories->count() > 0) {
                    foreach ($order->accessories as $accessory) {
                        $purchase_data = [
                            'order_no' => $order->order_number,
                            'product_details_id' => strval($accessory->id),
                            'product_name' => $accessory->name,
                            'product_code' => $accessory->code,
                            'product_price' => $accessory->price,
                            'product_quantity' => strval($accessory->quantity),
                            'product_image' => $accessory->accessory->images()->first()?->image_path ? asset('storage/' . $accessory->accessory->images()->first()?->image_path) : null
                        ];
                    }
                }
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

        $orders = Order::with(['bikes', 'accessories'])->where('customer_id', $user->id)->where('status', '!=', -1);

        $orders = $orders->latest()->get();

        return $orders;
    }
}
