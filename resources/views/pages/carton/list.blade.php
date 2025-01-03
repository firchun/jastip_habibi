{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    @include('pages/carton/summary')

    <!--
    <div class="form-group row">
		<div class="col-lg-3">

            

		</div>
		<div class="col-lg-2">
            
		</div>
        <div class="col-lg-2">
            
		</div>

        <div class="col-lg-2">
            <button class="btn btn-success mr-2" onclick="getCartons()"><i class="fa fa-search"></i> Cari</button>
            
        </div>
        <div class="col-lg-3">

            
            
        </div>
	</div>
    -->


            <!--begin::Button-->
            <a href="#" class="btn btn-primary font-weight-bolder" data-toggle="modal" data-target="#addModal" id="btn-add-carton">
            <span class="svg-icon svg-icon-md">
                <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24" version="1.1">
                    <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                        <rect x="0" y="0" width="24" height="24"/>
                        <circle fill="#000000" cx="9" cy="15" r="6"/>
                        <path d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z" fill="#000000" opacity="0.3"/>
                    </g>
                </svg>
                <!--end::Svg Icon-->
            </span>Tambah</a>
            <!--end::Button-->


            <!--begin::Search Form-->
            <div class="mt-2 mb-5 mt-lg-5 mb-lg-10">
                <div class="row align-items-center">
                    <div class="col-md-10 col-lg-10 col-xl-10">
                        <div class="row align-items-center">
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    
                                    <div class="input-daterange input-group" id="filter_date" data-date-format="yyyy-mm-dd">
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
                            
                            <div class="col-md-3 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    
                                    {!! Form::select('type', ['1' => 'Udara', '2' => 'Laut'], null, ['class' => 'form-control', 'id' => 'filter_type']) !!}
                                </div>
                            </div>
                            <div class="col-md-3 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    
                                    {!! Form::select('type', ['null' => 'Semua', '1' => 'Jastip belum diambil', '2' => 'Jastip sudah diambil semua'], null, ['class' => 'form-control', 'id' => 'filter_status']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-lg-2 mt-4 mt-lg-0">
                        <a href="#" class="btn btn-light-primary px-6 font-weight-bold" onclick="getCartons()">
                            <i class="fa fa-search"></i> Cari
                        </a>
                        <div class="spinner-border data-loading" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </div>
                </div>
            </div>
            <!--end::Search Form-->



            
                                                                






    








        <ul class="nav nav-tabs" id="myTab" role="tablist">
			<li class="nav-item">
				<a class="nav-link active" id="pengirim-tab" data-toggle="tab" href="#pengirim">
					<span class="nav-icon">
						<i class="flaticon2-delivery-truck"></i>
					</span>
					<span class="nav-text">Karton pengirim</span> <span id="carton-from-sum"></span>
				</a>
			</li>
			<li class="nav-item">
				<a class="nav-link" id="tujuan-tab" data-toggle="tab" href="#tujuan" aria-controls="tujuan">
					<span class="nav-icon">
						<i class="flaticon2-location"></i>
					</span>
					<span class="nav-text">Karton tujuan</span> <span id="carton-destination-sum"></span>
				</a>
			</li>
		</ul>
		<div class="tab-content mt-5" id="myTabContent">
			<div class="tab-pane fade show active" id="pengirim" role="tabpanel" aria-labelledby="pengirim-tab">

                <div class="row" id="row-carton-list"></div>

            </div>
			<div class="tab-pane fade" id="tujuan" role="tabpanel" aria-labelledby="tujuan-tab">

                <div class="row" id="row-carton-list-tujuan"></div>

            </div>
		</div>




        <!-- Modal-->
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable modal-md" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Ubah Status Karton
                        <div class="spinner-border add-loading" role="status">
                            <span class="sr-only">Loading...</span>
                        </div>
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <form id="simpanstatus">
                <div class="modal-body">
                    <div class="row">
                    <div class="modal-body">
                    <div class="row">
                        <div class="col-xs-12 col-md-12 col-lg-12">
                            <label>Status</label>
                            <select class="form-control" id="statusbarang">
                                <option>Pilih Status</option>
                                <option value=3>Dalam perjalanan pengiriman</option>
                                <option value=4>Barang Telah Diterima</option>
                            </select>
                            <input type="hidden" id="nokarton" class="form-control">
                        </div>
                        <div class="col-xs-12 col-md-12 col-lg-12">
                            <label>Lokasi</label>
                            <select class="form-control" id="lokasi">
                                <option>Pilih Lokasi</option>
                                @foreach(\App\Models\Subdivision::get() as $datas)
                                    <option value="{{$datas->name}}">{{$datas->name}}</option>
                                    @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary font-weight-bold">Save</button>
                </div>
                </form>
            </div>
        </div>
    </div>




    @include('pages/carton/add')

    @include('pages/carton/dialog-order')

    @include('pages/preview_image')

@endsection

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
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
        
        $(function() {

            var d = new Date();
            $('#date_end').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());

            d.setDate(d.getDate() - 3);
            $('#date_start').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());
            
            getCartons();

        });

        function getCartons() {

            $('#carton-from-sum').text('');
            $('#carton-destination-sum').text('');

            var date_start = $('#date_start').val();
            var date_end = $('#date_end').val();
            var type = $('#filter_type').val();
            var status = $('#filter_status').val();

            // loading
            $('.data-loading').addClass('active');
            
            $.getJSON( `{{ url("/") }}/carton/get-carton-by-date/${date_start}/${date_end}/${type}/${status}`, function( data ) {


                $('#carton-from-sum').append('<span class="label label-rounded label-danger">'+data['data']['cartons_pengirim'].length+'</span>');
                $('#carton-destination-sum').append('<span class="label label-rounded label-danger">'+data['data']['cartons_tujuan'].length+'</span>');

                /**
                 * Pengirim
                 */

                var items = [];

                $.each( data['data']['cartons_pengirim'], function( key, val ) {

                    items = createElement(key, val, items, 1);
                });

                $('#row-carton-list').html('').append(items);


                /**
                 * Tujuan
                 */
                 var items_tujuan = [];

                $.each( data['data']['cartons_tujuan'], function( key, val ) {

                    items_tujuan = createElement(key, val, items_tujuan, 2);
                });

                $('#row-carton-list-tujuan').html('').append(items_tujuan);


                // loading
                $('.data-loading').removeClass('active');
            });

        }


        function createElement(key, val, items, type_carton) {
            
            var date = val.date != null? '<i style="font-size:1rem;">'+val.date+'</i>': '<i class="fa fa-times text-danger mr-5"></i>';
            var date_estimation = val.date_estimation != null? '<i style="font-size:1rem;">'+val.date_estimation+'</i>': '<i class="fa fa-times text-danger mr-5"></i>';
            var date_delivery = val.date_delivery != null? '<i style="font-size:1rem;">'+val.date_delivery+'</i>': '<i class="fa fa-times text-danger mr-5"></i>';
            var date_reached = val.date_reached != null? '<i style="font-size:1rem;">'+val.date_reached+'</i>': '<i class="fa fa-times text-danger mr-5"></i>';
            var date_ready = val.date_ready != null? '<i style="font-size:1rem;">'+val.date_ready+'</i>': '<i class="fa fa-times text-danger mr-5"></i>';
            var subdivision_name = val.subdivision.name;
            var type = val.type == 1? 'Karton Pengirim': 'Karton Tujuan';

            var image = val.foto;
            var box_foto = '';
            if(image != '' && image != null) {

                if(val.foto_url == null) {
                    
                    box_foto = `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image}\')">
                        <img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image}" height="100" />
                    </div>`;

                } else {

                    // box_foto = `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto_url}\')">
                    //     <img class="custom-img-thumbnail" src="${val.foto_url}" height="100" />
                    // </div>`;
                    box_foto = `<div class="symbol symbol-50 symbol-lg-120">
                                        <a href="${val.foto_url}" class="btn btn-sm btn-primary mt-3" target="__blank">
                                            View Image
                                        </a>
                                    </div>`;
                }
            }

            var item_orders = '';
            $.each( val.order_cartons, function( key_order, val_order ) {

                var status = null;

                $.each( val_order.statuses, function( key_status, val_status) {

                    // 4 sampai, 6 barang siap di ambil, 7 barang sudah di ambil
                    if(val_status.pivot.status_id == 7) {
                        status = 'list-group-item-primary';
                    }

                });


                // check order move from karton pengirim ke karton tujuan
                if(typeof val_order.moved !== 'undefined' && val_order.moved == true) {
                    status = 'list-group-item-danger';
                }                

                item_orders += `<li class="list-group-item ${status} d-flex justify-content-between align-items-center">${val_order.customer.name}
                <a href="{{ url("/") }}/order/${val_order.id}"><i class="fa fa-eye"></i></a></li>`;
            });

            var class_card = '';
            if(val.empty == true) {
                class_card = 'bg-danger';
            }

            // <li class="list-group-item d-flex justify-content-between align-items-center">Dibuat ${date}</li>
            var attributes = `
                <li class="list-group-item d-flex justify-content-between align-items-center">Transportasi <i style="font-size:1rem;">${val.transportation.name}</i></li>
                <li class="list-group-item d-flex justify-content-between align-items-center">Asal <i style="font-size:1rem;">${val.subdivisi.name}</i></li>
                <li class="list-group-item d-flex justify-content-between align-items-center">Tujuan <i style="font-size:1rem;">${val.subdivision.name}</i></li>
                `;
            attributes += `<li class="list-group-item d-flex justify-content-between align-items-center">Berat Karton <i style="font-size:1rem;">${val.weight} Kg</i></li>`;
            if(type_carton == 1) {
                attributes += `<li class="list-group-item d-flex justify-content-between align-items-center">Estimasi ${date_estimation}</li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">Dikirim ${date_delivery}</li>
                                <li class="list-group-item d-flex justify-content-between align-items-center">Sampai ${date_reached}</li>
                                `;
            }

            attributes += `<li class="list-group-item d-flex justify-content-between align-items-center">Siap diambil ${date_ready}</li>
                                `;

            items.push( `
                <div class="col-md-4 col-sm-12" style="margin-bottom:10px;">
                    <div class="card card-custom ${class_card}">
                        <div class="card-header">
                            <div class="card-title">
                                <h3 class="card-label">
                                    ${val.name}
                                    <br/>
                                    <small>${val.date}</small>
                                </h3>
                            </div>
                            <div class="card-toolbar">
								<a href="#" class="btn btn-sm btn-icon btn-light-success mr-2" onclick="getById(${val.id})">
									<i class="la la-edit"></i>
								</a>
                                <a href="#" class="btn btn-sm btn-icon btn-default mr-2" onclick="setstatus(${val.id})" title="ubah status">
									<i class="far fa-flag"></i>
								</a>
                                <a href="#" class="btn btn-sm btn-icon btn-light-success mr-2" onclick="exportExcel(${val.id})">
									<i class="far fa-file-excel"></i>
								</a>
								<a href="{{ url("/") }}/carton/${val.id}/print" class="btn btn-sm btn-icon btn-light-primary mr-2">
									<i class="la la-print"></i>
								</a>
                                <a href="#" class="btn btn-sm btn-icon btn-light-danger" onclick="removeById(${val.id})">
									<i class="la la-trash"></i>
								</a>
							</div>
                        </div>
                        <div class="card-body">

                            <div class="accordion accordion-toggle-arrow" id="accordionExample${val.id}">
                                <div class="card">
                                    <div class="card-header">
                                        <div class="card-title" data-toggle="collapse" data-target="#collapseOne${val.id}">Daftar Jastip &nbsp;<span class="label label-rounded label-primary">${val.order_cartons.length}</span></div>
                                    </div>
                                    <div id="collapseOne${val.id}" class="collapse" data-parent="#accordionExample${val.id}">
                                        <div class="card-body">
                                            <ul class="list-group">${item_orders}</ul>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            ${box_foto}

                        </div>
                        <div class="card-footer">
                            <ul class="list-group">
                                ${attributes}
                            </ul>
                        </div>
                    </div>
                </div>
            `);

            return items;                
        }

        
        function exportExcel(carton_id) {
            
            var url = '{{ url("/") }}/order/export/'+carton_id;
            window.location = url;
        }

        function setstatus(carton_id) {
            $('#statusModal').modal('show'); 
           document.getElementById('nokarton').value=carton_id;
        }


        $(document).ready(function () {
            $("#simpanstatus").submit(function (event) {
                event.preventDefault();
                var formData = {
                status: $("#statusbarang").val(),
                idorder: $("#nokarton").val(),
                lokasi: $("#lokasi").val(),
                };

                $.ajax({
                type: "GET",
                url: "{{route('carton-simpan')}}",
                data: formData,
                dataType: "json",
                encode: true,
                }).done(function (data) {
                console.log(data);
                $('#statusModal').modal('hide'); 
                Swal.fire("Save", data, "success");
                });

            });
        });
    </script>

    @include('pages/carton/script')

@endsection
