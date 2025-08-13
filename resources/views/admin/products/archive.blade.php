@extends('admin.layout.master')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/extensions/sweetalert2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/index_page.css')}}">
@endsection

@section('content')

<x-admin.table 
    datefilter="true" 
    order="true" 
    extrabuttons="true"
    :searchArray="[
        'title' => [
            'input_type' => 'text' , 
            'input_name' => __('admin.title') , 
        ] ,
        'is_active' => [
            'input_type' => 'select' , 
            'rows'       => [
              '1' => [
                'name' => __('admin.active') , 
                'id' => 1 , 
              ],
              '2' => [
                'name' => __('admin.inactive') , 
                'id' => 0 , 
              ],
            ] , 
            'input_name' => __('admin.active')  , 
        ] ,
     
    ]" 
>

    <x-slot name="extrabuttonsdiv">
        <a href="{{ route('admin.products.index') }}" class="btn bg-gradient-primary mr-1 mb-1 waves-effect waves-light">
            <i class="feather icon-list"></i> {{ __('admin.active_products') }}
        </a>
    </x-slot>

    <x-slot name="tableContent">
        <div class="table_content_append card">
            {{-- table content will appends here  --}}
        </div>
    </x-slot>
</x-admin.table>

    
@endsection

@section('js')

    <script src="{{asset('admin/app-assets/vendors/js/extensions/sweetalert2.all.min.js')}}"></script>
    <script src="{{asset('admin/app-assets/js/scripts/extensions/sweet-alerts.js')}}"></script>
    @include('admin.shared.restoreOne')
    @include('admin.shared.forceDeleteOne')
    @include('admin.shared.filter_js' , [ 'index_route' => url('admin/products/archive')])
@endsection
