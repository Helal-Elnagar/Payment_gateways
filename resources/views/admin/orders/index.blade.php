@extends('admin.layout.master')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/app-assets/vendors/css/extensions/sweetalert2.min.css') }}">
    <link rel="stylesheet" type="text/css" href="{{ asset('admin/index_page.css') }}">
@endsection

@section('content')

<x-admin.table
    datefilter="true"
    order="true"
    extrabuttons="true"
    :searchArray="[
        'order_num' => [
            'input_type' => 'text',
            'input_name' => __('admin.order_num'),
        ],
        'user_name' => [
            'input_type' => 'text',
            'input_name' => __('admin.user_name'),
        ],
        'status' => [
            'input_type' => 'select',
            'rows'    => [
                'new' => [
                    'name' => __('order.status_new'),
                    'id'   => 'new',
                ],
                'accepted' => [
                    'name' => __('order.status_accepted'),
                    'id'   => 'accepted',
                ],
                'in_progress' => [
                    'name' => __('order.status_in_progress'),
                    'id'   => 'in_progress',
                ],
                'delivered' => [
                    'name' => __('order.status_delivered'),
                    'id'   => 'delivered',
                ],
                'cancelled' => [
                    'name' => __('order.status_cancelled'),
                    'id'   => 'cancelled',
                ],
                'reported'=> [
                    'name' => __('order.status_reported'),
                    'id'   => 'reported',
                ],
            ],
            'input_name' => __('admin.status'),
        ],
        'pay_status' => [
            'input_type' => 'select',
            'rows'    => [
                '0' => [
                    'name' => __('order.pay_status_pending'),
                    'id'   => 0,
                ],
                '1' => [
                    'name' => __('order.pay_status_downpayment'),
                    'id'   => 1,
                ],
                '2' => [
                    'name' => __('order.pay_status_returned'),
                    'id'   => 2,
                ],

            ],
            'input_name' => __('admin.pay_status'),
        ],
    ]"
>
    <x-slot name="extrabuttonsdiv">
        {{-- أزرار إضافية هنا --}}
    </x-slot>

    <x-slot name="tableContent">
        <div class="table_content_append card">
            {{-- @include('admin.orders.table') --}}
        </div>
    </x-slot>
</x-admin.table>


@endsection

@section('js')

    <script src="{{ asset('admin/app-assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/extensions/sweet-alerts.js') }}"></script>
    @include('admin.shared.filter_js', ['index_route' => url('admin/orders')])
@endsection
