{{-- Extends layout --}}

@extends('layout.default')
{{-- Content --}}

@section('content')
    <div class="" id="alert"></div>
    <div class="alert alert-dismissible fade " role="alert" id="notifikasi" style="display: none;">
        <div class="" id="isiNotifikasi">
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
    <ul class="nav nav-tabs" id="myTab2" role="tablist">
        <li class="nav-item">
            <a class="nav-link active" id="paket-tab" data-toggle="tab" href="#paket" aria-controls="invoice">
                <span class="nav-icon">
                    <i class="flaticon2-layers-1"></i>
                </span>
                <span class="nav-text">Paket</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link " id="karton-tab" data-toggle="tab" href="#karton">
                <span class="nav-icon">
                    <i class="flaticon2-layers-1"></i>
                </span>
                <span class="nav-text">Karton</span>
            </a>
        </li>
       
    </ul>
    <div class="tab-content mt-5" id="myTab2Content">
        <div class="tab-pane fade show active " id="paket" role="tabpanel" aria-labelledby="paket-tab">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">Penerimaan barang <i>(Multiple packages)</i> <span
                                class="badge badge-danger">NEW</span>

                            <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->

                        </h3>
                    </div>
                    <div class="card-toolbar">
                    </div>
                </div>
                <form id="updateStatus" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4 mb-5 bg-light p-4" style="border-radius: 10px;">
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label>Bukti Terima <span class="text-danger">*</span></label>
                                        <div class=" form-control">
                                            <input name="foto_terima" type="file" id="foto_terima">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Bukti Pembayaran <span class="text-danger">*</span></label>
                                        <div class=" form-control">

                                            <input name="foto_bayar" type="file" id="foto_bayar">
                                        </div>
                                    </div>
                                    <div class="mb-3 ">
                                        <label>Metode Pembayaran <span class="text-danger">*</span></label>
                                        {!! Form::select('method_id', $methods, 0, [
                                            'class' => 'form-control',
                                            'id' => 'method_id',
                                        ]) !!}
                                    </div>
                                    <div class="mb-3">
                                        <label>Bank <span class="text-danger">*</span></label>

                                        {!! Form::select('bank', ['0' => 'Cash', 1 => 'BRI', 2 => 'Mandiri', 3 => 'BCA', 4 => 'BNI', 5 => 'QRIS'], 0, [
                                            'class' => 'form-control',
                                            'id' => 'bank',
                                        ]) !!}
                                    </div>
                                    <hr>
                                    <div class="form-group row ">
                                        <label class="col-6">Hanya update pembayaran</label>
                                        <span class="switch col-6">
                                            <label>
                                                <input type="checkbox" name="pemabayaran_only" id="pemabayaran_only">
                                                <span></span>
                                            </label>
                                        </span>
                                        <span class="form-text text-muted col-12"><i
                                                class="fa fa-exclamation-triangle text-warning"></i>Switch jika hanya update
                                            pembayaran</span>
                                    </div>
                                    <hr>
                                    <label>Keterangan</label>
                                    <textarea name="keterangan" class="form-control">-</textarea>
                                </div>
                                <button type="button" class="btn btn-primary font-weight-bold" id="simpan_data">
                                    <div class="spinner-border spinner-border-sm add-save-loading text-white"
                                        role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                    Update
                                    terima
                                </button>

                            </div>
                            <div class="col-lg-8">
                                <div class="form-group mb-4">
                                    <div class="mb-3">
                                        <div class="form-group">

                                            <div id="loadingMessage">Tidak dapat mengakses kamera (Mohon untuk mengaktifkan
                                                pengaturan
                                                kamera)</div>

                                            <canvas id="canvas" hidden></canvas>

                                            <div id="output" hidden>

                                                <div id="outputMessage">No QR code detected.</div>

                                                <div hidden><b>Data:</b> <span id="outputData"></span></div>

                                            </div>

                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label>Nomor Resi <span class="text-danger">*</span></label>
                                        {!! Form::text('resi', null, [
                                            'class' => 'form-control ',
                                            'placeholder' => 'Nomor Resi',
                                            'id' => 'outputDatas',
                                        ]) !!}
                                    </div>

                                    <button type="button" onclick="addresi()" class="btn btn-info mt-2"><i
                                            class="fa fa-plus"></i>
                                        Tambah</button>
                                </div>
                                <div class="table-responsive" style="overflow-y:auto;  max-height: 300px;">
                                    <table class="table table-bordered table-hover" id="table-list">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Resi</th>
                                                <th>Date</th>
                                                <th>Pelanggan</th>
                                                <th>Ongkir</th>
                                                <th class="table-th-action">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        <div class="tab-pane fade   " id="karton" role="tabpanel" aria-labelledby="karton-tab">
            <div class="card card-custom">
                <div class="card-header flex-wrap border-0 pt-6 pb-0">
                    <div class="card-title">
                        <h3 class="card-label">Update karton<i>(Multiple carton)</i> <span
                                class="badge badge-danger">NEW</span>
                        </h3>
                    </div>
                    <div class="card-toolbar">
                    </div>
                </div>
                <form id="updateCarton" enctype="multipart/form-data">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-lg-4 mb-5 p-4" style="border-radius: 10px; background-color:#fff4df;">
                                <div class="form-group">
                                    <div class="mb-3">
                                        <label>Paket Dikirim <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Date delivery" id="txt_date_delivery"
                                            data-date-format="yyyy-mm-dd" autocomplete="off" name="tanggal_kirim"
                                            type="text">
                                        <span class="form-text text-muted col-12"><i
                                                class="fa fa-exclamation-triangle text-warning"></i> Update ini ketika
                                            karton dikirim (akan mengupdate status semua ordernya menjadi dalam
                                            perjalanan)</span>
                                    </div>
                                    <div class="mb-3">
                                        <label>Paket Sampai <span class="text-danger">*</span></label>
                                        <input class="form-control" placeholder="Date reached" id="txt_date_reached"
                                            data-date-format="yyyy-mm-dd" autocomplete="off" name="tanggal_sampai"
                                            type="text">
                                        <span class="form-text text-muted col-12"><i
                                                class="fa fa-exclamation-triangle text-warning"></i> Update ini ketika
                                            karton sampai di tujuan (akan mengupdate status semua ordernya menjadi
                                            sampai)</span>
                                    </div>
                                    <hr>
                                    <div class="mb-3 ">
                                        <div class="form-group row item-unit-hidden">
                                            <label class="col-6">Siap di ambil</label>
                                            <span class="switch col-6">
                                                <label>
                                                    <input type="checkbox" name="siap_diambil">
                                                    <span></span>
                                                </label>
                                            </span>
                                            <span class="form-text text-muted col-12"><i
                                                    class="fa fa-exclamation-triangle text-warning"></i> Update ini ketika
                                                barang dalam
                                                karton siap di ambil</span>
                                        </div>
                                    </div>
                                    <hr>
                                </div>
                                <button type="button" class="btn btn-primary font-weight-bold" id="simpan_karton">
                                    <div class="spinner-border spinner-border-sm add-save-loading text-white"
                                        role="status">
                                        <span class="sr-only">Loading...</span>
                                    </div>
                                    Update karton
                                </button>

                            </div>
                            <div class="col-lg-8">
                                <div class="form-group mb-4">
                                    <div class="mb-3">
                                        <button type="button" class="btn btn-primary" id="addCarton">Pilih
                                            Karton</button>
                                    </div>
                                </div>
                                <div class="table-responsive" style="overflow-y:auto;  max-height: 300px;">
                                    <table class="table table-bordered table-hover" id="table-carton">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Tanggal</th>
                                                <th>Nama</th>
                                                <th>Type</th>
                                                <th>Transportasi</th>
                                                <th class="table-th-action">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                    </div>
                </form>
            </div>
        </div>
        
        <!-- Modal-->
        <div class="modal fade" id="cartonModal" tabindex="-1" role="dialog" aria-labelledby="cartonModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">Pilih Karton</h5>
                        
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body" style="overflow-y: auto;">
                        <div class="mb-5 text-warning">Silahkan pilih 1 atau beberapa karton sekaligus dan klik "pilih" untuk menyimpan karton</div>
                        <div class="row align-items-center">
                            <div class="col-12">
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
                                            <label>Jenis : </label>
                                        </div>
                                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                                            {!! Form::select('type', [null=>'Semua',1=>'Karton Pengirim',2=>'Karton Tujuan'], null, [
                                                'class' => 'form-control',
                                                'id' => 'type_carton',
                                                'onchange' => 'getData()',
                                            ]) !!}
                                        </div>
                                    </div>
                                    {{--<div class="col-xs-12 col-md-3 mb-3">
                                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">
                                            <label>Dari : </label>
                                        </div>
                                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">
                                            {!! Form::select('type', App\Models\Subdivision::pluck('name', 'id'), 1, [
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

                                            {!! Form::select('type', App\Models\Subdivision::pluck('name', 'id'), 2, [
                                                'class' => 'form-control',
                                            
                                                'id' => 'filter_rute_akhir',
                                            
                                                'onchange' => 'getData()',
                                            ]) !!}

                                        </div>
                                    </div> --}}

                                    <div class="col-xs-12 col-md-2 mb-3">

                                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2">

                                            <label>Type : </label>

                                        </div>
                                        <div class="col-xs-12 col-md-12 my-2 my-md-0 mb-2 mb-lg-2">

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
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover" id="datatable-carton" width="100%">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Tanggal</th>
                                        <th>Nama</th>
                                        <th>Type</th>
                                        <th>Transportasi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th>#</th>
                                        <th>Tanggal</th>
                                        <th>Nama</th>
                                        <th>Type</th>
                                        <th>Transportasi</th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-primary selectKarton">Pilih</button>
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal fade" id="orderDetailModal" tabindex="-1" aria-labelledby="orderDetailModalLabel"
            aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="orderDetailModalLabel">Detail Paket</h5>
                    </div>
                    <div class="modal-body">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active" id="invoice-tab" data-toggle="tab" href="#invoice"
                                    aria-controls="invoice">
                                    <span class="nav-icon">
                                        <i class="flaticon2-layers-1"></i>
                                    </span>
                                    <span class="nav-text">Invoice</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link " id="status-tab" data-toggle="tab" href="#status">
                                    <span class="nav-icon">
                                        <i class="flaticon2-chat-1"></i>
                                    </span>
                                    <span class="nav-text">Status</span>
                                </a>
                            </li>
                        </ul>
                        <div class="tab-content mt-5" id="myTabContent">
                            <div class="tab-pane fade show active " id="invoice" role="tabpanel"
                                aria-labelledby="status-tab">
                                <div id="orderDetailContent">
                                </div>
                            </div>
                            <div class="tab-pane fade show " id="status" role="tabpanel"
                                aria-labelledby="status-tab" style="max-height:400px;overflow-y:auto;">
                                <div class="table-responsive" style="">
                                    <table class="table table-bordered table-hover" id="list-status">
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Status</th>
                                                <th>Description</th>
                                                <th>Petugas</th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
                    </div>
                </div>
            </div>
        </div>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        {{-- script carton  --}}
        <script>
            $(document).ready(function() {
                $('#troubleshoot-btn').click(function(event) {
                    event.preventDefault(); // Mencegah perilaku default dari tag <a>
                    
                    var url = $(this).attr('href'); // Ambil URL dari atribut href
        
                    // Tampilkan loading indicator
                    $('#loading-indicator').show();
        
                    // Kirim permintaan AJAX
                    $.ajax({
                        url: url,
                        type: 'GET',
                        success: function(response) {
                            // Handle response jika diperlukan
                            alert(response.message);
                        },
                        error: function(xhr, status, error,response) {
                            // Handle error jika diperlukan
                            alert(response.message);
                            // console.log('Gagal upload ulang foto');
                        },
                        complete: function() {
                            // Sembunyikan loading indicator setelah selesai
                            $('#loading-indicator').hide();
                        }
                    });
                });
                
            });
            $(document).ready(function() {
               $('#loading-indicator-drive').show();
                    // Kirim permintaan AJAX
                    $.ajax({
                        url: '{{url('total-storage')}}',
                        type: 'GET',
                        success: function(response) {
                            // Handle response jika diperlukan
                            $('#total_drive').text(response.total_storage);
                        },
                        error: function(xhr, status, error,response) {
                            // Handle error jika diperlukan
                            
                            // console.log('Gagal upload ulang foto');
                        },
                        complete: function() {
                            // Sembunyikan loading indicator setelah selesai
                            $('#loading-indicator-drive').hide();
                        }
                    });
                });
             
        </script>
    <!--    <script type="text/javascript">-->
    <!--    $(document).ready(function() {-->
    <!--        $('#formHapusDrive').submit(function(event) {-->
    <!--            event.preventDefault();-->
    
    <!--            var tanggalAwal = $('#tanggalAwal').val();-->
    <!--            var tanggalAkhir = $('#tanggalAkhir').val();-->
    
    <!--            $.ajax({-->
    <!--                url: "{{ route('hapus.drive', ['tanggal_awal' => ':tanggal_awal', 'tanggal_akhir' => ':tanggal_akhir']) }}"-->
    <!--                        .replace(':tanggal_awal', tanggalAwal)-->
    <!--                        .replace(':tanggal_akhir', tanggalAkhir),-->
    <!--                type: 'GET',-->
    <!--                success: function(response) {-->
                        <!--$('#result').text(response.message); // Tampilkan pesan sukses-->
    <!--                },-->
    <!--                error: function(xhr, status, error) {-->
                        <!--console.error(error); // Log error jika terjadi kesalahan-->
    <!--                    $('#result').text('Terjadi kesalahan saat menghapus foto dari Google Drive');-->
    <!--                }-->
    <!--            });-->
    <!--        });-->
    <!--    });-->
    <!--</script>-->

        
        <!--</script>-->

        <script>
            $(document).ready(function() {
                var d = new Date();

                var start = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate();

                $('#date_start').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + d.getDate());



                var end = d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + (d.getDate() + 1);

                $('#date_end').val(d.getFullYear() + "-" + (d.getMonth() + 1) + "-" + (d.getDate() + 1));



                var table = $('#datatable-carton').DataTable({
                    processing: true,
                    serverSide: true,
                    responsive: true,
                    // select: {
                    //     style: 'multi'
                    // },
                    ajax: {
                        url: '{{ url('/') }}/carton/datatable2',
                        data: function(d) {
                            d.started = $('#date_start').val();
                            d.end = $('#date_end').val();
                            d.type = $('#filter_type').val();
                            d.type_carton = $('#type_carton').val();
                            // d.origin = $('#filter_rute_awal').val();
                            // d.destination = $('#filter_rute_akhir').val();
                        }
                    },
                    order: [
                        [1, "desc"]
                    ], //or asc 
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

                        },
                        {
                            data: 'type',
                            name: 'type',
                            render: function(data, type, row) {
                                if (row.type == 1) {
                                    return 'Karton Pengirim';
                                } else {
                                    return 'Karton Tujuan';
                                }
                            }
                        },
                        {
                            data: 'transportation.name',
                            name: 'transportation.name'
                        },
                    ],
                   select: {
                        blurable: true,
                        style: 'multi'
                    }

                });

                // Fungsi untuk mengambil data dan memperbarui tabel
                function getData() {
                    table.ajax.reload();
                }
                $('#date_start, #date_end, #filter_type,#type_carton').change(function() {
                    getData();
                });
                // $('#datatable-carton tbody').on('click', 'tr', function(e) {
                //     var selectedRowData = $('#datatable-carton').DataTable().rows('.selected').data();

                //     let id = $(this).closest('tr').find('td:eq(0)').text();
                //     let tanggal = $(this).closest('tr').find('td:eq(1)').text();
                //     let nama = $(this).closest('tr').find('td:eq(2)').text();
                //     let type = $(this).closest('tr').find('td:eq(3)').text();
                //     let tranportasi = $(this).closest('tr').find('td:eq(4)').text();

                //     $('.selectKarton').off('click').click(function() {
                //         $('#cartonModal').modal('hide');
                //         // $('#datatable-carton').find('tbody').empty();

                //         $('#table-carton').append(
                //             '<tr><td>' +
                //             id +
                //             '<input type="hidden" name="carton_id[]" value="' + id + '"></td>' +
                //             ' <td>' + tanggal +
                //             '</td><td>' + nama + '</td><td>' + type + '</td><td>' + tranportasi +
                //             '</td>' +
                //             '<td><button class="btn text-danger deleteCarton"><i class="text-danger fa fa-trash"></i></button></td></tr>'
                //         );

                //         $('.deleteCarton').click(function() {
                //             event.preventDefault();
                //             $(this).closest('tr').remove();
                //         });
                //     });
                // });
                  $('#datatable-carton tbody').on('click', 'tr', function(e) {

                    $('.selectKarton').off('click').click(function() {
                        $('#cartonModal').modal('hide');
                        var selectedRowData = $('#datatable-carton').DataTable().rows('.selected')
                        .data();

                        // Loop through each selected row data
                        selectedRowData.each(function(rowData) {
                            let id = rowData.id;
                            let tanggal = rowData.date;
                            let nama = rowData.name;
                            let type = rowData.type == 1 ? 'Karton Pengirim' : 'Karton Tujuan';
                            let transportation = rowData.transportation.name;

                            $('#table-carton').append(
                                '<tr><td>' +
                                id +
                                '<input type="hidden" name="carton_id[]" value="' + id +
                                '"></td>' +
                                ' <td>' + tanggal +
                                '</td><td>' + nama + '</td><td>' + type + '</td><td>' +
                                transportation +
                                '</td>' +
                                '<td><button class="btn text-danger deleteCarton"><i class="text-danger fa fa-trash"></i></button></td></tr>'
                            );
                        });

                        $('.deleteCarton').click(function() {
                            event.preventDefault();
                            $(this).closest('tr').remove();
                        });
                    });
                });
                $('#simpan_karton').click(function() {

                    // console.log('tombol save');
                    $('.add-save-loading').addClass('active');
                    $('#submit').attr("disabled", true);
                    // var formData = $('#updateStatus').serialize();
                    var formData = new FormData($('#updateCarton')[0]);

                    $.ajax({
                        type: 'POST',
                        url: '/storeMultiCarton',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            $('.add-save-loading').removeClass('active');
                            $('#submit').attr("disabled", false);
                            $('#table-carton tbody').empty();
                            // alert(response.message);
                            getAlert(response.message, response.alert)
                        },
                        error: function(xhr) {
                            $('.add-save-loading').removeClass('active');
                            $('#submit').attr("disabled", false);
                            alert('Terjadi kesalahan: ' + xhr.responseText)
                            // alert('Terjadi kesalahan: ' + xhr.responseText);
                        }
                    });
                });
            });
        </script>

        {{-- script carton  --}}
        <script>
            document.getElementById("outputDatas").addEventListener("change", function() {
                addresi();
            });
            //carton
            $('#addCarton').click(function() {
                $('#cartonModal').modal('show');
            })



            //end carton
            var id_order = null;

            function addresi() {
                var resi = document.getElementById('outputDatas').value;
                $.ajax({
                    type: "GET",
                    url: "{{ url('/') }}/getUpdateStatus/" + resi,
                    success: function(datas) {
                        var data = datas.data;
                        if (data == null) {
                            alert('Resi tidak valid');
                        } else {
                            var id = "order-id-" + data.id;
                            id_order = data.id
                            // console.log(id);
                            var cek = document.getElementById(id);
                            if (!cek) {
                                var item = `
                                <tr id="order-id-${data.id}">
                                    <td>${data.id}<input type="hidden" name="id_order[]" value="${data.id}"></td>
                                    <td>${data.no_resi}</td>
                                    <td>${data.date}</td>
                                    <td><strong>${data.customer.name}</strong><br/>${data.customer.phone}</td>
                                    <td>${data.total_fee}</td>
                                    <td>
                                        <i class="la la-2x la-info text-primary" onclick="detailOrder(this)"></i>
                                        <i class="la la-2x la-trash text-danger" onclick="deleteOrder(this)"></i>
                                    </td>
                                </tr>
                            `;

                                $('#table-list tbody').prepend(item);

                            }
                        }
                    }
                });
            }

            function deleteOrder(elmnt) {
                elmnt.parentElement.parentElement.remove();
            }

            function detailOrder(element) {
                $.ajax({
                    type: "GET",
                    url: "{{ url('/') }}/order/get-by-id-api/" + id_order,
                    success: function(data) {
                        items = [];

                        items.push('<table class="table table-bordered table-hover">');
                        items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");

                        items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +

                            "</strong><br/>" + data['data']['customer']['phone'] + "</td></tr>");

                        items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>");

                        items.push("<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] +

                            "</td></tr>");



                        items.push("<tr><td>Berat</td><td>" + (data['data']['weight_item'] != null ? data[

                            'data']['weight_item'] : '0') + "</td></tr>");

                        items.push("<tr><td>Volume</td><td>" + (data['data']['weight_volume'] != null ? data[

                            'data']['weight_volume'] : '0') + "</td></tr>");



                        items.push("<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] +

                            "</td></tr>");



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

                        items.push("<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1 ?

                            'Udara' : 'Laut') + "</td></tr>");



                        $.each(data['data']['order_cartons'], function(key, val) {



                            items.push("<tr><td>Karton</td><td><strong>" + val.name +

                                "</strong></td></tr>");

                            items.push("<tr><td>Estimasi</td><td>" + val.date_estimation +

                                "</td></tr>");



                        });
                        items.push('</table>');





                        // $('#table-invoice tbody').html('').append(items);
                        $('#orderDetailContent').html(items.join(''));

                        // Tampilkan modal
                        $('#orderDetailModal').modal('show');
                    }
                });
                $.getJSON("{{ url('/') }}/order/get-by-id-api/" + id_order, function(data) {

                    var no = data['data'].no_resi;

                    $('#list-status tbody').html('');

                    $.getJSON("{{ url('/') }}/order/get-status-by-resi/" + no, function(data) {
                        var items = [];
                        $.each(data['data'], function(key, val) {
                            var image = val.foto;

                            if (image == null || image == '') {

                                image = '';

                            } else {

                                // image =

                                //     `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image}" height="100" /></div>`;
                                var imgSrc = (val.foto_url == null) ? `{{ url('/') }}/img/fotos/${image}` : val.foto_url;
                                image = `
                                    <br/>
                                    <div class="symbol symbol-50 symbol-lg-120">
                                        <a href="${imgSrc}" class="btn btn-sm btn-primary" target="__blank">
                                            View Image
                                        </a>
                                    </div>
                                `;
                            }
                            var image2 = val.foto2;

                            if (image2 == null || image2 == '') {

                                image2 = '';

                            } else {

                                // image2 =

                                //     `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image2}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image2}" height="100" /></div>`;
                                 var img2Src = (val.foto2_url == null) ? `{{ url('/') }}/img/fotos/${image2}` : val.foto2_url;
                                image2 = `
                                    <br/>
                                    <div class="symbol symbol-50 symbol-lg-120">
                                        <a href="${img2Src}" class="btn btn-sm btn-primary mt-3" target="__blank">
                                            View Image 2
                                        </a>
                                    </div>
                                `;

                            }
                            var images = ``;

                            $.each(val.fotos, function(keyFoto, valFoto) {

                                images +=

                                    `<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${valFoto.foto}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${valFoto.foto}" height="100" /></div>`;

                            })
                            items.push("<tr><td>" + val.date + "</td><td>" + val.status_name +

                                "</td><td>" + val.description + " " + image + " " + image2 + " " +

                                images + "</td><td>" + val.name +

                                "</td></tr>");

                        });
                        $('#list-status tbody').html('').append(items);

                    });

                    /**

                     * get by id with...

                     */

                    $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(data) {

                        items = [];

                        items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");

                        items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +

                            "</strong><br/>" + data['data']['customer']['phone'] + "</td></tr>");

                        items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>");

                        items.push("<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] +

                            "</td></tr>");



                        items.push("<tr><td>Berat</td><td>" + (data['data']['weight_item'] != null ? data[

                            'data']['weight_item'] : '0') + "</td></tr>");

                        items.push("<tr><td>Volume</td><td>" + (data['data']['weight_volume'] != null ? data[

                            'data']['weight_volume'] : '0') + "</td></tr>");
                        items.push("<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] +

                            "</td></tr>");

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

                        items.push("<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1 ?

                            'Udara' : 'Laut') + "</td></tr>");

                        $.each(data['data']['order_cartons'], function(key, val) {

                            items.push("<tr><td>Karton</td><td><strong>" + val.name +

                                "</strong></td></tr>");

                            items.push("<tr><td>Estimasi</td><td>" + val.date_estimation +

                                "</td></tr>");
                        });
                        $('#table-invoice tbody').html('').append(items);

                        img.setAttribute('src', "data:image/png;base64, " + data['qr']);

                        $('#input-info').val(data['data']['info']);
                    });
                });
            }

            $('#simpan_data').click(function() {

                // console.log('tombol save');
                $('.add-save-loading').addClass('active');
                $('#submit').attr("disabled", true);
                // var formData = $('#updateStatus').serialize();
                var formData = new FormData($('#updateStatus')[0]);

                $.ajax({
                    type: 'POST',
                    url: '/storeUpdateStatus',
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        $('.add-save-loading').removeClass('active');
                        $('#submit').attr("disabled", false);
                        $('#foto_terima').val('');
                        $('#foto_bayar').val('');
                        $('#pembayaran_only').val('');
                        $('#bank').val('');
                        $('#method_id').val('');
                        $('#keterangan').val('');
                        $('#outputDatas').val('');
                        $('#table-list tbody').empty();
                        // alert(response.message);
                        getAlert(response.message, response.alert)
                    },
                    error: function(xhr) {
                        $('.add-save-loading').removeClass('active');
                        $('#submit').attr("disabled", false);
                        alert('Terjadi kesalahan: ' + xhr.responseText)
                        // alert('Terjadi kesalahan: ' + xhr.responseText);
                    }
                });
            });

            function getAlert(alertValue, jenis) {
                $('#alert').append(
                    '<div class="alert alert-dismissible fade show ' + jenis + ' " role="alert">' +
                    alertValue +
                    '<button type="button" class ="close"  data-dismiss="alert" aria-label="Close"> <span aria-hidden="true">&times;</span></button> </div>'
                )
            }
        </script>


        <script>
            var video = document.createElement("video");

            var canvasElement = document.getElementById("canvas");

            var canvas = canvasElement.getContext("2d");

            var loadingMessage = document.getElementById("loadingMessage");

            var outputContainer = document.getElementById("output");

            var outputMessage = document.getElementById("outputMessage");

            var outputData = document.getElementById("outputData");

            var outputDatas = document.getElementById("outputDatas");



            function drawLine(begin, end, color) {

                canvas.beginPath();

                canvas.moveTo(begin.x, begin.y);

                canvas.lineTo(end.x, end.y);

                canvas.lineWidth = 4;

                canvas.strokeStyle = color;

                canvas.stroke();

            }



            // Use facingMode: environment to attemt to get the front camera on phones

            navigator.mediaDevices.getUserMedia({

                video: {

                    facingMode: "environment"

                }

            }).then(function(stream) {

                video.srcObject = stream;

                video.setAttribute("playsinline", true); // required to tell iOS safari we don't want fullscreen

                video.play();

                requestAnimationFrame(tick);

            });



            function tick() {

                loadingMessage.innerText = "âŒ› Loading video..."

                if (video.readyState === video.HAVE_ENOUGH_DATA) {

                    loadingMessage.hidden = true;

                    canvasElement.hidden = false;

                    outputContainer.hidden = false;



                    // canvasElement.height = video.videoHeight;

                    // canvasElement.width = video.videoWidth;

                    canvasElement.height = 120;

                    canvasElement.width = 240;

                    canvas.drawImage(video, 0, 0, canvasElement.width, canvasElement.height);

                    var imageData = canvas.getImageData(0, 0, canvasElement.width, canvasElement.height);

                    var code = jsQR(imageData.data, imageData.width, imageData.height, {

                        inversionAttempts: "dontInvert",

                    });

                    if (code) {

                        drawLine(code.location.topLeftCorner, code.location.topRightCorner, "#FF3B58");

                        drawLine(code.location.topRightCorner, code.location.bottomRightCorner, "#FF3B58");

                        drawLine(code.location.bottomRightCorner, code.location.bottomLeftCorner, "#FF3B58");

                        drawLine(code.location.bottomLeftCorner, code.location.topLeftCorner, "#FF3B58");

                        outputMessage.hidden = true;

                        outputData.parentElement.hidden = false;

                        outputData.innerText = code.data;

                        outputDatas.value = code.data;

                    } else {

                        outputMessage.hidden = false;

                        outputData.parentElement.hidden = true;

                    }

                }

                requestAnimationFrame(tick);

            }
        </script>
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

        <script src="{{ asset('js/jsQR.js') }}" type="text/javascript"></script>
    @endsection
