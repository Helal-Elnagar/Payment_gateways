<?php

namespace App\Http\Requests\Admin\Address;

use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        // $default_lang = config('app.locale');

        return [
            'full_name' => 'required|string|min:10|max:255|regex:/^[\pL\s\-]+$/u',
            'city_id' => 'required|exists:cities,id',
            'user_id' => 'required|exists:users,id',
            'neighborhood' => 'required|string|min:3|max:255',
            'type' => 'required|in:home,work,mosque,school',
            'address' => 'required|string|max:255',

            'building_number' => 'required|regex:/^\d+$/|max:50',
            'floor_number' => 'required|regex:/^\d+$/|max:50',
            'latitude' => 'required|regex:/^\d+$/|max:50',
            'longitude' => 'required|regex:/^\d+$/|max:50',
            'phone' => 'required|phone:SA',
            'notes' => 'required|string|min:10|max:255',
            'is_default' => 'required|boolean',
        ];
    }

    public function messages()
    {
        return [
            'full_name.required' => __('admin.full_name_required'),
            'full_name.string' => __('admin.full_name_string'),
            'full_name.min' => __('admin.full_name_min'),
            'full_name.max' => __('admin.full_name_max'),
            'full_name.regex' => __('admin.full_name_regex'),
        ];
    }
}