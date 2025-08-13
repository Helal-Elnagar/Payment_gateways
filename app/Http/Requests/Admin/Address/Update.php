<?php

namespace App\Http\Requests\Admin\Address;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class Update extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {

        return [
            'full_name' => 'nullable|string|min:10|max:255|regex:/^[\pL\s\-]+$/u',
            'city_id' => 'nullable|exists:cities,id',
            'user_id' => 'nullable|exists:users,id',
            'neighborhood' => 'nullable|string|min:10|max:255',
            'type' => 'nullable|in:home,work,mosque,school',
            'address' => 'nullable|string|max:255',

            'building_number' => 'nullable|regex:/^\d+$/|max:50',
            'floor_number' => 'nullable|regex:/^\d+$/|max:50',
            'latitude' => 'nullable|regex:/^\d+$/|max:50',
            'longitude' => 'nullable|regex:/^\d+$/|max:50',
 'phone' => [
            'nullable',
            'phone:SA',
            Rule::unique('addresses', 'phone')->ignore($this->route('id')),
        ],            'notes' => 'nullable|string|min:10|max:255',
            'is_default' => 'nullable|boolean',
        ];
    }
}
