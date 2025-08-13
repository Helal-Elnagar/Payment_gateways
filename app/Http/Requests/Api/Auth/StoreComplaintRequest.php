<?php

namespace App\Http\Requests\Api\Auth;

use App\Http\Requests\Api\BaseApiRequest;

class StoreComplaintRequest extends BaseApiRequest {

  public function rules() {
    return [
      'user_name' => 'required|max:50',
      'phone'        => 'required|phone:SA',
'email' => 'required|email:rfc,dns',
      'complaint' => 'required|max:500',
    ];
  }
}
