{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Daftar Titipan
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
            <div class="card-toolbar">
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

                                    {!! Form::select('status_carton', ['0' => 'Semua', '1' => 'Belum Masuk', '2' => 'Sudah masuk'], 2, [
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
                            <th>Customer</th>
                             <th>Total</th>
                            <th>Resi</th>
                            <th>Date</th>
                            <th>Phone</th>
                            <th>Berat</th>
                            <th>Ongkos Kirim</th>
                            <th>harga</th>
                             <th>Bayar</th>
                            <th>Ambil</th>
                        </tr>
                    </thead>

                    <tbody>

                    </tbody>
                    <tfoot>
                        <tr>
                           <th>#</th>
                            <th>Actions</th>
                            <th>Customer</th>
                             <th>Total</th>
                            <th>Resi</th>
                            <th>Date</th>
                            <th>Phone</th>
                            <th>Berat</th>
                            <th>Ongkos Kirim</th>
                            <th>Harga</th>
                             <th>Bayar</th>
                            <th>Ambil</th>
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


    <script>
        /**
         * Get data...
         */
        $(function() {
            var d = new Date();
            $('#date_end').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate());

            d.setDate(d.getDate() - 7);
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
                if (index != 0 && index != 1 && index != 10 && index != 11 && index != 12) // id and action
                    $(this).html('<input type="text" placeholder="Search ' + title + '" />');
            });

            var table = $('#datatable-ajax').DataTable({
                processing: true,
                serverSide: true,
                ajax: `{{ url('/') }}/order/datatable/${date_start}/${date_end}/${status_ambil}/${transfortasi_type}/${status_carton}`,
                order: [
                    [2, "desc"]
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
                            <button class="btn btn-sm btn-clean btn-icon editor_show"><i class="la la-eye"></i></button>
                        </div>
                        `
                    },
                     
                     {
                        data: 'customer.name',
                        name: 'customer.name'
                    },
                     {
                        data: 'total_fee',
                        name: 'total_fee'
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
                        data: 'customer.phone',
                        name: 'customer.phone'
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

                $('#datatable-ajax').on('click', 'button.editor_show', function(e) {
                    let id = $(this).closest('tr').find('td:eq( 0 )').text();

                    console.log(id);

                    window.location.href = '{{ url('/') }}/order/' + id;
                });

            }


        }
    </script>
@endsection
