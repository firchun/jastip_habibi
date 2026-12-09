{{-- Extends layout --}}

@extends('layout.default')



{{-- Content --}}

@section('content')

    <div class="row">

        <div class="col-xl-4">

            <div class="card card-custom bg-info card-stretch gutter-b">

                <!--begin::Body-->

                <div class="card-body">

                    <span class="svg-icon svg-icon-2x svg-icon-white">

                        <!--begin::Svg Icon | path:/var/www/preview.keenthemes.com/metronic/releases/2021-05-14-112058/theme/html/demo1/dist/../src/media/svg/icons/Communication/Mail-box.svg-->

                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"

                            height="24px" viewBox="0 0 24 24" version="1.1">

                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">

                                <rect x="0" y="0" width="24" height="24" />

                                <path

                                    d="M22,17 L22,21 C22,22.1045695 21.1045695,23 20,23 L4,23 C2.8954305,23 2,22.1045695 2,21 L2,17 L6.27924078,17 L6.82339262,18.6324555 C7.09562072,19.4491398 7.8598984,20 8.72075922,20 L15.381966,20 C16.1395101,20 16.8320364,19.5719952 17.1708204,18.8944272 L18.118034,17 L22,17 Z"

                                    fill="#000000" />

                                <path

                                    d="M2.5625,15 L5.92654389,9.01947752 C6.2807805,8.38972356 6.94714834,8 7.66969497,8 L16.330305,8 C17.0528517,8 17.7192195,8.38972356 18.0734561,9.01947752 L21.4375,15 L18.118034,15 C17.3604899,15 16.6679636,15.4280048 16.3291796,16.1055728 L15.381966,18 L8.72075922,18 L8.17660738,16.3675445 C7.90437928,15.5508602 7.1401016,15 6.27924078,15 L2.5625,15 Z"

                                    fill="#000000" opacity="0.3" />

                                <path

                                    d="M11.1288761,0.733697713 L11.1288761,2.69017121 L9.12120481,2.69017121 C8.84506244,2.69017121 8.62120481,2.91402884 8.62120481,3.19017121 L8.62120481,4.21346991 C8.62120481,4.48961229 8.84506244,4.71346991 9.12120481,4.71346991 L11.1288761,4.71346991 L11.1288761,6.66994341 C11.1288761,6.94608579 11.3527337,7.16994341 11.6288761,7.16994341 C11.7471877,7.16994341 11.8616664,7.12798964 11.951961,7.05154023 L15.4576222,4.08341738 C15.6683723,3.90498251 15.6945689,3.58948575 15.5161341,3.37873564 C15.4982803,3.35764848 15.4787093,3.33807751 15.4576222,3.32022374 L11.951961,0.352100892 C11.7412109,0.173666017 11.4257142,0.199862688 11.2472793,0.410612793 C11.1708299,0.500907473 11.1288761,0.615386087 11.1288761,0.733697713 Z"

                                    fill="#000000" fill-rule="nonzero"

                                    transform="translate(11.959697, 3.661508) rotate(-270.000000) translate(-11.959697, -3.661508) " />

                            </g>

                        </svg>

                        <!--end::Svg Icon-->

                    </span>

                    <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"

                        id="not_carton">0</span>

                    <span class="font-weight-bold text-white font-size-sm">Belum di masukan karton</span>

                </div>

                <!--end::Body-->

            </div>

        </div>

        <div class="col-xl-4">

            <div class="card card-custom bg-danger card-stretch gutter-b">

                <!--begin::Body-->

                <div class="card-body">

                    <span class="svg-icon svg-icon-2x svg-icon-white">

                        <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Media/Equalizer.svg-->

                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"

                            height="24px" viewBox="0 0 24 24" version="1.1">

                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">

                                <rect x="0" y="0" width="24" height="24"></rect>

                                <rect fill="#000000" opacity="0.3" x="13" y="4" width="3"

                                    height="16" rx="1.5"></rect>

                                <rect fill="#000000" x="8" y="9" width="3" height="11"

                                    rx="1.5"></rect>

                                <rect fill="#000000" x="18" y="11" width="3" height="9"

                                    rx="1.5"></rect>

                                <rect fill="#000000" x="3" y="13" width="3" height="7"

                                    rx="1.5"></rect>

                            </g>

                        </svg>

                        <!--end::Svg Icon-->

                    </span>

                    <span class="card-title font-weight-bolder text-white font-size-h2 mb-0 mt-6 d-block"

                        id="not_taken">0</span>

                    <span class="font-weight-bold text-white font-size-sm">Belum di ambil</span>

                </div>

                <!--end::Body-->

            </div>

        </div>

        <div class="col-xl-4">

            <div class="card card-custom bgi-no-repeat card-stretch gutter-b"

                style="background-position: right top; background-size: 30% auto; background-image: url(assets/media/svg/shapes/abstract-1.svg)">

                <!--begin::Body-->

                <div class="card-body">

                    <span class="svg-icon svg-icon-2x svg-icon-info">

                        <!--begin::Svg Icon | path:/metronic/theme/html/demo1/dist/assets/media/svg/icons/Communication/Mail-opened.svg-->

                        <svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="24px"

                            height="24px" viewBox="0 0 24 24" version="1.1">

                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">

                                <rect x="0" y="0" width="24" height="24"></rect>

                                <path

                                    d="M6,2 L18,2 C18.5522847,2 19,2.44771525 19,3 L19,12 C19,12.5522847 18.5522847,13 18,13 L6,13 C5.44771525,13 5,12.5522847 5,12 L5,3 C5,2.44771525 5.44771525,2 6,2 Z M7.5,5 C7.22385763,5 7,5.22385763 7,5.5 C7,5.77614237 7.22385763,6 7.5,6 L13.5,6 C13.7761424,6 14,5.77614237 14,5.5 C14,5.22385763 13.7761424,5 13.5,5 L7.5,5 Z M7.5,7 C7.22385763,7 7,7.22385763 7,7.5 C7,7.77614237 7.22385763,8 7.5,8 L10.5,8 C10.7761424,8 11,7.77614237 11,7.5 C11,7.22385763 10.7761424,7 10.5,7 L7.5,7 Z"

                                    fill="#000000" opacity="0.3"></path>

                                <path

                                    d="M3.79274528,6.57253826 L12,12.5 L20.2072547,6.57253826 C20.4311176,6.4108595 20.7436609,6.46126971 20.9053396,6.68513259 C20.9668779,6.77033951 21,6.87277228 21,6.97787787 L21,17 C21,18.1045695 20.1045695,19 19,19 L5,19 C3.8954305,19 3,18.1045695 3,17 L3,6.97787787 C3,6.70173549 3.22385763,6.47787787 3.5,6.47787787 C3.60510559,6.47787787 3.70753836,6.51099993 3.79274528,6.57253826 Z"

                                    fill="#000000"></path>

                            </g>

                        </svg>

                        <!--end::Svg Icon-->

                    </span>

                    <span class="card-title font-weight-bolder text-dark-75 font-size-h2 mb-0 mt-6 d-block"

                        id="not_paid">0</span>

                    <span class="font-weight-bold text-muted font-size-sm">Belum di bayar</span>

                </div>

                <!--end::Body-->

            </div>

        </div>

    </div>





    <div class="card card-custom">

        <div class="card-header flex-wrap border-0 pt-6 pb-0">

            <div class="card-title">

                <h3 class="card-label">Daftar Titipan

                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->

                </h3>

            </div>

            <div class="card-toolbar">



                <!--begin::Button-->

                <a href="#" class="btn btn-primary font-weight-bolder" data-toggle="modal" data-target="#addModal"

                    id="btn-add-order">

                    <span class="svg-icon svg-icon-md">

                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->

                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24"

                            version="1.1">

                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">

                                <rect x="0" y="0" width="24" height="24" />

                                <circle fill="#000000" cx="9" cy="15" r="6" />

                                <path

                                    d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"

                                    fill="#000000" opacity="0.3" />

                            </g>

                        </svg>

                        <!--end::Svg Icon-->

                    </span>Tambah</a>

                <!--end::Button-->

            </div>

        </div>



        <div class="card-body">





            <!--begin::Search Form-->

            <div class="mt-2 mb-5 mt-lg-5 mb-lg-10">

                <div class="row align-items-center">

                    <div class="col-md-10 col-lg-10 col-xl-10">

                        <div class="row align-items-center">

                            <div class="col-md-4 my-2 my-md-0 text-center">

                                <label>Periode</label>

                                <div class="d-flex align-items-center">



                                    <div class="input-daterange input-group" id="filter_date"

                                        data-date-format="yyyy-mm-dd">

                                        {!! Form::text('date_start', null, ['class' => 'form-control', 'id' => 'date_start', 'autocomplete' => 'off']) !!}

                                        <div class="input-group-append">

                                            <span class="input-group-text">

                                                <i class="la la-ellipsis-h"></i>

                                            </span>

                                        </div>

                                        {!! Form::text('date_end', null, ['class' => 'form-control', 'id' => 'date_end', 'autocomplete' => 'off']) !!}

                                    </div>



                                </div>

                            </div>



                            <div class="col-md-3 my-2 my-md-0 text-center">

                                <label>Transportasi</label>

                                <div class="d-flex align-items-center">



                                    {!! Form::select('transfortasion_type', ['0' => 'Semua', '1' => 'Udara', '2' => 'Laut'], 0, [

                                        'class' => 'form-control',

                                        'id' => 'filter_transfortasion_type',

                                    ]) !!}

                                </div>

                            </div>

                            <div class="col-md-3 my-2 my-md-0 text-center">

                                <label>Pengambilan</label>

                                <div class="d-flex align-items-center">

                                    {!! Form::select('status_ambil', ['0' => 'Semua', '1' => 'Belum di ambil', '2' => 'Sudah di ambil'], 1, [

                                        'class' => 'form-control',

                                        'id' => 'filter_status_ambil',

                                    ]) !!}

                                </div>

                            </div>

                            <div class="col-md-2 my-2 my-md-0 text-center">

                                <label>Karton</label>

                                <div class="d-flex align-items-center">



                                    {!! Form::select('status_carton', ['0' => 'Semua', '1' => 'Belum Masuk', '2' => 'Sudah masuk'], 1, [

                                        'class' => 'form-control',

                                        'id' => 'filter_status_carton',

                                    ]) !!}

                                </div>

                            </div>

                        </div>

                    </div>

                    <div class="col-md-2 col-lg-2 mt-4 mt-lg-0">

                        <a href="#" class="btn btn-light-primary btn-block px-6 font-weight-bold"

                            onclick="getData(false)">

                            <i class="fa fa-search"></i> Cari

                        </a>

                    </div>

                </div>

            </div>

            <!--end::Search Form-->













            <div class="table-responsive">



                <table class="table table-bordered table-hover" id="datatable-ajax">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Actions</th>

                            <th>Kirim Tagihan</th>

                            <th>Bayar</th>

                            <th>Karton</th>

                            <th>Ambil</th>

                            <th>Resi</th>

                            <th>Tgl Terima</th>

                            <th>Customer</th>

                            <th>Phone</th>

                            <th>Cabang</th>

                            <th>Harga</th>

                            <th>Berat</th>

                            <th>Ongkos Kirim</th>

                            <th>Total</th>

                        </tr>

                    </thead>



                    <tbody>



                    </tbody>

                    <tfoot>

                        <tr>

                            <th>#</th>

                            <th>Actions</th>

                            <th>Kirim Tagihan</th>

                            <th>Bayar</th>

                            <th>Karton</th>

                            <th>Ambil</th>

                            <th>Resi</th>

                            <th>Tgl Terima</th>

                            <th>Customer</th>

                            <th>Phone</th>

                            <th>Cabang</th>

                            <th>Harga</th>

                            <th>Berat</th>

                            <th>Ongkos Kirim</th>

                            <th>Total</th>

                        </tr>

                    </tfoot>

                </table>



            </div>



        </div>

    </div>













    <!-- Modal-->

    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel"

        aria-hidden="true">

        <div class="modal-dialog modal-dialog-scrollable" role="document">



            <div class="modal-content">



                <div class="modal-header">

                    <h5 class="modal-title" id="addModalLabel">

                        Tambah Jastip

                        <div class="spinner-border add-loading" role="status">

                            <span class="sr-only">Loading...</span>

                        </div>

                    </h5>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">

                        <i aria-hidden="true" class="ki ki-close"></i>

                    </button>

                </div>

                <div class="modal-body">











                    <div class="box-custom">

                        <div class="form-group">

                            <input name="foto" type="file" class="form-control" id="file_foto1">

                        </div>

                        <div class="form-group">

                            <input name="foto2" type="file" class="form-control" id="file_foto2">

                        </div>





                        <!-- Multiple foto -->

                        <div id="list-file_foto"></div>

                        <button class="btn btn-success btn-sm font-weight-bolder" id="btn-add-foto"><i

                                class="fa fa-plus"></i> Tambah</button>



                    </div>





                    <form method="post" action="{{ route('order.store-api') }}" enctype="multipart/form-data"

                        id="myform">

                        @csrf





                        {!! Form::hidden('id', null, ['class' => 'form-control', 'placeholder' => '', 'id' => 'txt_id']) !!}



                        <div class="form-group">

                            <label>Pelanggan</label>



                            <div style="margin:5px 0;">

                                <a href="#" class="btn btn-primary font-weight-bolder" data-toggle="modal"

                                    data-target="#customerModal" id="opencustmodal"><i class="fa fa-user"></i> Pilih

                                    Pelanggan</a>

                                <a href="#" class="btn btn-warning font-weight-bolder" data-toggle="modal"

                                    data-target="#customerAddModal"><i class="fa fa-user-plus"></i> Tambah Pelanggan</a>

                            </div>



                            {!! Form::hidden('customer_id', null, [

                                'class' => 'form-control',

                                'placeholder' => '',

                                'id' => 'txt_customer_id',

                            ]) !!}

                            {!! Form::text('customer_name', null, [

                                'class' => 'form-control',

                                'placeholder' => 'Pelanggan',

                                'id' => 'txt_customer_name',

                                'required',

                            ]) !!}



                            <span class="form-text text-muted">Pilih pelanggan atau tambah baru</span>

                        </div>

                        

                        <div class="row">

                            <div class="col-6">

                                <div class="form-group">

                                    <label>Dari</label>

                                    {!! Form::select('subdivision_id_from', ['' => '-- Select --'], 1, [

                                        'class' => 'form-control',

                                        'id' => 'select_subdivision_id_from',

                                    ]) !!}

                                    

                                </div>

                            </div>

                            <div class="col-6">

                                <div class="form-group">

                                    <label>Tujuan</label>

                                    {!! Form::select('subdivision_id', ['' => '-- Select --'], 2, [

                                        'class' => 'form-control',

                                        'id' => 'select_subdivision_id',

                                    ]) !!}

                                </div>

                            </div>

                            </div>





                       <!--<div class="row">-->

                       <!--     <div class="col-6">-->

                       <!--         <div class="form-group">-->

                       <!--             <label>Dari</label>-->

                       <!--             <select class="form-control" name="subdivision_id_from" id="subdivision_id_from">-->

                       <!--                     @foreach (\App\Models\Subdivisions::get() as $datas)-->

                       <!--                         <option value="{{ $datas->id }}" {{\Auth::user()->subdivision->id==$datas->id? 'selected':''}}> {{ $datas->name }}</option>-->

                       <!--                     @endforeach-->

                       <!--             </select>-->

                       <!--         </div>-->

                       <!--     </div>-->

                       <!--     <div class="col-6">-->

                       <!--         <div class="form-group">-->

                       <!--             <label>Tujuan</label>-->

                       <!--             <select class="form-control" name="subdivision_id" id="subdivision_id">-->

                       <!--                     @foreach (\App\Models\Subdivisions::get() as $datas)-->

                       <!--                         <option value="{{ $datas->id }}" {{$datas->id==2? 'selected':''}}> {{ $datas->name }}</option>-->

                       <!--                     @endforeach-->

                       <!--             </select>-->

                       <!--         </div>-->

                       <!--     </div>-->

                       <!-- </div>-->



                        <div class="form-group">

                            <label>Type</label>

                            {!! Form::select(

                                'transportation_type',

                                [null => '-- Pilih type transportasi --', '1' => 'Udara', '2' => 'Laut', '3' => 'Darat'],

                                null,

                                ['class' => 'form-control', 'id' => 'select_type'],

                            ) !!}

                        </div>



                        <div class="form-group">

                            <label>Berat <span class="text-danger">*</span></label>

                            <div class="radio-inline">

                                <label class="radio">

                                    {!! Form::radio('weight', 1, false, ['class' => 'form-controll']) !!}

                                    <span></span>Item

                                </label>

                                <label class="radio">

                                    {!! Form::radio('weight', 2, false, ['class' => 'form-controll']) !!}

                                    <span></span>Volume

                                </label>

                                <label class="radio">

                                    {!! Form::radio('weight', 3, false, ['class' => 'form-controll']) !!}

                                    <span></span>Unit

                                </label>

                            </div>

                            <span class="form-text text-muted">Pilih berat yang akan digunakan</span>

                        </div>







                        <div id="box-price">



                            <div class="form-group item-unit-hidden">

                                <label>

                                    Harga

                                    <div class="spinner-border spinner-border-sm add-price-loading" role="status">

                                        <span class="sr-only">Loading...</span>

                                    </div>

                                </label>

                                {!! Form::select('price', ['0' => '-- Select --'], null, ['class' => 'form-control', 'id' => 'select_price']) !!}

                            </div>



                            <!--begin::Row-->

                            <div class="row item-unit-hidden">

                                <div class="col-6">

                                    <!--begin::List Widget 1-->

                                    <div class="card card-custom card-stretch gutter-b">

                                        <!--begin::Body-->

                                        <div class="card-body pt-8">

                                            <div class="form-group">

                                                <label>Berat Item</label>

                                                {!! Form::text('weight_item', 0, [

                                                    'class' => 'form-control',

                                                    'placeholder' => 'Berat Item',

                                                    'id' => 'txt_weight_item',

                                                ]) !!}

                                            </div>

                                        </div>

                                        <!--end::Body-->

                                    </div>

                                    <!--end::List Widget 1-->

                                </div>

                                <div class="col-6">

                                    <!--begin::List Widget 1-->

                                    <div class="card card-custom card-stretch gutter-b">

                                        <!--begin::Body-->

                                        <div class="card-body pt-8">



                                            <div class="form-group">

                                                <label>Jenis Pembagi</label>



                                                {!! Form::select('jenis_pembagi', ['1' => 'Default 6000', '2' => 'Kapal Cepat 4000'], null, [

                                                    'class' => 'form-control',

                                                    'id' => 'select_jenis_pembagi',

                                                ]) !!}

                                            </div>



                                            <div class="form-group">

                                                <label>Panjang</label>

                                                {!! Form::text('weight_volume_length', 0, [

                                                    'class' => 'form-control',

                                                    'placeholder' => 'panjang',

                                                    'id' => 'txt_weight_volume_length',

                                                ]) !!}

                                            </div>

                                            <div class="form-group">

                                                <label>Luas</label>

                                                {!! Form::text('weight_volume_breadth', 0, [

                                                    'class' => 'form-control',

                                                    'placeholder' => 'luas',

                                                    'id' => 'txt_weight_volume_breadth',

                                                ]) !!}

                                            </div>

                                            <div class="form-group">

                                                <label>Tinggi</label>

                                                {!! Form::text('weight_volume_height', 0, [

                                                    'class' => 'form-control',

                                                    'placeholder' => 'tinggi',

                                                    'id' => 'txt_weight_volume_height',

                                                ]) !!}

                                            </div>

                                            <div class="form-group">

                                                <label><strong>Berat Volume</strong></label>

                                                {!! Form::text('weight_volume', 0, [

                                                    'class' => 'form-control',

                                                    'placeholder' => 'berat volume',

                                                    'id' => 'txt_weight_volume',

                                                ]) !!}

                                            </div>

                                        </div>

                                        <!--end::Body-->

                                    </div>

                                    <!--end::List Widget 1-->

                                </div>

                            </div>







                            <div class="form-group">

                                <label>Harga Ongkos Kirim<span class="text-danger">*</span></label>

                                {!! Form::text('postal_fee', null, [

                                    'class' => 'form-control',

                                    'placeholder' => 'Harga Ongkos Kirim',

                                    'id' => 'txt_postal_fee',

                                ]) !!}

                                <span class="form-text text-muted">Pastikan pilih berat yang akan digunakan item /

                                    volume</span>

                            </div>









                            <!--

                                                                                                                                        | Get other price by js

                                                                                                                                        | - cod_fee

                                                                                                                                        | - packing_fee

                                                                                                                                        | - pick_up_fee

                                                                                                                                        | - other_fee

                                                                                                                                        -->



                            <div id="list-price"></div>

                            <button class="btn btn-success btn-sm font-weight-bolder" id="btn-add-price"><i

                                    class="fa fa-plus"></i> Tambah</button>

                            <div class="spinner-border spinner-border-sm add-fee-loading" role="status">

                                <span class="sr-only">Loading...</span>

                            </div>

                            <hr />

                            <!-- end other price -->

                            @if (Auth::user()->isAdministrator() || Auth::user()->isAdmin())
                                <div class="form-group">
                                    <label><strong>Promo Potongan (Khusus Admin)</strong></label>
                                    <select name="promo_id" id="select_promo" class="form-control">
                                        <option value="">-- Tanpa Promo --</option>
                                    </select>
                                    <span class="form-text text-muted" id="promo_helper_text">
                                        Promo otomatis menyesuaikan berat paket &amp; jalur pengiriman.
                                    </span>
                                </div>

                                <div class="form-group">
                                    <label>Potongan Promo (Rp)</label>
                                    <input type="text" name="discount_amount" id="txt_discount_amount" class="form-control bg-light" value="0" readonly />
                                    <input type="hidden" name="discount_percent" id="txt_discount_percent" value="0" />
                                </div>
                            @endif

                            <div class="form-group">

                                <label><strong>Total Harga</strong><span class="text-danger">*</span></label>

                                {!! Form::text('total_fee', null, [

                                    'class' => 'form-control',

                                    'placeholder' => 'Total Harga',

                                    'id' => 'txt_total_fee',

                                ]) !!}

                            </div>

                        </div>

















                        <div class="form-group">

                            <label>Tanggal Timbang<span class="text-danger">*</span></label>

                            {!! Form::text('date', old('date', date('Y-m-d')), [

                                'class' => 'form-control',

                                'placeholder' => 'Date',

                                'id' => 'txt_date',
                                'min' => date('Y-m-d'),

                                'data-date-format' => 'yyyy-mm-dd',

                                'autocomplete' => 'off',

                            ]) !!}

                        </div>



                        <div class="form-group">

                            <label>Description</label>

                            {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => '3', 'id' => 'txt_description']) !!}

                        </div>





                        <!-- Foto -->

                        <input type="hidden" id="input_foto1" name="input_foto1" value="">

                        <input type="hidden" id="input_foto2" name="input_foto2" value="">



                        <div id="list-input_foto"></div>

                        <!-- end Foto -->





                        <div>



                            <button type="button" class="btn btn-light-primary font-weight-bold"

                                data-dismiss="modal">Close</button>

                            <button type="submit" class="btn btn-primary font-weight-bold" id="save">Save</button>



                            <div class="spinner-border spinner-border-sm add-save-loading" role="status">

                                <span class="sr-only">Loading...</span>

                            </div>



                        </div>





                    </form>



                </div>



            </div>





        </div>

    </div>





    @include('pages/order/dialog-customer')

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

        var counter_element_foto = 3;



        /**

         * Get data...

         */

        $(function() {

            var d = new Date();

            $('#date_end').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate());



            d.setDate(d.getDate() - 3);

            $('#date_start').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate());



            getData(true);

        });



        function getData(first_reload) {



            var status_ambil = $('#filter_status_ambil').val();

            var status_carton = $('#filter_status_carton').val();

            var date_start = $('#date_start').val();

            var date_end = $('#date_end').val();

            var transfortasi_type = $('#filter_transfortasion_type').val();



            /** Remove */



            if ($.fn.DataTable.isDataTable('#datatable-ajax')) {

                $('#datatable-ajax').DataTable().destroy();

            }



            $('#datatable-ajax tbody').empty();





            $('#datatable-ajax tfoot th').each(function(index, value) {

                var title = $(this).text();

                if (index > 5) // id and action

                    $(this).html('<input type="text" style="width:100px;" placeholder="Search ' + title + '" />');

            });



            var table = $('#datatable-ajax').DataTable({

                processing: true,

                serverSide: true,

                ajax: `order/datatable/${date_start}/${date_end}/${status_ambil}/${transfortasi_type}/${status_carton}`,

                order: [

                    [7, "desc"]

                ], //or asc 

                columns: [{

                        data: 'id',

                        name: 'id'

                    },

                    {

                        data: null,

                        className: "center",

                        width: '5%',

                        defaultContent: `

                        <div style="width:100px;">

                            <a href="#" class="btn btn-sm btn-clean btn-icon editor_view"><i class="la la-edit"></i></a> 

                            <button class="btn btn-sm btn-clean btn-icon editor_show"><i class="la la-eye"></i></button>

                            <button class="btn btn-sm btn-clean btn-icon editor_print"><i class="la la-print"></i></button>

                            <a href="" class="btn btn-sm btn-clean btn-icon editor_remove"><i class="la la-trash"></i></a>

                        </div>

                        `

                    },

                    {

                        data: 'is_send_bill',

                        render: function(data, type, row) {

                            if (row.is_send_bill == 1) {

                                return '<a href="#" class="btn btn-sm btn-clean btn-icon editor_send_again"><i class="fab fa-whatsapp text-disable"></i></a>';

                            } else {

                                return '<a href="#" class="btn btn-sm btn-clean btn-icon editor_send"><i class="fab fa-whatsapp text-success"></i></a>';

                            }

                        }

                    },

                    {

                        data: 'bayar',

                        render: function(data, type, row) {



                            var paid = false;



                            $.each(row.statuses, function(key, val) {



                                if (val.id == 5)

                                    paid = true;

                            });



                            if (paid) {

                                return '<span class="text-success">Sudah</span>';

                            } else {

                                return '<span class="text-danger">Belum</span>';

                                // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                            }



                        }

                    },

                    {

                        data: 'carton',

                        render: function(data, type, row) {



                            // order_cartons

                            var carton = false;

                            var carton_name = '';

                            $.each(row.order_cartons, function(key, val) {



                                carton = true;

                                carton_name = val.name + '<br/><i style="font-size:10px;">' + val

                                    .date + '</i>';

                            });



                            if (carton) {

                                return `<span class="text-success">${carton_name}</span>`;

                            } else {

                                return '<span class="text-danger">Belum</span>';

                            }

                        }

                    },

                    {

                        data: 'ambil',

                        render: function(data, type, row) {



                            var paid = false;



                            $.each(row.statuses, function(key, val) {



                                if (val.id == 7)

                                    paid = true;

                            });



                            if (paid) {

                                return '<span class="text-success">Sudah</span>';

                            } else {

                                return '<span class="text-danger">Belum</span>';

                                // <a href="#" class="btn btn-sm btn-clean btn-icon updateambil_view"><i class="la la-check"></i></a>

                            }



                        }

                    },

                    {

                        data: 'no_resi',

                        name: 'no_resi'

                    },

                    {

                        data: 'date',

                        name: 'date'

                    },

                    {

                        data: 'customer.name',

                        name: 'customer.name'

                    },

                    {

                        data: 'customer.phone',

                        name: 'customer.phone'

                    },

                    /*{ 

                        data: 'customer',

                        render: function (data, type, row) {

                            return '<strong>'+row.customer.name + '</strong><br>' + row.customer.phone + '';

                        }

                    },*/

                    {

                        data: 'subdivision.name',

                        name: 'subdivision.name'

                    },

                    {

                        data: 'price',

                        name: 'price'

                    },

                    {

                        data: 'weight',

                        name: 'weight'

                    },

                    {

                        data: 'postal_fee',

                        name: 'postal_fee'

                    },

                    {

                        data: 'total_fee',

                        name: 'total_fee'

                    },

                ],

                fixedHeader: true,

                scrollX: true,

                initComplete: function() {

                    // Apply the search

                    this.api().columns().every(function() {

                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function() {

                            if (that.search() !== this.value) {

                                that

                                    .search(this.value)

                                    .draw();

                            }

                        });

                    });

                }

            });





            if (first_reload == true) {



                // View  record

                $('#datatable-ajax').on('click', 'a.editor_view', function(e) {

                    let id = $(this).closest('tr').find('td:eq( 0 )').text();



                    // window.location.href = 'order/'+id+'/edit';



                    // loading

                    $('.add-loading').addClass('active');





                    /**

                     * get by id with...

                     */

                    $.getJSON("order/get-by-id-api/" + id, function(data) {



                        $('#txt_id').val(data['data']['id']);

                        $('#txt_customer_id').val(data['data']['customer_id']);

                        $('#txt_customer_name').val(data['data']['customer']['name']);

                        $('#select_subdivision_id_from').val(data['data']['subdivision_id_from']);

                        $('#select_subdivision_id').val(data['data']['subdivision_id']);

                        $('#select_type').val(data['data']['transportation_type']);





                        $("input[name=weight][value=" + data['data']['weight'] + "]").prop('checked',

                            true); // .attr('checked', 'checked');

                        // $('input:radio[name="weight"]').filter('[value=' + data['data']['weight'] + ']').attr('checked', true);



                        console.log('radio check');

                        console.log(data['data']['weight']);



                        setTimeout(function() {



                            var price = data['data']['price'] != null ? data['data']['price'] : 0;

                            getPrice(price);



                            $('#select_price').val(data['data']['price']);



                            $('#txt_weight_item').val(Number(data['data']['weight_item']));

                            $('#txt_weight_volume_length').val(data['data'][

                                'weight_volume_length'

                            ]);

                            $('#txt_weight_volume_breadth').val(data['data'][

                                'weight_volume_breadth'

                            ]);

                            $('#txt_weight_volume_height').val(data['data'][

                                'weight_volume_height'

                            ]);

                            $('#txt_weight_volume').val(data['data']['weight_volume']);



                            $('#txt_postal_fee').val(data['data']['postal_fee']);









                            /**

                             * Other fee

                             */



                            $('#list-price').html('');



                            $.each(data['data']['order_fees'], function(key, val) {



                                console.log(val);



                                $.getJSON(`order/get-fees`, function(data_fee) {



                                    var items = [];



                                    items.push(

                                        "<option value=''>--Pilih harga--</option>"

                                    );



                                    $.each(data_fee['data'], function(key_fee,

                                        val_fee) {



                                        if (val_fee.id == val.id) {



                                            items.push("<option value='" +

                                                val_fee.id +

                                                "' selected>" + val_fee

                                                .name + "</option>");



                                        } else {



                                            items.push("<option value='" +

                                                val_fee.id + "'>" +

                                                val_fee.name +

                                                "</option>");

                                        }

                                    });



                                    var price_element = `

                                        <div class="form-group row row-fee">

                                            <div class="col-lg-5">

                                                <select name="fee_type[]" class="form-control">${items}</select>

                                            </div>

                                            <div class="col-lg-5">

                                                <input type="text" name="fee[]" class="form-control" placeholder="Nominal" oninput="totalFee()" value="${val.pivot.fee}" />

                                            </div>

                                            <div class="col-lg-2">

                                                <a href="#" class="btn btn-danger font-weight-bolder btn-remove-fee"><i class="fa fa-trash-alt"></i></a>

                                            </div>

                                        </div>

                                    `;



                                    $('#list-price').append(price_element);



                                    $(".btn-remove-fee").click(function() {

                                        $(this).closest('.row-fee').remove()

                                            .slideUp();

                                        totalFee();

                                    });



                                    $('.add-loading').removeClass('active');



                                });



                            });



                            if (data['data']['order_fees'].length == 0) {

                                $('.add-loading').removeClass('active');

                            }







                            /** End */









                            if ($('#select_promo').length) {
                                $('#select_promo').val(data['data']['promo_id'] || '');
                                $('#txt_discount_amount').val(data['data']['discount_amount'] || 0);
                                $('#txt_discount_percent').val(data['data']['discount_percent'] || 0);
                                if (typeof refreshPromoOptions === 'function') {
                                    refreshPromoOptions(data['data']['promo_id'] || '');
                                }
                            }

                            $('#txt_total_fee').val(data['data']['total_fee']);

                            $('#txt_date').val(data['data']['date']);

                            $('#txt_description').val(data['data']['description']);



                        }, 2000);



                    });



                    $('#save').html('Update');

                    $('#addModal').modal('show');



                });









                $('#datatable-ajax').on('click', 'a.editor_send', function(e) {

                    let id = $(this).closest('tr').find('td:eq( 0 )').text();



                    sendBill(id);

                });



                $('#datatable-ajax').on('click', 'a.editor_send_again', function(e) {



                    let id = $(this).closest('tr').find('td:eq( 0 )').text();



                    Swal.fire({

                        title: "Apa anda yakin?",

                        text: "Jastip ini sudah di kirim tagihan!",

                        type: "warning",

                        dangerMode: true,

                        showCancelButton: true,

                        confirmButtonText: 'Kirim Lagi!',

                        cancelButtonText: 'Close!',

                        closeOnCancel: false,

                    }).then(function(isConfirm) {

                        if (isConfirm.value) {



                            sendBill(id);



                        } else {



                        }

                    });

                });











                $('#datatable-ajax').on('click', 'button.editor_show', function(e) {

                    let id = $(this).closest('tr').find('td:eq( 0 )').text();



                    console.log(id);



                    window.location.href = 'order/' + id;

                });



                $('#datatable-ajax').on('click', 'button.editor_print', function(e) {

                    let id = $(this).closest('tr').find('td:eq( 0 )').text();



                    console.log(id);



                    window.location.href = 'order/' + id + '/print';

                });





                $('#datatable-ajax').on('click', 'a.editor_remove', function(e) {



                    e.preventDefault(); // <--- prevent form from submitting



                    var id = $(this).closest('tr').find('td:eq( 0 )').text();

                    var token = $("meta[name='csrf-token']").attr("content");



                    Swal.fire({

                        title: "Are you sure?",

                        text: "Data ini akan hilang untuk selamanya!",

                        icon: "warning",

                        buttons: [

                            'No, cancel it!',

                            'Yes, I am sure!'

                        ],

                        dangerMode: true,

                        showCancelButton: true,

                    }).then(function(isConfirm) {

                        if (isConfirm.value) {



                            $.ajax({

                                url: "order/" + id,

                                type: 'POST',

                                data: {

                                    _method: 'delete',

                                    _token: "{{ csrf_token() }}"

                                },

                                success: function() {

                                    Swal.fire("Deleted", "Data sudah di hapus", "success");



                                    getData(false); // table.ajax.reload();

                                    table_customer.ajax.reload();

                                }

                            });



                        } else {

                            // swal("Cancelled", "Your imaginary file is safe :)", "error");

                        }

                    })



                });





                $('#datatable-ajax').on('click', 'a.updatebayar_view', function(e) {



                    e.preventDefault(); // <--- prevent form from submitting



                    var id = $(this).closest('tr').find('td:eq( 0 )').text();

                    var token = $("meta[name='csrf-token']").attr("content");



                    Swal.fire({

                        title: "Apakah anda yakin?",

                        text: "Status pembayaran akan di update menjadi sudah!",

                        icon: "warning",

                        buttons: [

                            'Tidak',

                            'Ya'

                        ],

                        dangerMode: true,

                        showCancelButton: true,

                    }).then(function(isConfirm) {

                        if (isConfirm.value) {



                            $.ajax({

                                url: "order/update-status-pembayaran/" + id,

                                type: 'POST',

                                data: {

                                    _method: 'post',

                                    _token: "{{ csrf_token() }}"

                                },

                                success: function() {

                                    Swal.fire("Pembayaran", "Update status pembayaran berhasil",

                                        "success");



                                    getData(false); // table.ajax.reload();

                                    table_customer.ajax.reload();

                                }

                            });



                        } else {

                            // swal("Cancelled", "Your imaginary file is safe :)", "error");

                        }

                    })

                });







                $('#datatable-ajax').on('click', 'a.updateambil_view', function(e) {



                    e.preventDefault(); // <--- prevent form from submitting



                    var id = $(this).closest('tr').find('td:eq( 0 )').text();

                    var token = $("meta[name='csrf-token']").attr("content");



                    Swal.fire({

                        title: "Apakah anda yakin?",

                        text: "Status pembayaran akan di update menadi sudah!",

                        icon: "warning",

                        buttons: [

                            'Tidak',

                            'Ya'

                        ],

                        dangerMode: true,

                        showCancelButton: true,

                    }).then(function(isConfirm) {

                        if (isConfirm.value) {



                            $.ajax({

                                url: "order/update-status-ambil/" + id,

                                type: 'POST',

                                data: {

                                    _method: 'post',

                                    _token: "{{ csrf_token() }}"

                                },

                                success: function() {

                                    Swal.fire("Pengambilan",

                                        "Update status pengambilan berhasil", "success");



                                    getData(false); // table.ajax.reload();

                                    table_customer.ajax.reload();

                                }

                            });



                        } else {

                            // swal("Cancelled", "Your imaginary file is safe :)", "error");

                        }

                    })

                });



            }





            summary();





        }

        

        





















        function sendBill(id) {



            $.getJSON("order/send-wa/" + id, function(data) {



                // Whatsapp link



                var phone = data['data']['phone'];

                var weight = data['data']['order']['weight'] == 1 ? data['data']['order']['weight_item'] : data[

                    'data']['order']['weight_volume'];

                var text =

                    `Hi *${data['data']['customer']['name']}*, _Jastip anda sudah di input_%0a${data['data']['text']}%0aBerat: ${weight}%0aTotal Harga: ${data['data']['order']['total_fee']}%0a%0aCheck status buka link ini : https://jastiphabibi.id/paket/${data['data']['order']['no_resi']}`;



                // window.location.href = 'https://api.whatsapp.com/send?phone='+phone+'&text='+text;



                window.open('https://api.whatsapp.com/send?phone=' + phone + '&text=' + text);





                /**

                 * Open popup confirmation send bill

                 */



                Swal.fire({

                    title: "Apa anda yakin?",

                    text: "Apakah anda sudah mengirim penagihan!",

                    type: "warning",

                    dangerMode: true,

                    showCancelButton: true,

                    confirmButtonText: 'Ya, Saya yakin!',

                    cancelButtonText: 'Tidak, Belum dikirim!',

                    closeOnCancel: false,

                }).then(function(isConfirm) {

                    if (isConfirm.value) {



                        $.getJSON("order/send-bill/" + id, function(data) {



                            if (data['success'] == true) {

                                Swal.fire("Update", "berhasil mengubah status penagihan",

                                    "success");



                                getData(false); // table.ajax.reload();

                                table_customer.ajax.reload();

                            } else {

                                Swal.fire("Update", "Status penagihan gagal di update", "error");

                            }

                        });



                    } else {



                    }

                });



            });

        }











        var avatar1 = new KTImageInput('kt_image_1');

        // summary();





        /**

         * -------------------------------------

         * Add data

         * -------------------------------------

         */



        /**

         * Get data customer...

         */

        // $(function() {



        var table_customer = $('#datatable-customer').DataTable({

            processing: true,

            serverSide: true,

            ajax: 'customer/datatable',

            columns: [{

                    data: 'id',

                    name: 'id'

                },

                {

                    data: 'name',

                    name: 'name'

                },

                {

                    data: 'phone',

                    name: 'phone'

                },

                {

                    data: 'address',

                    name: 'address'

                },

                {

                    data: null,

                    className: "center",

                    defaultContent: `

                        <a href="#" class="btn btn-sm btn-clean btn-icon select_view"><i class="la la-check"></i></a> 

                        `

                }

            ],

            fixedHeader: true,

            scrollX: true,

            scrollY: '300px'

        });



        $('#opencustmodal').on('click', function(e) {

            console.log('a');

            $('#datatable-customer').DataTable()

                .columns.adjust()

                .responsive.recalc();

            table_customer.columns.adjust().draw();

        })



        // Action

        $('#datatable-customer').on('click', 'a.select_view', function(e) {

            let id = $(this).closest('tr').find('td:eq( 0 )').text();

            let name = $(this).closest('tr').find('td:eq( 1 )').text();



            // window.location.href = 'order/'+id+'/edit';



            // put the id customer to the customer id text input

            $('#txt_customer_id').val(id);

            $('#txt_customer_name').val(name);



            $("#customerModal .close").click();

        });



        // });





        // add customer

        $('#save_customer').click(function() {





            $('.add-customer-loading').addClass('active');



            var name = $('#txt_add_customer_name').val();

            var phone = $('#txt_add_customer_phone').val();

            var address = $('#txt_add_customer_address').val();



            $.post("customer/store-api", {

                    name: name,

                    phone: phone,

                    address: address,

                    _token: "{{ csrf_token() }}"

                })

                .done(function(data) {



                    if (data['success'] == false) {



                        Swal.fire("Save", data['message'], "error");



                    } else {



                        var id = data['data'].id;

                        var name = data['data'].name;



                        $('#txt_customer_id').val(id);

                        $('#txt_customer_name').val(name);



                        $("#customerAddModal .close").click();



                    }





                    $('.add-customer-loading').removeClass('active');



                    // reset

                    $('#txt_add_customer_name').val('');

                    $('#txt_add_customer_phone').val('');

                    $('#txt_add_customer_address').val('');



                });

        });



















        // get subdivision

        $.getJSON("subdivision/all", function(data) {



            var items = [];

            items.push("<option value='2' selected>Merauke</option>");

            $.each(data['data'], function(key, val) {

                items.push("<option value='" + val.id + "'>" + val.name + "</option>");

            });

           



            $('#select_subdivision_id').html('').append(items);

        });



        // get subdivision from

         $.getJSON("subdivision/from", function(data) {



            var items = [];

            items.push("<option value='1'>Jakarta</option>");

            $.each(data['data'], function(key, val) {

                items.push("<option value='" + val.id + "'>" + val.name + "</option>");

            });



            $('#select_subdivision_id_from').html('').append(items);

        });

        /**

         * When chnage from and to chnage the price

         */

        function getPrice(price) {



            console.log('Price: ' + price);



            var from = $('#select_subdivision_id_from').val();

            var to = $('#select_subdivision_id').val();

            var type = $('#select_type').val() != '' ? $('#select_type').val() : null;



            if (from != null && to != null && type != null) {



                $('.add-price-loading').addClass('active');



                $.getJSON(`subdivision/get-prices/${from}/${to}/${type}`, function(data) {



                    var items = [];



                    items.push("<option value='0'>--Pilih harga--</option>");



                    $.each(data['data'], function(key, val) {

                        if (price != null && price == val.price) {

                            items.push("<option value='" + val.price + "' selected>" + val.price +

                                "</option>");

                        } else {

                            items.push("<option value='" + val.price + "'>" + val.price + "</option>");

                        }

                    });



                    $('#select_price').html('').append(items);



                    if (price == null) {

                        getPostalFee(null);

                    } else {

                        getPostalFee(true);

                    }



                    $('.add-price-loading').removeClass('active');

                });

            }

        }



        $('#select_subdivision_id').on('change', function() {

            getPrice(null);

        });



        $('#select_subdivision_id_from').on('change', function() {

            getPrice(null);

        });



        $('#select_type').on('change', function() {

            getPrice(null);

        });





        /**

         * Weight

         */



        function getWeightVolume() {

            console.log('getWeightVolume');

            var pembagi = 6000;



            var type = $('#select_jenis_pembagi').val();

            if (type == 2) pembagi = 4000;



            var length = Number($('#txt_weight_volume_length').val());

            var breadth = Number($('#txt_weight_volume_breadth').val());

            var height = Number($('#txt_weight_volume_height').val());



            $('#txt_weight_volume').val((length * breadth * height) / pembagi);



            getPostalFee(null);

        }



        $('#select_jenis_pembagi').on('input', function() {

            getWeightVolume();

        });



        $('#txt_weight_volume_length').on('input', function() {

            getWeightVolume();

        });



        $('#txt_weight_volume_breadth').on('input', function() {

            getWeightVolume();

        });



        $('#txt_weight_volume_height').on('input', function() {

            getWeightVolume();

        });





        function getPostalFee(edit) {

            var weight = 0;



            var radios = document.getElementsByName('weight');



            $('.item-unit-hidden').removeClass('hidden');



            console.log('getPostalFee: ' + edit);

            console.log(radios);

            console.log(radios[0].value);

            console.log(radios[1].value);

            console.log(radios[2].value);



            for (var i = 0; i < radios.length; i++) {



                console.log(radios[i].value);





                if (radios[i].checked) {

                    // do whatever you want with the checked radio

                    if (radios[i].value == 1) {



                        weight = $('#txt_weight_item').val();

                        break;



                    } else if (radios[i].value == 2) {



                        weight = $('#txt_weight_volume').val();

                        break;



                    } else if (radios[i].value == 3) {



                        // hidden weight setting and price only (postal_fee, packing_fee, total_fee)

                        $('.item-unit-hidden').addClass('hidden');



                    }

                }

            }





            if (edit == null) {



                var price = $('#select_price').val();



                $('#txt_postal_fee').val(Number(price) * Number(weight));



                totalFee();

            }

        }



        $('input:radio[name="weight"]').change(function() {

            console.log('weight chnage');

            getPostalFee(null);

        });







        $('#txt_postal_fee').on('input', function() {

            totalFee();

        });



        $('#btn-add-price').click(function() {



            $('#btn-add-price').attr("disabled", true);

            $('.add-fee-loading').addClass('active');



            $.getJSON(`order/get-fees`, function(data) {



                var items = [];



                items.push("<option value=''>--Pilih harga--</option>");





                $.each(data['data'], function(key, val) {



                    items.push("<option value='" + val.id + "'>" + val.name + "</option>");

                });



                var price_element = `

                    <div class="form-group row row-fee">

                        <div class="col-5">

                            <select name="fee_type[]" class="form-control">${items}</select>

                        </div>

                        <div class="col-5">

                            {!! Form::text('fee[]', null, [

                                'class' => 'form-control txt_fee',

                                'placeholder' => 'Nominal',

                                'oninput' => 'totalFee()',

                            ]) !!}    

                        </div>

                        <div class="col-2">

                            <a href="#" class="btn btn-danger font-weight-bolder btn-remove-fee"><i class="fa fa-trash-alt"></i></a>

                        </div>

                    </div>

                `;



                $('#list-price').append(price_element);



                $(".btn-remove-fee").click(function() {

                    $(this).closest('.row-fee').remove().slideUp();

                    totalFee();

                });



                $('.add-fee-loading').removeClass('active');

                $('#btn-add-price').attr("disabled", false);

            });



        });





        var activePromosList = [];

        function getEffectiveWeightKg() {
            var selectedWeightMode = $('input:radio[name="weight"]:checked').val();
            if (selectedWeightMode == 2) {
                return Number($('#txt_weight_volume').val()) || 0;
            }
            return Number($('#txt_weight_item').val()) || 0;
        }

        function refreshPromoOptions(forceSelectedId) {
            var $select = $('#select_promo');
            if (!$select.length) return;

            var currentVal = (typeof forceSelectedId !== 'undefined' && forceSelectedId !== null)
                ? String(forceSelectedId)
                : String($select.val() || '');
            var weightKg = getEffectiveWeightKg();
            var transportType = Number($('#select_type').val()) || 0;

            $select.empty();
            $select.append('<option value="">-- Tanpa Promo --</option>');

            var validStillSelected = false;

            activePromosList.forEach(function(p) {
                var transportMatch = !p.transportation_type || !transportType || Number(p.transportation_type) === transportType;
                var minOk = weightKg >= Number(p.min_weight || 0);
                var maxOk = (p.max_weight === null || p.max_weight === '' || typeof p.max_weight === 'undefined')
                    ? true
                    : weightKg <= Number(p.max_weight);
                var eligible = transportMatch && minOk && maxOk;

                var discLabel = p.discount_type === 'percent'
                    ? ('Hemat ' + p.discount_value + '%' + (p.max_discount ? ' maks Rp ' + Number(p.max_discount).toLocaleString('id-ID') : ''))
                    : ('Potongan Rp ' + Number(p.discount_value).toLocaleString('id-ID'));

                var weightCond = p.max_weight
                    ? (p.min_weight + '–' + p.max_weight + ' Kg')
                    : ('Min. ' + p.min_weight + ' Kg');

                var text = p.name + ' (' + discLabel + ' | ' + weightCond + ')';
                if (!eligible) {
                    text += ' [Syarat berat/jalur belum terpenuhi]';
                }

                var $opt = $('<option></option>')
                    .val(p.id)
                    .text(text)
                    .prop('disabled', !eligible);

                if (String(p.id) === currentVal && eligible) {
                    $opt.prop('selected', true);
                    validStillSelected = true;
                }

                $select.append($opt);
            });

            if (currentVal && !validStillSelected) {
                $select.val('');
            }
        }

        function computePromoDiscount(postalFee) {
            var $select = $('#select_promo');
            if (!$select.length) {
                return { amount: 0, percent: 0, promo: null };
            }

            var selectedId = $select.val();
            if (!selectedId || postalFee <= 0) {
                $('#txt_discount_amount').val(0);
                $('#txt_discount_percent').val(0);
                $('#promo_helper_text').text('Promo otomatis menyesuaikan berat paket & jalur pengiriman.').removeClass('text-success').addClass('text-muted');
                return { amount: 0, percent: 0, promo: null };
            }

            var promo = activePromosList.find(function(p) { return String(p.id) === String(selectedId); });
            if (!promo) {
                return { amount: 0, percent: 0, promo: null };
            }

            var discountAmount = 0;
            if (promo.discount_type === 'percent') {
                discountAmount = Math.round(postalFee * (Number(promo.discount_value) / 100));
                if (promo.max_discount && Number(promo.max_discount) > 0) {
                    discountAmount = Math.min(discountAmount, Number(promo.max_discount));
                }
            } else {
                discountAmount = Number(promo.discount_value);
            }

            discountAmount = Math.max(0, Math.min(discountAmount, postalFee));
            var discountPercent = postalFee > 0 ? Math.round((discountAmount / postalFee) * 1000) / 10 : 0;

            $('#txt_discount_amount').val(discountAmount);
            $('#txt_discount_percent').val(discountPercent);
            $('#promo_helper_text')
                .text('Promo aktif: Hemat ' + discountPercent + '% (-Rp ' + discountAmount.toLocaleString('id-ID') + ')')
                .removeClass('text-muted')
                .addClass('text-success font-weight-bold');

            return { amount: discountAmount, percent: discountPercent, promo: promo };
        }

        if ($('#select_promo').length) {
            $.getJSON("{{ route('promo.active-api') }}", function(res) {
                if (res && res.success) {
                    activePromosList = res.data || [];
                    refreshPromoOptions();
                }
            });

            $('#select_promo').on('change', function() {
                totalFee();
            });

            $('#select_type').on('change', function() {
                refreshPromoOptions();
                totalFee();
            });
        }

        function totalFee() {

            var postal = Number($('#txt_postal_fee').val()) || 0;

            var fee = 0;

            $('input[name^="fee"]').each(function() {

                fee += Number($(this).val()) || 0;

            });

            refreshPromoOptions();
            var disc = computePromoDiscount(postal);

            $('#txt_total_fee').val(Math.max(0, (postal + fee) - disc.amount));

        }







        $('#txt_weight_item').on('input', function() {

            getPostalFee(null);

        });







        /**

         * -------------------------------------

         * Save Order..

         * -------------------------------------

         */

        // $('#save').click(function() {

        $('#myform').on('submit', (function(e) {



            $('.add-save-loading').addClass('active');

            $('#save').attr("disabled", true);



            e.preventDefault();

            var formData = new FormData(this);



            var id = $('#txt_id').val();



            var url = '';

            var message = '';

            var send_whatsapp = false;



            if (id > 0 && $('#save').text() == 'Update') {



                // Update...



                url = 'order/update-api/' + id;

                message = 'Data berhasil di update';



            } else {



                // Save...



                url = 'order/store-api2';

                message = 'Data berhasil di tambah';

                // send_whatsapp = true;

            }



            $.ajax({

                url: url,

                type: 'post',

                data: formData,

                contentType: false,

                processData: false,

                success: function(data) {



                    $('.add-save-loading').removeClass('active');

                    $('#save').attr("disabled", false);



                    if (data['success'] == true) {



                        Swal.fire("Save", message + ' ' + data['message'], "success");

                        $("#addModal .close").click();



                        if (send_whatsapp) {

                            // Whatsapp link



                            var phone = data['data']['phone'];

                            var text =

                                `Hi ${data['data']['customer']['name']}, Jastip anda sudah di input%0a${data['data']['text']}%0aBerat: ${data['data']['order']['weight']}%0aTotal Harga: ${data['data']['order']['total_fee']}%0a%0aCheck status di: {{ request()->getSchemeAndHttpHost() }}/resi%0a%0aAtau buka link ini : https://jastiphabibi.id/paket/${data['data']['order']['no_resi']}`;



                            // window.location.href = 'https://api.whatsapp.com/send?phone='+phone+'&text='+text;



                            window.open('https://api.whatsapp.com/send?phone=' + phone + '&text=' +

                                text);

                        }



                        resetForm();



                        getData(false); // table.ajax.reload();

                        table_customer.ajax.reload();



                    } else {



                        if (data['message'] == 'Foto 1 tidak dapat diproses!, silahkan foto lagi') {

                            $('#file_foto1').val('');

                            document.getElementById('file_foto1').value = '';

                        }



                        if (data['message'] == 'Foto 2 tidak dapat diproses!, silahkan foto lagi') {

                            $('#file_foto2').val('');

                            document.getElementById('file_foto2').value = '';

                        }



                        Swal.fire("Save", "Data gagal di process: " + data['message'], "error");
                         console.log(data['message']);

                    }

                },

                error: function(XMLHttpRequest, textStatus, errorThrown) {

                    Swal.fire("Save", "Data gagal di process. Error Server " + errorThrown,

                        "error");
                    console.log(errorThrown);


                    $('.add-save-loading').removeClass('active');

                    $('#save').attr("disabled", false);

                }

            });



        }));



        $('#btn-add-order').click(function() {



            resetForm();

        });



        function resetForm() {



            var today = new Date();

            var dd = String(today.getDate()).padStart(2, '0');

            var mm = String(today.getMonth() + 1).padStart(2, '0'); //January is 0!

            var yyyy = today.getFullYear();



            today = yyyy + '-' + mm + '-' + dd;



            $('#txt_id').val('');

            $('#txt_customer_id').val('');

            $('#txt_customer_name').val('');

            // $('#select_subdivision_id_from').val('');

            // $('#select_subdivision_id').val('');

            // $('#select_price').val('');



            $("input[name=weight][value=1]").prop('checked', true);

            $('.item-unit-hidden').removeClass('hidden');



            $('#txt_weight_item').val('');

            $('#txt_weight_volume_length').val('');

            $('#txt_weight_volume_breadth').val('');

            $('#txt_weight_volume_height').val('');

            $('#txt_weight_volume').val('');



            // $('input:radio[name=weight]').val('');

            $('#txt_postal_fee').val('');



            $('#list-price').html('');



            $('#txt_total_fee').val('');

            if ($('#select_promo').length) {
                $('#select_promo').val('');
                $('#txt_discount_amount').val(0);
                $('#txt_discount_percent').val(0);
                $('#promo_helper_text').text('Promo otomatis menyesuaikan berat paket & jalur pengiriman.').removeClass('text-success font-weight-bold').addClass('text-muted');
                refreshPromoOptions('');
            }

            $('#txt_date').val(today);

            // $('#select_type').val('');

            $('#txt_description').val('');



            $('#file_foto1').val('');

            $('#file_foto2').val('');
             $('#input_foto1').val('');
              $('#input_foto2').val('');



            $('#save').html('Save');



            $('#list-file_foto').html('');

            $('#list-input_foto').html('');

            counter_element_foto = 3;

        }



        function summary() {



            var date_start = $('#date_start').val();

            var date_end = $('#date_end').val();



            $.getJSON(`order/get-summary/${date_start}/${date_end}`, function(data) {



                $('#not_carton').html('').append(data['data']['not_carton']);

                $('#not_taken').html('').append(data['data']['not_taken']);

                $('#not_paid').html('').append(data['data']['not_paid']);

            });

        }



        /**

         * Multiple foto

         */

        $('#btn-add-foto').click(function() {



            var foto_element = `

                    <div class="form-group row row-foto" data-trigger="trigger_input_foto_${counter_element_foto}">

                        <div class="col-10">

                            <input name="foto[]" type="file" class="form-control" id="file_foto${counter_element_foto}" data-num="${counter_element_foto}">

                        </div>

                        <div class="col-2">

                            <a href="#" class="btn btn-danger font-weight-bolder btn-remove-foto"><i class="fa fa-trash-alt"></i></a>

                        </div>

                    </div>

                `;



            $('#list-file_foto').append(foto_element);



            var foto_input_element = `

                    <input type="hidden" id="input_foto${counter_element_foto}" name="input_foto[]" value="" data-trigger="trigger_input_foto_${counter_element_foto}">

                `;



            $('#list-input_foto').append(foto_input_element);



            $(".btn-remove-foto").click(function() {



                // remove input_foto first

                var trigger = $(this).closest('.row-foto').attr('data-trigger');

                console.log(trigger)

                $("#list-input_foto").find(`[data-trigger='${trigger}']`).remove().slideUp();



                $(this).closest('.row-foto').remove().slideUp();

            });







            // onchange="resizeFoto(this, ${counter_element_foto})"

            $(`#file_foto${counter_element_foto}`).change(function(e) {



                let foto_num = $(this).attr('data-num');



                console.log('urutan', foto_num);



                resizeFoto(e, foto_num);

            });



            counter_element_foto++;



        });

    </script>

@endsection

