<div class="position-relative">
    {{-- table loader  --}}
    <div class="table_loader" style="display: none;">
        {{__('admin.loading')}}
    </div>
    {{-- table loader  --}}

    {{-- table content --}}
    <table class="table " id="tab">
        <thead>
            <tr>
                <th>{{__('admin.image')}}</th>
                <th>{{__('admin.title')}}</th>
                <th>{{__('admin.price')}}</th>
                <th>{{__('admin.discount_price')}}</th>
                <th>{{__('admin.stock')}}</th>
                <th>{{__('admin.category')}}</th>
                <th>{{__('admin.is_active')}}</th>
                <th>{{__('admin.deleted_at')}}</th>
                <th>{{__('admin.control')}}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr class="delete_row">
                    <td><img src="{{$product->image}}" width="30px" height="30px" alt=""></td>
                    <td>{{ $product->getTranslations('title')[app()->getLocale()] ?? $product->getTranslations('title')[array_key_first($product->getTranslations('title'))] }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->discount_price ?? '-' }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->category ? $product->category->name : __('admin.no_category') }}</td>
                    <td>
                        @if ($product->is_active)
                        <span class="btn btn-sm round btn-outline-success">
                            {{ __('admin.active') }} <i class="la la-check font-medium-2"></i>
                        </span>
                        @else
                        <span class="btn btn-sm round btn-outline-danger">
                            {{ __('admin.inactive') }} <i class="la la-close font-medium-2"></i>
                        </span>
                        @endif
                    </td>
                    <td>{{ $product->deleted_at ? $product->deleted_at->format('Y-m-d H:i') : '-' }}</td>

                    <td class="product-action">
                        <span class="restore-row btn btn-success btn-sm" data-url="{{ route('admin.products.restore', $product->id) }}">
                            <i class="feather icon-refresh-cw"></i>{{ __('admin.restore') }}
                        </span>
                        <span class="force-delete-row btn btn-danger btn-sm" data-url="{{ route('admin.products.forceDelete', $product->id) }}">
                            <i class="feather icon-trash-2"></i>{{ __('admin.force_delete') }}
                        </span>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
    {{-- table content --}}
    {{-- no data found div --}}
    @if ($products->count() == 0)
        <div class="d-flex flex-column w-100 align-center mt-4">
            <img src="{{asset('admin/app-assets/images/pages/404.png')}}" alt="">
            <span class="mt-2" style="font-family: cairo">{{__('admin.no_archived_products')}}</span>
        </div>
    @endif
    {{-- no data found div --}}

</div>
{{-- pagination  links div --}}
@if ($products->count() > 0 && $products instanceof \Illuminate\Pagination\AbstractPaginator )
    <div class="d-flex justify-content-center mt-3">
        {{$products->links()}}
    </div>
@endif
{{-- pagination  links div --}}
