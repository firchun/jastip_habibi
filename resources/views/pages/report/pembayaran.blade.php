{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Laporan Pembayaran HabibiTravel
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12"><hr></div>
                <div class="col-xs-12 col-md-3 mb-3">
                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                            <label>Periode : </label>
                        </div>
                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                            <div class="d-flex align-items-center">
                                <div class="input-daterange input-group" id="filter_date" data-date-format="yyyy-mm-dd">
                                    {!! Form::text('date_start', null, ['class' => 'form-control', 'id' => 'date_start', 'autocomplete' => 'off', 'onchange' => "getData()"]) !!}    
                                    <div class="input-group-append">
                                        <span class="input-group-text">
                                            <i class="la la-ellipsis-h"></i>
                                        </span>
                                    </div>
                                    {!! Form::text('date_end', null, ['class' => 'form-control', 'id' => 'date_end', 'autocomplete' => 'off','onchange' => "getData()"]) !!}    
                                </div>
                            </div>
                        </div>
                </div>
                <div class="col-xs-12 col-md-4 mb-3">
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
                        <th>Nama</th>
                        <th>Total (Rp)</th>
                    </tr>
                    </thead>

                    <tbody>
                    
                    </tbody>
                    <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Nama</th>
                        <th>Total (Rp)</th>
                    </tr>
                    </tfoot>
                </table>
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
    <script src="{{ asset('plugins/custom/datatables/dataTables.rowGroup.min.js') }}" type="text/javascript"></script>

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
            if(index != 0 && index != 12 && index != 11 && index != 10) // id and action
            $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
        } ); 

        var d = new Date();
        var start = d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate();
        $('#date_start').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());
        
        var end = d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate();
        $('#date_end').val(d.getFullYear() + "-" + (d.getMonth()+1) + "-" + d.getDate());

        document.title = "Laporan Pembayaran Habibi Travel periode "+start+" s/d "+end;

        var table = $('#datatable-ajax').DataTable({
            processing: true,
            ajax: '{{ url("/") }}/report/pembayarandatatable?started='+start+'&end='+end,
            order: [[ 0, "asc" ]], //or asc 
            createdRow: function( row, data, dataIndex){
                if( data['empty'] == true){
                    $(row).addClass('redClass');
                }
            },
            columns: [
                { "data": null,"sortable": false, 
                    render: function (data, type, row, meta) {
                     return meta.row + meta.settings._iDisplayStart + 1;
                    } 
                },
                { data: 'nama', name: 'nama' },
                { data: 'total', name: 'total',
                    render: function (data, type) {
                    var number = $.fn.dataTable.render
                        .number(',', '.', 0)
                        .display(data);
                        return number;
                    },
                },
            ],
            fixedHeader: true,
            scrollX: true,
            initComplete: function () {
                // Apply the search
                this.api().columns().every( function () {
                    var that = this;        
                    $( 'input', this.footer() ).on( 'keyup change clear', function () {
                        if ( that.search() !== this.value ) {
                            console.log(this.value);
                            that
                                .search( this.value )
                                .draw();
                        }
                    } );
                } );
            },
        });

        function getData() {
            var date_start = $('#date_start').val();
            var date_end = $('#date_end').val();
            var uri = '{{ url("/") }}/report/pembayarandatatable?started='+date_start+'&end='+date_end;
            table.ajax.url(uri).load();
            document.title = "Laporan Pembayaran Habibi Travel periode "+date_start+" s/d "+date_end;
        }

        var buttons = new $.fn.dataTable.Buttons(table, {
        buttons: [
            'copyHtml5',
            'excelHtml5',
            'csvHtml5',
            {
                extend: 'pdfHtml5',
                pageSize: 'LEGAL',
                customize: function(doc) {
    doc.content[1].table.widths =Array(doc.content[1].table.body[0].length + 1).join('*').split('');
    doc.defaultStyle.alignment = 'center';
    doc.styles.tableHeader.alignment = 'center';
},
            },
            'print',
            ]
        }).container().appendTo($('#buttons'));
    </script>

@endsection
