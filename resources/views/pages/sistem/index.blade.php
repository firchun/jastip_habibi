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
    <div class="my-4">
        <div class="row">
            <div class="col-md-4 bg-white text-primary p-3 m-2 border border-primary" style="border-radius:10px;">
                 <strong>Total  Storage Terpakai pada Server : </strong><span class="h3" id="total_drive"><div id="loading-indicator-drive" class="spinner-border text-primary spinner-border-md" role="status" style="display: none;"></div></span> MB
               </div>
            <div class="col-md-4 bg-white text-success p-3 m-2 border border-success" style="border-radius:10px;">
                 <strong>Total  Storage 2 Terpakai pada Server : </strong><span class="h3" id="total_drive2"><div id="loading-indicator-drive2" class="spinner-border text-success spinner-border-md" role="status" style="display: none;"></div></span> MB
               </div>
        </div>
    </div>
    <ul class="nav nav-tabs" id="myTab2" role="tablist">
        
        <li class="nav-item">
            <a class="nav-link active" id="input-tab" data-toggle="tab" href="#input">
                <span class="nav-icon">
                    <i class="flaticon2-layers-1"></i>
                </span>
                <span class="nav-text">Input Paket</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link " id="perbaikan-tab" data-toggle="tab" href="#perbaikan">
                <span class="nav-icon">
                    <i class="flaticon2-layers-1"></i>
                </span>
                <span class="nav-text">Penerimaan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link " id="tambahan-tab" data-toggle="tab" href="#tambahan">
                <span class="nav-icon">
                    <i class="flaticon2-layers-1"></i>
                </span>
                <span class="nav-text">Foto Tambahan</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link " id="pembayaran-tab" data-toggle="tab" href="#pembayaran">
                <span class="nav-icon">
                    <i class="flaticon2-layers-1"></i>
                </span>
                <span class="nav-text">Foto Pembayaran</span>
            </a>
        </li>
        
    </ul>
    <div class="tab-content mt-5" id="myTab2Content">
      
      
        <div class="tab-pane fade  " id="pembayaran" role="tabpanel" aria-labelledby="input-tab">
            <div class="bg-white text-danger p-3 m-2 border border-danger" style="border-radius:10px;">
                    <strong>Gagal Upload : </strong><span class="h3">{{number_format($gagal_upload_pembayaran)}}</span> Items Foto
              </div>
               <div class="bg-white text-success p-3 m-2 border border-success" style="border-radius:10px;">
                     <strong>Berhasil Upload : </strong><span class="h3">{{number_format($berhasil_upload_pembayaran)}}</span> Items Foto
              </div>
               <div class="bg-white text-warning p-3 m-2 border border-warning" style="border-radius:10px;">
                   <strong>Ruang Terpakai Foto Pembayaran pada Server : </strong><span class="h3">{{number_format($gagal_upload_size_pembayaran / (1024 * 1024))}}</span> MB
              </div>
              <div class="justify-content-center align-items-center">
                       <a href="{{ url('/upload_drive_pembayaran') }}" id="troubleshoot-btn-pembayaran" class="btn btn-lg btn-warning">
                        <div id="loading-indicator-pembayaran" class="spinner-border text-white spinner-border-sm" role="status" style="display: none;">
                        </div>
                        Troubleshooting</a>
                       <!--<p class="mt-4 text-mutted">-->
                       <!--    Dalam 1 kali klik akan memperbarui 40 items foto pada server-->
                       <!--</p>-->
                       
                   </div>
        </div>
        <div class="tab-pane fade  " id="tambahan" role="tabpanel" aria-labelledby="input-tab">
            <div class="bg-white text-danger p-3 m-2 border border-danger" style="border-radius:10px;">
                    <strong>Gagal Upload : </strong><span class="h3">{{number_format($gagal_upload_tambahan)}}</span> Items Foto
              </div>
               <div class="bg-white text-success p-3 m-2 border border-success" style="border-radius:10px;">
                     <strong>Berhasil Upload : </strong><span class="h3">{{number_format($berhasil_upload_tambahan)}}</span> Items Foto
              </div>
               <div class="bg-white text-warning p-3 m-2 border border-warning" style="border-radius:10px;">
                   <strong>Ruang Terpakai Foto Tambahan pada Server : </strong><span class="h3">{{number_format($gagal_upload_size_tambahan / (1024 * 1024))}}</span> MB
              </div>
        </div>
        <div class="tab-pane fade show active " id="input" role="tabpanel" aria-labelledby="input-tab">
              <div class="bg-white text-danger p-3 m-2 border border-danger" style="border-radius:10px;">
                    <strong>Gagal Upload : </strong><span class="h3">{{number_format($gagal_upload_input)}}</span> Items Foto
              </div>
               <div class="bg-white text-success p-3 m-2 border border-success" style="border-radius:10px;">
                     <strong>Berhasil Upload : </strong><span class="h3">{{number_format($berhasil_upload_input)}}</span> Items Foto
              </div>
               <div class="bg-white text-warning p-3 m-2 border border-warning" style="border-radius:10px;">
                   <strong>Ruang Terpakai Foto Input Paket pada Server : </strong><span class="h3">{{number_format($gagal_upload_size_input / (1024 * 1024))}}</span> MB
              </div>
              
                @if($gagal_upload_input > $gagal_upload_size_input && $gagal_upload_size_input <=0 )
                <div class="alert alert-custom alert-notice alert-light-danger fade show" role="alert">
                             <div class="alert-icon"><i class="flaticon-warning"></i></div>
                             <div class="alert-text">Foto Inputan tidak dapat diperbaiki karena foto telah kosong pada Server</div>
                             <div class="alert-close">
                                 <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                                     <span aria-hidden="true"><i class="ki ki-close"></i></span>
                                 </button>
                             </div>
                         </div>
                @endif
                   <div class="justify-content-center align-items-center">
                       <a href="{{ url('/upload_drive_input') }}" id="troubleshoot-btn-input" class="btn btn-lg btn-warning">
                        <div id="loading-indicator-input" class="spinner-border text-white spinner-border-sm" role="status" style="display: none;">
                        </div>
                        Troubleshooting</a>
                       <!--<p class="mt-4 text-mutted">-->
                       <!--    Dalam 1 kali klik akan memperbarui 40 items foto pada server-->
                       <!--</p>-->
                       
                   </div>
               
        </div>
        <div class="tab-pane fade  " id="perbaikan" role="tabpanel" aria-labelledby="perbaikan-tab">
            
                   <div clas="row mb-5">
                       
                       <div class="bg-white text-danger p-3 m-2 border border-danger" style="border-radius:10px;">
                           <strong>Gagal Upload : </strong><span class="h3">{{number_format($gagal_upload)}}</span> Items Foto
                       </div>
                       <div class="bg-white text-success p-3 m-2 border border-success" style="border-radius:10px;">
                           <strong>Berhasil Upload : </strong><span class="h3">{{number_format($berhasil_upload)}}</span> Items Foto
                       </div>
                       <div class="bg-white text-warning p-3 m-2 border border-warning" style="border-radius:10px;">
                           <strong>Ruang Terpakai Foto Penerimaan pada Server : </strong><span class="h3">{{number_format($gagal_upload_size / (1024 * 1024))}}</span> MB
                       </div>
                   </div>
            
            
                   <div class="justify-content-center align-items-center">
                       <a href="{{ url('/upload_drive_terima') }}" id="troubleshoot-btn" class="btn btn-lg btn-primary">
                        <div id="loading-indicator" class="spinner-border text-white spinner-border-sm" role="status" style="display: none;">
                        </div>
                        Troubleshooting</a>
                       <!--<p class="mt-4 text-mutted">-->
                       <!--    Dalam 1 kali klik akan memperbarui 40 items foto pada server-->
                       <!--</p>-->
                       
                   </div>
                
           <!--  <div class="card card-custom mb-4">-->
           <!--     <div class="card-header flex-wrap border-0 pt-6 pb-0">-->
           <!--     <h3 class="card-label">Hapus Foto Google Drive <span-->
           <!--                     class="badge badge-danger">NEW</span>-->
           <!--             </h3>-->
           <!-- </div>-->
           <!-- <div class="card-body">-->
           <!-- <form id="formHapusDrive" class="mb-4">-->
           <!--     <label for="tanggalAwal">Tanggal Awal:</label>-->
           <!--     <input type="date" id="tanggalAwal" name="tanggal_awal" class="form-control"><br><br>-->
                
           <!--     <label for="tanggalAkhir">Tanggal Akhir:</label>-->
                 
           <!--     <input type="date" id="tanggalAwal" name="tanggal_awal" class="form-control"><br><br>-->
                
           <!--     <button type="submit" class="btn btn-danger">Hapus Foto dari Google Drive</button>-->
           <!-- </form>-->
           <!-- <div id="result" class="mt-4"></div>-->
           <!--</div>-->
           <!--</div>-->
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
            $(document).ready(function() {
               $('#loading-indicator-drive2').show();
                    // Kirim permintaan AJAX
                    $.ajax({
                        url: '{{url('total-storage')}}',
                        type: 'GET',
                        success: function(response) {
                            // Handle response jika diperlukan
                            $('#total_drive2').text(response.total_storage2);
                        },
                        error: function(xhr, status, error,response) {
                            // Handle error jika diperlukan
                            
                            // console.log('Gagal upload ulang foto');
                        },
                        complete: function() {
                            // Sembunyikan loading indicator setelah selesai
                            $('#loading-indicator-drive2').hide();
                        }
                    });
                });
             
        </script>
        <script>
            $(document).ready(function() {
                $('#troubleshoot-btn-input').click(function(event) {
                    event.preventDefault(); // Mencegah perilaku default dari tag <a>
                    
                    var url = $(this).attr('href'); // Ambil URL dari atribut href
        
                    // Tampilkan loading indicator
                    $('#loading-indicator-input').show();
        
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
                            $('#loading-indicator-input').hide();
                        }
                    });
                });
                
            });
            
        </script>
        <script>
            $(document).ready(function() {
                $('#troubleshoot-btn-pembayaran').click(function(event) {
                    event.preventDefault(); // Mencegah perilaku default dari tag <a>
                    
                    var url = $(this).attr('href'); // Ambil URL dari atribut href
        
                    // Tampilkan loading indicator
                    $('#loading-indicator-pembayaran').show();
        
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
                            $('#loading-indicator-pembayaran').hide();
                        }
                    });
                });
                
            });
            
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
