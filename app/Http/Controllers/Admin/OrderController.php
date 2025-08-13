<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\orders\Store;
use App\Http\Requests\Admin\orders\Update;
use App\Models\Order;
use App\Traits\Report;

class OrderController extends Controller
{
    use Report ;

    public function index($id = null)
    {

        if (request()->ajax()) {
            $orders = Order::search(request()->searchArray)->paginate(30);
            $html = view('admin.orders.table', compact('orders'))->render();
            return response()->json(['html' => $html]);
        }
        return view('admin.orders.index');
    }


    public function show($id)
    {
        $order = Order::findOrFail($id);
        return view('admin.orders.show', ['order' => $order]);
    }

}
