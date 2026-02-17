@php use Illuminate\Support\Str; @endphp
@extends('layouts.back-end.app')

@section('title', translate('vendor_List'))

@section('content')
    <div class="content container-fluid">
        <div class="mb-4">
            <h2 class="h1 mb-0 text-capitalize d-flex align-items-center gap-2">
                <img src="{{ asset('/public/assets/back-end/img/add-new-seller.png') }}" alt="">
                {{ translate('vendor_List') }}
                <span class="badge badge-soft-dark radius-50 fz-12">{{ $sellers->total() }}</span>
            </h2>
        </div>
        <div class="row mt-4">
            <div class="col-md-12">
                <div class="card">
                    <div class="px-3 py-4">
                        <div class="d-flex justify-content-between gap-10 flex-wrap align-items-center">
                            <div class="">
                                <form action="{{ url()->current() }}" method="GET">
                                    <div class="input-group input-group-merge input-group-custom">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text">
                                                <i class="tio-search"></i>
                                            </div>
                                        </div>
                                        <input id="datatableSearch_" type="search" name="searchValue" class="form-control"
                                            placeholder="{{ translate('search_by_Name_or_Phone_or_Email') }}"
                                            aria-label="Search orders" value="{{ request('searchValue') }}">
                                        <button type="submit" class="btn btn--primary">{{ translate('search') }}</button>
                                    </div>
                                </form>
                            </div>
                            <div class="d-flex justify-content-end gap-2">
                                <div class="dropdown text-nowrap">
                                    <button type="button" class="btn btn-outline--primary" data-toggle="dropdown">
                                        <i class="tio-download-to"></i>
                                        {{ translate('export') }}
                                        <i class="tio-chevron-down"></i>
                                    </button>

                                    <ul class="dropdown-menu dropdown-menu-right">
                                        <li>
                                            <a type="submit" class="dropdown-item d-flex align-items-center gap-2 "
                                                href="{{ route('admin.sellers.export', ['searchValue' => request('searchValue')]) }}">
                                                <img width="14"
                                                    src="{{ asset('/public/assets/back-end/img/excel.png') }}"
                                                    alt="">
                                                {{ translate('excel') }}
                                            </a>
                                        </li>
                                    </ul>
                                </div>
                                <a href="{{ route('admin.sellers.seller-add') }}" type="button"
                                    class="btn btn--primary text-nowrap">
                                    <i class="tio-add"></i>
                                    {{ translate('add_New_Vendor') }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table style="text-align: {{ Session::get('direction') === 'rtl' ? 'right' : 'left' }};"
                            class="table table-hover table-borderless table-thead-bordered table-nowrap table-align-middle card-table w-100">
                            <thead class="thead-light thead-50 text-capitalize">
                                <tr>
                                    <th>{{ translate('SL') }}</th>
                                    <th>{{ translate('shop_name') }}</th>
                                    <th>{{ translate('vendor_name') }}</th>
                                    <th>{{ translate('contact_info') }}</th>
                                    {{-- //#city --}}
                                    <th>{{ translate('city') }}</th>
                                    {{-- //#top_seller --}}
                                    <th>{{ translate('top_seller') }}</th>
                                    <th>{{ translate('status') }}</th>
                                    {{-- //#followe --}}
                                    <th class="text-center">{{ translate('followers') }}</th>
                                    <th class="text-center">{{ translate('total_products') }}</th>
                                    <th class="text-center">{{ translate('total_orders') }}</th>
                                    <th class="text-center">{{ translate('action') }}</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($sellers as $key => $seller)
                                    <tr>
                                        <td>{{ $sellers->firstItem() + $key }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-10 w-max-content">
                                                <img width="50" class="avatar rounded-circle"
                                                    src="{{ getValidImage(path: 'storage/app/public/shop/' . ($seller->shop ? $seller->shop->image : ''), type: 'backend-basic') }}"
                                                    alt="">
                                                <div>
                                                    <a class="title-color"
                                                        href="{{ route('admin.sellers.view', ['id' => $seller->id]) }}">{{ $seller->shop ? Str::limit($seller->shop->name, 20) : translate('shop_not_found') }}</a>
                                                    <br>
                                                    <span class="text-danger">
                                                        @if ($seller->shop && $seller->shop->temporary_close)
                                                            {{ translate('temporary_closed') }}
                                                        @elseif(
                                                            $seller->shop &&
                                                                $seller->shop->vacation_status &&
                                                                $current_date >= date('Y-m-d', strtotime($seller->shop->vacation_start_date)) &&
                                                                $current_date <= date('Y-m-d', strtotime($seller->shop->vacation_end_date)))
                                                            {{ translate('on_vacation') }}
                                                        @endif
                                                    </span>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <a title="{{ translate('view') }}" class="title-color"
                                                href="{{ route('admin.sellers.view', $seller->id) }}">
                                                {{ $seller->f_name }} {{ $seller->l_name }}
                                            </a>
                                        </td>
                                        <td>
                                            <div class="mb-1">
                                                <strong><a class="title-color hover-c1"
                                                        href="mailto:{{ $seller->email }}">{{ $seller->email }}</a></strong>
                                            </div>
                                            <a class="title-color hover-c1"
                                                href="tel:{{ $seller->phone }}">{{ $seller->phone }}</a>
                                        </td>
                                        {{-- <td>{{ $seller->city ? $seller->city->name : translate('city_not_found') }}</td> --}}

                                        {{-- #//city --}}
                                        <td class="text-center">
                                            <form action="{{ route('admin.sellers.city-update') }}" method="post"
                                                id="seller-city{{ $seller['id'] }}-form" data-from="seller-city-update">
                                                @csrf
                                                <input type="hidden" name="seller_id" value="{{ $seller['id'] }}">
                                                {{-- <Label for="city_id">{{ $seller->city ? $seller->city->name : translate('city_not_found') }}</Label> --}}
                                                <select  class="form-control" name="city_id" id="city_id" style="min-width: 7rem;"
                                                    onchange="submitChaneCityForm(this)">
                                                    @foreach ($cities as $city)
                                                        <option value="{{ $city['id'] }}"
                                                            {{ $seller['city_id'] == $city['id'] ? 'selected' : '' }}>
                                                            {{ $city['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </form>
                                        </td>

                                        {{-- #//top_selller --}}
                                        <td class="text-center">
                                            @php($shop_name = $seller->shop ? Str::limit($seller->shop->name, 20) : $seller->f_name . ' ' . $seller->l_name)
                                            <form action="{{ route('admin.sellers.flush-update') }}" method="post"
                                                id="seller-flush{{ $seller['id'] }}-form" data-from="seller-flush-update">
                                                @csrf
                                                <input type="hidden" name="seller_id" value="{{ $seller['id'] }}">
                                                <label class="switcher mx-auto">
                                                    <input type="checkbox" class="switcher_input toggle-switch-message"
                                                        id="seller-flush{{ $seller['id'] }}" name="flush" value="1"
                                                        {{ $seller['flush'] == 1 ? 'checked' : '' }}
                                                        data-modal-id = "toggle-status-modal"
                                                        data-toggle-id = "seller-flush{{ $seller['id'] }}"
                                                        data-on-image = "product-status-on.png"
                                                        data-off-image = "product-status-off.png"
                                                        data-on-title = "{{ translate('Want_to_Turn_ON') . ' ' . $shop_name . ' ' . translate('flush') . '?' }}"
                                                        data-off-title = "{{ translate('Want_to_Turn_OFF') . ' ' . $shop_name . ' ' . translate('flush') . '?' }}"
                                                        data-on-message = "<p>{{ translate('if_enabled_this_product_will_be_available_on_the_website_and_customer_app') }}</p>"
                                                        data-off-message = "<p>{{ translate('if_disabled_this_product_will_be_hidden_from_the_website_and_customer_app') }}</p>">`)">
                                                    <span class="switcher_control"></span>
                                                </label>
                                            </form>
                                        </td>
                                        <td>
                                            {!! $seller->status == 'approved'
                                                ? '<label class="badge badge-success">' . translate('active') . '</label>'
                                                : '<label class="badge badge-danger">' . translate('inactive') . '</label>' !!}
                                        </td>
                                        {{-- //#followe --}}
                                        <td class="text-center">
                                            <div
                                                class="btn text--primary bg-soft--primary font-weight-bold px-3 py-1 mb-0 fz-12">
                                                {{ $seller->shopFollowers->count() }}
                                            </div>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.sellers.product-list', [$seller['id']]) }}"
                                                class="btn text--primary bg-soft--primary font-weight-bold px-3 py-1 mb-0 fz-12">
                                                {{ $seller->product->count() }}
                                            </a>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.sellers.order-list', [$seller['id']]) }}"
                                                class="btn text-info bg-soft-info font-weight-bold px-3 py-1 fz-12 mb-0">
                                                {{ $seller->orders->where('seller_is', 'seller')->where('order_type', 'default_type')->count() }}
                                            </a>
                                        </td>
                                        <td>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a title="{{ translate('view') }}"
                                                    class="btn btn-outline-info btn-sm square-btn"
                                                    href="{{ route('admin.sellers.view', $seller->id) }}">
                                                    <i class="tio-invisible"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="table-responsive mt-4">
                        <div class="px-4 d-flex justify-content-center justify-content-md-end">
                            {!! $sellers->links() !!}
                        </div>
                    </div>
                    @if (count($sellers) == 0)
                        <div class="text-center p-4">
                            <img class="mb-3 w-160"
                                src="{{ asset('public/assets/back-end/svg/illustrations/sorry.svg') }}"
                                alt="{{ 'image_description' }}">
                            <p class="mb-0">{{ translate('no_data_to_show') }}</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('script')
    <script>
        function submitChaneCityForm(selectElement) {
            selectElement.closest('form').submit();
        }
    </script>
@endpush
