{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label"> Pelanggan <span class="badge badge-primary">{{ $customer->name }}
                            </span>

                            <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                        </h3>
                    </div>
                    <div class="card-toolbar">

                    </div>
                </div>

                <div class="card-body">
                    <table class="table table-hover table-bordered">
                        <tr>
                            <td> Id</td>
                            <td> <span id="id_customer">{{ $customer->id }}</span></td>
                        </tr>
                        <tr>
                            <td> Nama</td>
                            <td> {{ $customer->name }}</td>
                        </tr>
                        <tr>
                            <td> Nomor HP</td>
                            <td> {{ $customer->phone }}</td>
                        </tr>
                        <tr>
                            <td> Alamat</td>
                            <td> {{ $customer->address }}</td>
                        </tr>
                        <tr>
                            <td> Point</td>
                            <td class="text-danger"> <strong>{{ number_format($point) }}</strong> point</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="col-md-8">
            <div class="card card-custom">
                <div class="card-header  flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">List Paket

                            <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                        </h3>
                    </div>
                    <div class="card-toolbar">

                    </div>
                </div>

                <div class="card-body">
                    <div class="row mb-5 align-items-center">
                        <div class="col-lg-10 col-md-8">
                            <div class="row align-items-center">
                                <div class="col-md-4 col-sm-6 my-2 my-md-0 text-center">
                                    <label>Pengambilan</label>
                                    <div class="d-flex align-items-center">
                                        {!! Form::select('status_ambil', ['0' => 'Semua', '1' => 'Belum di ambil', '2' => 'Sudah di ambil'], 1, [
                                            'class' => 'form-control',
                                            'id' => 'filter_ambil',
                                        ]) !!}
                                    </div>
                                </div>
                                <div class="col-md-4 col-sm-6 my-2 my-md-0 text-center">
                                    <label>Sampai</label>
                                    <div class="d-flex align-items-center">
                                        {!! Form::select('status_sampai', ['0' => 'Semua', '1' => 'Belum sampai', '2' => 'Sudah sampai'], 1, [
                                            'class' => 'form-control',
                                            'id' => 'filter_sampai',
                                        ]) !!}
                                    </div>
                                </div>
                            </div>

                        </div>
                        <div class="col-lg-2 col-md-4">
                            <a href="#" class="btn btn-light-primary px-6 font-weight-bold" onclick="getData(false)">
                                <i class="fa fa-search"></i> Cari
                            </a>

                        </div>


                    </div>
                    <hr>
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover" id="datatable-ajax">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Action</th>
                                    <th>Resi</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Transportation</th>
                                    <th>Carton</th>
                                    <th>Pembayaran</th>
                                    <th>Sampai</th>
                                    <th>Diterima</th>
                                </tr>
                            </thead>
                            <tbody>

                            </tbody>
                            <tfoot>
                                <tr>
                                    <th>#</th>
                                    <th>Action</th>
                                    <th>Resi</th>
                                    <th>Total</th>
                                    <th>Date</th>
                                    <th>Transportation</th>
                                    <th>Carton</th>
                                    <th>Pembayaran</th>
                                    <th>Sampai</th>
                                    <th>Diterima</th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                </div>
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
    <script>
        /**
         * Get data...
         */
        $(function() {

            getData(true);
        });

        function getData(first_reload) {

            var customer = {{ $customer->id }};
            var status_sampai = $('#filter_sampai').val();
            var status_ambil = $('#filter_ambil').val();


            /** Remove */

            if ($.fn.DataTable.isDataTable('#datatable-ajax')) {
                $('#datatable-ajax').DataTable().destroy();
            }

            $('#datatable-ajax tbody').empty();


            // $('#datatable-ajax tfoot th').each(function(index, value) {
            //     var title = $(this).text();
            //     if (index != 0 && index != 4 && index != 5 && index != 6) // id and action
            //         $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            // });

            var table = $('#datatable-ajax').DataTable({
                processing: true,
                serverSide: true,
                ajax: `{{ url('/') }}/customer/show-datatable/${customer}/${status_sampai}/${status_ambil}`,
                order: [
                    [4, "desc"]
                ], //or asc 
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: null,
                        className: "center",
                        defaultContent: `
                        <div style="width:50px;">
                            <button class="btn btn-sm btn-clean btn-icon show_order"><i class="la la-eye"></i></button>
                        </div>
                        `
                    },
                    {
                        data: 'no_resi',
                        name: 'no_resi'
                    },
                    {
                        data: 'total_fee',
                        name: 'total_fee'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'transportatioon_type',
                        render: function(data, type, row) {

                            if (row.transportation_type == 1) {
                                return '<span class="badge badge-primary">Udara</span>';
                            } else {
                                return '<span class="badge badge-success">Laut</span>';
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
                        data: 'ambil',
                        render: function(data, type, row) {

                            var paid = false;

                            $.each(row.statuses, function(key, val) {

                                if (val.id == 4)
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
                    }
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

                $('#datatable-ajax').on('click', 'button.show_order', function(e) {
                    let id = $(this).closest('tr').find('td:eq( 0 )').text();

                    // console.log(id);

                    window.location.href = '{{ url('/') }}/order/' + id;
                });

            }

        }
    </script>
@endsection
