<!-- Modal-->
<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-scrollable modal-xl" role="document">

        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addModalLabel">Buat Karton
                    <div class="spinner-border add-loading" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <i aria-hidden="true" class="ki ki-close"></i>
                </button>
            </div>
            <div class="modal-body">


                <div class="row">
                    <div class="col-lg-4" style="margin-bottom:20px;">

                        {!! Form::hidden('id', null, ['class' => 'form-control', 'placeholder' => '', 'id' => 'txt_id']) !!}

                        <div class="form-group">
                            <label>Name <span class="text-danger">*</span></label>
                            {!! Form::text('name', null, [
                                'class' => 'form-control',
                                'placeholder' => 'Name',
                                'required',
                                'id' => 'txt_name',
                            ]) !!}
                            <span class="form-text text-muted">Masukan nama Karton</span>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Transportasi</label>
                                    {!! Form::select('transportation_id', ['' => '-- Select --'], null, [
                                        'class' => 'form-control',
                                        'id' => 'select_transportation_id',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Type Karton</label>
                                    {!! Form::select('type', ['1' => 'Karton Pengirim', '2' => 'Karton Tujuan'], 1, [
                                        'class' => 'form-control',
                                        'id' => 'select_type',
                                    ]) !!}
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Dari</label>
                                    {!! Form::select('subdivision_id_from', ['' => '-- Select --'], null, [
                                        'class' => 'form-control',
                                        'id' => 'select_subdivision_id_from',
                                    ]) !!}
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>Tujuan</label>
                                    {!! Form::select('subdivision_id', ['' => '-- Select --'], null, [
                                        'class' => 'form-control',
                                        'id' => 'select_subdivision_id',
                                    ]) !!}
                                </div>
                            </div>
                        </div>


                        <div class="form-group">
                            <label>Weight (Kg)<span class="text-danger">*</span></label>
                            {!! Form::text('text', null, [
                                'class' => 'form-control',
                                'placeholder' => 'Weight Carton',
                                'id' => 'txt_weight',
                                'autocomplete' => 'off',
                            ]) !!}
                        </div>
                        <div class="form-group">
                            <label>Date<span class="text-danger">*</span></label>
                            {!! Form::text('date', null, [
                                'class' => 'form-control',
                                'placeholder' => 'Date',
                                'id' => 'txt_date',
                                'data-date-format' => 'yyyy-mm-dd',
                                'autocomplete' => 'off',
                            ]) !!}
                        </div>

                        <div class="form-group">
                            <label>Description</label>
                            {!! Form::textarea('description', null, ['class' => 'form-control', 'rows' => '3', 'id' => 'txt_description']) !!}
                        </div>

                        <div class="form-group">
                            <label>Tanggal Estimasi</label>
                            {!! Form::text('date_estimation', null, [
                                'class' => 'form-control',
                                'placeholder' => 'Date estimation',
                                'id' => 'txt_date_estimation',
                                'data-date-format' => 'yyyy-mm-dd',
                                'autocomplete' => 'off',
                            ]) !!}
                        </div>


                        <div class="form-group">
                            <label>Foto</label>
                            <input name="foto" type="file" class="form-control" id="file_foto1">
                        </div>
                        <input type="hidden" id="input_foto1" name="input_foto1" value="">




                        <div class="card card-custom list-group-item-warning item-unit-hidden item-unit-hidden-tujuan"
                            style="margin-bottom:20px;">
                            <!--begin::Body-->
                            <div class="card-body">
                                <div class="tab-content">

                                    <div class="form-group row">
                                        <label class="col-6">Dikirim</label>
                                        {!! Form::text('date_delivery', null, [
                                            'class' => 'form-control',
                                            'placeholder' => 'Date delivery',
                                            'id' => 'txt_date_delivery',
                                            'data-date-format' => 'yyyy-mm-dd',
                                            'autocomplete' => 'off',
                                        ]) !!}

                                        {{--
                                            <span class="switch col-6">
												<label>
													<input type="checkbox" name="date_delivery" id="txt_date_delivery"/>
													<span></span>
												</label>
											</span>
                                            --}}

                                        <span class="form-text text-muted col-12"><i
                                                class="fa fa-exclamation-triangle text-warning"></i> Update ini ketika
                                            karton dikirim (akan mengupdate status semua ordernya menjadi dalam
                                            perjalanan)</span>
                                    </div>

                                    <div class="form-group row">
                                        <label class="col-6">Sampai</label>
                                        {!! Form::text('date_reached', null, [
                                            'class' => 'form-control',
                                            'placeholder' => 'Date reached',
                                            'id' => 'txt_date_reached',
                                            'data-date-format' => 'yyyy-mm-dd',
                                            'autocomplete' => 'off',
                                        ]) !!}

                                        {{--
                                            <span class="switch col-6">
												<label>
													<input type="checkbox" name="date_reached" id="txt_date_reached"/>
													<span></span>
												</label>
											</span>
                                            --}}

                                        <span class="form-text text-muted col-12"><i
                                                class="fa fa-exclamation-triangle text-warning"></i> Update ini ketika
                                            karton sampai di tujuan (akan mengupdate status semua ordernya menjadi
                                            sampai)</span>
                                    </div>


                                </div>
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Advance Table Widget 4-->


                        <div class="form-group row item-unit-hidden">
                            <label class="col-6">Siap di ambil</label>
                            <span class="switch col-6">
                                <label>
                                    <input type="checkbox" name="date_ready" id="txt_date_ready" />
                                    <span></span>
                                </label>
                            </span>
                            <span class="form-text text-muted col-12"><i
                                    class="fa fa-exclamation-triangle text-warning"></i> Update ini ketika barang dalam
                                karton siap di ambil</span>
                        </div>


                    </div>
                    <div class="col-lg-8">

                        <div class="card card-custom card-stretch gutter-b">
                            <!--begin::Header-->
                            <div class="card-header border-0 py-5">
                                <h3 class="card-title align-items-start flex-column">
                                    <span class="card-label font-weight-bolder text-dark">Daftar Jastip</span>
                                    <span class="text-muted mt-3 font-weight-bold font-size-sm"></span>
                                </h3>
                                <div class="card-toolbar">
                                    <a href="#" class="btn btn-primary font-weight-bolder" data-toggle="modal"
                                        data-target="#orderModal" id="addJastip">Pilih Jastip</a>
                                </div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body pt-0 pb-3">
                                <div class="tab-content">
                                    <div class="row">
                                        <div class="col-xs-12 col-md-6 mb-2">
                                            <div class="form-group">
                                                <div id="loadingMessage">🎥 Tidak dapat mengakses kamera (Mohon untuk
                                                    mengaktifkan pengaturan kamera)</div>
                                                <canvas id="canvas" hidden></canvas>
                                                <div id="output" hidden>
                                                    <div id="outputMessage">QR code tidak terdeteksi.</div>
                                                    <div hidden><b>Data:</b> <span id="outputData"></span></div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-xs-12 col-md-6 mb-2">
                                            <div class="form-group">
                                                <label>Nomor Resi</label>
                                                {!! Form::text('resi', null, [
                                                    'class' => 'form-control mb-2',
                                                    'placeholder' => 'Nomor Resi',
                                                    'id' => 'outputDatas',
                                                    'required',
                                                ]) !!}
                                                <button class="btn btn-primary btn-block" type="button"
                                                    onclick="addresi()">Tambah Resi</button> 
                                            </div>
                                        </div>
                                    </div>
                                    <div class="table-responsive">
                                        <table class="table table-bordered table-hover" id="table-list-order">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <!-- <th>Resi</th> -->
                                                    <th>Date</th>
                                                    <th>Pelanggan</th>
                                                    <!-- <th>Cabang</th> -->
                                                    <th>Harga Timbang</th>
                                                    <th>Berat</th>
                                                    <th class="table-th-action">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                </div>
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Advance Table Widget 4-->


                    </div>
                </div>



            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light-primary font-weight-bold"
                    data-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary font-weight-bold" id="save">Save</button>

                <div class="spinner-border spinner-border-sm add-save-loading" role="status">
                    <span class="sr-only">Loading...</span>
                </div>
            </div>
        </div>

    </div>
</div>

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
        loadingMessage.innerText = "⌛ Loading video..."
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
    document.getElementById("outputDatas").addEventListener("change", function() {
        addresi();
    });

    function addresi() {
        var resi = document.getElementById('outputDatas').value;
        $.ajax({
            type: "GET",
            url: "{{ url('/') }}/carton/get-byresi-api/" + resi,
            success: function(datas) {
                var data = datas.data;
                if (data == null) {
                    alert('Resi salah atau sudah masuk karton.');
                } else {

                    var id = "order-id-" + data.id;
                    console.log(id);
                    var cek = document.getElementById(id);
                    if (cek) {
                        alert('Resi sudah ditambahkan.');
                    } else {

                        var item = `
                                <tr id="order-id-${data.id}">
                                    <td>${data.id}</td>
                                    <td>${data.date}</td>
                                    <td><strong>${data.customer.name}</strong><br/>${data.customer.phone}</td>
                                    <td>${data.postal_fee}</td>
                                    <td>${data.weight}</td>
                                    <td><i class="la la-trash" onclick="deleteOrder(this)"></i></td>
                                </tr>
                            `;

                        $('#table-list-order tbody').prepend(item);

                    }
                }
            }
        });
    }
</script>
