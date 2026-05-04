{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Laporan Karton
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
        </div>

        <div class="card-body">
        <div class="row">
                <div class="col-12"><hr></div>
                <div class="col-xs-12 col-md-4 col-lg-4 mb-3">
                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                            <label>Periode : </label>
                        </div>
                        <div class="input-daterange input-group" id="filter_date" data-date-format="yyyy-mm-dd">
                            {!! Form::text('date_start', null, ['class' => 'form-control', 'id' => 'date_start', 'autocomplete' => 'off', 'onchange' => "getCartons()"]) !!}    
                            <div class="input-group-append">
                                <span class="input-group-text">
                                    <i class="la la-ellipsis-h"></i>
                                </span>
                            </div>
                            {!! Form::text('date_end', null, ['class' => 'form-control', 'id' => 'date_end', 'autocomplete' => 'off','onchange' => "getCartons()"]) !!}    
                        </div>
                </div>
                <div class="col-xs-12 col-md-4 mb-3">
                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                        <label>Rute : </label>
                    </div>
                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                        <div class="d-flex align-items-center">
                            <div class="input-daterange input-group" id="filter_date" data-date-format="yyyy-mm-dd">
                                <select class="form-control" id="filter_rute_awal" onchange="getCartons()">
                                    <option value=0>Semua</option>
                                    @foreach(\App\Models\Subdivision::get() as $datas)
                                    <option value={{$datas->id}}>{{$datas->name}}</option>
                                    @endforeach
                                </select>
                                <div class="input-group-append">
                                    <span class="input-group-text">
                                        <i class="la la-ellipsis-h"></i>
                                    </span>
                                </div>
                                <select class="form-control" id="filter_rute_akhir" onchange="getCartons()">
                                    <option value=0>Semua</option>
                                    @foreach(\App\Models\Subdivision::get() as $datas)
                                    <option value="{{$datas->id}}">{{$datas->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-xs-12 col-md-4 col-lg-4 mb-3">
                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                            <label>Export : </label>
                        </div>
                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                            <div id="buttons"></div>
                        </div>
                </div>
                <div class="col-12"><hr></div>
            </div>
            <div class="table-responsive"> 

                <table class="table table-bordered table-hover" id="datatable-ajax">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Weight</th>
                        <th>Name</th>
                        <th>Transportation</th>
                        <th>Description</th>
                        <th>Estimation</th>
                        <th>Delivery</th>
                        <th>Reached</th>
                        <th>Origin Cabang</th>
                        <th>Destination Cabang</th>
                    </tr>
                    </thead>

                    <tbody>
                    
                    </tbody>
                    <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th>Weight</th>
                        <th>Name</th>
                        <th>Transportation</th>
                        <th>Description</th>
                        <th>Estimation</th>
                        <th>Delivery</th>
                        <th>Reached</th>
                        <th>Origin Cabang</th>
                        <th>Destination Cabang</th>
                    </tr>
                    </tfoot>
                </table>
            </div>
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
                        <div class="col-xs-12 col-md-12 col-lg-12">
                            <label>Status</label>
                            <select class="form-control" id="statusbarang">
                                <option>Pilih Status</option>
                                <option value=3>Dalam perjalanan pengiriman</option>
                                <option value=4>Barang Telah Diterima</option>
                            </select>
                            <input type="hidden" id="nokarton" class="form-control">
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

        /**
         * Get data...
         */
        $('#datatable-ajax tfoot th').each( function (index, value) {
            var title = $(this).text();
            if(index != 0 && index != 9 && index != 8) // id and action
            $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
        } ); 

        var d = new Date();
        var start = d.getFullYear() + "-" + (d.getMonth()) + "-" + d.getDate();
        $('#date_start').val(d.getFullYear() + "-" + (d.getMonth()) + "-" + d.getDate());
        
        var end = d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate();
        $('#date_end').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());

        document.title = "Laporan Jastip Habibi Travel periode "+start+" s/d "+end;
        var ruteawal = document.getElementById('filter_rute_awal').value;
        var ruteakhir = document.getElementById('filter_rute_akhir').value;
        var table = $('#datatable-ajax').DataTable({
            processing: true,
            ajax: '{{ url("/") }}/carton/datatable?started='+start+'&end='+end+'&ruteawal='+ruteawal+"&ruteakhir="+ruteakhir,
            order: [[ 1, "desc" ]], //or asc 
            createdRow: function( row, data, dataIndex){
                if( data['empty'] == true){
                    $(row).addClass('redClass');
                }
            },
            columns: [
                { data: 'id', name: 'id' },
                { data: 'date', name: 'date' },
                { data: 'weight', name: 'weight' },
                { data: 'name', name: 'name' },
                { data: 'transportation.name', name: 'transportation.name' },
                { data: 'description', name: 'description' },
                { data: 'date_estimation', name: 'date_estimation' },
                { data: 'date_delivery', name: 'date_delivery' },
                { data: 'date_reached', name: 'date_reached' },
                { data: 'subdivisi.name', name: 'subdivisi.name' },
                { data: 'subdivision.name', name: 'subdivision.name' }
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

        function getCartons() {
            var date_start = $('#date_start').val();
            var date_end = $('#date_end').val();
            var ruteawals = document.getElementById('filter_rute_awal').value;
            var ruteakhirs = document.getElementById('filter_rute_akhir').value;
            var uri = '{{ url("/") }}/carton/datatable?started='+date_start+'&end='+date_end+'&ruteawal='+ruteawals+'&ruteakhir='+ruteakhirs;
            document.title = "Laporan Jastip Habibi Travel periode "+date_start+" s/d "+date_end;
            table.ajax.url(uri).load();
        }

        var buttons = new $.fn.dataTable.Buttons(table, {
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            {
                extend: 'pdfHtml5',
                pageSize: 'LEGAL'
            },
            'print',
            ]
        }).container().appendTo($('#buttons'));
    </script>
    @include('pages/carton/script')

@endsection
