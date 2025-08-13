<?php

namespace App\Http\Requests\Admin\gifts;

use Illuminate\Foundation\Http\FormRequest;

class Update extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'orders_count'          => 'nullable|integer|min:1',
            'month'                 => 'nullable|date',
            'coupon_id'             => 'nullable|exists:coupons,id',
            'is_active'             => 'nullable|boolean',
        ];
    }
}
