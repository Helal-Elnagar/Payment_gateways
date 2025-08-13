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
                <th>
                    <label class="container-checkbox">
                        <input type="checkbox" value="value1" name="name1" id="checkedAll">
                        <span class="checkmark"></span>
                    </label>
                </th>
                <th>{{__('admin.image')}}</th>
                <th>{{__('admin.title')}}</th>
                <th>{{__('admin.price')}}</th>
                <th>{{__('admin.discount_price')}}</th>
                <th>{{__('admin.stock')}}</th>
                <th>{{__('admin.category')}}</th>
                <th>{{__('admin.is_active')}}</th>
                <th>{{__('admin.control')}}</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr class="delete_row">
                    <td class="text-center">
                        <label class="container-checkbox">
                        <input type="checkbox" class="checkSingle" id="{{ $product->id }}">
                        <span class="checkmark"></span>
                        </label>
                    </td>
                    <td><img src="{{$product->image}}" width="30px" height="30px" alt=""></td>
                    <td>{{ $product->getTranslations('title')[app()->getLocale()] ?? $product->getTranslations('title')[array_key_first($product->getTranslations('title'))] }}</td>
                    <td>{{ $product->price }}</td>
                    <td>{{ $product->discount_price ?? '-' }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->category ? $product->category->name : __('admin.no_category') }}</td>
                    <td>
                        {!! toggleBooleanView($product , route('admin.model.active' , ['model' =>'Product' , 'id' => $product->id , 'action' => 'is_active'])) !!}
                    </td>

                    <td class="product-action">
                        <span class="text-primary"><a href="{{ route('admin.products.show', ['id' => $product->id]) }}" class="btn btn-warning btn-sm"><i class="feather icon-eye"></i> {{ __('admin.show') }}</a></span>
                        <span class="action-edit text-primary"><a href="{{ route('admin.products.edit', ['id' => $product->id]) }}" class="btn btn-primary btn-sm"><i class="feather icon-edit"></i>{{ __('admin.edit') }}</a></span>
                        <span class="delete-row btn btn-danger btn-sm" data-url="{{ url('admin/products/' . $product->id) }}"><i class="feather icon-trash"></i>{{ __('admin.delete') }}</span>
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
            <span class="mt-2" style="font-family: cairo">{{__('admin.there_are_no_matches_matching')}}</span>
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

