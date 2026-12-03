<?php

namespace App\Http\Controllers;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Bus\DispatchesJobs;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use Illuminate\Support\Facades\Validator;

// abstract class Controller
class Controller extends BaseController
{
    protected function requestValidation(array $data, array $rules)
    {
        $validator = Validator::make($data, $rules);

        if ($validator->fails()) {
            return $this->errorMessageResponseWithCode($validator->errors()->first());
        }

        return true;
    }

    protected function errorMessageResponseWithCode($message, $code = 403)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
        ], $code);
    }

    protected function dataResponseWithCode(array $data, $code = 200)
    {
        return response()->json([
            'code' => $code,
            'data' => $data,
        ], $code);
    }

    protected function codeWithMessage($message, $code = 200)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
        ], $code);
    }

    protected function dataResponseWithCodeAndMessage(array $data, $code = 200, $message = null)
    {
        return response()->json([
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    protected function filterRequestData(Builder $builder, Request $request)
    {
        if ($request->has('status_id')) $builder->where('status', $request->status_id);

        if ($request->has('order_by')) {
            foreach ($request->order_by as $order) {
                $builder->orderBy($order['column'], $order['direction'] ?? 'asc');
            }
        }

        if ($request->has('limit')) $builder->limit($request->limit);
    }
}
