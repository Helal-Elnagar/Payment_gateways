<?php
namespace App\Services;

use App\Models\ContactUs;
use Illuminate\Support\Facades\Auth;

class ContactUsService
{
    public function store(array $data)
    {
        $data['user_id'] = Auth::id();

        return ContactUs::create($data);
    }
}
