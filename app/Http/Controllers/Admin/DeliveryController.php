<?php
namespace App\Http\Controllers\Admin;

use App\Jobs\Notify;
use App\Models\City;
use App\Models\User;
use App\Jobs\SendSms;
use App\Models\Order;
use App\Mail\SendMail;
use App\Models\Region;
use App\Traits\Report;
use App\Models\Country;
use App\Models\Complaint;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use App\Imports\ClientImport;
use App\Notifications\BlockUser;
use App\Notifications\NotifyUser;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Services\TransactionService;
use Illuminate\Support\Facades\Mail;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Requests\Admin\Client\Store;
use App\Http\Requests\Admin\Client\Update;
use Illuminate\Support\Facades\Notification;
use App\Http\Requests\Admin\Client\NotifyRequest;
use App\Http\Requests\Admin\Client\BalanceRequest;

class DeliveryController extends Controller
{

    public function index($id = null)
    {
        if (request()->ajax()) {
            $rows = User::search(request()->searchArray)->where('type', 'delivery')->paginate(30);
            $html = view('admin.deliveries.table', compact('rows'))->render();
            return response()->json(['html' => $html]);
        }
        return view('admin.deliveries.index');
    }

    public function create()
    {
        $regions = Region::all();
        $cities  = []; // Initially empty, will be populated via AJAX

        // Get all countries from database (not just supported ones)
        $countries = Country::orderBy('name', 'ASC')->get();

        // If no countries in database, create a comprehensive list
        if ($countries->isEmpty()) {
            $countries = $this->getAllCountryCodes();
        }
        return view('admin.deliveries.create', get_defined_vars());
    }

    public function store(Store $request)
    {
        User::create($request->validated());
        Report::addToLog('  اضافه مستخدم');
        return response()->json(['url' => route('admin.deliveries.index')]);
    }

    public function edit($id)
    {
        $row = User::findOrFail($id);
        $regions = Region::all();

        $cities = [];
        if ($row->region_id) {
            $cities = City::where('region_id', $row->region_id)->get();
        }
        // Get all countries from database (not just supported ones)
        $countries = Country::orderBy('name', 'ASC')->get();

        // If no countries in database, create a comprehensive list
        if ($countries->isEmpty()) {
            $countries = $this->getAllCountryCodes();
        }

        return view('admin.deliveries.edit', get_defined_vars());
    }

    public function update(Update $request, $id)
    {
        $user = User::findOrFail($id)->update($request->validated());
        Report::addToLog('  تعديل مستخدم');
        return response()->json(['url' => route('admin.deliveries.index')]);
    }

    /** public function Update Balance **/
    public function updateBalance(BalanceRequest $request)
    {
        $user   = User::findOrFail($request->user_id);
        $amount = convert2english($request->balance);
        DB::beginTransaction();
        try {
            if ($amount > 0) {
                (new TransactionService)->adminAddtoUserWallet($user, $amount);
            } elseif ($amount < 0) {
                (new TransactionService)->adminCutFromUserWallet($user, $amount);
            }
            DB::commit();
        } catch (\Exception $e) {
            DB::rollback();
        }

        return redirect()->back()->with('success', __('admin.update_successfullay'));
    }

    // public function show($id)
    // {
    //     $row                 = User::with('city')->findOrFail($id);
    //     $supported_countries = SiteSetting::where('key', 'countries')->first()->value ?? '';
    //     $supported_countries = json_decode($supported_countries);
    //     $countries           = Country::whereIn('id', $supported_countries)->orderBy('id', 'ASC')->get();
    //     return view('admin.deliveries.show', get_defined_vars());
    // }

    public function show($id) {
        $row = User::with('city')->findOrFail($id);

        $supported_countries = SiteSetting::where('key','countries')->first()->value ?? '';
        $supported_countries = json_decode($supported_countries);

        $countries = Country::whereIn('id', $supported_countries)->orderBy('id','ASC')->get();

        if (! $countries->where('key', $row->country_code)->count()) {
            $extra_country = Country::where('key', $row->country_code)->first();
            if ($extra_country) {
                $countries->push($extra_country);
            }
        }

        return view('admin.deliveries.show', get_defined_vars());
    }

    public function showfinancial($id)
    {
        $complaints = Complaint::where('user_id', $id)->paginate(10);
        return view('admin.complaints.user_complaints', ['complaints' => $complaints]);
    }

    public function showorders($id)
    {
        $orders = Order::where('delivery_id', $id)->paginate(10);
        return view('admin.deliveries.orders', ['orders' => $orders]);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id)->delete();
        Report::addToLog('  حذف مستخدم');
        return response()->json(['id' => $id]);
    }

    public function block(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->update(['is_blocked' => ! $user->is_blocked]);
        Notification::send($user, new BlockUser($request->all()));
        return response()->json(['message' => $user->refresh()->is_blocked == 1 ? __('admin.client_blocked') : __('admin.client_unblocked')]);
    }

    public function activate(Request $request)
    {
        $user = User::findOrFail($request->id);
        $user->update(['active' => ! $user->active]);
        return response()->json(['message' => $user->refresh()->active == 1 ? __('admin.client_activated') : __('admin.client_deactivated')]);
    }

    public function notify(NotifyRequest $request)
    {
        if ($request->notify == 'notify') {
            if ('all' == $request->id) {
                $deliveries = User::where('type', 'delivery')->latest()->get();
            } else {
                $deliveries = User::findOrFail($request->id);
            }
            Notification::send($deliveries, new NotifyUser($request->all()));
        } elseif ($request->notify == 'email') {
            if ('all' == $request->id) {
                $mails = User::where('type', 'delivery')->where('email', '!=', null)->get()->pluck('email')->toArray();
            } else {
                $mails = User::findOrFail($request->id)->email;
            }
            Mail::to($mails)->send(new SendMail(['title' => 'اشعار اداري', 'message' => $request->message]));
        } elseif ($request->notify == 'sms') {
            if ('all' == $request->id) {
                $phones = User::where('phone', '!=', null)->get()->pluck('phone')->toArray();
                dispatch(new SendSms($phones, $request->body));
            } else {
                $phone = User::findOrFail($request->id)->full_phone;
                dispatch(new SendSms($phone, $request->body));
            }
        }
        return response()->json();
    }

    public function destroyAll(Request $request)
    {
        $requestIds = json_decode($request->data);

        foreach ($requestIds as $id) {
            $ids[] = $id->id;
        }
        if (User::whereIntegerInRaw('id', $ids)->get()->each->delete()) {
            Report::addToLog('  حذف العديد من المستخدمين');
            return response()->json('success');
        } else {
            return response()->json('failed');
        }
    }

    public function importFile(Request $request)
    {
        Excel::import(new ClientImport, request()->file('file'));
        Report::addToLog(' رفع ملف بالعملاء');
        return response()->json(['url' => route('admin.deliveries.index')]);
    }
}
