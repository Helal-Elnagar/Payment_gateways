<?php

namespace App\Http\Controllers\Site;

use App\Models\City;
use App\Models\Plan;
use App\Models\IntroFqs;
use App\Models\IntroSlider;
use App\Models\IntroSocial;
use App\Models\SiteSetting;
use App\Models\ClientReview;
use App\Models\IntroHowWork;
use App\Models\IntroService;
use Illuminate\Http\Request;
use App\Models\IntroMessages;
use App\Models\IntroPartener;
use App\Models\IntroFqsCategory;
use App\Services\SettingService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Site\sendMessageRequest;

class IntroController extends Controller
{
    public function index()
    {
        $about = SiteSetting::where(['key' => 'intro_about_' . lang()])->first()->value;
        $fqs  = IntroFqs::all();
        $features = IntroService::take(6)->get();
        $fqsCategories = IntroFqsCategory::with('questions')->get();
        $clientReviews = ClientReview::all();
        $contacts = SiteSetting::whereIn('key', ['email', 'phone', 'whatsapp', 'cities'])->get(['id' , 'key', 'value']);
        $socials = IntroSocial::latest()->get();
        $cities = City::all();
        return view('intro_site.index',compact('about' , 'fqs' , 'features' , 'contacts' , 'socials' , 'cities', 'fqsCategories', 'clientReviews'));
    }



        public function about()
    {
        $locale = app()->getLocale();

        $about    = SiteSetting::where(['key' => 'intro_about_' . $locale])->first()->value;
        $contacts = SiteSetting::whereIn('key', ['email', 'phone', 'whatsapp'])->get(['id', 'key', 'value']);
        $socials  = IntroSocial::latest()->get();
        $cities   = City::all();
        return view('intro_site.parts.aboutDetails', compact('about', 'contacts', 'socials', 'cities'));

    }
        public function fqs()
    {
        $locale = app()->getLocale();

        $fqs           = IntroFqs::all();
        $contacts = SiteSetting::whereIn('key', ['email', 'phone', 'whatsapp'])->get(['id', 'key', 'value']);
        $socials  = IntroSocial::latest()->get();
        $cities   = City::all();
        return view('intro_site.parts.fqsDetails', compact('fqs', 'contacts', 'socials', 'cities'));

    }

         public function terms()
    {
        $locale = app()->getLocale();

        $terms    = SiteSetting::where(['key' => 'terms_' . $locale])->first()->value;
        $contacts = SiteSetting::whereIn('key', ['email', 'phone', 'whatsapp'])->get(['id', 'key', 'value']);
        $socials  = IntroSocial::latest()->get();
        $cities   = City::all();
        return view('intro_site.parts.terms', compact('terms', 'contacts', 'socials', 'cities'));

    }

     public function privacy()
    {
        $locale = app()->getLocale();

        $privacy    = SiteSetting::where(['key' => 'privacy_' . $locale])->first()->value;
        $contacts = SiteSetting::whereIn('key', ['email', 'phone', 'whatsapp'])->get(['id', 'key', 'value']);
        $socials  = IntroSocial::latest()->get();
        $cities   = City::all();
        return view('intro_site.parts.privacy', compact('privacy', 'contacts', 'socials', 'cities'));

    }


    public function sendMessage(sendMessageRequest $request)
    {
        IntroMessages::create($request->validated());
        return response()->json(['status' => 'done' , 'message' => __('intro_site.message_sent') ]) ;
    }

    

    /***************** change lang  *****************/
    public function SetLanguage($lang)
    {
        if ( in_array( $lang, [ 'ar', 'en' ] ) ) {

            if ( session() -> has( 'lang' ) )
                session() -> forget( 'lang' );

            session() -> put( 'lang', $lang );

        } else {
            if ( session() -> has( 'lang' ) )
                session() -> forget( 'lang' );

            session() -> put( 'lang', 'ar' );
        }

//        dd(session( 'lang' ));
        return back();
    }
}
