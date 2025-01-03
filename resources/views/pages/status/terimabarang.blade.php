{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Penerimaan Barang
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
            <div class="card-toolbar">

            </div>
        </div>

        <div class="card-body">
            @if (session()->has('message'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session()->get('message') }}
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif
            <form method="POST" action="{{ route('terimabarang.store') }}" enctype="multipart/form-data">
                @csrf
                <!--<div class="form-group">-->
                <!--    <div id="loadingMessage">Tidak dapat mengakses kamera (Mohon untuk mengaktifkan pengaturan kamera)</div>-->
                <!--    <canvas id="canvas" hidden></canvas>-->
                <!--    <div id="output" hidden>-->
                <!--        <div id="outputMessage">No QR code detected.</div>-->
                <!--        <div hidden><b>Data:</b> <span id="outputData"></span></div>-->
                <!--    </div>-->
                <!--</div>-->
                <div class="form-group">
                    <label>Nomor Resi <span class="text-danger">*</span></label>
                    {!! Form::text('resi', null, ['class' => 'form-control', 'placeholder' => 'Nomor Resi', 'id' => 'outputDatas']) !!}
                    <button type="button" onclick="cekresi()" class="btn btn-info mt-2">Cek Resi</button>
                    <h3 id="ket" class="py-3"></h3>
                </div>
                {{-- telah diterima --}}
                {{-- <div class="form-group hidden-barang p-3 border terima-barang" style="display:none">
                    <table class="table table-bordered table-hover" id="table-invoice">
                        <thead>
                            <tr>
                                <th colspan='2' style="text-align:center;">Detail Paket</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div> --}}

                {{-- tabs  --}}
                <div style="display:none" class="hidden-barang">
                    <ul class="nav nav-pills mb-3  " id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link " id="status-tab" data-toggle="tab" href="#status">
                                <span class="nav-icon">
                                    <i class="flaticon2-chat-1"></i>
                                </span>
                                <span class="nav-text">Status Paket</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link " id="detail-tab" data-toggle="tab" href="#detail">
                                <span class="nav-icon">
                                    <i class="flaticon2-chat-1"></i>
                                </span>
                                <span class="nav-text">Detail Paket</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link active" id="update-tab" data-toggle="tab" href="#update"
                                aria-controls="update">
                                <span class="nav-icon">
                                    <i class="flaticon2-layers-1"></i>
                                </span>
                                <span class="nav-text">Penerimaan Paket</span>
                            </a>
                        </li>
                    </ul>
                </div>
                <div class="tab-content mt-5" id="myTabContent">
                    <div class="tab-pane fade " id="status" role="tabpanel" aria-labelledby="status-tab">
                        <div class="form-group hidden-barang p-3 border " style="display:none">
                            <table class="table table-bordered table-hover" id="list-status">
                                <thead>
                                    <tr>
                                        <th colspan='4' style="text-align:center;">Status Paket</th>
                                    </tr>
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
                    <div class="tab-pane fade " id="detail" role="tabpanel" aria-labelledby="detail-tab">
                        <div class="form-group hidden-barang p-3 border" style="display:none">
                            <table class="table table-bordered table-hover" id="table-invoice">
                                <thead>
                                    <tr>
                                        <th colspan='2' style="text-align:center;">Detail Paket</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                    <div class="tab-pane fade show active" id="update" role="tabpanel" aria-labelledby="update-tab">
                        <div class="form-group hidden-barang" style="display:none">
                            <label>Foto Penerimaan Barang <span class="text-danger">*</span></label>
                            <!--<input name="fotobarang" type="file" class="form-control" id="file_foto1">-->
                            <input name="foto" type="file" class="form-control" id="file_foto1">
                            <input type="hidden" id="fotobarang" name="fotobarang" value="">
                        </div>
                        <div class="row">
                            <div class="col">
                                 <div class="form-group hidden" style="display:none">
                                    <label>Metode Pembayaran <span class="text-danger">*</span></label>
                                    {!! Form::select('method_id', $methods, 0, [
                                        'class' => 'form-control',
                                        'id' => 'method_id',
                                        'placeholder' => 'Pilih Metode Pembayaran',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col">
                                 <div class="form-group hidden" style="display:none">
                                    <label>Bank <span class="text-danger">*</span></label>
                                   {!! Form::select('bank',['0'=>'None',1=>'BRI',2=>'Mandiri',3=>'BCA',4=>'BNI',5=> 'QRIS'], 0, [
                                        'class' => 'form-control',
                                        'id' => 'bank',
                                        'placeholder' => 'Pilih Bank',
                                    ]) !!}
                                </div>
                            </div>
                        </div>
                       
                        <div class="form-group hidden-barang" style="display:none">
                            <label>Keterangan </label>
                            {!! Form::textarea('description', null, [
                                'class' => 'form-control',
                                'rows' => '3',
                                'placeholder' => 'Keterangan',
                            ]) !!}
                        </div>
                        <button type="submit" class="btn btn-primary font-weight-bold hidden-barang"
                            style="display:none">Save</button>
                    </div>
                </div>

                {{-- end tabs --}}



            </form>
        </div>

    </div>
    <div class="modal fade" id="imageModal" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">

            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Preview</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <div id="image-place"></div>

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
    <script src="{{ asset('js/jsQR.js') }}" type="text/javascript"></script>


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

    <script>
        function cekresi() {
            var resi = document.getElementById('outputDatas').value;
            var uri = 'order/get-status-by-resi/' + resi;
            $.ajax({
                url: uri,
                type: 'get',
                contentType: false,
                processData: false,
                success: function(data) {
                    var panjang = data.data.length;
                    console.log(data, panjang);
                    var status = 0;
                    for (a = 0; a < panjang; a++) {
                        status = data.data[a].status_id;
                    }
                    var name_customers = data.name;
                    if (status == 7) {
                        document.getElementById('ket').innerHTML = '<span style="color:green;">' + resi +
                            ' telah diterima customer </span>';
                        // var barang = document.getElementsByClassName('terima-barang');
                        // for (var b = 0; b < barang.length; b++) {
                        //     barang[b].style.display = 'block';
                        // }

                    } else if (status == 5) {
                        document.getElementById('ket').innerHTML = '<span style="color:green;">' + resi +
                            ' telah dibayar customer</span>';
                        var barang = document.getElementsByClassName('hidden-barang');
                        for (var b = 0; b < barang.length; b++) {
                            barang[b].style.display = 'block';
                        }
                        var barang2 = document.getElementsByClassName('hidden');
                        for (var b = 0; b < barang2.length; b++) {
                            barang2[b].style.display = 'none';
                            document.getElementById('method_id').required = false;
                            document.getElementById('bank').required = false;
                        }
                    } else if (status == 6) {
                        document.getElementById('ket').innerHTML = '<span style="color:red;">' + resi +
                            ' belum dibayar customer</span>';
                        var barang = document.getElementsByClassName('hidden-barang');
                        for (var b = 0; b < barang.length; b++) {
                            barang[b].style.display = 'block';
                            document.getElementById('method_id').required = true;
                            document.getElementById('bank').required = true;
                            document.getElementById('file_foto1').required = true;
                        }
                        var barang2 = document.getElementsByClassName('hidden');
                        for (var b = 0; b < barang2.length; b++) {
                            barang2[b].style.display = 'block';
                            document.getElementById('method_id').required = true;
                            document.getElementById('bank').required = true;
                        }
                    } else {
                        document.getElementById('ket').innerHTML = '<span style="color:red;">' + resi +
                            ' belum dibayar customer</span>';
                        var barang = document.getElementsByClassName('hidden-barang');
                        for (var b = 0; b < barang.length; b++) {
                            barang[b].style.display = 'block';
                            document.getElementById('method_id').required = true;
                            document.getElementById('bank').required = true;
                            document.getElementById('file_foto1').required = true;
                        }
                        var barang2 = document.getElementsByClassName('hidden');
                        for (var b = 0; b < barang2.length; b++) {
                            barang2[b].style.display = 'block';
                            document.getElementById('method_id').required = true;
                            document.getElementById('bank').required = true;
                        }
                    }
                },
                error: function(XMLHttpRequest, textStatus, errorThrown) {
                    Swal.fire("Save", "Resi gagal di process. Error Server " + errorThrown, "error");
                }
            });

            //status
            var no = $('#outputDatas').val();
            $('#list-status tbody').html('');

            $.getJSON("{{ url('/') }}/order/get-status-by-resi/" + no, function(data) {

                var items = [];

                $.each(data['data'], function(key, val) {

                    var image = val.foto;
                    if (image == null || image == '') {
                        image = '';
                    } else {
                        if(val.foto_url == null)
                            image =`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image}" height="100" /></div>`;
                        else
                            image =`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto_url}\')"><img class="custom-img-thumbnail" src="${val.foto_url}" height="100" /></div>`;      
                    }

                    var image2 = val.foto2;
                    if (image2 == null || image2 == '') {
                        image2 = '';
                    } else {
                        if(val.foto2_url == null)
                            image2 =`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${image2}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${image2}" height="100" /></div>`;
                        else
                            image2 =`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${val.foto2_url}\')"><img class="custom-img-thumbnail" src="${val.foto2_url}" height="100" /></div>`;
                    }


                    var images = ``;
                    $.each(val.fotos, function(keyFoto, valFoto) {
                        if(valFoto.foto_url == null)
                            images +=`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'{{ url('/') }}/img/fotos/${valFoto.foto}\')"><img class="custom-img-thumbnail" src="{{ url('/') }}/img/fotos/${valFoto.foto}" height="100" /></div>`;
                        else
                            images +=`<br/><div class="symbol symbol-50 symbol-lg-120" onclick="previewImage(\'${valFoto.foto_url}\')"><img class="custom-img-thumbnail" src="${valFoto.foto_url}" height="100" /></div>`;
                    })

                    items.push("<tr><td>" + val.date + "</td><td>" + val.status_name + "</td><td>" + val
                        .description + " " + image + " " + image2 + " " + images + "</td><td>" + val
                        .name + "</td></tr>");
                });

                $('#list-status tbody').html('').append(items);

            });


            $.getJSON("{{ url('/') }}/order/get-by-resi-api/" + no, function(data) {

                items = [];

                items.push("<tr><td>Resi</td><td>" + data['data']['no_resi'] + "</td></tr>");
                items.push("<tr><td>Customer</td><td><strong>" + data['data']['customer']['name'] +
                    "</strong><br/>" + data['data']['customer']['phone'] + "</td></tr>");
                items.push("<tr><td>Tanggal Timbang</td><td>" + data['data']['date'] + "</td></tr>");
                items.push("<tr><td>Tujuan</td><td>" + data['data']['subdivision']['name'] + "</td></tr>");

                items.push("<tr><td>Berat</td><td>" + data['data']['weight_item'] + "</td></tr>");
                items.push("<tr><td>Volume</td><td>" + data['data']['weight_volume'] + "</td></tr>");
                items.push("<tr><td>Harga Pengiriman</td><td>" + data['data']['postal_fee'] + "</td></tr>");


                /**
                 * Other fee
                 */

                $.each(data['data']['order_fees'], function(key, val) {

                    items.push("<tr><td>- " + val.name + "</td><td>" + val.pivot.fee + "</td></tr>");

                });


                /** End */

                items.push("<tr><td>Total Harga</td><td><strong>" + data['data']['total_fee'] +
                    "</strong></td></tr>");
                items.push("<tr><td>Deskripsi</td><td>" + data['data']['description'] + "</td></tr>");
                items.push("<tr><td>Via</td><td>" + (data['data']['transportation_type'] == 1 ? 'Udara' : 'Laut') +
                    "</td></tr>");

                $.each(data['data']['order_cartons'], function(key, val) {

                    items.push("<tr><td>Estimasi</td><td>" + val.date_estimation + "</td></tr>");

                });


                $('#table-invoice tbody').html('').append(items);

                $('#span-info').html(`
                    <div class="alert alert-custom alert-notice alert-light-primary fade show" role="alert">
                        <div class="alert-icon"><i class="flaticon-warning"></i></div>
                        <div class="alert-text">${data['data']['info']}</div>
                        <div class="alert-close">
                            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                <span aria-hidden="true"><i class="ki ki-close"></i></span>
                            </button>
                        </div>
                    </div>
                `);

            });
        }


        /**
         * 
         */
        function previewImage(image) {

            $('#imageModal').modal('show');
            $('#image-place').html('').append(`<img style="width:100%;" id="image" src="${image}">`);
        }
    </script>
@endsection
