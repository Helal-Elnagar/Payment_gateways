<?php

namespace App\Models;

use App\Http\Resources\Api\UserResource;
use App\Traits\SmsTrait;
use App\Traits\UploadTrait;
use Carbon\Carbon;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Jobs\SendEmailJob;
use App\Jobs\SendSms;

/**
 * @property mixed country_code
 * @property mixed phone
 */
class User extends Authenticatable
{

    use Notifiable, UploadTrait, HasApiTokens, SmsTrait  , SoftDeletes ,HasFactory;


        protected const IMAGEPATH = 'users';

    protected $hidden = [
        'password',
    ];

    protected $casts = [
        'lat'         => 'decimal:8',
        'lng'         => 'decimal:8',
        'is_notify'   => 'boolean',
        'is_blocked'  => 'boolean',
        'is_approved' => 'boolean',
        'active'      => 'boolean',
    ];

    protected $fillable = [
        'name',
        'country_code',
        'phone',
        'email',
        'password',
        'image',
        'active',
        'is_blocked',
        'is_approved',
        'lang',
        'is_notify',
        'code',
        'code_expire',
        'lat',
        'region_id',
        'lng',
        'map_desc',
        'wallet_balance',
        'city_id',
        'type',
        'delivery_num'
    ];

  public function scopeSearch($query, $searchArray = [])
{
    $query->where(function ($query) use ($searchArray) {
        if ($searchArray) {
            foreach ($searchArray as $key => $value) {
                if (str_contains($key, '_id')) {
                    if (!is_null($value)) {
                        $query->where($key, $value);
                    }
                } elseif ($key == 'order') {
                } elseif ($key == 'created_at_min') {
                    if (!is_null($value)) {
                        $query->whereDate('created_at', '>=', $value);
                    }
                } elseif ($key == 'created_at_max') {
                    if (!is_null($value)) {
                        $query->whereDate('created_at', '<=', $value);
                    }
                } else {
                    if (!is_null($value)) {
                        if ($key == 'phone') {
                            $value = fixPhone($value); 
                        }
                        $query->where($key, 'like', '%' . $value . '%');
                    }
                }
            }
        }
    });

    return $query->orderBy('created_at', request()->searchArray && request()->searchArray['order'] ? request()->searchArray['order'] : 'DESC');
}


public function favorites()
{
    return $this->belongsToMany(Product::class, 'favorites')->withTimestamps();
}



public function hasFavorited($productId)
{
    return $this->favorites()->where('product_id', $productId)->exists();
}


