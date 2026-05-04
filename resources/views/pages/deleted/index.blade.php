{{-- Extends layout --}}

@extends('layout.default')
{{-- Content --}}

@section('content')
        @if (Session::has('success'))
            <div class="alert alert-success alert-dismissible" role="alert">
                {{ Session::get('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
        @elseif (Session::has('danger'))
            <div class="alert alert-danger alert-dismissible" role="alert">
                {{ Session::get('danger') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close">
                </button>
            </div>
        @endif
    <div class="card card-custom">

        <div class="card-header flex-wrap border-0 pt-6 pb-0">

            <div class="card-title">

                <h3 class="card-label justify-content-start">Riwayat Penghapusan Paket

            </div>

            </h3>

        </div>


        <div class="card-body">



            <div class="table-responsive">



                <table class="table table-bordered table-hover table-sm" id="table" width="100%">

                    <thead>

                        <tr>
                            <th>#</th>
                            <th>Tanggal Resi</th>
                            <th>Tanggal Dihapus</th>
                            <th>Customer</th>
                            <th>No Resi</th>
                            <th>Total</th>
                            <th>Transportasi</th>
                            <th>Foto</th>
                            <th>Staff</th>
                        </tr>

                    </thead>

                    <tbody>
                        @foreach($data as $item)
                        <tr>
                            <td>{{$item->id}}</td>
                            <td>{{$item->date}}</td>
                            <td>{{$item->created_at->format('d F Y')}}</td>
                            <td>{{$item->customer->name ?? 'customer di hapus : '. $item->customer_id}}</td>
                            <td>{{$item->no_resi}}</td>
                            <td>{{$item->total_fee}}</td>
                            <td>{{$item->transporation_type == 1? 'Udara' : 'Laut'}}</td>
                            <td>
                                <a href="{{$item->foto_url}}" target="__blank" class="btn btn-primary btn-sm">View Image 1</a><br>
                                <a href="{{$item->foto2_url}}"  target="__blank" class="btn btn-primary btn-sm">View Image 2</a><br>
                                @foreach(App\Models\OrderFoto::where('order_id',$item->order_id)->get() as $foto)
                                    <a href="{{$foto->foto_url}}"  target="__blank" class="btn btn-success btn-sm">View Image</a><br>
                                @endforeach
                            </td>
                            <td>{{$item->user->name ?? '-'}}</td>
                            
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>

                         <tr>
                            <th>#</th>
                            <th>Tanggal Resi</th>
                            <th>Tanggal Dihapus</th>
                            <th>Customer</th>
                            <th>No Resi</th>
                            <th>Total</th>
                            <th>Transportasi</th>
                            <th>Foto</th>
                            <th>Staff</th>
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
        $(document).ready(function() {

            //konfigurasi DataTable pada tabel dengan id example dan menambahkan  div class dateseacrhbox dengan dom untuk meletakkan inputan daterangepicker

            var $dTable = $('#table').DataTable({

                scrollX: true,

                paging: true,

                // dom: 'Bfrtip',

            });



        });
    </script>
@endsection
