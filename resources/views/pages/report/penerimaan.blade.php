@php
    use App\Models\Order;
    use App\Models\Orderstatus;
@endphp
{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <h5 class="text-muted">Type Pembayaran : </h5>
    <div class="row">
        <div class="col">
            <div class="card card-custom bg-info gutter-b text-white shadow-sm">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-4x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>Cash</span>
                            <div> <span class="fw-bold h1">Rp
                                    {{ number_format($cash, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-success text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-4x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>Transfer Jakarta</span>
                            <div> <span class="fw-bold h1">Rp
                                    {{ number_format($transfer_jakarta, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>



                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-primary text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-4x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>Transfer Merauke</span>
                            <div> <span class="fw-bold h1">Rp
                                    {{ number_format($transfer_merauke, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-danger text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-4x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>Tanpa Keterangan</span>
                            <div> <span class="fw-bold h1">Rp
                                    {{ number_format($tanpa_keterangan, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
    </div>
    <!--//BANK-->
    <h5 class="text-muted">Jenis Bank : </h5>
    <div class="row">
        <div class="col">
            <div class="card card-custom bg-info gutter-b text-white shadow-sm">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-3x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>BRI</span>
                            <div> <span class="fw-bold h3">Rp
                                    {{ number_format($bri, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-success text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-3x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>BNI</span>
                            <div> <span class="fw-bold h3">Rp
                                    {{ number_format($bni, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>



                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-primary text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-3x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>MANDIRI</span>
                            <div> <span class="fw-bold h3">Rp
                                    {{ number_format($mandiri, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-danger text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-3x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>BCA</span>
                            <div> <span class="fw-bold h3">Rp
                                    {{ number_format($bca, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
        <div class="col">
            <div class="card card-custom bg-warning text-white gutter-b">
                <div class="card-body pt-5 pb-3">
                    <div class="d-flex">
                        <span class="svg-icon svg-icon-3x svg-icon-white">
                            <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo2/dist/../src/media/svg/icons/Shopping/Money.svg--><svg
                                xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="50px"
                                viewBox="0 0 24 24" version="1.1">
                                <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                    <rect x="0" y="0" width="24" height="24" />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z"
                                        fill="#000000" opacity="0.3"
                                        transform="translate(11.500000, 12.000000) rotate(-345.000000) translate(-11.500000, -12.000000) " />
                                    <path
                                        d="M2,6 L21,6 C21.5522847,6 22,6.44771525 22,7 L22,17 C22,17.5522847 21.5522847,18 21,18 L2,18 C1.44771525,18 1,17.5522847 1,17 L1,7 C1,6.44771525 1.44771525,6 2,6 Z M11.5,16 C13.709139,16 15.5,14.209139 15.5,12 C15.5,9.790861 13.709139,8 11.5,8 C9.290861,8 7.5,9.790861 7.5,12 C7.5,14.209139 9.290861,16 11.5,16 Z M11.5,14 C12.6045695,14 13.5,13.1045695 13.5,12 C13.5,10.8954305 12.6045695,10 11.5,10 C10.3954305,10 9.5,10.8954305 9.5,12 C9.5,13.1045695 10.3954305,14 11.5,14 Z"
                                        fill="#000000" />
                                </g>
                            </svg>
                            <!--end::Svg Icon-->
                        </span>
                        <div class="pl-5">

                            <span>QRIS</span>
                            <div> <span class="fw-bold h3">Rp
                                    {{ number_format($qris, '0', ',', '.') }}</span>
                            </div>
                        </div>
                    </div>


                </div>

            </div>

        </div>
    </div>
    @php
        if (\Auth::user()->role == 5) {
            $laporan_type = 'Pengantaran';
            $row_penyerahan = 'Kurir';
            $lap_table = ' (Kurir)';
        } else {
            $laporan_type = 'Penerimaan';
            $row_penyerahan = 'Staff Penyerahan';
             $lap_table = ' (Staff)';
        }
    @endphp
     <form method="GET" action="{{ url()->current() }}" class="mb-5">
                <div class="card card-custom gutter-b">
                    <div class="card-body py-4">
                        <div class="d-flex align-items-center flex-wrap">
                            <label class="mr-3 mb-0 font-weight-bold text-muted">Tanggal Penyerahan :</label>
                            <input 
                                type="date" 
                                name="tanggal" 
                                class="form-control form-control-sm mr-3" 
                                style="width:180px"
                                value="{{ request('tanggal', date('Y-m-d')) }}"
                            >
                            <button type="submit" class="btn btn-primary btn-sm mr-2">
                                <i class="la la-filter"></i> Filter
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-secondary btn-sm">
                                <i class="la la-refresh"></i> Hari Ini
                            </a>
                        </div>
                    </div>
                </div>
            </form>

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label justify-content-start">Laporan Harian {{ $laporan_type }} Paket HabibiTravel
                    <span class="text-primary">
                        {{ \Carbon\Carbon::parse(request('tanggal', date('Y-m-d')))->translatedFormat('d F Y') }}
                    </span>
                    <div class="text-muted pt-2 font-size-sm">Laporan harian dari tiap penyerahan paket kepada costumer
                    </div>
                     @if (\Auth::user()->role == 2)
                        <div class=" pt-5">Filter By Operator : <span
                                class="badge badge-primary">{{ \Auth::user()->name }}</span>
                        </div>
                      @elseif (\Auth::user()->role == 5)
                        <div class=" pt-5">Filter By Kurir : <span
                                class="badge badge-primary">{{ \Auth::user()->name }}</span>
                        </div>
                    @endif
                </h3>
            </div>
        </div>
        
        <div class="card-body">
           

            <div class="table-responsive">

                <table class="table table-bordered table-hover" id="table" width="100%">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Resi</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Tanggal Penyerahan</th>
                            <th>Customer</th>
                            <th>Transportation</th>
                            <th>Payment Method</th>
                            <th>Bank</th>
                            <th>Ongkir</th>
                            <th>Total</th>
                            <th>Staff Pembayaran</th>
                           <th>{{ $row_penyerahan }}</th>

                        </tr>
                    </thead>

                    <tbody>
                        @php
                            $no = 1;
                        @endphp
                        @foreach ($order_status as $status)
                            @php
                                $orders = Order::with(['customer', 'subdivision', 'orderCartons', 'user'])
                                    ->where('id', $status->order_id)
                                    ->get();
                                
                            @endphp
                            @foreach ($orders as $order)
                                @php
                                    $pembayaran = Orderstatus::where('order_id', $order->id)
                                        ->whereIn('status_id', [5])
                                        ->get();
                                @endphp
                                <tr>
                                    <td>
                                        {{ $no++ }}
                                    </td>
                                    <td>
                                        <a href="{{ url('/order') }}/{{ $order->id }}"
                                            class="text-black">{{ $order->no_resi }}</a>
                                    </td>
                                    <td>
                                        @foreach ($pembayaran as $bayar)
                                            {{ $bayar->date }}
                                        @endforeach
                                    </td>
                                    <td>
                                        {{ $status->date }}
                                    </td>
                                    <td>
                                        {{ $order->customer->name }}
                                    </td>
                                    <td>

                                        @if ($order->transportation_type == 1)
                                            <span class="badge badge-primary">Udara</span>
                                        @elseif ($order->transportation_type == 2)
                                            <span class="badge badge-success">Laut</span>
                                        @else
                                            <span class="text-danger">null </span>
                                        @endif

                                    </td>
                                    <td>

                                        @foreach ($pembayaran as $bayar)
                                            @if ($bayar->method_id == 1)
                                                <span class="text-primary">Cash</span>
                                            @elseif ($bayar->method_id == 2)
                                                <span class="text-primary">Transfer Jakarta</span>
                                            @elseif ($bayar->method_id == 3)
                                                <span class="text-primary">Transfer Merauke</span>
                                            @else
                                                <span class="text-danger">null </span>
                                            @endif
                                        @endforeach

                                    </td>
                                    <td>

                                        @foreach ($pembayaran as $bayar)
                                            @if ($bayar->bank == 1)
                                                <span class="text-primary">BRI</span>
                                            @elseif ($bayar->bank == 2)
                                                <span class="text-primary">MANDIRI</span>
                                            @elseif ($bayar->bank == 3)
                                                <span class="text-primary">BCA</span>
                                            @elseif ($bayar->bank == 4)
                                                <span class="text-primary">BNI</span>
                                            @elseif ($bayar->bank == 5)
                                                <span class="text-primary">QRIS</span>
                                            @else
                                                <span class="text-danger">None </span>
                                            @endif
                                        @endforeach

                                    </td>
                                    <td>
                                        {{ $order->postal_fee }}
                                    </td>
                                    <td>
                                        {{ $order->total_fee }}
                                    </td>
                                    <td>
                                        @foreach ($pembayaran as $bayar)
                                            {{ $bayar->user->name }}
                                        @endforeach
                                    </td>
                                    <td>
                                        {{ $status->user->name }} {{ $lap_table}}
                                    </td>

                                </tr>
                            @endforeach
                        @endforeach

                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Resi</th>
                            <th>Tanggal Pembayaran</th>
                            <th>Tanggal Penyerahan</th>
                            <th>Customer</th>
                            <th>Transportation</th>
                            <th>Payment Method</th>
                            <th>Bank</th>
                            <th>Ongkir</th>
                            <th>Total</th>
                            <th>Staff Pembayaran</th>
                            <th>{{ $row_penyerahan }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>
@endsection

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endsection


{{-- Scripts Section --}}
@section('scripts')
    {{-- vendors --}}
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>

    {{-- page scripts --}}
    <script src="{{ asset('js/pages/crud/datatables/basic/basic.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/compressimage.js') }}" type="text/javascript"></script>
    <script>
        $(document).ready(function() {
            //konfigurasi DataTable pada tabel dengan id example dan menambahkan  div class dateseacrhbox dengan dom untuk meletakkan inputan daterangepicker
            var $dTable = $('#table').DataTable({
                "dom": "<'row'<'col-sm-4'B><'col-sm-5' ><'col-sm-3'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                scrollX: true,
                paging: true,
                // dom: 'Bfrtip',
                buttons: [{
                        extend: 'pdfHtml5',
                        orientation: 'landscape',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Laporan Penerimaan Paket {{ date('d F Y') }}',

                    },
                    {
                        extend: 'excel',
                        orientation: 'landscape',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Laporan Penerimaan Paket {{ date('d F Y') }}',

                    },
                    {
                        extend: 'csv',
                        orientation: 'landscape',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Laporan Penerimaan Paket {{ date('d F Y') }}',

                    },
                ]
            });

        });
    </script>
@endsection
