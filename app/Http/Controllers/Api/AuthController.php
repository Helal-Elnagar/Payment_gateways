<?php

namespace App\Http\Controllers\Api;

use App\Facades\Responder;
use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Auth\ActivateRequest;
use App\Http\Requests\Api\Auth\changePhoneSendCodeRequest;
use App\Http\Requests\Api\Auth\ForgetPasswordRequest;
use App\Http\Requests\Api\Auth\forgetPasswordSendCodeRequest;
use App\Http\Requests\Api\Auth\LoginRequest;
use App\Http\Requests\Api\Auth\RegisterRequest;
use App\Http\Requests\Api\Auth\ResendCodeRequest;
use App\Http\Requests\Api\Auth\StoreComplaintRequest;
use App\Http\Requests\Api\Auth\UpdatePasswordRequest;
use App\Http\Requests\Api\Auth\UpdateProfileRequest;
use App\Http\Requests\Api\Auth\VerifyResetCodeRequest;
use App\Http\Requests\Api\User\changeEmailCheckCodeRequest;
use App\Http\Requests\Api\User\changeEmailSendCodeRequest;
use App\Http\Requests\Api\User\changePhoneCheckCodeRequest;
use App\Http\Resources\Api\Notifications\NotificationsCollection;
use App\Http\Resources\Api\UserResource;
use App\Models\Complaint;
use App\Models\User;
use App\Models\UserUpdate;
use App\Traits\GeneralTrait;
use App\Traits\ResponseTrait;
use App\Traits\SmsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    use ResponseTrait, SmsTrait, GeneralTrait;

public function register(RegisterRequest $request)
{
    $data = $request->validated();
    $data['delivery_num'] = $this->generateDeliveryNumber();

    $user = User::create($data);
    $user->sendVerificationCode();

    $userData = new UserResource($user->refresh());
    return Responder::success(['user' => $userData], ['message' => __('auth.registered')]);
}

/**
 * Generate a unique delivery number.
 *
 * @return string
 */
