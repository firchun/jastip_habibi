{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <div class="card card-custom mb-3">

        <div class="card-body">
            <div class="d-flex justify-content-between">

                <h3>Opname Paket</h3>
                <button class="btn btn-primary btn-lg" data-toggle="modal" data-target="#modal"><i class="fa fa-plus"></i>Input
                    Paket</button>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-3">
    <div class="card-body">
        <label>Filter : </label>
        <div class="d-flex flex-wrap align-items-center">
            <select id="filter-mode" class="form-control mx-2" style="width: 180px;">
                <option value="month" selected>Berdasarkan Bulan</option>
                <option value="date">Berdasarkan Tanggal</option>
            </select>

            <div id="filter-date-only-container" class="d-none">
                <select name="date_day" id="date_day" class="form-control mx-2" style="width: 80px;">
                    <option value="">Tgl</option>
                    @for ($d = 1; $d <= 31; $d++)
                        <option value="{{ sprintf('%02d', $d) }}">{{ $d }}</option>
                    @endfor
                </select>
            </div>

            <select name="month" id="month" class="form-control mx-2" style="width: 130px;">
                <option value="">Pilih Bulan</option>
                @foreach(['01'=>'Januari','02'=>'Februari','03'=>'Maret','04'=>'April','05'=>'Mei','06'=>'Juni','07'=>'Juli','08'=>'Agustus','09'=>'September','10'=>'Oktober','11'=>'November','12'=>'Desember'] as $m => $name)
                    <option value="{{ $m }}" {{ $m == date('m') ? 'selected' : '' }}>{{ $name }}</option>
                @endforeach
            </select>

            <div id="filter-year-container">
                <select name="year" id="year" class="form-control mx-2" style="width: 110px;">
                    @for ($i = 2021; $i <= date('Y'); $i++)
                        <option value="{{ $i }}" {{ $i == date('Y') ? 'selected' : '' }}>{{ $i }}</option>
                    @endfor
                </select>
            </div>

            <select name="type" id="type" class="form-control mx-2" style="width: 120px;">
                <option value="0">Pilih Type</option>
                <option value="1">Udara</option>
                <option value="2">Laut</option>
            </select>
            <select name="pembayaran" id="pembayaran" class="form-control mx-2" style="width: 150px;">
                <option value="-">Semua Pembayaran</option>
                <option value="1">Lunas</option>
                <option value="2">Belum</option>
            </select>
            
            <button class="btn btn-success mx-1" id="btn-filter">Filter</button>
        </div>
    </div>
</div>
    <div class="row mb-3 ">
        <div class="col mb-2">
            <div class="p-2 bg-white rounded">
                Total Harga: <br><span id="total-price" class="text-danger h2 font-weight-bold">0</span>
            </div>
        </div>
        <div class="col mb-2">
            <div class="p-2 bg-white rounded">
                Total Opname: <br><span id="total-count" class="text-danger h2 font-weight-bold">0</span>
            </div>
        </div>
    </div>

    <div class="card card-custom mb-3">
        <div class="card-body p-2">

            <table class="table table-hover table-bordered" id="table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th></th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Resi</th>
                        <th>Harga</th>
                        <th>Lunas</th>
                        <th>Berat Item</th>
                        <th>Berat Volume</th>
                        <th>Transportasi</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                        <th>Di gudang</th>
                        <th>Staff</th>
                    </tr>
                </thead>
                <tfoot>
                    <tr>
                        <th>#</th>
                        <th></th>
                        <th>Tanggal</th>
                        <th>Customer</th>
                        <th>Resi</th>
                        <th>Harga</th>
                         <th>Lunas</th>
                        <th>Berat Item</th>
                        <th>Berat Volume</th>
                        <th>Transportasi</th>
                        <th>Bulan</th>
                        <th>Tahun</th>
                         <th>Di gudang</th>
                        <th>Staff</th>
                    </tr>
                </tfoot>
            </table>
        </div>

    </div>
    <div class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal" aria-hidden="true">
        <div class="modal-dialog modal-md modal-dialog-centered" role="document" style="max-height: 100%;">
            <div class="modal-content" style=" overflow-y: auto;">
                <form action="#" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="exampleModalLabel">Input Paket</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">x</span>
                        </button>
                    </div>
                    <div class="modal-body pb-4">
                        <div class="form-group">
                            <label>Scan QR Code</label>
                            <div class="form-group">
                                <div id="loadingMessage">ðŸŽ¥ Tidak dapat mengakses kamera (Mohon untuk mengaktifkan
                                    pengaturan kamera)</div>
                                <canvas id="canvas" hidden></canvas>
                                <div id="output" hidden>
                                    <div id="outputMessage">No QR code detected.</div>
                                    <div hidden><b>Data:</b> <span id="outputData"></span></div>
                                </div>
                            </div>
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="No Resi..." id="no-resi" />
                                <div class="input-group-append">
                                    <button class="btn btn-secondary" type="button" id="btn-search">Cek</button>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <table class="table table-bordered table-hover mb-4" id="table-invoice">
                            <tbody></tbody>
                        </table>
                        <form id="formAddOpname">
                            <input name="no_resi" type="hidden" id="nomor-resi">
                            <input name="user_id" type="hidden" value="{{ Auth::user()->id }}">
                            <input name="order_id" type="hidden" id="order-id">
                            <input name="customer_id" type="hidden" id="customer-id">
                            <input name="price" type="hidden" id="price">
                            <input name="weight_item" type="hidden" id="weight-item">
                            <input name="weight_volume_length" type="hidden" id="weight-volume-length">
                            <input name="month" type="hidden" value="{{ date('m') }}">
                            <input name="year" type="hidden" value="{{ date('Y') }}">
                            <input name="transportation_type" type="hidden" id="transportation-type">
                        </form>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div id="loading-overlay" class="d-none" style="
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.7);
        z-index: 9999;
        display: flex;
        align-items: center;
        justify-content: center;">
        <div class="text-center">
            <div class="spinner-border text-primary" role="status" style="width: 3rem; height: 3rem;">
                <span class="sr-only">Loading...</span>
            </div>
            <h5 class="mt-2">Memproses Data...</h5>
        </div>
    </div>
