{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Tagihan
                    <div class="text-muted pt-2 font-size-sm">Hanya menampilkan data yang barangnya belum di terima pelanggan</div>
                </h3>
            </div>
            <div class="card-toolbar">
                
            </div>
        </div>

        <div class="card-body">

            <!--begin::Search Form-->
            <div class="mt-2 mb-5 mt-lg-5 mb-lg-10">
                <div class="row align-items-center">
                    <div class="col-lg-9 col-xl-8">
                        <div class="row align-items-center">
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <label class="mr-4 mb-0 d-none d-md-block">Transportasi:</label>
                                    {!! Form::select('transfortasion_type', ['1' => 'Udara', '2' => 'Laut'], 1, ['class' => 'form-control', 'id' => 'filter_transfortasion_type']) !!}
                                </div>
                            </div>
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <label class="mr-4 mb-0 d-none d-md-block">Status Tagihan:</label>
                                    {!! Form::select('status_done', ['0' => 'Semua', '1' => 'Belum Dikirim Tagihan'], 1, ['class' => 'form-control', 'id' => 'filter_status_done']) !!}
                                </div>
                            </div>
                            <div class="col-md-4 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    <label class="mr-4 mb-0 d-none d-md-block">Status Barang:</label>
                                    {!! Form::select('order_done', ['0' => 'Semua', '1' => 'Belum di ambil'], 1, ['class' => 'form-control', 'id' => 'filter_order_done']) !!}
                                </div>
                            </div>


                        </div>
                    </div>
                    <div class="col-lg-3 col-xl-4 mt-4 mt-lg-0">
                        <a href="#" class="btn btn-light-primary px-6 font-weight-bold" onclick="getData(false)">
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
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Tagihan</th>
                        <th class="table-th-action">Actions</th>
                    </tr>
                    </thead>

                    <tbody></tbody>

                    <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Tagihan</th>
                        <th>Actions</th>
                    </tr>
                    </tfoot>
                </table>

            </div>

        </div>

    </div>


    <!-- Modal-->
    <div class="modal fade" id="listOrderActiveModal" tabindex="-1" role="dialog" aria-labelledby="listOrderActiveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">

            <div class="modal-content">
                <div class="modal-header">

                    {!! Form::hidden('id', null, ['class' => 'form-control', 'placeholder' => '', 'id' => 'modal-customer-id']) !!}   

                    <h3 class="card-label"><span id="modal-customer-name"></span>
                        <div class="text-muted pt-2 font-size-sm" id="modal-customer-phone"></div>
                    </h3>

                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <h6>Daftar Jastip dalam proses</h6>

                    <hr/>

                    <div class="row align-items-center">

                        <div class="col-md-6 my-md-0">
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

                        <div class="col-md-3 mt-lg-0">
                            {!! Form::select('status_bayar', ['0' => 'Semua', '1' => 'Belum Bayar'], 1, ['class' => 'form-control', 'id' => 'status_bayar']) !!}
                        </div>

                        <div class="col-md-3 mt-lg-0">
                            <a href="#" class="btn btn-light-primary px-6 font-weight-bold" onclick="searchBill()">
                                <i class="fa fa-search"></i> Cari
                            </a>
                        </div>

                    </div>

                    <hr/>
                    
                    <ul class="list-group" id="list-order-active"></ul>
                    <hr/>
                    <h5 id="modal-order-total"></h5>

                    {{--
                    <hr/>
                    <div class="form-group row">
                        <label class="col-6">Kirim Semua</label>
                        <span class="switch col-6">
                            <label>
                                <input type="checkbox" id="only_not"/>
                            <span></span>
                            </label>
                        </span>
                    </div>
                    --}}

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-success font-weight-bold" id="copyBill">Copy Tagihan</button>
                    <button type="button" class="btn btn-primary font-weight-bold" id="sendBill">Kirim Tagihan</button>
                </div>
            </div>

        </div>
    </div>




    <!-- Modal-->
    <div class="modal fade" id="tagihanCopyActiveModal" tabindex="-1" role="dialog" aria-labelledby="tagihanCopyActiveModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <div class="form-group">
                        <label>Phone</label>
                        {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'Phone', 'id' => 'txt_phone_wa']) !!}
                    </div>
                        
                    <div class="form-group">
                        <label>Pesan untuk WA</label>
                        {!! Form::textarea('description', null, ['class'=>'form-control', 'rows' => '10', 'id' => 'txt_message_wa']) !!}
                        <span class="form-text text-muted">Copy text diatas dan paste di WA</span> 
                    </div>
                    
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>


    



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


    <script>
        /**
         * Get data...
         */
        $(function() {
            
            var active_orders = null;

            getData(true);



            /**
             * 
             */
            var d = new Date();
            $('#date_end').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());

            d.setDate(d.getDate() - 30);
            $('#date_start').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());

            getData(true);

        });
        
        function getData(first_reload) {

            var transfortasi_type = $('#filter_transfortasion_type').val();
            var status_done = $('#filter_status_done').val();
            var order_done = $('#filter_order_done').val();

            /** Remove */

            if ( $.fn.DataTable.isDataTable('#datatable-ajax') ) {
                $('#datatable-ajax').DataTable().destroy();
            }

            $('#datatable-ajax tbody').empty();



            $('#datatable-ajax tfoot th').each( function (index, value) {
                var title = $(this).text();
                if(index != 0 && index != 3 && index != 4) // id and action
                $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
            } );   

            var table = $('#datatable-ajax').DataTable({
                processing: true,
                serverSide: true,
                ajax: '{{ url("/") }}/customer/get-bill/'+transfortasi_type+'/'+status_done+'/'+order_done,
                order: [[ 1, "asc" ]], //or asc 
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'name', name: 'name' },
                    { data: 'phone', name: 'phone' },
                    {
                        data: 'ambil',
                        render: function(data, type, row) {

                            var bill = true;

                            $.each( row.orders, function( key, val ) {
                                
                                if(val.is_send_bill != 1)
                                bill = false;
                            });

                            if(bill) {
                                return '<span class="text-success">Sudah</span>';
                            } else {
                                return '<span class="text-danger">Belum</span>';
                                // <a href="#" class="btn btn-sm btn-clean btn-icon updateambil_view"><i class="la la-check"></i></a>
                            }

                        }
                    },
                    
                    {
                        data: null,
                        className: "center",
                        defaultContent: `
                        <div style="width:120px;">
                            <a href="#" class="btn btn-sm btn-clean btn-icon editor_order_active"><i class="la la-list"></i></a>
                        </div>
                        `
                    }
                ],
                fixedHeader: true,
                scrollX: true,
                initComplete: function () {
                    // Apply the search
                    this.api().columns().every( function () {
                        var that = this;        
                        $( 'input', this.footer() ).on( 'keyup change clear', function () {
                            if ( that.search() !== this.value ) {
                                that
                                    .search( this.value )
                                    .draw();
                            }
                        } );
                    } );
                }
            });

            if(first_reload == true) {

                $('#datatable-ajax').on('click', 'a.editor_order_active', function (e) {
                    let id = $(this).closest('tr').find('td:eq( 0 )').text();

                    getBill(id)
                });

            }
        }

        function getBill(id) {

            $('#modal-customer-name').html('-');
            $('#modal-customer-phone').html('-');
            $('#list-order-active').html('').append('<p>Loading...</p>');
            $('#modal-order-total').html('');

            $('#only_not').prop('checked', false);

            // let id = $(this).closest('tr').find('td:eq( 0 )').text();
            transfortasi_type = $('#filter_transfortasion_type').val();
            var date_start = $('#date_start').val();
            var date_end = $('#date_end').val();
            var status = $('#status_bayar').val();

            $('#modal-customer-id').val(id);
            $('#modal-customer-name').html('');
            $('#modal-customer-phone').html('');
            $('#modal-order-total').html('');
            $('#listOrderActiveModal').modal('show');

            var total = 0;

            $.getJSON( '{{ url("/") }}/customer/get-order-active/'+id+'/'+transfortasi_type+'/'+date_start+'/'+date_end+'/'+status, function( data ) {

                var only_not = true;
                if ($('#only_not').is(":checked")) {
                    only_not = false;
                }
                
                var items = [];

                active_orders = data['data']['orders'];
                console.log(data['data']['orders']);

                $.each( data['data']['orders'], function( key, val ) {

                    var send_bill = val.is_send_bill == 1? '<i style="font-size:1rem;" class="text-success">Tagihan sudah dikirim</i>': '<i style="font-size:1rem;" class="text-danger">Tagihan belum dikirim</i>';
                    var send_bill_bg = val.is_send_bill == 1? 'list-group-item-dark': '';

                    var set_checked = '';
                    if(val.is_send_bill == 0) {
                        set_checked = 'checked';
                    }


                    if(val.statuses.length > 0) {
                        $.each(val.statuses, function( key_status, val_status ) {
                            if(val_status.id == 5) {
                                send_bill = '<i style="font-size:1rem;" class="text-success">Sudah di bayar</i>';
                                set_checked = '';
                                send_bill_bg = 'list-group-item-dark';
                            }
                        })
                    }


                    // if(val.is_send_bill == 0) {

                        items.push( `<li class="list-group-item d-flex justify-content-between align-items-center ${send_bill_bg}">
                            <span style="width:150px;">
                                <span class="switch col-6" style="float:left;">
                                    <label>
                                        <input type="checkbox" name="list-order-li[]" value="${val.id}" ${set_checked} />
                                    <span></span>
                                    </label>
                                </span>
                                <span style="margin-top:8px; position:absolute;">${val.date}</span>
                            </span>
                            <strong>Rp.${val.total_fee}</strong> 
                            ${send_bill}
                        </li>` );
                    // }

                    if(only_not == false || val.is_send_bill == 0) {
                        total += Number(val.total_fee);
                    }
                });
                
                $('#modal-customer-name').html('').append(data['data']['name']);
                $('#modal-customer-phone').html('').append(data['data']['phone']);
                $('#list-order-active').html('').append(items);
                $('#modal-order-total').html('Total: '+total);
            });
        }

        function searchBill() {
            let id = $('#modal-customer-id').val();
            getBill(id)
        }


        function getTextWa(copy) {

            var name = $('#modal-customer-name').text();

            var total_fee = 0;
            var postal_fee = 0;
            var other_fee = [];
            var text_orders = '';
            var new_line = `%0a`;
            if(copy == true) new_line = `\n`;



            // get list li checked only



            $.each(active_orders, function( key, val ) {

                var checked = false;

                console.log('check...');
                $('input[name="list-order-li[]"]:checked').each(function() {
                    
                    if(val.id == this.value) {
                        checked = true;
                    }
                });


                // if(only_not == false || val.is_send_bill == 0) {
                if(checked == true) {

                    var weight = val.weight == 1? val.weight_item: val.weight_volume;
                    var transportation_type = val.transportation_type == 1? 'Udara': 'Laut';

                    var text_fee = '';
                    $.each(val.order_fees, function( key_fee, val_fee ) {
                        text_fee += `- ${val_fee.name}: ${val_fee.pivot.fee}${new_line}`;

                        other_fee[val_fee.name] = (other_fee[val_fee.name] !== undefined? Number(other_fee[val_fee.name]): 0) + Number(val_fee.pivot.fee); //+= Number(val_fee.pivot.fee);

                        /*
                        other_fee.push({
                            name: val_fee.name,
                            fee: val_fee.pivot.fee
                        });
                        */

                    });

                    text_orders += `${new_line}Tanggal: ${val.date}${new_line}No Resi: ${val.no_resi}${new_line}Berat: ${weight}${new_line}Ongkos Kirim: ${val.postal_fee}${new_line}${text_fee}*Total Harga: ${val.total_fee}*${new_line}Description: ${(val.description != null?val.description:'-')}${new_line}Via ${transportation_type}${new_line}link cek status : https://jastiphabibi.id/paket/${val.no_resi}${new_line}`;

                    total_fee += Number(val.total_fee);
                    postal_fee += Number(val.postal_fee);
                }
            });


            var total_other_fee = '';
            for (var key in other_fee) {

                total_other_fee += `- ${key}: ${other_fee[key]}${new_line}`;
            }


            var text = `Hi *${name}*, _Jastip anda sudah di input_${new_line}${text_orders}${new_line}----------------------------${new_line}*Ongkos Kirim: ${postal_fee}*${new_line}${total_other_fee}*Total: ${total_fee}*${new_line}${new_line}`;
                                
            return text;
        }


        $('#copyBill').click(function(e) {

            var phone = $('#modal-customer-phone').text();
            var text = getTextWa(true);

            $('#tagihanCopyActiveModal').modal('show');
            
            $('#txt_phone_wa').val(phone);
            $('#txt_message_wa').val(text);
        });


        $('#sendBill').click(function(e) {
            
            console.log('active_orders');
            console.log(active_orders);

            /*
            var only_not = true;
            if ($('#only_not').is(":checked")) {
                only_not = false;
            }
            */

            $("#listOrderActiveModal .close").click();
            
                var phone = $('#modal-customer-phone').text();
                var text = getTextWa(false);



                // window.location.href = 'https://api.whatsapp.com/send?phone='+phone+'&text='+text;

                window.open('https://api.whatsapp.com/send?phone='+phone+'&text='+text);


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

                        $.each(active_orders, function( key, val ) {
                        
                            $.getJSON( '{{ url("/") }}/order/send-bill/'+val.id, function( data ) {

                                /*
                                if(data['success'] == true) {
                                    Swal.fire("Update", "berhasil mengubah status penagihan", "success");

                                    table.ajax.reload();
                                    table_customer.ajax.reload();
                                } else {
                                    Swal.fire("Update", "Status penagihan gagal di update", "error");
                                }
                                */

                                getData(false);
                            });

                        });
                        
                    } else {
                        
                    }
                });
        });

        $('#only_not').click(function() {

            var only_not = true;

            if($(this).is(":checked")) {
                
                only_not = false;
            }

            var total = 0;

            $.each( active_orders, function( key, val ) {

                if(only_not == false || val.is_send_bill == 0) {
                    total += Number(val.total_fee);
                }
            });

            $('#modal-order-total').html('Total: '+total);
        });

    </script>
@endsection
