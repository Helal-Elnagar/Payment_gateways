@extends('admin.layout.master')

@section('content')
<section id="multiple-column-form">
    <div class="row match-height">
        <div class="col-12">
            <div class="card">
                <div class="card-content">
                    <div class="card-body">
                        <form class="show form-horizontal">
                            <div class="form-body">
                                <div class="row">

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.full_name') }}</label>
                                            <input type="text" name="full_name" value="{{ $address->full_name }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.city') }}</label>
                                            <input type="text" name="city_id" value="{{ $address->city->name ?? '-' }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.user') }}</label>
                                            <input type="text" name="user_id" value="{{ $address->user->name ?? '-' }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.neighborhood') }}</label>
                                            <input type="text" name="neighborhood" value="{{ $address->neighborhood }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.type') }}</label>
                                            <input type="text" name="type" value="{{ __('admin.' . $address->type) }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.address') }}</label>
                                            <input type="text" name="address" value="{{ $address->address }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.building_number') }}</label>
                                            <input type="text" name="building_number" value="{{ $address->building_number }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.floor_number') }}</label>
                                            <input type="text" name="floor_number" value="{{ $address->floor_number }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.latitude') }}</label>
                                            <input type="text" name="latitude" value="{{ $address->latitude }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.longitude') }}</label>
                                            <input type="text" name="longitude" value="{{ $address->longitude }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.phone') }}</label>
                                            <input type="text" name="phone" value="{{ $address->phone }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-4 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.Default Title') }}</label>
                                            <input type="text" name="is_default" value="{{ $address->is_default ? __('admin.yes') : __('admin.no') }}" class="form-control" disabled>
                                        </div>
                                    </div>

                                    <div class="col-md-12 col-12">
                                        <div class="form-group">
                                            <label>{{ __('admin.notes') }}</label>
                                            <textarea name="notes" class="form-control" rows="3" disabled>{{ $address->notes }}</textarea>
                                        </div>
                                    </div>

                                    <div class="col-12 d-flex justify-content-center mt-3">
                                        <a href="{{ url()->previous() }}" class="btn btn-outline-warning mr-1 mb-1">{{ __('admin.back') }}</a>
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
<script>
    $('.show input').attr('disabled', true);
    $('.show textarea').attr('disabled', true);
    $('.show select').attr('disabled', true);
</script>
@endsection
