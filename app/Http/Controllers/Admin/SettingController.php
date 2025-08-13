<?php

namespace App\Http\Controllers\Admin;

// use Image ;
use App\Traits\Report;
use App\Models\SiteSetting;
use App\Models\Image;
use Illuminate\Http\Request;
use App\Services\SettingService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Cache;
use App\Models\Country ;

class SettingController extends Controller
{
    public function index(){
        $data = Cache::rememberForever('settings', function () {
            return SettingService::appInformations(SiteSetting::pluck('value', 'key'));
        });
        $countries = Country::orderBy('id','ASC')->get();
        return view('admin.settings.index',compact('data','countries'));
    }


    public function update(Request $request){
        Cache::forget('settings');
        foreach ($request->all() as $key => $val) {
            if (in_array($key, ['logo', 'fav_icon', 'default_user', 'intro_loader', 'intro_logo', 'about_image_2', 'about_image_1', 'login_background', 'profile_cover'])) {
                if ($request->hasFile($key)) {
                    $file = $request->file($key);
                    
                    if ($key == 'default_user') {
                        $name = 'default.png';
                        $path = 'storage/images/users/';
                    } else if ($key == 'no_data') {
                        $name = 'no_data.png';
                        $path = 'storage/images/';
                    } else {
                        $name = time() . rand(1000000, 9999999) . '.' . $file->getClientOriginalExtension();
                        $path = 'storage/images/settings/';
                    }
                    
                    // Save the file
                    $file->move($path, $name);
                    
                    // Update the setting
                    SiteSetting::updateOrCreate(
                        ['key' => $key],
                        ['key' => $key, 'value' => $name]
                    );
                }
            } else if ($val) {
                SiteSetting::updateOrCreate(
                    ['key' => $key],
                    ['key' => $key, 'value' => $val]
                );
            }
        }
    
        // Handle checkboxes
        SiteSetting::updateOrCreate(
            ['key' => 'is_production'],
            ['key' => 'is_production', 'value' => $request->has('is_production') ? 1 : 0]
        );
    
        SiteSetting::updateOrCreate(
            ['key' => 'registeration_availability'],
            ['key' => 'registeration_availability', 'value' => $request->has('registeration_availability') ? 1 : 0]
        );
    
        Cache::rememberForever('settings', function () {
            return SettingService::appInformations(SiteSetting::pluck('value', 'key'));
        });
            
        Report::addToLog('تعديل الاعدادت');
        return back()->with('success', 'تم الحفظ');
    }


    public function messageAll(Request $request,$type){

        $this->userRepo->messageAll($request->all(),$type);
        return back()->with('success','تم الارسال');
    }

    public function messageOne(Request $request,$type){

        $this->userRepo->messageOne($request->all(),$type);
        return back()->with('success','تم الارسال');
    }

    public function sendEmail(Request $request){

        $this->settingRepo->sendEmail($request->all());
        return back()->with('success','تم الارسال');
    }
}
