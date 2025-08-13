<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Address\Store;
use App\Http\Requests\Admin\Address\Update;
use App\Models\Address;
use App\Traits\Report;

class AddressController extends Controller
{
    public function index($id = null)
    {
        if (request()->ajax()) {
            $addresses = Address::search(request()->searchArray)->paginate(10);
            $html = view('admin.addresses.table', compact('addresses'))->render();
            return response()->json(['html' => $html]);
        }
        return view('admin.addresses.index');
    }

    public function create()
    {
        return view('admin.addresses.create');
    }

    public function store(Store $request)
    {
        $address = Address::create($request->validated());

        // Log success
        Report::addToLog('إضافة عنوان');

    return redirect()->route('admin.addresses.index')->with('success', 'تم الإضافة بنجاح');
    }

    public function edit($id)
    {
        $address = Address::findOrFail($id);
        return view('admin.addresses.edit', ['address' => $address]);
    }

    public function update(Update $request, $id)
    {
        $address = Address::findOrFail($id);
        $address->update($request->validated());

        // Report::addToLog('تعديل عنوان');

    return redirect()->route('admin.addresses.index')->with('success', 'تم التعديل بنجاح');
    }

    public function show($id)
    {
        $address = Address::findOrFail($id);
        return view('admin.addresses.show', ['address' => $address]);
    }

    public function destroy($id)
    {
        $adress = Address::findOrFail($id)->delete();
        Report::addToLog('  حذف عنوان') ;
        return response()->json(['id' =>$id]);
    }


    public function destroyAll(Request $request)
    {
        $requestIds = json_decode($request->data);

        foreach ($requestIds as $id) {
            $ids[] = $id->id;
        }

        if (Address::whereIntegerInRaw('id', $ids)->get()->each->delete()) {
            Report::addToLog('حذف العديد من العناوين');
            return response()->json('success');
        } else {
            return response()->json('failed');
        }
    }
}
