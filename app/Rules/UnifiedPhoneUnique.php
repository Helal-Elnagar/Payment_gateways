<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Propaganistas\LaravelPhone\PhoneNumber;

class UnifiedPhoneUnique implements Rule
{
    protected $currentId;

    public function __construct($currentId = null)
    {
        $this->currentId = $currentId;
    }

    public function passes($attribute, $value)
    {
        try {
            // تحويل الرقم إلى تنسيق موحد باستخدام مكتبة الهاتف
            $phoneNumber = PhoneNumber::make($value, 'SA');
            $formattedPhone = $phoneNumber->formatE164();

            // تحقق من uniqueness في users فقط
            $query = DB::table('users')
                ->where('phone', $formattedPhone)
                ->whereNull('deleted_at');

            if ($this->currentId) {
                $query->where('id', '!=', $this->currentId);
            }

            return !$query->exists();
        } catch (\Exception $e) {
            // إذا فشل في تحويل الرقم، فهو غير صالح
            return false;
        }
    }

    public function message()
    {
        return 'رقم الهاتف مستخدم من قبل.';
    }
}

