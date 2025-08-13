@extends('admin.layout.master')

@section('css')
    <link rel="stylesheet" href="{{ asset('admin/app-assets/css-rtl/plugins/forms/validation/form-validation.css') }}">
    <link rel="stylesheet" href="{{ asset('admin/app-assets/vendors/css/extensions/sweetalert2.min.css') }}">
@endsection

@section('content')
<section id="multiple-column-form">
    <div class="row match-height">
        <div class="col-12">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.addresses.update', $address->id) }}" class="form form-horizontal update" novalidate>
                            @csrf
                            @method('PUT')
                            <div class="form-body">
                                <div class="row">

                                    {{-- Full Name --}}
                                    <div class="col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.full_name') }}</label>
                                            <input type="text" name="full_name" class="form-control" value="{{ $address->full_name }}" placeholder="{{ __('admin.write') }} {{ __('admin.full_name') }}">
                                        </div>

                                        <div class="form-group">
                                            <label>{{ __('admin.notes') }}</label>
                                            <textarea name="notes" class="form-control" rows="3" placeholder="{{ __('admin.write') }} {{ __('admin.notes') }}">{{ $address->notes }}</textarea>
                                        </div>
                                    </div>

                                    {{-- User Select --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.user') }}</label>
                                            <select name="user_id" class="form-control select2" required>
                                                <option value="">{{ __('admin.select_user') }}</option>
                                                @foreach (\App\Models\User::all() as $user)
                                                    <option value="{{ $user->id }}" {{ $address->user_id == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- City Select --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.city') }}</label>
                                            <select name="city_id" class="form-control select2" required>
                                                <option value="">{{ __('admin.select_city') }}</option>
                                                @foreach (\App\Models\City::all() as $city)
                                                    <option value="{{ $city->id }}" {{ $address->city_id == $city->id ? 'selected' : '' }}>
                                                        {{ $city->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Type --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.address_type') }}</label>
                                            <select name="type" class="form-control select2" required>
                                                <option value="home" {{ $address->type == 'home' ? 'selected' : '' }}>{{ __('admin.home') }}</option>
                                                <option value="work" {{ $address->type == 'work' ? 'selected' : '' }}>{{ __('admin.work') }}</option>
                                                <option value="mosque" {{ $address->type == 'mosque' ? 'selected' : '' }}>{{ __('admin.mosque') }}</option>
                                                <option value="school" {{ $address->type == 'school' ? 'selected' : '' }}>{{ __('admin.school') }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    {{-- Address Info --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.address') }}</label>
                                            <input type="text" name="address" class="form-control" value="{{ $address->address }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.neighborhood') }}</label>
                                            <input type="text" name="neighborhood" class="form-control" value="{{ $address->neighborhood }}">
                                        </div>
                                    </div>

                                    {{-- Building & Floor --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.building_number') }}</label>
                                            <input type="text" name="building_number" class="form-control" value="{{ $address->building_number }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.floor_number') }}</label>
                                            <input type="text" name="floor_number" class="form-control" value="{{ $address->floor_number }}">
                                        </div>
                                    </div>

                                    {{-- Coordinates --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.latitude') }}</label>
                                            <input type="text" name="latitude" class="form-control" value="{{ $address->latitude }}">
                                        </div>
                                    </div>
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.longitude') }}</label>
                                            <input type="text" name="longitude" class="form-control" value="{{ $address->longitude }}">
                                        </div>
                                    </div>

                                    {{-- Phone --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.phone') }}</label>
                                            <input type="text" name="phone" class="form-control" value="{{ $address->phone }}">
                                        </div>
                                    </div>

                                    {{-- is_default --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.Default Title') }}</label>
                                            <select name="is_default" class="form-control">
                                                <option value="0" {{ $address->is_default == 0 ? 'selected' : '' }}>{{ __('admin.no') }}</option>
                                                <option value="1" {{ $address->is_default == 1 ? 'selected' : '' }}>{{ __('admin.yes') }}</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-center mt-3">
                                        <button type="submit" class="btn btn-success submit_button">{{ __('admin.update') }}</button>
                                        <a href="{{ url()->previous() }}" class="btn btn-outline-warning ml-2">{{ __('admin.back') }}</a>
                                    </div>

                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('js')
    <script src="{{ asset('admin/app-assets/vendors/js/forms/validation/jqBootstrapValidation.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/forms/validation/form-validation.js') }}"></script>
    <script src="{{ asset('admin/app-assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/extensions/sweet-alerts.js') }}"></script>

    @include('admin.shared.submitEditForm')
@endsection
