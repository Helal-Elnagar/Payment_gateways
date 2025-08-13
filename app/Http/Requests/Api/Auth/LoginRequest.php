<?php
namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\Api\BaseApiRequest;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;

class LoginRequest extends BaseApiRequest
{

    public function __construct(Request $request)
    {
        $request['phone']        = fixPhone($request['phone']);
        $request['country_code'] = fixPhone($request['country_code']);
    }

    public function rules()
    {
        return [
            'country_code' => 'required|numeric|digits_between:2,5',
            'phone'        => 'required|phone:SA|exists:users,phone,deleted_at,NULL',
            'password'     => 'required',
            Password::min(6)
                ->mixedCase()
                ->numbers(),
            'regex:/^[a-zA-Z0-9]+$/',
            'device_id'    => 'required|max:250',
            'device_type'  => 'required|in:ios,android,web',
            'type' => 'required|in:client,delivery'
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
