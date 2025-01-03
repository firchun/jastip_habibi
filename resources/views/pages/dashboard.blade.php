@php
    use App\Models\User;
    
    $oneMonthAgo = new \DateTime('2 month ago');
    $tanggal_minim = $oneMonthAgo->format('Y,m,d');
@endphp
{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <style>
        #update-nav {
            width: 100%;
            height: 30px;
        }

        #range-selector {
            width: 50%;
            float: left;
        }

        #date-selector {
            width: 50%;
            float: right;
        }
    </style>
    @if (Auth::user()->isDisabled())
        <div class="text-center pt-5">
            <h1 class="text-muted">Akun anda di <b>non_aktifkan</b>, silahkan menghubungi administrator</h1>
        </div>
    @endif

    {{-- dashboard aktif  --}}


    @if (!Auth::user()->isDisabled())
        <br /><!-- Just so that JSFiddle's Result label doesn't overlap the Chart -->
        
        @php
            
            $dataPoints = [];
            foreach ($data_udara_sudah as $udara_s) {
                array_push($dataPoints, ['label' => $udara_s->tanggal, 'y' => $udara_s->count]);
            }
            $dataPoints2 = [];
            foreach ($data_udara_belum as $udara_b) {
                array_push($dataPoints2, ['label' => $udara_b->tanggal, 'y' => $udara_b->count]);
            }
            $dataPointsLaut = [];
            foreach ($data_laut_sudah as $laut_s) {
                array_push($dataPointsLaut, ['label' => $laut_s->tanggal, 'y' => $laut_s->count]);
            }
            $dataPointsLaut2 = [];
            foreach ($data_laut_belum as $laut_b) {
                array_push($dataPointsLaut2, ['label' => $laut_b->tanggal, 'y' => $laut_b->count]);
            }
        @endphp




        {{-- //test --}}
        <div class="row">
            <div class="col">
                <div class="card card-custom bg-info gutter-b text-white shadow-sm">
                    <div class="card-body pt-5 pb-3">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4x svg-icon-white">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="50px" height="50px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                        <path
                                            d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                            fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                        <path
                                            d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                            fill="#000000" fill-rule="nonzero"></path>
                                    </g>
                                </svg>
                            </span>
                            <div class="pl-5">

                                <span>Customers</span>
                                <div> <span
                                        class="fw-bold h1">{{ number_format($customers, '0', ',', '.') }}</span><small>People</small>
                                </div>
                            </div>
                        </div>
                        @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
                            <a href="{{ url('customer') }} "class="btn btn-sm btn-outline-light btn-block mt-3 text-light">
                                More..</a>
                        @endif


                    </div>

                </div>

            </div>
            <div class="col">
                <div class="card card-custom bg-success text-white gutter-b">
                    <div class="card-body pt-5 pb-3">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4x svg-icon-white">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="50px" height="50px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <polygon points="0 0 24 0 24 24 0 24"></polygon>
                                        <path
                                            d="M12,11 C9.790861,11 8,9.209139 8,7 C8,4.790861 9.790861,3 12,3 C14.209139,3 16,4.790861 16,7 C16,9.209139 14.209139,11 12,11 Z"
                                            fill="#000000" fill-rule="nonzero" opacity="0.3"></path>
                                        <path
                                            d="M3.00065168,20.1992055 C3.38825852,15.4265159 7.26191235,13 11.9833413,13 C16.7712164,13 20.7048837,15.2931929 20.9979143,20.2 C21.0095879,20.3954741 20.9979143,21 20.2466999,21 C16.541124,21 11.0347247,21 3.72750223,21 C3.47671215,21 2.97953825,20.45918 3.00065168,20.1992055 Z"
                                            fill="#000000" fill-rule="nonzero"></path>
                                    </g>
                                </svg></span>
                            <div class="pl-5">

                                <span>Users</span>
                                <div> <span class="fw-bold h1">{{ $users }}</span><small
                                        class="pl-3">Active</small>
                                </div>
                            </div>
                        </div>
                        @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
                            <a href="{{ url('user') }} " class="btn btn-sm btn-outline-light btn-block mt-3 text-light">
                                More..</a>
                        @endif


                    </div>

                </div>

            </div>
            <div class="col">
                <div class="card card-custom bg-primary text-white gutter-b">
                    <div class="card-body pt-5 pb-3">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4x svg-icon-white">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="50px" height="50px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <path
                                            d="M13.5,21 L13.5,18 C13.5,17.4477153 13.0522847,17 12.5,17 L11.5,17 C10.9477153,17 10.5,17.4477153 10.5,18 L10.5,21 L5,21 L5,4 C5,2.8954305 5.8954305,2 7,2 L17,2 C18.1045695,2 19,2.8954305 19,4 L19,21 L13.5,21 Z M9,4 C8.44771525,4 8,4.44771525 8,5 L8,6 C8,6.55228475 8.44771525,7 9,7 L10,7 C10.5522847,7 11,6.55228475 11,6 L11,5 C11,4.44771525 10.5522847,4 10,4 L9,4 Z M14,4 C13.4477153,4 13,4.44771525 13,5 L13,6 C13,6.55228475 13.4477153,7 14,7 L15,7 C15.5522847,7 16,6.55228475 16,6 L16,5 C16,4.44771525 15.5522847,4 15,4 L14,4 Z M9,8 C8.44771525,8 8,8.44771525 8,9 L8,10 C8,10.5522847 8.44771525,11 9,11 L10,11 C10.5522847,11 11,10.5522847 11,10 L11,9 C11,8.44771525 10.5522847,8 10,8 L9,8 Z M9,12 C8.44771525,12 8,12.4477153 8,13 L8,14 C8,14.5522847 8.44771525,15 9,15 L10,15 C10.5522847,15 11,14.5522847 11,14 L11,13 C11,12.4477153 10.5522847,12 10,12 L9,12 Z M14,12 C13.4477153,12 13,12.4477153 13,13 L13,14 C13,14.5522847 13.4477153,15 14,15 L15,15 C15.5522847,15 16,14.5522847 16,14 L16,13 C16,12.4477153 15.5522847,12 15,12 L14,12 Z"
                                            fill="#000000"></path>
                                        <rect fill="#FFFFFF" x="13" y="8" width="3" height="3"
                                            rx="1"></rect>
                                        <path
                                            d="M4,21 L20,21 C20.5522847,21 21,21.4477153 21,22 L21,22.4 C21,22.7313708 20.7313708,23 20.4,23 L3.6,23 C3.26862915,23 3,22.7313708 3,22.4 L3,22 C3,21.4477153 3.44771525,21 4,21 Z"
                                            fill="#000000" opacity="0.3"></path>
                                    </g>
                                </svg></span>
                            <div class="pl-5">

                                <span>Sub Division</span>
                                <div> <span class="fw-bold h1">{{ $subdivision }}</span><small class="pl-3">City</small>
                                </div>
                            </div>
                        </div>
                        @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
                            <a href="{{ url('subdivision') }} "
                                class="btn btn-sm btn-outline-light btn-block mt-3 text-light">
                                More..</a>
                        @endif

                    </div>

                </div>

            </div>

            <div class="col">
                <div class="card card-custom bg-warning text-white gutter-b">
                    <div class="card-body pt-5 pb-3">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4x svg-icon-white">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="50px" height="50px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24"></rect>
                                        <path
                                            d="M6.98113892,21.5 L7.61810208,21.5 C7.84357761,21.5 8.04115745,21.3490893 8.10048399,21.1315587 L9.37729932,16.4497595 C9.44617559,16.1972133 9.69816937,16.0405293 9.95512991,16.0904778 C11.3596584,16.3634926 12.3746151,16.5 13,16.5 C13.646503,16.5 15.0010968,16.3541177 17.0637814,16.0623532 L17.0637875,16.0623965 C17.3131816,16.0271199 17.5498754,16.1828763 17.6161485,16.4258779 L18.899516,21.1315587 C18.9588425,21.3490893 19.1564224,21.5 19.3818979,21.5 L20.0384026,21.5 C20.2990829,21.5 20.5160222,21.2997228 20.5368102,21.0398726 L21.1544815,13.3189809 C21.3306498,11.1168774 19.6883048,9.18890717 17.4862013,9.01273889 C17.3800862,9.00424968 17.2736745,9 17.1672204,9 L13,9 C12.0256112,6.96792142 11.1922779,5.63458808 10.5,5 C10.1827335,4.70917234 8.36084967,3.94216891 5.03434861,2.69898968 L5.03438003,2.69890562 C4.87913228,2.64088647 4.7062453,2.71970582 4.64822614,2.87495357 C4.62696245,2.93185098 4.62346541,2.99386164 4.63819725,3.05278899 L4.92939183,4.21785549 C4.97292798,4.39200007 4.919759,4.57611822 4.79008912,4.70024499 C4.13636504,5.32602378 3.70633533,5.75927545 3.5,6 C3.28507393,6.25074708 2.97597493,7.00745907 2.57270301,8.27013596 L2.5727779,8.27015988 C2.52651585,8.4150101 2.54869436,8.57304154 2.6330412,8.69956179 L3.23554277,9.60331416 C3.38359021,9.82538532 3.67995409,9.89202755 3.9088158,9.75471052 L4.75,9.25 C5.15859127,9.00484524 5.68855714,9.13733671 5.9337119,9.54592798 C6.00837879,9.67037279 6.05044776,9.81164184 6.05602542,9.95666096 L6.48150833,21.0192166 C6.49183398,21.2876836 6.71247339,21.5 6.98113892,21.5 Z"
                                            fill="#000000"></path>
                                    </g>
                                </svg></span>
                            <div class="pl-5">

                                <span>Transportations</span>
                                <div> <span class="fw-bold h1">{{ $transportation }}</span><small class="pl-3"></small>
                                </div>
                            </div>
                        </div>
                        @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
                            <a href="{{ url('transportation') }} "
                                class="btn btn-sm btn-outline-light btn-block mt-3 text-light">
                                More..</a>
                        @endif

                    </div>

                </div>

            </div>


        </div>
        <div class="row">
            <div class="col-lg-6 col-md-6">
                <div class="card card-custom bg-warning text-white gutter-b">
                    <div class="card-body">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4x svg-icon-white">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="50px" height="50px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M20.4061385,6.73606154 C20.7672665,6.89656288 21,7.25468437 21,7.64987309 L21,16.4115967 C21,16.7747638 20.8031081,17.1093844 20.4856429,17.2857539 L12.4856429,21.7301984 C12.1836204,21.8979887 11.8163796,21.8979887 11.5143571,21.7301984 L3.51435707,17.2857539 C3.19689188,17.1093844 3,16.7747638 3,16.4115967 L3,7.64987309 C3,7.25468437 3.23273352,6.89656288 3.59386153,6.73606154 L11.5938615,3.18050598 C11.8524269,3.06558805 12.1475731,3.06558805 12.4061385,3.18050598 L20.4061385,6.73606154 Z"
                                            fill="#000000" opacity="0.3" />
                                        <polygon fill="#000000"
                                            points="14.9671522 4.22441676 7.5999999 8.31727912 7.5999999 12.9056825 9.5999999 13.9056825 9.5999999 9.49408582 17.25507 5.24126912" />
                                    </g>
                                </svg></span>
                            <div class="px-3">

                                <span>Orders Udara</span>
                                <div> <span class="fw-bold h1">{{ number_format($orders_udara, '0', ',', '.') }}</span>
                                    <small class=" pl-3">Paket</small>
                                </div>
                            </div>
                            <div class="pl-3 border-left">
                                <p><span class="fw-bold"> {{ $not_carton_udara }}</span> <small> Not in Cartons</small><br>
                                    <span class="fw-bold"> {{ $not_taken_udara }}</span>
                                    <small> Not Taken </small>
                                    <br><span class="fw-bold"> {{ $not_paid_udara }}</span> <small> Not Paid</small>
                                </p>
                            </div>
                        </div>



                    </div>

                </div>

            </div>
            <div class="col-lg-6 col-md-6">
                <div class="card card-custom bg-danger text-white gutter-b">
                    <div class="card-body">
                        <div class="d-flex">
                            <span class="svg-icon svg-icon-4x svg-icon-white">
                                <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink"
                                    width="50px" height="50px" viewBox="0 0 24 24" version="1.1">
                                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                        <rect x="0" y="0" width="24" height="24" />
                                        <path
                                            d="M20.4061385,6.73606154 C20.7672665,6.89656288 21,7.25468437 21,7.64987309 L21,16.4115967 C21,16.7747638 20.8031081,17.1093844 20.4856429,17.2857539 L12.4856429,21.7301984 C12.1836204,21.8979887 11.8163796,21.8979887 11.5143571,21.7301984 L3.51435707,17.2857539 C3.19689188,17.1093844 3,16.7747638 3,16.4115967 L3,7.64987309 C3,7.25468437 3.23273352,6.89656288 3.59386153,6.73606154 L11.5938615,3.18050598 C11.8524269,3.06558805 12.1475731,3.06558805 12.4061385,3.18050598 L20.4061385,6.73606154 Z"
                                            fill="#000000" opacity="0.3" />
                                        <polygon fill="#000000"
                                            points="14.9671522 4.22441676 7.5999999 8.31727912 7.5999999 12.9056825 9.5999999 13.9056825 9.5999999 9.49408582 17.25507 5.24126912" />
                                    </g>
                                </svg></span>
                            <div class="px-3">

                                <span>Orders Laut</span>
                                <div> <span
                                        class="fw-bold h1">{{ number_format($orders_laut, '0', ',', '.') }}</span><small
                                        class=" pl-3">Paket</small>
                                </div>
                            </div>
                            <div class="pl-3 border-left">
                                <p><span class="fw-bold"> {{ $not_carton_laut }}</span> <small> Not in Cartons</small><br>
                                    <span class="fw-bold"> {{ $not_taken_laut }}</span>
                                    <small> Not Taken</small>
                                    <br><span class="fw-bold"> {{ $not_paid_laut }}</span> <small> Not Paid</small>
                                </p>
                            </div>
                        </div>


                    </div>

                </div>

            </div>
        </div>
    @endif

    @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
    
    <div class="my-3 bg-white p-3" id="stokchart" style="height: 450px; width: 100%;"></div>
        

        {{-- <div class="row">
            <div class="col">
                <!--begin::Card-->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label">Jumlah Input per bulan</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <!--begin::Chart-->
                        <div id="chart_grafik_tahun"></div>
                        <!--end::Chart-->
                    </div>
                </div>
                <!--end::Card-->
            </div>

            @if (Auth::user()->isAdministrator())
                <div class="col">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">Revenue Input per bulan</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin::Chart-->
                            <div id="chart_grafik_tahun_rev"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            @endif

        </div> --}}


        {{-- <div class="row">
            <div class="col-xs-12 col-md-6 col-lg-6">
                <!--begin::Card-->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label">Jumlah Input dalam seminggu</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <!--begin::Chart-->
                        <div id="chart_grafik_day"></div>
                        <!--end::Chart-->
                    </div>
                </div>
                <!--end::Card-->
            </div>

            @if (Auth::user()->isAdministrator())
                <div class="col">
                    <!--begin::Card-->
                    <div class="card card-custom gutter-b">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">Revenue Input dalam seminggu</h3>
                            </div>
                        </div>
                        <div class="card-body">
                            <!--begin::Chart-->
                            <div id="chart_grafik_day_rev"></div>
                            <!--end::Chart-->
                        </div>
                    </div>
                    <!--end::Card-->
                </div>
            @endif
        </div> --}}
    @endif

    @php
        if (Auth::user()->subdivision_id > 1) {
            $jenis = 'pengambilan';
        } else {
            $jenis = 'input';
        }
    @endphp




    @if (Auth::user()->isOperator() && Auth::user()->isKurir())
        <div class="row">
            <div class="col">
                <!--begin::Card-->
                <div class="card card-custom gutter-b">
                    <div class="card-header">
                        <div class="card-title">
                            <h3 class="card-label">Jumlah data {{ $jenis }} anda dalam seminggu</h3>
                        </div>
                    </div>
                    <div class="card-body">
                        <!--begin::Chart-->
                        <div id="chart_grafik_day_operator"></div>
                        <!--end::Chart-->
                    </div>
                </div>
                <!--end::Card-->
            </div>
        </div>
    @endif






    @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
        <div class="col-12 border-top">
            <h1>Grafik Users</h1>
        </div>
        <div id="list-operators" class="row"></div>
    @endif
@endsection

{{-- Scripts Section --}}
@section('scripts')
 <script type="text/javascript" src="https://canvasjs.com/assets/script/jquery-1.11.1.min.js"></script>
 <!--<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>-->
<script type="text/javascript" src="https://canvasjs.com/assets/script/canvasjs.stock.min.js"></script>
    <!--<script src="https://canvasjs.com/assets/script/canvasjs.min.js"></script>-->
    
    <script src="{{ asset('js/pages/widgets.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/pages/features/charts/apexcharts.js?v=7.2.8') }}"></script>

    <script>
        @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())


            //start chart day
            $.getJSON(`{{ url('/') }}/dashboard/get-chart-day`, function(data) {


                //seluruh

                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_done']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_notdone']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day"), options);
                chart.render();

                //udara

                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_done_udara']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_notdone_udara']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day_udara"), options);
                chart.render();

                //laut

                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_done_laut']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_notdone_laut']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day_laut"), options);
                chart.render();




                //seluruh rev
                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_rev_done']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_rev_notdone']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day_rev"), options);
                chart.render();

                //udara rev
                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_rev_done_udara']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_rev_notdone_udara']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day_rev_udara"), options);
                chart.render();

                //laut rev
                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_rev_done_laut']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_rev_notdone_laut']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: true,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day_rev_laut"), options);
                chart.render();

            });
        @endif





        @if (Auth::user()->isOperator() && Auth::user()->isKurir())

            $.getJSON(`{{ url('/') }}/dashboard/get-chart-day-operator`, function(data) {

                var options = {
                    series: [{
                        name: 'Sudah di ambil',
                        data: data['data']['data_done']
                    }, {
                        name: 'Belum di ambil',
                        data: data['data']['data_notdone']
                    }],
                    chart: {
                        type: 'bar',
                        height: 350,
                        stacked: true,
                        toolbar: {
                            show: true
                        },
                        zoom: {
                            enabled: true
                        }
                    },
                    responsive: [{
                        breakpoint: 480,
                        options: {
                            legend: {
                                position: 'bottom',
                                offsetX: -10,
                                offsetY: 0
                            }
                        }
                    }],
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            borderRadius: 10
                        },
                    },
                    xaxis: {
                        type: 'date',
                        categories: data['data']['dates'],
                    },
                    legend: {
                        position: 'bottom',
                        // offsetY: 40
                    },
                    fill: {
                        opacity: 1
                    }
                };

                var chart = new ApexCharts(document.querySelector("#chart_grafik_day_operator"), options);
                chart.render();


            });
        @endif


        /**
         * All operator...
         */
        @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())

            $.getJSON(`{{ url('/') }}/dashboard/get-chart-all-operator`, function(data) {

                var elements = '';

                $.each(data['data'], function(key, val) {

                    elements += `
                        <div class="col-md-6">
                            <!--begin::Card-->
                            <div class="card card-custom gutter-b">
                                <div class="card-header">
                                    <div class="card-title">
                                        <h3 class="card-label">${val.name}</h3>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <!--begin::Chart-->
                                    <div id="chart_grafik_day_operator_${val.id}"></div>
                                    <!--end::Chart-->
                                </div>
                            </div>
                            <!--end::Card-->
                        </div>
                `;

                });

                $('#list-operators').html('').append(elements);


                $.each(data['data'], function(key, val) {

                    var options = {
                        series: [{
                            name: 'Sudah di ambil',
                            data: val.data_done
                        }, {
                            name: 'Belum di ambil',
                            data: val.data_notdone
                        }],
                        chart: {
                            type: 'bar',
                            height: 350,
                            stacked: true,
                            toolbar: {
                                show: true
                            },
                            zoom: {
                                enabled: true
                            }
                        },
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                legend: {
                                    position: 'bottom',
                                    offsetX: -10,
                                    offsetY: 0
                                }
                            }
                        }],
                        plotOptions: {
                            bar: {
                                horizontal: false,
                                borderRadius: 10
                            },
                        },
                        xaxis: {
                            type: 'date',
                            categories: val.dates,
                        },
                        legend: {
                            position: 'bottom',
                            // offsetY: 40
                        },
                        fill: {
                            opacity: 1
                        }
                    };

                    var chart = new ApexCharts(document.querySelector("#chart_grafik_day_operator_" + val
                        .id), options);
                    chart.render();

                });

            });
        @endif


      
    </script>
    
      <script>
        window.onload = function() {
            var dataPoints1 = [];
            var dataPoints2 = [];
            var dataPoints3 = [];
            var dataPoints4 = [];

            var stockChart = new CanvasJS.StockChart("stokchart", {
                theme: "light1",
                animationEnabled: true,
                title: {
                    text: "Grafik Monitoring Pengambilan Paket Udara & Laut",
                    fontColor: "#10aded",
                    fontFamily: "Poppins",
                    fontSize: 20,
                    padding: 10
                },
                charts: [{
                    axisY: {
                        title: "Jumlah Paket",
                        includeZero: true
                    },
                    toolTip: {
                        shared: false
                    },
                    legend: {
                        cursor: "pointer",
                        itemclick: function(e) {
                            if (typeof(e.dataSeries.visible) === "undefined" || e.dataSeries.visible)
                                e.dataSeries.visible = false;
                            else
                                e.dataSeries.visible = true;
                            e.chart.render();
                        }
                    },
                    data: [{
                        showInLegend: true,
                        name: "Total Udara Sudah diambil",
                        yValueFormatString: "#,##0",
                        xValueType: "dateTime",
                        color: "#008FEB",
                        indexLabel: "{y}",
                        dataPoints: dataPoints1
                    },
                    {
                        showInLegend: true,
                        name: "Total Udara Belum diambil",
                        yValueFormatString: "#,##0",
                        xValueType: "dateTime",
                        color: "#00E396",
                        indexLabel: "{y}",
                        dataPoints: dataPoints2
                    },
                    {
                        showInLegend: true,
                        name: "Total Laut Sudah diambil",
                        yValueFormatString: "#,##0",
                        xValueType: "dateTime",
                        color: "#FFA800",
                        indexLabel: "{y}",
                        dataPoints: dataPoints3
                    },
                    {
                        showInLegend: true,
                        name: "Total Laut Belum diambil",
                        yValueFormatString: "#,##0",
                        xValueType: "dateTime",
                        color: "#F64E60",
                        indexLabel: "{y}",
                        dataPoints: dataPoints4
                    }]
                }],
                rangeSelector: {
                    enabled: true
                },
                navigator: {
                    data: [{
                        dataPoints: dataPoints2
                    },
                    {
                        dataPoints: dataPoints4
                    }],
                    slider: {
                        minimum: new Date({{ $tanggal_minim }}),
                        maximum: Date.now()
                    }
                }
            });

            $.getJSON("{{ url('/') }}/order/grafik-udara-api", function(data) {
                try {
                    // Iterasi melalui array data yang diterima dari API
                    for (var i = 0; i < data.length; i++) {
                        // Iterasi melalui array dalam (sub-array) untuk setiap elemen data[i]
                        for (var j = 0; j < data[i].length; j++) {
                            // Masukkan data ke dalam dataPoints1, dataPoints2, dst sesuai nama properti
                            dataPoints1.push({
                                x: new Date(data[i][j].date), // Konversi tanggal ke objek Date jika perlu
                                y: parseInt(data[i][j].jumlah_sudah_udara) // Pastikan konversi ke tipe data yang sesuai
                            });
                            dataPoints2.push({
                                x: new Date(data[i][j].date),
                                y: parseInt(data[i][j].jumlah_belum_udara)
                            });
                            dataPoints3.push({
                                x: new Date(data[i][j].date),
                                y: parseInt(data[i][j].jumlah_sudah_laut)
                            });
                            dataPoints4.push({
                                x: new Date(data[i][j].date),
                                y: parseInt(data[i][j].jumlah_belum_laut)
                            });
                        }
                    }
            
                    // Render grafik setelah data dimasukkan
                    stockChart.render();
                } catch (e) {
                    console.error('Error rendering stock chart:', e.message);
                }
            });
           

        }
    </script>
@endsection
