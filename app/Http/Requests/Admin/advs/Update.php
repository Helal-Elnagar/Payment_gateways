<?php

namespace App\Http\Requests\Admin\advs;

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
            'title'                  => 'max:191',
            'description'                 => 'required',
            'image'                 => 'image',
        ];
    }
}
