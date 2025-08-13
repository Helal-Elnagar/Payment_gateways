@extends('admin.layout.master')

@section('css')
<style>
    .rating .fa-star {
        font-size: 18px;
        margin-right: 2px;
    }

    .badge {
        font-size: 0.875em;
        padding: 0.375rem 0.75rem;
    }

    .table-success th,
    .table-success td {
        background-color: #d4edda !important;
        border-color: #c3e6cb !important;
    }

    .card-header h4 {
        margin-bottom: 0;
        color: #495057;
    }

    .card {
        box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        border: 1px solid rgba(0, 0, 0, 0.125);
    }

    #map {
        border: 2px solid #dee2e6;
    }

    .gm-style-iw {
        max-width: 300px !important;
    }

    .gm-style-iw-d {
        overflow: hidden !important;
    }
</style>
@endsection

@section('content')
<section id="order-details">
    <!-- Order Items Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.order_items') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead></thead>
                        <tr>
                            <th>{{ __('admin.product_name') }}</th>
                            <th>{{ __('admin.quantity') }}</th>
                            <th>{{ __('admin.price') }}</th>
                            <th>{{ __('admin.discount_price') }}</th>
                            <th>{{ __('admin.total') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($order->items as $item)
                            <tr>
                                <td>{{ $item->product_title ?? $item->product->title ?? __('admin.product_not_found') }}</td>
                                <td>{{ $item->quantity }}</td>
                                <td>{{ number_format($item->price, 2) }}</td>
                                <td>{{ $item->discount_price ? number_format($item->discount_price, 2) : '-' }}</td>
                                <td>{{ number_format($item->total, 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">{{ __('admin.no_items_found') }}</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Order Details Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.order_details') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>{{ __('admin.order_num') }}</th>
                            <td>{{ $order->id }}</td>
                        </tr>
                       
                        <tr>
                            <th>{{ __('admin.user') }}</th>
                            <td>{{ optional($order->user)->name }}</td>
                        </tr>

                        <tr>
                            <th>{{ __('admin.phone') }}</th>
                            <td>{{ optional($order->user)->phone }}</td>
                        </tr>

                        <tr>
                            <th>{{ __('admin.delivery') }}</th>
                            <td>{{ optional($order->delivery)->name ?? __('admin.not_assigned') }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.delivery_period') }}</th>
                            <td>{{ optional($order->deliveryPeriod)->description ?? __('admin.not_assigned') }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.status') }}</th>
                            <td>
                                <span class="badge badge-{{ $order->status == 'delivered' ? 'success' : ($order->status == 'cancelled' ? 'danger' : 'warning') }}">
                                    {{__('order.'.$order->status) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.pay_status') }}</th>
                            <td>
                                <span class="badge badge-{{ $order->pay_status == 2 ? 'success' : 'warning' }}">
                                    {{ $order->pay_status_text }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.payment_method') }}</th>
                            <td>{{ optional($order->paymentMethod)->name ?? '-' }}</td>
                        </tr>

                        <tr>
                            <th>{{ __('admin.notes') }}</th>
                            <td>{{ $order->notes }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.created_at') }}</th>
                            <td>{{ $order->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.updated_at') }}</th>
                            <td>{{ $order->updated_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Address Details Section -->
    @if($order->address)
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.address_details') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>{{ __('admin.full_name') }}</th>
                            <td>{{ $order->address->full_name }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.City') }}</th>
                            <td>{{ optional($order->address->city)->name ?? __('admin.not_specified') }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.neighborhood') }}</th>
                            <td>{{ $order->address->neighborhood ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.address') }}</th>
                            <td>{{ $order->address->address ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.building_number') }}</th>
                            <td>{{ $order->address->building_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.floor_number') }}</th>
                            <td>{{ $order->address->floor_number ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.phone') }}</th>
                            <td>{{ $order->address->phone ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.notes') }}</th>
                            <td>{{ $order->address->notes ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Financial Details Section -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.financial_details') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>{{ __('admin.total_products') }}</th>
                            <td>{{ number_format($order->total_products, 2) }}</td>
                        </tr>
                        @if($order->coupon)
                        <tr>
                            <th>{{ __('admin.coupon') }}</th>
                            <td>{{ $order->coupon->coupon_num }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.coupon_type') }}</th>
                            <td>{{ $order->coupon_type ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.coupon_value') }}</th>
                            <td>{{ $order->coupon_value ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.coupon_amount') }}</th>
                            <td>{{ number_format($order->coupon_amount, 2) }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>{{ __('admin.delivery_price') }}</th>
                            <td>{{ number_format($order->deliver_price, 2) }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.vat_amount') }}</th>
                            <td>{{ number_format($order->vat_amount, 2) }}</td>
                        </tr>
                        <tr class="table-success">
                            <th><strong>{{ __('admin.final_total') }}</strong></th>
                            <td><strong>{{ number_format($order->final_total, 2) }}</strong></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Rating Section -->
    @if($order->rating)
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.order_rating') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <tbody>
                        <tr>
                            <th>{{ __('admin.rating') }}</th>
                            <td>
                                <div class="rating">
                                    @for($i = 1; $i <= 5; $i++)
                                        <i class="fa fa-star {{ $i <= $order->rating->rate ? 'text-warning' : 'text-muted' }}"></i>
                                    @endfor
                                    <span class="ml-2">({{ $order->rating->rate }}/5)</span>
                                </div>
                            </td>
                        </tr>
                        @if($order->rating->note)
                        <tr>
                            <th>{{ __('admin.rating_note') }}</th>
                            <td>{{ $order->rating->note }}</td>
                        </tr>
                        @endif
                        <tr>
                            <th>{{ __('admin.rated_at') }}</th>
                            <td>{{ $order->rating->created_at->format('Y-m-d H:i:s') }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Reports Section -->
    @if($order->reports->count() > 0)
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.order_reports') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>{{ __('admin.reported_by') }}</th>
                            <th>{{ __('admin.report_note') }}</th>
                            <th>{{ __('admin.reported_at') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->reports as $report)
                            <tr>
                                <td>{{ optional($report->user)->name ?? __('admin.unknown_user') }}</td>
                                <td>{{ $report->note ?? '-' }}</td>
                                <td>{{ $report->created_at->format('Y-m-d H:i:s') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Additional Information Section -->
    @if($order->map_desc || $order->notes || $order->lat || $order->lng)
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="card-title">{{ __('admin.additional_information') }}</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <tbody>
                        @if($order->map_desc)
                        <tr>
                            <th>{{ __('admin.map_description') }}</th>
                            <td>{{ $order->map_desc }}</td>
                        </tr>
                        @endif
                        @if($order->notes)
                        <tr>
                            <th>{{ __('admin.notes') }}</th>
                            <td>{{ $order->notes }}</td>
                        </tr>
                        @endif
                        @if($order->lat && $order->lng)
                        <tr>
                            <th>{{ __('admin.coordinates') }}</th>
                            <td>{{ __('admin.lat') }}: {{ $order->lat }}, {{ __('admin.lng') }}: {{ $order->lng }}</td>
                        </tr>
                        <tr>
                            <th>{{ __('admin.location_map') }}</th>
                            <td>
                                <div id="map" style="height: 300px; width: 100%; border-radius: 8px;"></div>
                            </td>
                        </tr>
                        @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

    <!-- Back Button -->
    <div class="text-center mt-4">
        <a href="{{ url()->previous() }}" class="btn btn-warning">{{ __('admin.back') }}</a>
    </div>
</section>
@endsection

@section('js')
@if(($order->lat && $order->lng) || (optional($order->user)->lat && optional($order->user)->lng))
<script>
    function initMap() {
        // Order location coordinates
        const orderLocation = @json($order->lat && $order->lng ? ['lat' => floatval($order->lat), 'lng' => floatval($order->lng)] : null);
        // Client location coordinates
        const clientLocation = @json(optional($order->user)->lat && optional($order->user)->lng ? ['lat' => floatval(optional($order->user)->lat), 'lng' => floatval(optional($order->user)->lng)] : null);

        // Center map on order location if available, otherwise client location
        const mapCenter = orderLocation || clientLocation;
        const map = new google.maps.Map(document.getElementById("map"), {
            zoom: 15,
            center: mapCenter,
            mapTypeId: google.maps.MapTypeId.ROADMAP,
        });

        // Order marker
        if (orderLocation) {
            const orderMarker = new google.maps.Marker({
                position: orderLocation,
                map: map,
                title: "{{ __('admin.order_location') }}",
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/red-dot.png',
                    scaledSize: new google.maps.Size(32, 32)
                }
            });
            const orderInfoWindow = new google.maps.InfoWindow({
                content: `
                    <div style=\"padding: 10px;\">
                        <h6><strong>{{ __('admin.order_num') }}: {{ $order->order_num }}</strong></h6>
                        <p><strong>{{ __('admin.user') }}:</strong> {{ optional($order->user)->name }}</p>
                        @if($order->address)
                        <p><strong>{{ __('admin.address') }}:</strong> {{ $order->address->full_name }}</p>
                        @endif
                        @if($order->map_desc)
                        <p><strong>{{ __('admin.map_description') }}:</strong> {{ $order->map_desc }}</p>
                        @endif
                        <p><strong>{{ __('admin.coordinates') }}:</strong> {{ $order->lat }}, {{ $order->lng }}</p>
                        <div class=\"mt-2\">
                            <a href=\"https://www.google.com/maps/dir/?api=1&destination={{ $order->lat }},{{ $order->lng }}\"
                               target=\"_blank\" class=\"btn btn-sm btn-primary\">
                                <i class=\"fa fa-directions\"></i> {{ __('admin.get_directions') }}
                            </a>
                        </div>
                    </div>
                `
            });
            orderMarker.addListener("click", () => {
                orderInfoWindow.open(map, orderMarker);
            });
            orderInfoWindow.open(map, orderMarker);
        }

        // Client marker
        if (clientLocation) {
            const clientMarker = new google.maps.Marker({
                position: clientLocation,
                map: map,
                title: "{{ __('admin.client_location') }}",
                icon: {
                    url: 'https://maps.google.com/mapfiles/ms/icons/blue-dot.png',
                    scaledSize: new google.maps.Size(32, 32)
                }
            });
            const clientInfoWindow = new google.maps.InfoWindow({
                content: `
                    <div style=\"padding: 10px;\">
                        <h6><strong>{{ __('admin.client_location') }}</strong></h6>
                        <p><strong>{{ __('admin.user') }}:</strong> {{ optional($order->user)->name }}</p>
                        <p><strong>{{ __('admin.coordinates') }}:</strong> ${clientLocation.lat}, ${clientLocation.lng}</p>
                    </div>
                `
            });
            clientMarker.addListener("click", () => {
                clientInfoWindow.open(map, clientMarker);
            });
        }
    }

    // Initialize map when page loads
    window.onload = function() {
        initMap();
    };
</script>

<!-- Load Google Maps API -->
<script async defer
    src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCLl3SFyMxsN0v6TndFyXFs6c6EJRQCQYU&callback=initMap">
</script>
@endif
@endsection