protected function generateDeliveryNumber()
{
    // Example: generate a random 8-digit number, you can customize as needed
    return strtoupper(uniqid('DEL'));
}


    public function activate(ActivateRequest $request) {
        if (!$user = User::where('phone', $request['phone'])
            ->where('country_code', $request['country_code'])
            ->first()) {

            return Responder::error(__('auth.failed'));
        }

        if (!$this->isCodeCorrect($user, $request->code)) {
            return Responder::error(trans('auth.code_invalid'));
        }

        return Responder::success(['user' => $user->markAsActive()->login()], ['message' => __('auth.activated')]);
    }

    public function resendCode(ResendCodeRequest $request) {
        if (!$user = User::where('phone', $request['phone'])
            ->where('country_code', $request['country_code'])
            ->first()) {

            return Responder::error(__('auth.failed'));
        }
        $user->sendVerificationCode();

        return Responder::success([], ['message' => __('auth.code_re_send')]);
    }

    public function login(LoginRequest $request) {
        if (!$user = User::where('phone', $request['phone'])
            ->where('country_code', $request['country_code'])
            ->where('type', $request['type'])
            ->first()) {

            return Responder::error(__('auth.failed'));
        }

        if (!Hash::check($request->password, $user->password)) {
            return Responder::error(__('auth.failed'));
        }

        if ($user->is_blocked) {
            $user->logout();
            return Responder::error(__('auth.blocked'), [], 423);
        }

        if (!$user->active) {
            $data = $user->sendVerificationCode();
            return Responder::error(__('auth.not_active'), $data, 203);
        }

        return Responder::success($user->login(), ['message' => __('apis.signed')]);
    }

    public function logout(Request $request) {
        if ($request->bearerToken()) {
            $user = Auth::guard('sanctum')->user();
            if ($user) {
                $user->logout();
            }
        }

        return Responder::success([], ['message' => __('apis.loggedOut')]);
    }

    public function getProfile(Request $request) {
        $user         = auth()->user();
        $requestToken = ltrim($request->header('authorization'), 'Bearer ');
        $userData     = UserResource::make($user)->setToken($requestToken);
        return Responder::success($userData);
    }

    public function updateProfile(UpdateProfileRequest $request) {
        $user = auth()->user();
        $user->update($request->validated());
        $requestToken = ltrim($request->header('authorization'), 'Bearer ');
        $userData     = UserResource::make($user->refresh())->setToken($requestToken);
        if (!$user->active) {
            $data = $user->sendVerificationCode();
            return Responder::error(__('auth.not_active'), $data, 203);
        }
        return Responder::success(['user' => $userData], ['message' => __('apis.updated')]);
    }

    public function updatePassword(UpdatePasswordRequest $request) {
        $user = auth()->user();
        $user->update($request->validated());
        return Responder::success([], ['message' => __('apis.updated')]);
    }

    public function forgetPasswordSendCode(forgetPasswordSendCodeRequest $request) {
        if (!$user = User::where('phone', $request['phone'])
            ->where('country_code', $request['country_code'])
            ->first()) {

            return Responder::error(__('auth.failed'));
        }
        if (!$user) {
            return Responder::error(trans('site.user_wrong'));
        }
        UserUpdate::updateOrCreate(['user_id' => $user->id, 'type' => 'password'], ['code' => '']);
        return Responder::success([], ['message' => __('apis.success')]);
    }

    /**
     * Verify the password reset code
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function verifyPasswordResetCode(VerifyResetCodeRequest $request) {
      
        
        // Find the user
        if (!$user = User::where('phone', $request['phone'])
            ->where('country_code', $request['country_code'])
            ->first()) {
            return Responder::error(__('auth.failed'));
        }
        
        // Find the password reset record
        $passwordReset = UserUpdate::where([
            'user_id' => $user->id,
            'type' => 'password',
            'code' => $request->code
        ])->first();
        
        // Check if code exists
        if (!$passwordReset) {
            return Responder::error(trans('auth.code_invalid'));
        }
        
        // Check if code is expired (assuming there's a created_at timestamp)
        $codeCreatedAt = $passwordReset->created_at;
        $codeExpiresAt = $codeCreatedAt->addMinutes(60); // Code expires after 60 minutes
        
        if (now()->gt($codeExpiresAt)) {
            return Responder::error(trans('auth.code_expired'));
        }
        
        // Code is valid and not expired
        return Responder::success([], ['message' => trans('auth.code_valid')]);
    }

    public function resetPassword(ForgetPasswordRequest $request) {
        // Find the user
        if (!$user = User::where('phone', $request['phone'])
            ->where('country_code', $request['country_code'])
            ->first()) {
            return Responder::error(__('auth.failed'));
        }

        // Find the password reset record
        $passwordReset = UserUpdate::where([
            'user_id' => $user->id,
            'type' => 'password',
            'code' => $request->code
        ])->first();
        
        // Check if code exists
        if (!$passwordReset) {
            return Responder::error(trans('auth.code_invalid'));
        }
        
        // Check if code is expired
        $codeCreatedAt = $passwordReset->created_at;
        $codeExpiresAt = $codeCreatedAt->addMinutes(60); // Code expires after 60 minutes
        
        if (now()->gt($codeExpiresAt)) {
            return Responder::error(trans('auth.code_expired'));
        }

        // Update password and clean up
        $user->update(['password' => $request->password]);
        $passwordReset->delete();
        
        return Responder::success([], ['message' => trans('auth.password_changed')]);
    }

    public function changeLang(Request $request) {
        $user = auth()->user();
        $lang = in_array($request->lang, languages()) ? $request->lang : 'ar';
        $user->update(['lang' => $lang]);
        App::setLocale($lang);
        return Responder::success([], ['message' => __('apis.updated')]);
    }

    public function switchNotificationStatus() {
        $user = auth()->user();
        $user->update(['is_notify' => !$user->is_notify]);
        return Responder::success(['notify' => (bool) $user->refresh()->is_notify], ['message' => __('apis.updated')]);
    }

    public function getNotifications() {
        auth()->user()->unreadNotifications->markAsRead();
        $notifications = new NotificationsCollection(auth()->user()->notifications()->get());
        return Responder::paginated( $notifications);
    }

    public function countUnreadNotifications() {
        return Responder::success(['count' => auth()->user()->unreadNotifications->count()]);
    }

    public function deleteNotification($notification_id) {
        auth()->user()->notifications()->where('id', $notification_id)->delete();
        return Responder::success([], ['message' => __('site.notify_deleted')]);
    }

    public function deleteNotifications() {
        auth()->user()->notifications()->delete();
        return Responder::success([], ['message' => __('apis.deleted')]);
    }

    public function StoreComplaint(StoreComplaintRequest $Request) {
        Complaint::create($Request->validated() + (['user_id' => auth()->id()]));
        return Responder::success([], ['message' => __('apis.complaint_send')]);
    }

    public function changePhoneSendCode(changePhoneSendCodeRequest $request) {
        $update = UserUpdate::updateOrCreate([
            'user_id'      => auth()->id(),
            'type'         => 'phone',
            'country_code' => $request->country_code,
            'phone'        => $request->phone,
        ], [
            'code' => '',
        ])->refresh();
        auth()->user()->sendCodeAtSms($update->code, $update->full_phone);
        return Responder::success([], ['message' => __('apis.success')]);
    }

    public function changePhoneCheckCode(changePhoneCheckCodeRequest $request) {
        $update = UserUpdate::where(['user_id' => auth()->id(), 'type' => 'phone', 'code' => $request->code])->first();
        if (!$update) {
            return Responder::error(trans('auth.code_invalid'));
        }
        auth()->user()->update(['phone' => $update->phone, 'country_code' => $update->country_code]);
        $update->delete();
        return Responder::success([], ['message' => __('apis.success')]);
    }

    public function changeEmailSendCode(changeEmailSendCodeRequest $request) {
        UserUpdate::updateOrCreate([
            'user_id' => auth()->id(),
            'type'    => 'email',
            'email'   => $request->email,
        ], [
            'code' => '',
        ]);
        return Responder::success([], ['message' => __('apis.success')]);
    }

    public function changeEmailCheckCode(changeEmailCheckCodeRequest $request) {
        $update = UserUpdate::where(['user_id' => auth()->id(), 'type' => 'email', 'code' => $request->code])->first();
        if (!$update) {
            return Responder::error(trans('auth.code_invalid'));
        }
        auth()->user()->update(['email' => $update->email]);
        $update->delete();
        return Responder::success([], ['message' => __('apis.success')]);
    }

    public function deleteAccount() {
        // if there any delete conditions write it here
        auth()->user()->delete();
        return Responder::success([], ['message' => __('auth.account_deleted')]);
    }

}


