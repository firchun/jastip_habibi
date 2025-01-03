{{-- Extends layout --}}

@extends('layout.default')



{{-- Content --}}

@section('content')
    <div class="card card-custom">

        <div class="card-header flex-wrap border-0 pt-6 pb-0">

            <div class="card-title">

                <h3 class="card-label">Laporan Jastip HabibiTravel

                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->

                </h3>

            </div>

        </div>



        <div class="card-body">

            <div class="row">

                <div class="col-12">

                    <hr>

                </div>

                <div class="col-xs-12 col-md-3 mb-3">

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                        <label>Periode : </label>

                    </div>

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

                        <div class="d-flex align-items-center">

                            <div class="input-daterange input-group" id="filter_date" data-date-format="yyyy-mm-dd">

                                {!! Form::text('date_start', null, [
                                    'class' => 'form-control',
                                
                                    'id' => 'date_start',
                                
                                    'autocomplete' => 'off',
                                
                                    'onchange' => 'getData()',
                                ]) !!}

                                <div class="input-group-append">

                                    <span class="input-group-text">

                                        <i class="la la-ellipsis-h"></i>

                                    </span>

                                </div>

                                {!! Form::text('date_end', null, [
                                    'class' => 'form-control',
                                
                                    'id' => 'date_end',
                                
                                    'autocomplete' => 'off',
                                
                                    'onchange' => 'getData()',
                                ]) !!}

                            </div>

                        </div>

                    </div>

                </div>

                <div class="col-xs-12 col-md-3 mb-3">

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                        <label>Transportation : </label>

                    </div>

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

                        <select class="form-control" id="filter_transfortasion_type" onchange="getData()">

                            <option value=0>Semua</option>

                            <option value=1>Udara</option>

                            <option value=2>Laut</option>

                            {{-- @foreach (\App\Models\Transportation::get() as $datas)

                                <option value="{{ $datas->id }}">{{ $datas->name }}</option>

                            @endforeach --}}

                        </select>

                    </div>

                </div>

                <div class="col-xs-12 col-md-3 mb-3">

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                        <label>Diambil : </label>

                    </div>

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

                        {!! Form::select('status_ambil', ['0' => 'Semua', '1' => 'Belum diambil', '2' => 'Sudah diambil'], 0, [
                            'class' => 'form-control',
                        
                            'id' => 'filter_status_ambil',
                        
                            'onchange' => 'getData()',
                        ]) !!}

                    </div>

                </div>

                <div class="col-xs-12 col-md-3 mb-3">

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                        <label>Dibayar : </label>

                    </div>

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

                        {!! Form::select('status_bayar', ['0' => 'Semua', '1' => 'Belum dibayar', '2' => 'Sudah dibayar'], 0, [
                            'class' => 'form-control',
                        
                            'id' => 'filter_status_bayar',
                        
                            'onchange' => 'getData()',
                        ]) !!}

                    </div>

                </div>

                <div class="col-xs-12 col-md-3 mb-3">

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                        <label>Tipe Pembayaran : </label>

                    </div>

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

                        <select class="form-control" id="filter_type_bayar" onchange="getData()">

                            <option value=0>Semua</option>

                            @foreach (\App\Models\Fee::get() as $datas)
                                <option value="{{ $datas->id }}">{{ $datas->name }}</option>
                            @endforeach

                        </select>

                    </div>

                </div>

                <div class="col-xs-12 col-md-3 mb-3">

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                        <label>Rute : </label>

                    </div>

                    <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

                        <div class="d-flex align-items-center">

                            <div class="input-daterange input-group" id="filter_date" data-date-format="yyyy-mm-dd">

                                <select class="form-control" id="filter_rute_awal" onchange="getData()">

                                    <option value=0>Semua</option>

                                    @foreach (\App\Models\Subdivision::get() as $datas)
                                        <option value={{ $datas->id }}>{{ $datas->name }}</option>
                                    @endforeach

                                </select>

                                <div class="input-group-append">

                                    <span class="input-group-text">

                                        <i class="la la-ellipsis-h"></i>

                                    </span>

                                </div>

                                <select class="form-control" id="filter_rute_akhir" onchange="getData()">

                                    <option value=0>Semua</option>

                                    @foreach (\App\Models\Subdivision::get() as $datas)
                                        <option value="{{ $datas->id }}">{{ $datas->name }}</option>
                                    @endforeach

                                </select>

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

                <div class="col-12">

                    <hr>

                </div>

            </div>

            <div class="table-responsive">



                <table class="table table-bordered table-hover" id="datatable-ajax" width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Resi</th>

                            <th>Carton</th>

                            <th>Transportation</th>

                            <th>Date</th>

                            <th>kedatangan Karton</th>

                            <th>Kedatangan Paket</th>

                            <th>Customer</th>

                            <th>Phone</th>

                            <th>Harga</th>

                            <th>Berat</th>

                            <th>Volume</th>

                            <th>Ongkos Kirim</th>

                            <th>Total</th>

                            <th>Tipe Bayar</th>

                            <th>Pengiriman</th>

                            <th>Bayar</th>

                            <th>Method</th>

                            <th>Bank</th>

                            <th>Diambil</th>

                            <th>Petugas Terima Uang</th>
                            <th>Petugas penyerahan</th>

                        </tr>

                    </thead>



                    <tbody>



                    </tbody>

                    <tfoot>

                        <tr>

                            <th>#</th>

                            <th>Resi</th>

                            <th>Carton</th>

                            <th>Transportation</th>

                            <th>Date</th>

                            <th>Kedatangan Karton</th>

                            <th>Kedatangan Peket</th>

                            <th>Customer</th>

                            <th>Phone</th>

                            <th>Harga</th>

                            <th>Berat</th>

                            <th>Volume</th>

                            <th>Ongkos Kirim</th>

                            <th>Total</th>

                            <th>Tipe Bayar</th>

                            <th>Pengiriman</th>

                            <th>Bayar</th>

                            <th>Method</th>

                            <th>Bank</th>

                            <th>Diambil</th>

                            <th>Petugas Terima Uang</th>
                            <th>Petugas Penyerahan</th>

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
        /**

                     * Get data...

                     */

        $('#datatable-ajax tfoot th').each(function(index, value) {

            var title = $(this).text();

            if (index != 0 && index != 12 && index != 11 && index != 10 && index != 13 && index != 9 && index !=
                14 && index != 13) // id and action

                $(this).html('<input type="text" placeholder="Search ' + title + '" />');

        });



        var d = new Date();

        var start = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + (d.getDate() - 5);

        $('#date_start').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + (d.getDate() - 5));



        var end = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate();

        $('#date_end').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate());



        document.title = "Laporan Jastip Habibi Travel periode " + start + " s/d " + end;

        var transport = document.getElementById('filter_transfortasion_type').value;

        var diambil = document.getElementById('filter_status_ambil').value;

        var bayar = document.getElementById('filter_status_bayar').value;

        var ruteawal = document.getElementById('filter_rute_awal').value;

        var ruteakhir = document.getElementById('filter_rute_akhir').value;

        var tipebayar = document.getElementById('filter_type_bayar').value;



        var table = $('#datatable-ajax').DataTable({

            processing: true,

            // serverSide: true,

            ajax: '{{ url('/') }}/report/jastipdatatable?started=' + start + '&end=' + end + '&transport=' +

                transport + '&diambil=' + diambil + '&bayar=' + bayar + '&ruteawal=' + ruteawal + '&ruteakhir=' +

                ruteakhir + '&tipebayar=' + tipebayar,

            order: [

                [4, "desc"]

            ], //or asc 

            createdRow: function(row, data, dataIndex) {

                if (data['empty'] == true) {

                    $(row).addClass('redClass');

                }

            },

            columns: [{

                    data: 'id',

                    name: 'id'

                },

                {

                    data: 'no_resi',

                    name: 'resi'

                },

                {

                    data: 'order_cartons.0.name',

                    name: 'order_cartons.0.name',

                    render: function(data, type, row) {

                        if (data == null) {

                            data = '-';

                        }

                        return data;

                    }

                },

                {

                    data: 'order_cartons.0.transportation.name',

                    name: 'order_cartons.0.transportation.name',

                    render: function(data, type, row) {

                        if (data == null) {

                            data = '-';

                        }

                        return data;

                    }

                },

                {

                    data: 'date',

                    name: 'date'

                },

                {

                    data: 'order_cartons.0.date_reached',

                    name: 'order_cartons.0.date_reached',

                    render: function(data, type, row) {

                        if (data == null) {

                            data = '-';

                        }

                        return data;

                    }

                },

                {

                    data: 'kedatangan_paket',

                    name: 'kedatangan_paket',

                    render: function(data, type, row) {



                        var paid = false;

                        var tgl = '';

                        $.each(row.order_status, function(key, val) {



                            if (val.status_id == 4)

                                paid = true;

                            tgl = val.date;

                        });



                        if (paid) {

                            data = '<span class="text-primary">' + tgl + '</span>';

                        } else {

                            data = '<span class="text-danger">Belum</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                        return data;

                    }

                },

                {

                    data: 'customer.name',

                    name: 'customer.name'

                },

                {

                    data: 'customer.phone',

                    name: 'customer.phone'

                },

                {

                    data: 'price',

                    name: 'price',

                    render: function(data, type) {

                        var number = $.fn.dataTable.render

                            .number(',', '.', 0)

                            .display(data);

                        return number;

                    },

                },

                {

                    data: 'weight_item',

                    name: 'weight_item'

                },

                {

                    data: 'weight_volume',

                    name: 'weight_volume'

                },

                {

                    data: 'postal_fee',

                    name: 'postal_fee',

                    render: function(data, type) {

                        var number = $.fn.dataTable.render

                            .number(',', '.', 0)

                            .display(data);

                        return number;

                    },

                },

                {

                    data: 'total_fee',

                    name: 'total_fee',

                    render: function(data, type) {

                        var number = $.fn.dataTable.render

                            .number(',', '.', 0)

                            .display(data);

                        return number;

                    },

                },

                {

                    data: 'tipebayar',

                    name: 'tipebayar',

                    render: function(data, type, row) {



                        var tipebayar = "";



                        $.each(row.order_fees, function(key, val) {

                            tipebayar = tipebayar + " " + val.name;

                        });

                        data = tipebayar;

                        return data;

                    }

                },

                {

                    data: 'pengiriman',

                    name: 'pengiriman',

                    render: function(data, type, row) {



                        var paid = 0;

                        // var tgl = '';

                        $.each(row.statuses, function(key, val) {



                            if (val.id <= 2)

                                paid = 1;

                            else if (val.id == 3)

                                paid = 2;

                            else if (val.id >= 4)

                                paid = 3;

                        });



                        if (paid == 1) {

                            data = '<span class="text-danger">Belum di kirim</span>';

                        } else if (paid == 2) {

                            data = '<span class="text-primary">Dalam Pengiriman</span>';

                        } else if (paid == 3) {

                            data = '<span class="text-primary">Telah Sampai</span>';

                        } else {

                            data = '<span class="text-danger"> tanpa keterangan </span>';

                        }

                        return data;

                    }



                },

                {

                    data: 'bayar',

                    render: function(data, type, row) {



                        var paid = false;

                        var tgl = '';

                        $.each(row.statuses, function(key, val) {



                            if (val.id == 5)

                                paid = true;

                            tgl = val.date;

                        });



                        if (paid) {

                            return '<span class="text-primary">Sudah</span>';

                        } else {

                            return '<span class="text-danger">Belum</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                    }

                },

                {

                    data: 'method',

                    name: 'method',

                    render: function(data, type, row) {



                        var paid = 0;

                        // var tgl = '';

                        $.each(row.order_status, function(key, val) {



                            if (val.method_id == 1)

                                paid = 1;

                            else if (val.method_id == 2)

                                paid = 2;

                            else if (val.method_id == 3)

                                paid = 3;

                            // tgl = val.user.name;

                        });



                        if (paid == 1) {

                            data = '<span class="text-primary">Cash</span>';

                        } else if (paid == 2) {

                            data = '<span class="text-primary">Transfer Merauke</span>';

                        } else if (paid == 3) {

                            data = '<span class="text-primary">Transfer Merauke</span>';

                        } else {

                            data = '<span class="text-danger">Belum</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                        return data;

                    }



                },

                {

                    data: 'bank',

                    name: 'bank',

                    render: function(data, type, row) {



                        var paid = 0;

                        // var tgl = '';

                        $.each(row.order_status, function(key, val) {



                            if (val.bank == 1)

                                paid = 1;

                            else if (val.bank == 2)

                                paid = 2;

                            else if (val.bank == 3)

                                paid = 3;

                            else if (val.bank == 4)

                                paid = 4;

                            else if (val.bank == 5)

                                paid = 5;

                            // tgl = val.user.name;

                        });



                        if (paid == 1) {

                            data = '<span class="text-primary">BRI</span>';

                        } else if (paid == 2) {

                            data = '<span class="text-primary">MANDIRI</span>';

                        } else if (paid == 3) {

                            data = '<span class="text-primary">BCA</span>';

                        } else if (paid == 4) {

                            data = '<span class="text-primary">BNI</span>';

                        } else if (paid == 5) {

                            data = '<span class="text-primary">QRIS</span>';

                        } else {

                            data = '<span class="text-danger">None</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                        return data;

                    }



                },



                {

                    data: 'ambil',

                    name: 'ambil',

                    render: function(data, type, row) {



                        var paid = false;

                        var tgl = '';

                        $.each(row.statuses, function(key, val) {



                            if (val.id == 7)

                                paid = true;

                            tgl = val.date;

                        });



                        if (paid) {

                            return '<span class="text-primary">Sudah</span>';

                        } else {

                            return '<span class="text-danger">Belum</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                    },

                    searchable: true,

                    orderable: true

                },

                {

                    data: 'petugas',

                    name: 'petugas',

                    render: function(data, type, row) {



                        var paid = false;

                        var tgl = '';

                        $.each(row.order_status, function(key, val) {



                            if (val.status_id == 5)

                                paid = true;

                            tgl = val.user.name;

                        });



                        if (paid) {

                            data = '<span class="text-primary">' + tgl + '</span>';

                        } else {

                            data = '<span class="text-danger">Belum</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                        return data;

                    },
                    searchable: true,

                    orderable: true

                },
                {

                    data: 'petugas_penyerahan',

                    name: 'petugas_penyerahan',

                    render: function(data, type, row) {



                        var paid = false;

                        var tgl = '';

                        $.each(row.order_status, function(key, val) {



                            if (val.status_id == 7)

                                paid = true;

                            tgl = val.user.name;

                        });



                        if (paid) {

                            data = '<span class="text-primary">' + tgl + '</span>';

                        } else {

                            data = '<span class="text-danger">Belum</span>';

                            // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                        }

                        return data;

                    }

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

                            console.log(this.value);

                            that

                                .search(this.value)

                                .draw();

                        }

                    });

                });

            }

        });



        function getData() {

            var transports = document.getElementById('filter_transfortasion_type').value;

            var diambils = document.getElementById('filter_status_ambil').value;

            var bayars = document.getElementById('filter_status_bayar').value;

            var ruteawals = document.getElementById('filter_rute_awal').value;

            var ruteakhirs = document.getElementById('filter_rute_akhir').value;

            var tipebayars = document.getElementById('filter_type_bayar').value;

            var date_start = $('#date_start').val();

            var date_end = $('#date_end').val();

            var uri = '{{ url('/') }}/report/jastipdatatable?started=' + date_start + '&end=' + date_end +

                '&transport=' + transports + '&diambil=' + diambils + '&bayar=' + bayars + '&ruteawal=' +

                ruteawals +

                '&ruteakhir=' + ruteakhirs + '&tipebayar=' + tipebayars;

            table.ajax.url(uri).load();

            document.title = "Laporan Jastip Habibi Travel periode " + date_start + " s/d " + date_end;

        }



        var buttons = new $.fn.dataTable.Buttons(table, {

            buttons: [

                'copyHtml5',

                'excelHtml5',

                'csvHtml5',

                {

                    extend: 'pdfHtml5',

                    pageSize: 'LEGAL',

                    orientation: 'landscape',

                    customize: function(doc) {

                        doc.content[1].margin = [0, 0, 0, 0] //left, top, right, bottom

                    },

                },

                'print',

            ]

        }).container().appendTo($('#buttons'));
    </script>

    @include('pages/carton/script')
@endsection
