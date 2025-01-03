{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    @include('pages/carton/summary')

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Karton
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
            <div class="card-toolbar">

                <!--begin::Button-->
                <a href="#" class="btn btn-primary font-weight-bolder" data-toggle="modal" data-target="#addModal"
                    id="btn-add-carton">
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
                <!--begin::Search Form-->

                <!--end::Search Form-->
            </div>
        </div>

        <div class="card-body">
            <div class="mt-2 mb-5 mt-lg-5 mb-lg-10">
                <div class="row align-items-center">
                    <div class="col-md-10 col-lg-10 col-xl-10">
                        <div class="row align-items-center">

                            <div class="col-xs-12 col-md-4 mb-3">
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                                    <label>Periode : </label>
                                </div>
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                                    <div class="d-flex align-items-center">
                                        <div class="input-daterange input-group" id="filter_date"
                                            data-date-format="yyyy-mm-dd">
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
                                    <label>Dari : </label>
                                </div>
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                                    {{-- <select class="form-control" id="filter_rute_awal" onchange="getData()">
                                        <option value=0>Semua</option>
                                        @foreach (\App\Models\Subdivision::get() as $datas)
                                            <option value="{{ $datas->id }}">{{ $datas->name }}</option>
                                        @endforeach
                                    </select> --}}
                                    {!! Form::select('type', $subdivisions, 1, [
                                        'class' => 'form-control',
                                        'id' => 'filter_rute_awal',
                                        'onchange' => 'getData()',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-3 mb-3">
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                                    <label>Tujuan : </label>
                                </div>
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                                    {{-- <select class="form-control" id="filter_rute_akhir" onchange="getData()">
                                        <option value=0>Semua</option>
                                        @foreach (\App\Models\Subdivision::get() as $datas)
                                            <option value="{{ $datas->id }}">{{ $datas->name }}</option>
                                        @endforeach
                                    </select> --}}
                                    {!! Form::select('type', $subdivisions, 2, [
                                        'class' => 'form-control',
                                        'id' => 'filter_rute_akhir',
                                        'onchange' => 'getData()',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-xs-12 col-md-2 mb-3">
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                                    <label>Type : </label>
                                </div>
                                <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                                    {{-- <select class="form-control" id="filter_rute_akhir" onchange="getData()">
                                        <option value=0>Semua</option>
                                        @foreach (\App\Models\Subdivision::get() as $datas)
                                            <option value="{{ $datas->id }}">{{ $datas->name }}</option>
                                        @endforeach
                                    </select> --}}
                                    {!! Form::select('type', [1 => 'Udara', 2 => 'Laut'], 1, [
                                        'class' => 'form-control',
                                        'id' => 'filter_type',
                                        'onchange' => 'getData()',
                                    ]) !!}
                                </div>
                            </div>


                        </div>
                    </div>

                </div>
            </div>
            <div class="table-responsive">

                <table class="table table-bordered table-hover" id="datatable-ajax">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Transportation</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                    </tbody>
                    <tfoot>
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Transportation</th>
                            <th>Actions</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal-->
    <div class="modal fade" id="statusModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel"
        aria-hidden="true">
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
                            <div class="col-xs-12 col-md-12 col-lg-12">
                                <label>Lokasi</label>
                                <select class="form-control" id="lokasi">
                                    <option>Pilih Lokasi</option>
                                    @foreach (\App\Models\Subdivision::get() as $datas)
                                        <option value="{{ $datas->name }}">{{ $datas->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">Save</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @include('pages/carton/add')

    @include('pages/carton/dialog-order')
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
        /** Remove */

        // if ($.fn.DataTable.isDataTable('#datatable-ajax')) {
        //     $('#datatable-ajax').DataTable().destroy();
        // }

        // $('#datatable-ajax tbody').empty();

        $('#datatable-ajax tfoot th').each(function(index, value) {
            var title = $(this).text();
            if (index != 0 && index != 7) // id and action
                $(this).html('<input type="text" placeholder="Search ' + title + '" />');
        });

        var d = new Date();
        var start = d.getFullYear() + "-" + (d.getMonth()) + "-" + d.getDate();
        $('#date_start').val(d.getFullYear() + "-" + (d.getMonth()) + "-" + d.getDate());

        var end = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate();
        $('#date_end').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate());


        var ruteawal = document.getElementById('filter_rute_awal').value;
        var ruteakhir = document.getElementById('filter_rute_akhir').value;
        var type = document.getElementById('filter_type').value;

        var table = $('#datatable-ajax').DataTable({
            processing: true,
            serverSide: true,
            ajax: '{{ url('/') }}/carton/datatable?started=' + start + '&end=' + end + '&type=' + type +
                '&origin=' + ruteawal +
                '&destination=' + ruteakhir,
            order: [
                [1, "desc"]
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
                    data: 'date',
                    name: 'date'
                },
                {
                    data: 'name',
                    name: 'name',
                    render: function(data, type, row) {
                        data =
                            '<span class="text-primary font-weight-bolder">' + row.name +
                            '</span><br><span class="text-muted">' +
                            row.description + '</span>';

                        return data;
                    }
                },
                {
                    data: 'type',
                    name: 'type',
                    render: function(data, type, row) {
                        if (row.type == 1) {
                            data =
                                '<span class="text-primary ">Karton Pengirim</span><br><span class="text-muted"> Ke ' +
                                row.subdivision.name + '</span>';
                        } else {
                            data =
                                '<span class="text-success">Karton Tujuan</span><br> <span class="text-muted"> Ke ' +
                                row.subdivision.name + '</span>';

                        }
                        return data;
                    }
                },
                {
                    data: 'transportation.name',
                    name: 'transportation.name'
                },
                {
                    data: null,
                    className: "center",
                    defaultContent: `
                    <div style="width:150px;">
                        <a href="#" class="btn btn-sm btn-clean btn-icon editor_view"><i class="la la-edit"></i></a> 
                        <a href="#" class="btn btn-sm btn-clean btn-icon editor_status"><i class="la la-flag"></i></a>
                        <a href="#" class="btn btn-sm btn-clean btn-icon editor_print"><i class="la la-print"></i></a> 
                        <a href="#" class="btn btn-sm btn-clean btn-icon editor_remove"><i class="la la-trash"></i></a>
                    </div>
                    `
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




        // View  record
        $('#datatable-ajax').on('click', 'a.editor_view', function(e) {
            let id = $(this).closest('tr').find('td:eq( 0 )').text();

            getById(id);

            // window.location.href = 'order/'+id+'/edit';
        });

        $('#datatable-ajax').on('click', 'a.editor_status', function(e) {
            let id = $(this).closest('tr').find('td:eq( 0 )').text();
            $('#statusModal').modal('show');
            document.getElementById('nokarton').value = id;
        });

        $('#datatable-ajax').on('click', 'a.editor_print', function(e) {
            let id = $(this).closest('tr').find('td:eq( 0 )').text();

            window.location.href = 'carton/' + id + '/print';
        });

        $('#datatable-ajax').on('click', 'a.editor_remove', function(e) {

            e.preventDefault(); // <--- prevent form from submitting

            var id = $(this).closest('tr').find('td:eq( 0 )').text();

            removeById(id);
        });

        $(document).ready(function() {
            $("#simpanstatus").submit(function(event) {
                event.preventDefault();
                var formData = {
                    status: $("#statusbarang").val(),
                    idorder: $("#nokarton").val(),
                    lokasi: $("#lokasi").val(),
                };

                $.ajax({
                    type: "GET",
                    url: "{{ route('carton-simpan') }}",
                    data: formData,
                    dataType: "json",
                    encode: true,
                }).done(function(data) {
                    console.log(data);
                    $('#statusModal').modal('hide');
                    Swal.fire("Save", data, "success");
                });

            });
        });

        function getData() {

            var ruteawals = document.getElementById('filter_rute_awal').value;
            var ruteakhirs = document.getElementById('filter_rute_akhir').value;
            var types = document.getElementById('filter_type').value;
            var date_start = $('#date_start').val();
            var date_end = $('#date_end').val();
            var uri = '{{ url('/') }}/carton/datatable?started=' + date_start + '&end=' + date_end + '&type=' + types +
                '&origin=' +
                ruteawals + '&destination=' + ruteakhirs;
            table.ajax.url(uri).load();

        }

        function getCartons() {
            table.ajax.reload();
        }
    </script>

    @include('pages/carton/script')
@endsection