    public function setPhoneAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['phone'] = fixPhone($value);
        }
    }

    public function setCountryCodeAttribute($value)
    {
        if (!empty($value)) {
            $this->attributes['country_code'] = fixPhone($value);
        }
    }

    public function getFullPhoneAttribute()
    {   
        return $this->attributes['country_code'] . $this->attributes['phone'];
    }

    public function getImageAttribute()
    {
        if (isset($this->attributes['image']) && $this->attributes['image'] && $this->attributes['image'] != 'default.png') {
            $image = $this->getImage($this->attributes['image'], 'users');
        } else {
            $image = $this->defaultImage('users');
        }
        return $image;
    }

    /**
     * Get the user image URL with a fallback to default image
     *
     * @return string
     */
    public function getImageUrlAttribute()
    {
        if (isset($this->attributes['image']) && $this->attributes['image'] && $this->attributes['image'] != 'default.png') {
            return $this->getImage($this->attributes['image'], 'users');
        }

        return $this->defaultImage('users');
    }

    public function setImageAttribute($value)
    {
        if (null != $value && is_file($value)) {
            isset($this->attributes['image']) ? $this->deleteFile($this->attributes['image'], 'users') : '';
            $this->attributes['image'] = $this->uploadAllTyps($value, 'users');
        }
    }

    public function setPasswordAttribute($value)
    {
        if ($value) {
            $this->attributes['password'] = bcrypt($value);
        }
    }

    public function replays()
    {
        return $this->morphMany(ComplaintReplay::class, 'replayer');
    }

    public function notifications()
    {
        return $this->morphMany(Notification::class, 'notifiable')->orderBy('created_at', 'desc');

    }

    public function transactions()
    {
        return $this->morphMany(Transaction::class, 'transactionable')->latest();
    }

    public function settlements()
    {
        return $this->morphMany(Settlement::class, 'transactionable')->latest();
    }

    public function markAsActive()
    {
        $this->update(['code' => null, 'code_expire' => null, 'active' => true]);
        return $this;
    }

    public function sendVerificationCode()
    {
        $this->update([
            'code'        => $this->activationCode(),
            'code_expire' => Carbon::now()->addMinute(),
        ]);

        $this->sendCodeAtSms($this->code);
    //   $this->sendEmail($this->code);

        return ['user' => new UserResource($this->refresh())];
    }

    private function activationCode()
    {
        return 12345;
        // return mt_rand(1111, 9999);
    }

    public function sendCodeAtSms($code ,$full_phone = null){
        $msg = trans('apis.activeCode');
        dispatch(new SendSms($full_phone ?? $this->full_phone , $msg . $code));
    }

    public function sendEmail($code ,$full_phone = null){
        $msg = __('apis.activeCode');
        $data = ['title' => __('admin.reset_password'),'message' => $msg.$code];
        dispatch(new SendEmailJob($this->email,$data  ));
    }

    public function logout()
    {
        $this->tokens()->delete();
        // $this->currentAccessToken()->delete();
        if (request()->device_id) {
            $this->devices()->where(['device_id' => request()->device_id])->delete();
        }
        return true;
    }

    public function devices()
    {
        return $this->morphMany(Device::class, 'morph');
    }

    public function login()
    {
        // $this->tokens()->delete();
        $this->updateUserDevice();
        $this->updateUserLang();
        $token = $this->createToken(request()->device_type)->plainTextToken;
        return UserResource::make($this)->setToken($token);
    }

    public function updateUserLang()
    {
        if (request()->header('Lang') != null
            && in_array(request()->header('Lang'), languages())) {
            $this->update(['lang' => request()->header('Lang')]);
        } else {
            $this->update(['lang' => defaultLang()]);
        }
    }

    public function updateUserDevice()
    {
        if (request()->device_id) {
            $this->devices()->updateOrCreate([
                'device_id'   => request()->device_id,
                'device_type' => request()->device_type,
            ]);
        }
    }

    public function rooms()
    {
        return $this->morphMany(RoomMember::class, 'memberable');
    }

    public function ownRooms()
    {
        return $this->morphMany(Room::class, 'createable');
    }

    public function joinedRooms()
    {
        return $this->morphMany(RoomMember::class, 'memberable')
            ->with('room')
            ->get()
            ->sortByDesc('room.last_message_id')
            ->pluck('room');
    }

    public function orders()
    {
        return $this->hasMany(Order::class,'user_id','id');
    }


    public function DeliveryOrders()
    {
        return $this->hasMany(Order::class,'delivery_id','id');
    }

    public function cart()
    {
        return $this->hasOne(Cart::class);
    }

    public function city()
    {
        return $this->belongsTo(City::class,'city_id','id');
    }

    public function region()
    {
        return $this->belongsTo(Region::class,'region_id','id');
    }


    public function orderReports()
    {
        return $this->hasMany(OrderReport::class);
    }

    public function gifts()
    {
        return $this->belongsToMany(Gift::class, 'gift_users')->withTimestamps();
    }

    public static function boot()
    {
        parent::boot();
        /* creating, created, updating, updated, deleting, deleted, forceDeleted, restored */

        static::deleted(function ($model) {
            $model->deleteFile($model->attributes['image'], 'users');
        });
    }

}
