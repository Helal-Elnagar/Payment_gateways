<?php

namespace App\Http\Requests\Admin\Client;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\Rule;

class Store extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     *
     * @return bool
     */
    public function authorize()
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array
     */
    public function rules()
    {
        return [
            'name' => 'required|min:3|max:191',
            'is_blocked'  => 'required',
            'country_code' => 'required',
            'city_id' => 'required|exists:cities,id',
            //active
            'active' => 'sometimes|boolean',
            
            'region_id' => 'required|exists:regions,id',

            'phone' => [
                'required',
                'phone:SA',
                Rule::unique('users', 'phone')->whereNull('deleted_at'),
            ],


            'email'    => 'nullable|email|max:191|unique:users,email,NULL,NULL,deleted_at,NULL',
'password' => [
    'required',
    Password::min(6)
        ->mixedCase()
        ->numbers()
        ->symbols()
        // ->uncompromised()
],          

'type' => 'sometimes',
            'image'   => ['nullable', 'image'],
        ];
    }

    public function messages() {
        return [
            'phone.phone' => __('validation.phone_format'),
        'password.required'       => __('validation.custom.password.required'),
        'password.confirmed'      => __('validation.custom.password.confirmed'),
        'password.min'            => __('validation.custom.password.min'),
        'password.mixed'          => __('validation.custom.password.mixed'),
        'password.numbers'        => __('validation.custom.password.numbers'),
        'password.symbols'        => __('validation.custom.password.symbols'),
        'password.uncompromised'  => __('validation.custom.password.uncompromised'),
        ];
    }
}
