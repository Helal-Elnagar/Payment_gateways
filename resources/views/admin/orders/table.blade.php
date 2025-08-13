<div class="position-relative">
    {{-- table loader  --}}
    <div class="table_loader" style="display: none;">
        {{ __('admin.loading') }}
    </div>
    {{-- table loader  --}}

    {{-- table content --}}
 <table class="table" id="tab">
    <thead>
        <tr>
            <th>{{ __('admin.order_num') }}</th>
            <th>{{ __('admin.user') }}</th>
            <th>{{ __('admin.status') }}</th>
            <th>{{ __('admin.final_total') }}</th>
            <th>{{ __('admin.control') }}</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($orders as $order)
            <tr>
                <td>{{ $order->id }}</td>
                <td>{{ $order->user ? $order->user->name : '-' }}</td>
                         <td>{{ __('order.'.$order->status) }}</td>

                <td>{{ number_format($order->final_total, 2) }}</td>
                <td class="order-action">
                  <a href="{{ route('admin.orders.show', ['id' => $order->id]) }}" class="btn btn-warning btn-sm">
 {{ __('admin.show') }}                        </a>
                    {{-- <a href="{{ route('admin.orders.edit', ['order' => $order->id]) }}" class="btn btn-primary btn-sm">
                        <i class="feather icon-edit"></i> {{ __('admin.edit') }}
                    </a> --}}
                    {{-- <button class="delete-row btn btn-danger btn-sm" data-url="{{ url('admin/orders/' . $order->id) }}">
                        <i class="feather icon-trash"></i> {{ __('admin.delete') }}
                    </button> --}}
                        </a>

                </td>
            </tr>
        @endforeach
    </tbody>
</table>


    {{-- no data found div --}}
    @if ($orders->count() == 0)
        <div class="d-flex flex-column w-100 align-center mt-4">
            <img src="{{ asset('admin/app-assets/images/pages/404.png') }}" alt="">
            <span class="mt-2" style="font-family: cairo">{{ __('admin.there_are_no_matches_matching') }}</span>
        </div>
    @endif
    {{-- no data found div --}}

</div>

{{-- pagination links div --}}
@if ($orders->count() > 0 && $orders instanceof \Illuminate\Pagination\AbstractPaginator )
    <div class="d-flex justify-content-center mt-3">
        {{ $orders->links() }}
    </div>
@endif
{{-- pagination links div --}}
