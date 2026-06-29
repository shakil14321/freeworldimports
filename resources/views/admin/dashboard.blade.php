@extends('admin.layouts.master')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/lipis/flag-icons@6.6.6/css/flag-icons.min.css" />
<style>
    .custom_scrollbar {
        overflow-y: scroll;
        height: 330px;
    }

    .custom_scrollbar::-webkit-scrollbar {
        width: 5px;
        height: 10px;
    }

    .custom_scrollbar::-webkit-scrollbar-thumb {
        background: #0D1625;
        border-radius: 10px;
    }

    .custom_scrollbar::-webkit-scrollbar-thumb:hover {
        background: #e20505;
    }
</style>
@section('content')
    @php
        $group_id = Auth::user()->group_id;
    @endphp
    @if ($group_id == 1)
        <div class="row">
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #e20505; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Users</p>
                                <h5 class="mb-0">{{ $totalUser }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #15cc3d; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Visitors</p>
                                <h5 class="mb-0">{{ $counter->counter }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #e2053c; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Supplier</p>
                                <h5 class="mb-0">{{ $supplier }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #0288b1; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Enterprenor</p>
                                <h5 class="mb-0">{{ $entrepreneur }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #15cc3d; color: #fff;"><i
                                    class="fa fa-hand-pointer-o mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Clicks</p>
                                <h5 class="mb-0">{{ max(0, $counter->counter - 328307) }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #0288b1; color: #fff;"><i class="fa fa-users mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Total Unique Visitors</p>
                                <h5 class="mb-0">{{ $unique_visitors }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #0288b1; color: #fff;"><i class="fa fa-user mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Today's Unique Visitors</p>
                                <h5 class="mb-0">{{ $today_visitors }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 col-xl-3">
                <div class="card m-b-30" style="border: none;">
                    <div class="card-body">
                        <div class="media">
                            <span class="align-self-center mr-3 action-icon badge badge-secondary-inverse"
                                style="background-color: #15cc3d; color: #fff;"><i
                                    class="fa fa-hand-pointer-o mt-2"></i></span>
                            <div class="media-body">
                                <p class="mb-0">Today's Clicks</p>
                                <h5 class="mb-0">{{ $counter->today_counter }}</h5>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-6 col-md-12">
                <div class="card radius-10 border shadow-none overflow-hidden m-2">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="">Today by Country</h4>
                        <h5 class="">Unique Visitors</h5>
                    </div>
                    <hr class="my-0">
                    <div class="card-body p-3 custom_scrollbar">
                        <ul class="list-group list-group-flush radius-10">
                            @forelse ($todayVisitorsByCountry as $country)
                                <li class="list-group-item d-flex justify-content-between radius-10 shadow-sm mb-2">
                                    <h5 class="mb-0">
                                        @if ($country->iso_code)
                                            <i class="fi fi-{{ $country->iso_code }}"></i>
                                        @else
                                            <i class="fa fa-globe"></i>
                                        @endif
                                        {{ $country->country }}
                                    </h5>
                                    <strong>{{ $country->total }}</strong>
                                </li>
                            @empty
                                <li class="list-group-item radius-10 shadow-sm mb-2">
                                    No visitor data recorded for today yet.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 col-md-12">
                <div class="card radius-10 border shadow-none overflow-hidden m-2">
                    <div class="card-header d-flex justify-content-between">
                        <h4 class="">Total by Country</h4>
                        <h5 class="">Unique Visitors</h5>
                    </div>
                    <hr class="my-0">
                    <div class="card-body p-3 custom_scrollbar">
                        <ul class="list-group list-group-flush radius-10">
                            @forelse ($totalVisitorsByCountry as $country)
                                <li class="list-group-item d-flex justify-content-between radius-10 shadow-sm mb-2">
                                    <h5 class="mb-0">
                                        @if ($country->iso_code)
                                            <i class="fi fi-{{ $country->iso_code }}"></i>
                                        @else
                                            <i class="fa fa-globe"></i>
                                        @endif
                                        {{ $country->country }}
                                    </h5>
                                    <strong>{{ $country->total }}</strong>
                                </li>
                            @empty
                                <li class="list-group-item radius-10 shadow-sm mb-2">
                                    No visitor data recorded yet.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    @endif
@endsection
