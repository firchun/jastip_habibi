@php
    use App\Models\Order;
@endphp
{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Show User <span class="badge badge-primary ">{{ $user->name }}</span>
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
            <div class="card-toolbar">

                <a href="{{ url('/user') }}" type="button" class="btn btn-default btn-sm">
                    <span class="fas fa-arrow-left"></span> Back
                </a>


            </div>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-6 p-2">
                    <table class="table table-bordered table-hover">
                        <tr>
                            <td>
                                Name
                            </td>
                            <td>
                                {{ $user->name }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Email
                            </td>
                            <td>
                                {{ $user->email }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Phone
                            </td>
                            <td>
                                {{ $user->phone }}
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Cabang
                            </td>
                            <td>
                                @php
                                    if ($user->role == 1) {
                                        $akses = 'Administrator';
                                    } elseif ($user->role == 2) {
                                        $akses = 'Operator';
                                    } elseif ($user->role == 3) {
                                        $akses = 'Admin Cabang';
                                    } elseif ($user->role == 4) {
                                        $akses = 'Disabled';
                                    }
                                @endphp
                                {{ $user->subdivision->name }} <span
                                    class="badge badge-pill badge-primary">{{ $akses }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td>
                                Alamat
                            </td>
                            <td>
                                {{ $user->address }}
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6 p-2">
                    @php
                        if ($user->subdivision_id > 1) {
                            $jenis = 'pengambilan';
                        } else {
                            $jenis = 'input';
                        }
                    @endphp

                    <div id="chart_grafik_day_operator"></div>
                </div>
            </div>
            <div class="my-3 py-2 bg-secondary rounded p-3">
                <h2>Data {{ $user->subdivision_id == 1 ? 'Input' : 'Penyerahan' }} Paket</h2>
            </div>
            
            <div class="table-responsive">
               <table class="table table-bordered table-hover" id="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Nomor Resi</th>
                        <th>Pelanggan</th>
                        <th>Total Harga (Rp)</th>
                        <th>Metode Pembayaran</th>
                        <th>Pengiriman</th>
                        <th>Karyawan</th>
                    </tr>
                </thead>

                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($orders_status as $data)
                        @php
                        if ($data->method_id==1){$payment = 'Cash';}
                        else if ($data->method_id==2){$payment = 'Transfer Jakarta';}
                        else if ($data->method_id==2){$payment = 'Transfer Merauke';}
                        else {$payment = '-';}
                            $orders = Order::where('id', $data->order_id)->get();
                        @endphp
                        @foreach ($orders as $row)
                            <tr>
                                <td width="50">{{ $no++ }}</td>
                                <td>{{ $data->date }}</td>
                                <td>{{ $row->no_resi }}</td>
                                <td>{{ $row->customer->name }}</td>
                                <td>{{ $row->total_fee }}</td>
                                <td>{{ $payment }}</td>
                                <td>{{ $row->transportation_type == 1 ? 'Udara' : 'Laut' }}</td>
                                <td>{{ $data->user->name }}</td>
                            </tr>
                        @endforeach
                    @endforeach

                </tbody>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th>Tanggal</th>
                        <th>Nomor Resi</th>
                        <th>Pelanggan</th>
                        <th>Total Harga (Rp)</th>
                        <th>Metode Pembayaran</th>
                        <th>Pengiriman</th>
                        <th>Karyawan</th>
                    </tr>
                </tfoot>
            </table>
            </div>


        </div>

    </div>
@endsection
{{-- Styles Section --}}
@section('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.5.6/css/buttons.dataTables.min.css">
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
@endsection

{{-- Scripts Section --}}
@section('scripts')
    <script src="https://cdn.datatables.net/fixedheader/3.2.3/js/dataTables.fixedHeader.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.0/jquery.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.flash.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/1.5.6/js/buttons.print.min.js"></script>
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

    {{-- page scripts --}}
    <script src="{{ asset('js/pages/crud/datatables/basic/basic.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>
    <script>
        var avatar1 = new KTImageInput('kt_image_1');
    </script>
    <script>
        @php
            if ($user->subdivision_id == 1) {
                $jenis = 'Input';
            } else {
                $jenis = 'Pengambilan';
            }
            
        @endphp

        //fungsi untuk filtering data berdasarkan tanggal 
        var start_date;
        var end_date;
        var DateFilterFunction = (function(oSettings, aData, iDataIndex) {
            var dateStart = parseDateValue(start_date);
            var dateEnd = parseDateValue(end_date);

            var evalDate = parseDateValue(aData[1]);
            if ((isNaN(dateStart) && isNaN(dateEnd)) ||
                (isNaN(dateStart) && evalDate <= dateEnd) ||
                (dateStart <= evalDate && isNaN(dateEnd)) ||
                (dateStart <= evalDate && evalDate <= dateEnd)) {
                return true;
            }
            return false;
        });

        //fungsi untuk converting format tanggal dd/mm/yyyy menjadi format tanggal javascript menggunakan zona aktubrowser
        function parseDateValue(rawDate) {
            var dateArray = rawDate.split("-");
            var parsedDate = new Date(dateArray[2], parseInt(dateArray[1]) - 1, dateArray[
                0]); // -1 because months are from 0 to 11   
            return parsedDate;
        }

        $(document).ready(function() {
            //konfigurasi DataTable pada tabel dengan id example dan menambahkan  div class dateseacrhbox dengan dom untuk meletakkan inputan daterangepicker
            var $dTable = $('#table').DataTable({
                "dom": "<'row'<'col-sm-4'B><'col-sm-5' <'datesearchbox'>><'col-sm-3'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-5'i><'col-sm-7'p>>",
                scrollX: true,
                paging: true,
                // dom: 'Bfrtip',
                buttons: [{
                        extend: 'pdfHtml5',
                        orientation: 'potrait',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Data {{ $jenis }} Paket : {{ $user->name }}',

                    },
                    {
                        extend: 'excel',
                        orientation: 'potrait',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Data {{ $jenis }} Paket : {{ $user->name }}',

                    },
                    {
                        extend: 'csv',
                        orientation: 'potrait',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Data {{ $jenis }} Paket : {{ $user->name }}',

                    },
                ]
            });

            //menambahkan daterangepicker di dalam datatables
            $("div.datesearchbox").html(
                '<div class="input-group d-flex align-items-center">  <div class="input-group-addon"> </div>Periode : <input type="text" class="form-control pull-right" id="datesearch" placeholder="Search by periode..."> </div>'
            );

            document.getElementsByClassName("datesearchbox")[0].style.textAlign = "right";

            //konfigurasi daterangepicker pada input dengan id datesearch
            $('#datesearch').daterangepicker({
                autoUpdateInput: false
            });

            //menangani proses saat apply date range
            $('#datesearch').on('apply.daterangepicker', function(ev, picker) {
                $(this).val(picker.startDate.format('YYYY-MM-DD') + ' - ' + picker.endDate.format(
                    'YYYY-MM-DD'));
                start_date = picker.startDate.format('YYYY-MM-DD');
                end_date = picker.endDate.format('YYYY-MM-DD');
                $.fn.dataTableExt.afnFiltering.push(DateFilterFunction);
                $dTable.draw();
            });

            $('#datesearch').on('cancel.daterangepicker', function(ev, picker) {
                $(this).val('');
                start_date = '';
                end_date = '';
                $.fn.dataTable.ext.search.splice($.fn.dataTable.ext.search.indexOf(DateFilterFunction,
                    1));
                $dTable.draw();
            });
        });

        //datatable old
        // $.fn.dataTable.ext.search.push(
        //     function(settings, data, dataIndex) {
        //         var min = parseInt($('#min').val(), 10);
        //         var max = parseInt($('#max').val(), 10);
        //         var date = parseFloat(data[1]) || 0; // use data for the date column

        //         if ((isNaN(min) && isNaN(max)) ||
        //             (isNaN(min) && date <= max) ||
        //             (min <= date && isNaN(max)) ||
        //             (min <= date && date <= max)) {
        //             return true;
        //         }
        //         return false;
        //     }
        // )


        // $(document).ready(function() {
        //     var table = $('#table').DataTable({
        //         scrollX: true,
        //         paging: true,
        //         dom: 'Bfrtip',
        //         buttons: [{
        //                 extend: 'pdfHtml5',
        //                 orientation: 'potrait',
        //                 pageSize: 'LEGAL',
        //                 download: "open",
        //                 title: 'Data {{ $jenis }} Peket : {{ $user->name }}',

        //             },
        //             {
        //                 extend: 'excel',
        //                 orientation: 'potrait',
        //                 pageSize: 'LEGAL',
        //                 download: "open",
        //                 title: 'Data {{ $jenis }} Peket : {{ $user->name }}',

        //             },
        //             {
        //                 extend: 'csv',
        //                 orientation: 'potrait',
        //                 pageSize: 'LEGAL',
        //                 download: "open",
        //                 title: 'Data {{ $jenis }} Peket : {{ $user->name }}',

        //             },
        //         ]
        //     });

        //     // Event listener to the two range filtering inputs to redraw on input
        //     $('#min, #max').keyup(function() {
        //         table.draw();
        //     });
        // });
        //datatable




        //chart user
        $.getJSON(`{{ url('/') }}/user/get-chart-day/{{ $user->id }}`, function(data) {

            var options = {
                series: [{
                    name: 'Sudah di ambil',
                    data: data['data']['data_done']
                }],
                chart: {
                    type: 'bar',
                    height: 250,
                    stacked: true,
                    toolbar: {
                        show: true
                    },
                    zoom: {
                        enabled: true
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        legend: {
                            position: 'bottom',
                            offsetX: -10,
                            offsetY: 0
                        }
                    }
                }],
                plotOptions: {
                    bar: {
                        horizontal: false,
                        borderRadius: 10
                    },
                },
                xaxis: {
                    type: 'date',
                    categories: data['data']['dates'],
                },
                legend: {
                    position: 'bottom',
                    // offsetY: 40
                },
                fill: {
                    opacity: 1
                }
            };

            var chart = new ApexCharts(document.querySelector("#chart_grafik_day_operator"),
                options);
            chart.render();





        });
    </script>
@endsection
