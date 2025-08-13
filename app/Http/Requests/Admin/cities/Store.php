<?php

namespace App\Http\Requests\Admin\cities;

use Illuminate\Foundation\Http\FormRequest;

class store extends FormRequest {
    public function authorize() {
        return true;
    }

    public function rules() {

        // dd($this->all());
        $default_lang = config('app.locale');

        return [
            'name'                  => 'required|array',
            "name.{$default_lang}"  => 'required|string|max:191',
            'name.*'                => 'required|string|max:191',
            'region_id'             => 'nullable|exists:regions,id',
            'country_id'            =>'nullable|exists:countries,id',
        ];
    }
}
