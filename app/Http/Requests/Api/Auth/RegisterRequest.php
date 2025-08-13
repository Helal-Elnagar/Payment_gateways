<?php
namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends BaseApiRequest
{

    public function __construct(Request $request)
    {
        $request['phone']        = fixPhone($request['phone']);
        $request['country_code'] = fixPhone($request['country_code']);
    }

    public function rules()
    {
        return [
            'name'         => 'required|min:3|max:50',
            'country_code' => 'required|numeric|digits_between:2,5',
            'phone'        => 'required|phone:SA|unique:users,phone,NULL,id,deleted_at,NULL',
            'email'        => 'nullable|email|unique:users,email,NULL,id,deleted_at,NULL|max:50',
            'password'     => [
                'required',
                'confirmed',
                Password::min(6)
                    ->mixedCase()
                    ->numbers(),
                'regex:/^[a-zA-Z0-9]+$/',
            ],
            'image'        => 'nullable',
            'city_id'      => 'required|exists:cities,id',
            'region_id'    => 'required|exists:regions,id',
            'type'         => 'required|in:client,delivery',
            'delivery_num' => 'nullable|string',
        ];
    }

    public function messages()
    {
        return [
            'phone.phone'            => __('validation.phone_format'),
            'password.required'      => __('validation.custom.password.required'),
            'password.confirmed'     => __('validation.custom.password.confirmed'),
            'password.min'           => __('validation.custom.password.min'),
            'password.mixed'         => __('validation.custom.password.mixed'),
            'password.numbers'       => __('validation.custom.password.numbers'),
            'password.symbols'       => __('validation.custom.password.symbols'),
            'password.uncompromised' => __('validation.custom.password.uncompromised'),

        ];
    }

}
