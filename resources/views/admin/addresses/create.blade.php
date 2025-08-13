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

                        <form method="POST" action="{{ route('admin.addresses.store') }}" class="form form-horizontal" novalidate>
                            @csrf
                            <div class="form-body">
                                <div class="row">

                                    {{-- Full Name --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.full_name') }}</label>
                                            <input type="text" name="full_name" class="form-control" value="{{ old('full_name') }}">
                                            @error('full_name')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Notes --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.notes') }}</label>
                                            <textarea name="notes" class="form-control" rows="3">{{ old('notes') }}</textarea>
                                            @error('notes')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- User Select --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.user') }}</label>
                                            <select name="user_id" class="form-control select2">
                                                <option value="">{{ __('admin.select_user') }}</option>
                                                @foreach (\App\Models\User::all() as $user)
                                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                                        {{ $user->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('user_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- City Select --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.city') }}</label>
                                            <select name="city_id" class="form-control select2">
                                                <option value="">{{ __('admin.select_city') }}</option>
                                                @foreach (\App\Models\City::all() as $city)
                                                    <option value="{{ $city->id }}" {{ old('city_id') == $city->id ? 'selected' : '' }}>
                                                        {{ $city->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            @error('city_id')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Address Type --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.address_type') }}</label>
                                            <select name="type" class="form-control">
                                                <option value="">{{ __('admin.choose') }}</option>
                                                <option value="home" {{ old('type') == 'home' ? 'selected' : '' }}>{{ __('admin.home') }}</option>
                                                <option value="work" {{ old('type') == 'work' ? 'selected' : '' }}>{{ __('admin.work') }}</option>
                                                <option value="mosque" {{ old('type') == 'mosque' ? 'selected' : '' }}>{{ __('admin.mosque') }}</option>
                                                <option value="school" {{ old('type') == 'school' ? 'selected' : '' }}>{{ __('admin.school') }}</option>
                                            </select>
                                            @error('type')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Address --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.address') }}</label>
                                            <input type="text" name="address" class="form-control" value="{{ old('address') }}">
                                            @error('address')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Neighborhood --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.neighborhood') }}</label>
                                            <input type="text" name="neighborhood" class="form-control" value="{{ old('neighborhood') }}">
                                            @error('neighborhood')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Building Number --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.building_number') }}</label>
                                            <input type="text" name="building_number" class="form-control" value="{{ old('building_number') }}">
                                            @error('building_number')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Floor Number --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.floor_number') }}</label>
                                            <input type="text" name="floor_number" class="form-control" value="{{ old('floor_number') }}">
                                            @error('floor_number')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Latitude --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.latitude') }}</label>
                                            <input type="text" name="latitude" class="form-control" value="{{ old('latitude') }}">
                                            @error('latitude')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Longitude --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.longitude') }}</label>
                                            <input type="text" name="longitude" class="form-control" value="{{ old('longitude') }}">
                                            @error('longitude')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Phone --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.phone') }}</label>
                                            <input type="text" name="phone" class="form-control" value="{{ old('phone') }}">
                                            @error('phone')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Is Default --}}
                                    <div class="col-md-6 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.Default Title') }}</label>
                                            <select name="is_default" class="form-control">
                                                <option value="0" {{ old('is_default') == '0' ? 'selected' : '' }}>{{ __('admin.no') }}</option>
                                                <option value="1" {{ old('is_default') == '1' ? 'selected' : '' }}>{{ __('admin.yes') }}</option>
                                            </select>
                                            @error('is_default')
                                                <small class="text-danger">{{ $message }}</small>
                                            @enderror
                                        </div>
                                    </div>

                                    {{-- Submit --}}
                                    <div class="col-12 d-flex justify-content-center mt-3">
                                        <button type="submit" class="btn btn-primary">{{ __('admin.add') }}</button>
                                        <a href="{{ url()->previous() }}" class="btn btn-outline-warning ml-2">{{ __('admin.back') }}</a>
                                    </div>

                                </div>
                            </div>
                        </form>

                    </div> <!-- card-body -->
                </div> <!-- card-content -->
            </div> <!-- card -->
        </div> <!-- col -->
    </div> <!-- row -->
</section>
@endsection

@section('js')
    <script src="{{ asset('admin/app-assets/vendors/js/forms/validation/jqBootstrapValidation.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/forms/validation/form-validation.js') }}"></script>
    <script src="{{ asset('admin/app-assets/vendors/js/extensions/sweetalert2.all.min.js') }}"></script>
    <script src="{{ asset('admin/app-assets/js/scripts/extensions/sweet-alerts.js') }}"></script>
@endsection
