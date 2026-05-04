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

                <h3 class="card-label justify-content-start">Bukti pembayaran oleh customer

            </div>

            </h3>

        </div>


        <div class="card-body">



            <div class="table-responsive">



                <table class="table table-bordered table-hover" id="table" width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Tanggal</th>
                            <th>Resi</th>
                            <th>Bukti</th>
                            <th>Bank</th>

                            <th>Customer</th>

                            <th>Transportation</th>

                            <th>Total</th>

                            <th>Verfikasi</th>

                        </tr>

                    </thead>



                    <tbody>

                        @php

                            $no = 1;

                        @endphp

                        @foreach ($proof_payment->where('foto_url','!=',null) as $item)
                            <tr>

                                <td>

                                    {{ $no++ }}

                                </td>
                                <td>

                                    {{ $item->created_at->format('d F Y') }}<br> <small class="text-muted"> Jam : {{ $item->created_at->format('h:i A') }}</small> 

                                </td>

                                <td>

                                    <a href="{{ url('/order') }}/{{ $item->order->id ?? '' }}"
                                        class="text-black">{{ $item->order->no_resi ?? 'data dihapus' }}</a>

                                </td>

                                <td>
                                    @if( $item->foto_url == null || $item->foto_url == '')
                                    <span class="text-muted">Menunggu data..</span>
                                    @else
                                    <a href="{{ $item->foto_url }}" target="__blank" class="btn btn-sm btn-primary">Lihat
                                        bukti</a>
                                    @endif
                                </td>
                                <td>

                                     @if ($item->bank == 1)
                                                <span class="text-primary">BRI</span>
                                            @elseif ($item->bank == 2)
                                                <span class="text-primary">MANDIRI</span>
                                            @elseif ($item->bank == 3)
                                                <span class="text-primary">BCA</span>
                                            @elseif ($item->bank == 4)
                                                <span class="text-primary">BNI</span>
                                            @elseif ($item->bank == 5)
                                                <span class="text-primary">QRIS</span>
                                            @else
                                                <span class="text-danger">None </span>
                                            @endif

                                </td>
                                <td>

                                    {{ $item->customer->name }}

                                </td>

                                <td>
                                    @if($item->order)
                                    @if ($item->order->transportation_type == 1)
                                        <span class="badge badge-primary">Udara</span>
                                    @elseif ($item->order->transportation_type == 2)
                                        <span class="badge badge-success">Laut</span>
                                    @else
                                        <span class="text-danger">null </span>
                                    @endif
                                    @else
                                        <span class="text-danger">data dihapus </span>
                                    @endif

                                </td>

                                <td>

                                    {{ $item->order->total_fee ?? 'data dihapus' }}

                                </td>
                                <td>
                                      @if($item->order)
                                     @if( $item->foto_url == null || $item->foto_url == '')
                                    <span class="text-muted">Menunggu data..</span>
                                    @else
                                    <a href="{{ url('/prood_payment/verifikasi', $item->id) }}"
                                        class="btn btn-sm btn-success mr-2 mb-2">Terima</a>
                                    <a href="{{ url('/prood_payment/reject', $item->id) }}"
                                        class="btn btn-sm btn-danger mr-2 mb-2">Tolak</a>
                                        @endif
                                         @else
                                        <span class="text-danger">data dihapus </span>
                                        @endif
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>

                            <th>#</th>

                            <th>Tanggal</th>
                            <th>Resi</th>
                            <th>Bukti</th>
                            <th>Bank</th>

                            <th>Customer</th>

                            <th>Transportation</th>

                            <th>Total</th>

                            <th>Verfikasi</th>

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

                

            });



        });
    </script>
@endsection
