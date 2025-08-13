@extends('admin.layout.master')

@section('css')
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/css-rtl/plugins/forms/validation/form-validation.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/extensions/sweetalert2.min.css')}}">
    <link rel="stylesheet" type="text/css" href="{{asset('admin/app-assets/vendors/css/forms/select/select2.min.css')}}">
    <style>
        input[type="date"]::-webkit-calendar-picker-indicator {
            position: absolute;
            right: 10px;
            top: 10px;
        }
    </style>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.gifts.store') }}" class="store form-horizontal" novalidate>
    <section id="multiple-column-form">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-content">
                        <div class="card-body">
                            @csrf
                            <div class="form-body">
                                <div class="row">

                                    {{-- Orders Count --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label for="orders_count">{{ __('admin.orders_count') }}</label>
                                            <input type="number" id="orders_count" class="form-control" name="orders_count" min="1" placeholder="{{ __('admin.orders_count') }}" required>
                                            @error('orders_count')
                                                <small class="text-danger d-block mt-1">{{ __('admin.orders_count_required') }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Month --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group position-relative">
                                            <label for="month">{{ __('admin.month') }}</label>
                                            <input type="date" id="month" class="form-control" name="month" required>
                                            @error('month')
                                                <small class="text-danger d-block mt-1">{{ __('admin.month_required') }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Coupon --}}
                                    <div class="col-md-6 col-6">
                                        <div class="form-group">
                                            <label for="coupon_id">{{ __('admin.coupon') }}</label>
                                            <select name="coupon_id" id="coupon_id" class="form-control select2" required>
                                                <option value="">{{ __('admin.choose') }}</option>
                                                @foreach($coupons as $coupon)
                                                    <option value="{{ $coupon->id }}">{{ $coupon->coupon_num }} ({{ $coupon->discount }}{{ $coupon->type == 'ratio' ? '%' : ' ' . __('admin.currency') }})</option>
                                                @endforeach
                                            </select>
                                            @error('coupon_id')
                                                <small class="text-danger d-block mt-1">{{ __('admin.coupon_required') }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Is Active --}}
                                   <div class="col-md-6 col-6">
    <div class="form-group">
        <label for="is_active">{{ __('admin.is_active') }}</label>
        <div class="custom-control custom-switch">
            <!-- hidden input to ensure value is always sent -->
            <input type="hidden" name="is_active" value="0">
            
            <!-- actual toggle checkbox -->
            <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1"
                {{ old('is_active') ? 'checked' : '' }}>
            <label class="custom-control-label" for="is_active"></label>
        </div>
        @error('is_active')
            <small class="text-danger d-block mt-1">{{ __('admin.activation_required') }}</small>
        @enderror
    </div>
</div>


                                    <div class="col-12">
                                        <button type="submit" class="btn btn-primary mr-1 mb-1 waves-effect waves-light">{{ __('admin.add') }}</button>
                                        <a href="{{ route('admin.gifts.index') }}" class="btn btn-outline-warning mr-1 mb-1 waves-effect waves-light">{{ __('admin.back') }}</a>
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</form>
@endsection

@section('js')
    <script src="{{ asset('admin/app-assets/vendors/js/forms/validation/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/forms/validation/form-validation.js') }}"></script>
    <script src="{{ asset('admin/app-assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/extensions/sweet-alerts.js') }}"></script>
    <script src="{{ asset('admin/app-assets/vendors/js/forms/select/select2.full.min.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/forms/select/form-select2.js') }}"></script>

    <script>
        $(document).ready(function () {
            $('#coupon_id').select2({
                placeholder: "{{ __('admin.choose') }}",
                allowClear: true,
                width: '100%',
                dir: "{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}"
            });

            $('.select2-container').css({
                'direction': "{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}",
                'text-align': "{{ app()->getLocale() == 'ar' ? 'right' : 'left' }}"
            });
        });
    </script>
@endsection
