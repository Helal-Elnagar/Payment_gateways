<div class="position-relative">

    <div class="table_loader">
        {{ __('admin.loading') }}
    </div> 
   

    {{-- check if there are addresses --}}
    @if ($addresses->count() > 0)
        {{-- table content --}}
        <table class="table" id="tab">
            <thead>
                <tr>
                    <th>
                        <label class="container-checkbox">
                            <input type="checkbox" value="value1" name="name1" id="checkedAll">
                            <span class="checkmark"></span>
                        </label>
                    </th>
                    <th>{{ __('admin.full_name') }}</th> 
                    <th>{{ __('admin.phone') }}</th>
                    <th>{{ __('admin.address') }}</th>

                    
                    <th>{{ __('admin.control') }}</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($addresses as $address)
                    <tr class="delete_row">
                        <td class="text-center">
                            <label class="container-checkbox">
                                    <input type="checkbox" class="checkSingle" id="{{$address->id}}">
                                <span class="checkmark"></span>
                            </label>
                        </td>

                        <td>{{ $address->full_name }}</td>

                        <td>{{ $address->phone }}</td>
                        <td>{{ $address->address }}</td>
                    


                        <td class="address-action">
                            <a href="{{ route('admin.addresses.show', ['id' => $address->id]) }}"
                               class="btn btn-warning btn-sm">
                                <i class="feather icon-eye"></i> {{ __('admin.show') }}
                            </a>

                            <a href="{{ route('admin.addresses.edit', ['id' => $address->id]) }}"
                               class="btn btn-primary btn-sm">
                                <i class="feather icon-edit"></i> {{ __('admin.edit') }}
                            </a>

                              <span class="delete-row btn btn-danger btn-sm" data-url="{{ url('admin/addresses/' . $address->id) }}"><i class="feather icon-trash"></i>{{ __('admin.delete') }}</span>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        {{-- table content --}}

        {{-- pagination links --}}
        @if($addresses instanceof \Illuminate\Pagination\AbstractPaginator)
            <div class="d-flex justify-content-center mt-3">
                {{ $addresses->links() }}
            </div>
        @endif
        {{-- pagination links --}}
    @else
        {{-- no data found --}}
        <div class="d-flex flex-column w-100 align-items-center mt-4">
            <img src="{{ asset('admin/app-assets/images/pages/404.png') }}" alt="No Data Found">
            <span class="mt-2" style="font-family: cairo">{{ __('admin.there_are_no_matches_matching') }}</span>
        </div>
        {{-- no data found --}}
    @endif

</div>
