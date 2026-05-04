
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" {{ Metronic::printAttrs('html') }}
    {{ Metronic::printClasses('html') }}>

<head>
   
    <meta charset="utf-8" />

    {{-- Title Section --}}
    <title>{{ config('app.name') }} @yield('title', $page_title ?? '')</title>
   <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- Meta Data --}}
    <meta name="description" content="@yield('page_description', $page_description ?? '')" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    {{-- Favicon --}}
    <!-- <link rel="shortcut icon" href="{{ asset('media/logos/favicon.ico') }}" /> -->
    <link rel="shortcut icon" href="{{ asset('img/crop-logo.png') }}" />

    {{-- Fonts --}}
    {{ Metronic::getGoogleFontsInclude() }}

    {{-- Global Theme Styles (used by all pages) --}}
    @foreach (config('layout.resources.css') as $style)
        <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($style)) : asset($style) }}"
            rel="stylesheet" type="text/css" />
    @endforeach

    {{-- Layout Themes (used by all pages) --}}
    @foreach (Metronic::initThemes() as $theme)
        <link href="{{ config('layout.self.rtl') ? asset(Metronic::rtlCssPath($theme)) : asset($theme) }}"
            rel="stylesheet" type="text/css" />
    @endforeach

    {{-- Includable CSS --}}
    @yield('styles')
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body"
    class="header-fixed header-mobile-fixed subheader-enabled subheader-fixed aside-enabled aside-fixed aside-minimize-hoverable page-loading">
    <!--begin::Main-->
    <div class="d-flex flex-column flex-root">
        <!--begin::Login-->
        <div class="login login-1 login-signin-on d-flex flex-column flex-lg-row flex-column-fluid bg-white"
            id="kt_login">
            <!--begin::Aside-->
            <div class="login-aside d-flex flex-column flex-row-auto"
                style="background-color: #fff; border-right:1px solid #efefef;">
                <!--begin::Aside Top-->
                <div class="d-flex flex-column-auto flex-column pt-lg-40 pt-15">

                    <a href="{{url('/')}}" class="text-center mb-10" style="margin:0 20px;">
                        <img src="{{ asset('img/habibiotravel.jpeg') }}" class="max-h-70px" alt="" />
                    </a>


                    <!--begin::Aside header-->
                    <!--
                         <a href="#" class="text-center mb-10">
                             <img src="{{ asset('media/logos/logo-letter-1.png') }}" class="max-h-70px" alt="" />
                         </a>
                         -->
                    <!--end::Aside header-->
                    <!--begin::Aside title-->
                    <!--
                         <h3 class="font-weight-bolder text-center font-size-h4 font-size-h1-lg" style="color: #986923;">HabibiTravel
                         <br />with great build tools</h3>
                         -->
                    <!--end::Aside title-->




                </div>
                <!--end::Aside Top-->
                <!--begin::Aside Bottom-->
                <div class="aside-img d-flex flex-row-fluid bgi-no-repeat bgi-position-y-bottom bgi-position-x-center"
                    style="background-image: url(assets/media/svg/illustrations/login-visual-1.svg)"></div>
                <!--end::Aside Bottom-->
            </div>
            <!--begin::Aside-->
            <!--begin::Content-->
            <div
                class="login-content flex-row-fluid d-flex flex-column justify-content-center position-relative overflow-hidden p-7 mx-auto">
                <!--begin::Content body-->
                <div class="d-flex flex-column-fluid flex-center">
                    <!--begin::Signin-->
                    <div class="login-form login-signin">
                        <!--begin::Form-->

                        <div class="" id="alert"></div>
                        <a href="{{url('/resi')}}" class="btn btn-lg btn-info mb-3">Cek resi lainnya...</a>
                          <!--{{-- //tambahan --}}-->
                           @if ($belum_bayar->count() != 0)
                            <!-- Tombol untuk memunculkan modal -->
                            <a class="btn btn-block btn-success my-5" data-toggle="modal"
                                data-target="#konfirmasiModal">Konfirmasi bukti pembayaran</a>

                            <!-- Modal -->
                            <div class="modal fade" id="konfirmasiModal" tabindex="-1"
                                aria-labelledby="konfirmasiModalLabel" aria-hidden="true">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title" id="konfirmasiModalLabel">Konfirmasi Bukti
                                                Pembayaran</h5>
                                        </div>
                                        <form id="formPembayaran" enctype="multipart/form-data">
                                            <div class="modal-body">
                                                <!-- Isi modal di sini -->
                                                <input type="hidden" name="customer_id"
                                                    value="{{ $order->customer_id }}">
                                                <div class="mb-3">
                                                    <h4>Foto bukti pembayaran</h4>
                                                    <input type="file" name="foto_bukti" class="form-control"
                                                        id="foto_bukti">
                                                </div>
                                                <div class="mb-3">
                                                    <h4>Bank yang digunakan</h4>
                                                    <select class="form-control" id="bank" name="bank">
                                                        <option value="">Pilih Bank</option>
                                                        <option value="1" selected>BRI</option>
                                                        <option value="2">Mandiri</option>
                                                        <option value="3">BCA</option>
                                                        <option value="4">BNI</option>
                                                    </select>
                                                </div>
                                                <hr>
                                                <h4 class="mt-3">Pilih paket anda yang akan dikonfirmasi</h4>
                                                <div class="row">
                                                    @foreach ($belum_bayar as $item)
                                                        <div class="col-lg-4 col-6">
                                                            <div class="p-2 border border-success d-flex align-items-center mb-2"
                                                                style="border-radius: 10px;">
                                                                <div
                                                                    class="form-check form-check-custom form-check-success form-check-solid ">
                                                                    
                                                                    <input   type="checkbox"
                                                                        name="order_id[]"
                                                                        value="{{ $item->id }}" style="width: 20px; height: 20px; border: 2px solid #007bff; border-radius: 3px; outline: none; cursor: pointer;" />
                                                                    <label class="form-check-label" for="">
                                                                        {{ $item->no_resi }}
                                                                        <small>
                                                                            <br>Tanggal : <span
                                                                                class="text-danger">{{ $item->date }}
                                                                            </span>
                                                                            | Via
                                                                            {{ $item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                                                                            <br>Total
                                                                            harga : Rp <span
                                                                                class="text-danger">{{ $item->total_fee }}</span>
                                                                        </small>
                                                                    </label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary"
                                                    data-dismiss="modal">Batal</button>
                                                <button type="button" class="btn btn-success" id="btnKonfirmasi">
                                                    <div class="spinner-border spinner-border-sm add-save-loading text-white"
                                                        role="status" style="display:none">
                                                        <span class="sr-only">Loading...</span>
                                                    </div>
                                                    Konfirmasi
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endif
                        @if ($pengiriman || $sampai)
                            {{-- <h4 class="text-center bolder">Lihat Paket Lainnya</h4> --}}

                            <a class="btn btn-block btn-primary collapsed mb-5" data-toggle="collapse"
                                href="#collapseExample" role="button" aria-expanded="false"
                                aria-controls="collapseExample">Lihat Paket
                                anda yang lain</a>
                            <div class="collapse m-2 p-2 bg-light" id="collapseExample" style="border-radius:10px;">
                                @if ($pengiriman->count() != 0)
                                    <h3 class="mt-3">Paket dalam pengiriman <span
                                            class="badge badge-danger">{{ $pengiriman->count() }}</span></h3>
                                    <div class="row">
                                        @foreach ($pengiriman as $pengiriman_item)
                                            <div class="col-lg-4 col-6 mb-2">
                                                <div class="bg-white border border-warning p-2"
                                                    style="border-radius: 10px;">
                                                    <a href="{{ url('/paket', $pengiriman_item->no_resi) }}"
                                                        class="font-weight-bold">{{ $pengiriman_item->no_resi }}</a>
                                                    <br>Tanggal : <span
                                                        class="text-danger">{{ $pengiriman_item->date }}</span>
                                                         |
                                                    Via
                                                    {{ $pengiriman_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                                                    <br>Total
                                                    harga : Rp <span
                                                        class="text-danger">{{ $pengiriman_item->total_fee }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                                @if ($sampai->count() != 0)
                                    <h3 class="mt-3">Paket siap diambil <span
                                            class="badge badge-danger">{{ $sampai->count() }}</span></h3>
                                    <div class="row">
                                        @foreach ($sampai as $sampai_item)
                                            <div class="col-lg-4 col-6 mb-2">
                                                <div class="bg-white border border-success p-2"
                                                    style="border-radius: 10px;">
                                                    <a href="{{ url('/paket', $sampai_item->no_resi) }}"
                                                        class="font-weight-bold">{{ $sampai_item->no_resi }}</a>
                                                    <br>Tanggal : <span
                                                        class="text-danger">{{ $sampai_item->date }}</span>
                                                         |
                                                    Via
                                                    {{ $sampai_item->transportation_type == 1 ? 'Udara' : 'Laut' }}
                                                    <br>Total
                                                    harga : Rp <span
                                                        class="text-danger">{{ $sampai_item->total_fee }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif
                            </div>
                        @endif
                        
                         <div class="alert alert-custom alert-notice alert-warning fade show" role="alert">
                             <div class="alert-icon"><i class="flaticon-info"></i></div>
                             <div class="alert-text">Point anda sebanyak : <br><strong style="font-size:30px;">{{$point}}</strong> Point
                             </div>
                            
                         </div>
                         <div class="alert alert-custom alert-notice alert-secondary fade show" role="alert">
                             <div class="alert-icon"><i class="flaticon-info"></i></div>
                             <div class="alert-text">
                             <small>*Untuk mendapatkan point, anda harus upload bukti pembayaran paket <b>via transfer</b> melalui link ini secara mandiri,<br> setiap paket yang dibayarkan masing-masing mendapatkan <b>5</b> point.<br> Kumpulkan point sebanyak-banyaknya untuk mendapatkan reward dari kami..</small>
                             </div>
                            <div class="alert-close">
                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                     <span aria-hidden="true"><i class="ki ki-close"></i></span>
                                 </button>
                             </div>
                         </div>
                        <!--{{-- end tambahan  --}}-->
                        <span id="span-info"></span>

                        <table class="table table-bordered table-hover" id="table-invoice">
                            <thead>
                                <tr>
                                    <th colspan='2' style="text-align:center;">Invoice</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>

                        <hr />

                        <table class="table table-bordered table-hover" id="list-status">
                            <thead>
                                <tr>
                                    <th colspan='4' style="text-align:center;">Status</th>
                                </tr>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>Description</th>
                                    <th>Petugas</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $row)
                                <tr>
                                    <td>{{$row->date}}</td>
                                    <td>{{$row->status_name}}</td>
                                    <td>{{$row->description}}</td>
                                    <td>{{$row->name}}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>


                    </div>
                    <!--end::Signin-->
                    <script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-5675511598676876"
                         crossorigin="anonymous"></script>
                    <ins class="adsbygoogle"
                         style="display:block"
                         data-ad-format="fluid"
                         data-ad-layout-key="-fb+5w+4e-db+86"
                         data-ad-client="ca-pub-5675511598676876"
                         data-ad-slot="7941490929"></ins>
                    <script>
                         (adsbygoogle = window.adsbygoogle || []).push({});
                    </script>
                </div>
                <!--end::Content body-->
                <!--begin::Content footer-->
                <div class="d-flex justify-content-lg-start justify-content-center align-items-end py-7 py-lg-0">
                    <div class="text-dark-50 font-size-lg font-weight-bolder mr-10">
                        <span class="mr-1">@2020 - {{date('Y')}}</span>
                        <a href="#" target="_blank" class="text-dark-75 text-hover-primary">HabibiTravel</a>
                    </div>
                    <!-- <a href="#" class="text-primary font-weight-bolder font-size-lg">Terms</a>
                         <a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Plans</a>
                         <a href="#" class="text-primary ml-5 font-weight-bolder font-size-lg">Contact Us</a> -->
                </div>
                <!--end::Content footer-->
            </div>
            <!--end::Content-->
        </div>
        <!--end::Login-->
    </div>
    <!--end::Main-->





    <!-- Modal-->
    <!--<div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"-->
    <!--    aria-hidden="true">-->
    <!--    <div class="modal-dialog" role="document">-->

    <!--        <div class="modal-content">-->
    <!--            <div class="modal-header">-->
    <!--                <h5 class="modal-title" id="addModalLabel">Preview</h5>-->
    <!--                <button type="button" class="close" data-dismiss="modal" aria-label="Close">-->
    <!--                    <i aria-hidden="true" class="ki ki-close"></i>-->
    <!--                </button>-->
    <!--            </div>-->
    <!--            <div class="modal-body">-->

    <!--                <div id="image-place"></div>-->

    <!--            </div>-->
    <!--        </div>-->
    <!--    </div>-->
    <!--</div>-->







    {{-- Global Config (global config for global JS scripts) --}}
    <script>
        var KTAppSettings = {!! json_encode(config('layout.js'), JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) !!};
    </script>

    {{-- Global Theme JS Bundle (used by all pages)  --}}
    @foreach (config('layout.resources.js') as $script)
        <script src="{{ asset($script) }}" type="text/javascript"></script>
    @endforeach

    {{-- Includable JS --}}
    @yield('scripts')


    <script>
    // simpan bukti pembayaran
        $('#btnKonfirmasi').click(function() {

            // console.log('tombol save');
          $('.add-save-loading').show();
            // var formData = $('#updateStatus').serialize();
            var formData = new FormData($('#formPembayaran')[0]);

            // Tambahkan file foto ke FormData
            var fotoBukti = $('#foto_bukti')[0].files[0];
            formData.append('foto_bukti', fotoBukti);


            $.ajax({
                type: 'POST',
                url: '/storeProofPayment',
                data: formData,
                processData: false,
                contentType: false,
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    
                    $('.add-save-loading').hide;
                    $('#konfirmasiModal').modal('hide');
                    $('#foto_bukti').val('');
                    // alert(response.message);
                    getAlert(response.message, response.alert)
                },
                error: function(xhr) {
                   $('.add-save-loading').hide;
                    alert('Terjadi kesalahan: ' + xhr.responseText)
                    // alert('Terjadi kesalahan: ' + xhr.responseText);
                }
            });
        });
        //akhir simpan bukti pembayaran
        function loadData() {

            var no = "{{ $resi }}";

            $('#list-status tbody').html('');

            $.getJSON("{{ url('/') }}/order/get-status-by-resi2/" + no, function(data) {
                var items = [];
        
                $.each(data['data'], function(key, val) {
                    var image = val.foto ? `<br/>
                        <div class="symbol symbol-50 symbol-lg-120">
                            <a href="${val.foto_url || '{{ url('/') }}/img/fotos/' + val.foto}" class="btn btn-sm btn-primary" target="__blank">
                                View Image 1
                            </a>
                        </div>` : '';
        
                    var image2 = val.foto2 ? `<br/>
                        <div class="symbol symbol-50 symbol-lg-120">
                            <a href="${val.foto2_url || '{{ url('/') }}/img/fotos/' + val.foto2}" class="btn btn-sm btn-primary mt-3" target="__blank">
                                View Image 2
                            </a>
                        </div>` : '';
        
                    var images = '';
                    $.each(val.fotos, function(keyFoto, valFoto) {
                        var imgSrc = valFoto.foto_url || '{{ url('/') }}/img/fotos/' + valFoto.foto;
                        images += `<br/>
                            <div class="symbol symbol-50 symbol-lg-120">
                                <a href="${imgSrc}" class="btn btn-sm btn-success mt-3" target="__blank">
                                    View Image ${keyFoto + 1}
                                </a>
                            </div>`;
                    });
        
                    var description = `${val.description} ${image} ${image2} ${images}`;
        
                    items.push(`<tr><td>${val.date}</td><td>${val.status_name}</td><td>${description}</td><td>${val.name}</td></tr>`);
                });
        
                $('#list-status tbody').html('').append(items);
            });



            // 1622552697485, 1622550086076

            /**
             * get by id with...
             */
            $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(data) {

                items = [];

                items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");
                items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +
                    "</strong><br/>" + data['data']['customer']['phone'] + "</td></tr>");
                items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>");
                items.push("<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] + "</td></tr>");

                items.push("<tr><td>Berat</td><td>" + data['data']['weight_item'] + "</td></tr>");
                items.push("<tr><td>Volume</td><td>" + data['data']['weight_volume'] + "</td></tr>");
                items.push("<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] + "</td></tr>");


                /**
                 * Other fee
                 */

                $.each(data['data']['order_fees'], function(key, val) {

                    items.push("<tr><td>- " + val.name + "</td><td>" + val.pivot.fee +
                        "</td></tr>");

                });


                /** End */

                items.push("<tr><td>Total Harga</td><td><strong>" + data['data']['total_fee'] +
                    "</strong></td></tr>");
                items.push("<tr><td>Deskripsi</td><td>" + data['data']['description'] + "</td></tr>");
                items.push("<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1 ? 'Udara' :
                    'Laut') + "</td></tr>");

                $.each(data['data']['order_cartons'], function(key, val) {

                    items.push("<tr><td>Estimasi</td><td>" + val.date_estimation + "</td></tr>");

                });


                $('#table-invoice tbody').html('').append(items);

                $('#span-info').html(`
                         <div class="alert alert-custom alert-notice alert-light-primary fade show" role="alert">
                             <div class="alert-icon"><i class="flaticon-warning"></i></div>
                             <div class="alert-text">${data['data']['info']}</div>
                             <div class="alert-close">
                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                     <span aria-hidden="true"><i class="ki ki-close"></i></span>
                                 </button>
                             </div>
                         </div>
                     `);


            });

        }

        loadData();


        // function previewImage(image) {

        //     $('#imageModal').modal('show');
        //     $('#image-place').html('').append(`<img style="width:100%;" id="image" src="${image}">`);
        // }
        //  function getAlert(alertValue, jenis) {
        //     $('#alert').append(
        //         '<div class="alert alert-dismissible fade show ' + jenis + ' " role="alert">' +
        //         alertValue +
        //         '<button type="button" class ="close"  data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">&times;</span></button> </div>'
        //     )
        // }
    </script>
    <!--<script src="{{ asset('js/jsQR.js') }}" type="text/javascript"></script>-->

</body>
<!--end::Body-->

</html>
