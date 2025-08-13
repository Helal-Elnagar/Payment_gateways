<?php

namespace App\Http\Requests\Admin\fqs;

use Illuminate\Foundation\Http\FormRequest;

class store extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'question.*' => 'required|string|min:20',
            'answer.*'   => 'required|string|min:50',
        ];
    }

    public function messages()
    {
        return [
            // رسائل السؤال
            'question.ar.required' => 'السؤال باللغة العربية مطلوب',
            'question.ar.min'      => 'السؤال باللغة العربية يجب ألا يقل عن 20 حرفًا',

            'question.en.required' => 'السؤال باللغة الإنجليزية مطلوب',
            'question.en.min'      => 'السؤال باللغة الإنجليزية يجب ألا يقل عن 20 حرفًا',

            // رسائل الإجابة
            'answer.ar.required' => 'الإجابة باللغة العربية مطلوبة',
            'answer.ar.min'      => 'الإجابة باللغة العربية يجب ألا تقل عن 50 حرفًا',

            'answer.en.required' => 'الإجابة باللغة الإنجليزية مطلوبة',
            'answer.en.min'      => 'الإجابة باللغة الإنجليزية يجب ألا تقل عن 50 حرفًا',
        ];
    }
}
