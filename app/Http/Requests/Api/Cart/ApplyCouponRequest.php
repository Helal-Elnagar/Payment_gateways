<?php

namespace App\Http\Requests\Api\Cart;

use Illuminate\Foundation\Http\FormRequest;

class ApplyCouponRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'coupon_code' => 'required|string',
        ];
    }

    public function messages()
    {
        return [
            'coupon_code.required' => __('validation.required', ['attribute' => __('apis.coupon_code')]),
            'coupon_code.string' => __('validation.string', ['attribute' => __('apis.coupon_code')]),
        ];
    }
} 