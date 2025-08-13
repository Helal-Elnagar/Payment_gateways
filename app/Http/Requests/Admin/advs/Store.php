<?php

namespace App\Http\Requests\Admin\advs;

use Illuminate\Foundation\Http\FormRequest;

class Store extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title'                  => 'required|max:191',
            'description'                 => 'required',
            'image'                 => 'required|image',
        ];
    }
}