@endsection

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css" />
    <script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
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
        $(document).ready(function() {
           $('#filter-mode').on('change', function() {
                const mode = $(this).val();
                if (mode === 'date') {
                    $('#filter-date-only-container').removeClass('d-none'); 
                    $('#filter-year-container').addClass('d-none');        
                } else {
                    $('#filter-date-only-container').addClass('d-none');   
                    $('#filter-year-container').removeClass('d-none');  
                    $('#date_day').val(0);
                }
            });

            var currentMonth = new Date().getMonth() + 1; // Month is 0-based
            var currentYear = new Date().getFullYear();

            // Set bulan dan tahun default pada elemen select
            $('#month').val(currentMonth);
            $('#year').val(currentYear);

            var $dTable = $('#table').DataTable({

                scrollX: true,
                paging: true,
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'pdfHtml5',
                        orientation: 'portrait',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Laporan Opname Paket {{ date('d F Y') }}',

                    },
                    {
                        extend: 'excel',
                        orientation: 'landscape',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Laporan Opname Paket {{ date('d F Y') }}',

                    },
                    {
                        extend: 'csv',
                        orientation: 'landscape',
                        pageSize: 'LEGAL',
                        download: "open",
                        title: 'Laporan Opname Paket {{ date('d F Y') }}',

                    },
                ],
                ajax: {
                    url: '/opname/data', // URL endpoint untuk mendapatkan data JSON
                    type: 'GET', // Metode HTTP untuk permintaan
                    data: function(d) {
                        // Menambahkan parameter month dan year saat request data
                        d.month = $('#month').val();
                        d.year = $('#year').val();
                        d.type = $('#type').val();
                        d.day = $('#date_day').val();
                        d.pembayaran = $('#pembayaran').val();
                    },
                    dataSrc: '', // Path ke array data di response JSON
                },
                columns: [{
                        data: 'id',
                        title: '#'
                    }, // Kolom ID
                    {
                        data: null,
                        title: 'WA',
                        orderable: false,
                        searchable: false,
                        render: function (data) {
                    
                            // Validasi data penting
                            if (!data.customer || !data.customer.phone || !data.created_at || !data.order || !data.order.date) {
                                return '-';
                            }
                    
                            // Normalisasi nomor WA (hapus +)
                            let phone = data.customer.phone.replace(/\D/g, '');
                    
                            // Hitung selisih bulan
                            const createdAt = new Date(data.created_at.substring(0, 10));
                            const orderDate = new Date(data.order.date);
                    
                            let months =
                                (createdAt.getFullYear() - orderDate.getFullYear()) * 12 +
                                (createdAt.getMonth() - orderDate.getMonth());
                    
                            if (createdAt.getDate() < orderDate.getDate()) {
                                months--;
                            }
                    
                            if (months < 0) months = 0;
                    
                            // Pesan WA
                            if(months >2 ){
                            const message =
                    `Hai, ${data.customer.name}
                    Paket Anda telah berada di gudang kami selama ${months} bulan,
                    mohon bisa segera diambil ya 🙏
                    
                    Untuk cek paket:
                    https://new.jastiphabibi.id/paket/${data.no_resi}`;
                    
                            // Encode URL
                            const waUrl = `https://wa.me/${phone}?text=${encodeURIComponent(message)}`;
                    
                            return `
                                <a href="${waUrl}" target="_blank" class="btn btn-success btn-sm">
                                    Kirim
                                </a>
                            `;
                            }
                          return '-';
                        }
                    },
                    {
                        data: 'created_at',
                        title: 'Tanggal',
                         render: function (data) {
                                if (!data) return '-';
                                return data.substring(0, 10);
                            }
                    }, 
                    {
                        data: 'customer.name',
                        title: 'Customer'
                    }, // Kolom Customer (Nama Pelanggan)
                    {
                        data: 'no_resi',
                        title: 'Resi',
                        render: function(data, type, row) {
                            // Misalnya, link mengarah ke URL tertentu dengan parameter no_resi
                            return `<a href="/order/${row.order_id}" target="_blank">${data}</a>`;
                        }
                    }, // Kolom Nomor Resi
                    {
                        data: 'price',
                        title: 'Harga'
                    }, // Kolom Harga
                    {
                        data: 'pembayaran',
                        title: 'Lunas',
                        render: function (data, type, row) {
                            if (data === 1) {
                                return 'Lunas';
                            } else if (data === 2) {
                                return 'Belum';
                            } else {
                                return '-';
                            }
                        }
                    },
                    {
                        data: 'weight_item',
                        title: 'Berat Item'
                    },
                    {
                        data: 'weight_volume_length',
                        title: 'Berat Volume'
                    },
                    {
                        data: 'transportation_type',
                        title: 'Transportasi',
                        render: function(data) {
                            if (data == 1) {
                                return 'Udara';
                            } else if (data == 2) {
                                return 'Laut';
                            } else {
                                return 'Tidak Diketahui'; // Default jika data tidak sesuai
                            }
                        }
                    }, // Kolom Harga
                    {
                        data: 'month',
                        title: 'Month'
                    }, // Kolom Nama Staff
                    {
                        data: 'year',
                        title: 'Year'
                    }, // Kolom Nama Staff
                    {
                        data: null,
                        title: 'Di gudang',
                        render: function (data) {
                            if (!data.created_at || !data.order || !data.order.date) {
                                return '-';
                            }
                    
                           
                            const createdAt = new Date(data.created_at.substring(0, 10));
                            const orderDate = new Date(data.order.date);
                    
                          
                            let months =
                                (createdAt.getFullYear() - orderDate.getFullYear()) * 12 +
                                (createdAt.getMonth() - orderDate.getMonth());
                    
                            
                            if (createdAt.getDate() < orderDate.getDate()) {
                                months--;
                            }
                    
                            return months + ' Bln';
                        }
                    },
                    {
                        data: 'user.name',
                        title: 'Staff'
                    }, // Kolom Nama Staff
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();
                    var count = api
                        .column(0, {
                            page: 'all'
                        }) // Kolom index 0 (#)
                        .data()
                        .length;

                    // Update elemen total count
                    $('#total-count').text(count.toLocaleString('id-ID') + ' Paket');

                    // Hitung total harga dari semua data yang ditampilkan

                    var total = api
                        .column(5, {
                            page: 'all'
                        }) // Kolom harga (index 3)
                        .data()
                        .reduce(function(a, b) {
                            return parseFloat(a) + parseFloat(b);
                        }, 0);

                    // Update elemen total price
                    $('#total-price').text('Rp ' + total.toLocaleString('id-ID'));
                },
            });
            $('#btn-filter').click(function() {
                $('#loading-overlay').removeClass('d-none');
                $(this).prop('disabled', true).addClass('spinner spinner-white spinner-right');
                $dTable.ajax.reload(function() {
                   
                    $('#loading-overlay').addClass('d-none');
                    $('#btn-filter').prop('disabled', false).removeClass('spinner spinner-white spinner-right');
                });
                // $dTable.ajax.reload();
            });

        });
        $(document).on('click', '#btn-add-opname', function(e) {

            // const formData = $('#formAddOpname').serialize();
            const formData = {
                no_resi: $('#nomor-resi').val(),
                user_id: $('input[name="user_id"]').val(),
                order_id: $('#order-id').val(),
                customer_id: $('#customer-id').val(),
                price: $('#price').val(),
                weight_item: $('#weight-item').val(),
                transportation_type: $('#transportation-type').val(),
                weight_volume_length: $('#weight-volume-length').val(),
                month: $('input[name="month"]').val(),
                year: $('input[name="year"]').val(),
            };

            $.ajax({
                url: '/opname/store', // Endpoint sesuai dengan route
                type: 'POST',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                data: formData,
                success: function(response) {
                    // alert('Data berhasil disimpan!');

                    // Hilangkan tabel
                    $('#table-invoice tbody').empty(); // Kosongkan isi tabel
                    $('#list-status tbody').empty(); // Kosongkan tabel lain (jika ada)

                    // Tambahkan pesan atau indikator sukses (opsional)
                    $('#table-invoice tbody').append(
                        '<tr><td colspan="2" class="text-center">Data berhasil disimpan, tabel dihapus.</td></tr>'
                    );
                    // Reset form jika perlu
                    $('#order-id').val('');
                    $('#customer-id').val('');
                    $('#price').val('');
                    $('#weight-item').val('');
                    $('#weight-volume-length').val('');
                    $('#nomor-resi').val('');
                    $('#transportation-type').val('');
                    //table
                    $('#table').DataTable().ajax.reload(); // Menyegarkan DataTable
                },
                error: function(xhr, status, error) {
                    let errorMessage = "Terjadi kesalahan. Silakan coba lagi.";
                    if (xhr.responseJSON && xhr.responseJSON.errors) {
                        errorMessage = Object.values(xhr.responseJSON.errors).join('\n');
                    }
                    alert(errorMessage);
                    console.error(xhr.responseText);
                }
            });
        });
        $('#btn-search').click(function() {

            var no = $('#no-resi').val();

            $('#list-status tbody').html('');
            /**
             * get by id with...
             */
            $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(data) {
                $('#order-id').val(data['data']['id']);
                $('#customer-id').val(data['data']['customer_id']);
                $('#price').val(data['data']['total_fee']);
                $('#weight-item').val(data['data']['weight_item']);
                $('#weight-volume-length').val(data['data']['weight_volume_length']);
                $('#nomor-resi').val(data['data']['no_resi']);
                $('#transportation-type').val(data['data']['transportation_type']);

                items = [];

                items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");
                items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +
                    "</strong></td></tr > ");
                items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] +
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
                items.push("<tr><td>Deskripsi</td><td>" + data['data'][
                    'description'
                ] + "</td></tr>");
                items.push("<tr><td>Via</td><td>" + (data['data'][
                        'transportation_type'
                    ] == 1 ? 'Udara' :
                    'Laut') + "</td></tr>");

                $.each(data['data']['order_cartons'], function(key, val) {

                    items.push("<tr><td>Estimasi</td><td>" + val.date_estimation +
                        "</td></tr>");

                });
                items.push(
                    "<tr><td colspan='2'><button type='button' id='btn-add-opname' class='btn btn-success btn-block mb-3'>Opname</button></td></tr>"
                );


                $('#table-invoice tbody').html('').append(items);

            });

        });
    </script>
    <script src="{{ asset('js/jsQR.js') }}" type="text/javascript"></script>
    <script>
        var video = document.createElement("video");
        var canvasElement = document.getElementById("canvas");
        var canvas = canvasElement.getContext("2d");
        var loadingMessage = document.getElementById("loadingMessage");
        var outputContainer = document.getElementById("output");
        var outputMessage = document.getElementById("outputMessage");
        var outputData = document.getElementById("outputData");
        var outputDatas = document.getElementById("no-resi");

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

                canvasElement.height = 180;
                canvasElement.width = 320;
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
