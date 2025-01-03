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

                <h3 class="card-label justify-content-start">Total Point Customers

            </div>

            </h3>

        </div>


        <div class="card-body">



            <div class="table-responsive">



                <table class="table table-bordered table-hover" id="table" width="100%">

                    <thead>

                        <tr>

                            <th>#</th>

                            <th>Customer</th>

                            <th>Total Point</th>
                            @if(Auth::user()->role == 1)
                            <th>Reset Point</th>
                            @endif

                        </tr>

                    </thead>



                    <tbody>

                        @php

                            $no = 1;

                        @endphp

                        @foreach ($points as $item)
                            <tr class="
                                        @if ($no === 1)
                                            table-warning
                                        @elseif ($no === 2)
                                            table-success
                                        @elseif ($no === 3)
                                            table-primary
                                        @endif
                                    ">

                                <td>

                                    {{ $no }}

                                </td>
                                <td>

                                    {{ $item->customer_name }} 
                                     @if ($no === 1)
                                        <span class="badge badge-danger">Peringkat 1</span>
                                    @elseif ($no === 2)
                                        <span class="badge badge-danger">Peringkat 2</span>
                                    @elseif ($no === 3)
                                        <span class="badge badge-danger">Peringkat 3</span>
                                    @endif

                                </td>
                                <td>

                                    {{ $item->total_points }}

                                </td>
                                 @if(Auth::user()->role == 1)
                                <td>

                                   <button type="button" class="btn btn-warning" data-toggle="modal" data-target="#resetPointModal-{{$item->customer_id}}">
                                      Reset Point
                                    </button>

                                </td>
                                @endif
                                
                            </tr>
                             @php
                                $no++;
                            @endphp
                        @endforeach

                    </tbody>

                    <tfoot>

                        <tr>

                            <th>#</th>

                            <th>Customer</th>

                            <th>Total Point</th>
                             @if(Auth::user()->role == 1)
                            <th>Reset Point</th>
                            @endif

                        </tr>
                    </tfoot>

                </table>

            </div>



        </div>

    </div>
     @if(Auth::user()->role == 1)
    @foreach ($points as $modal)
    <!-- Modal -->
    <div class="modal fade" id="resetPointModal-{{$modal->customer_id}}" tabindex="-1" role="dialog" aria-labelledby="resetPointModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-centered" role="document">
        <div class="modal-content">
          <form action="{{ route('reset.point', ['customer_id' => $modal->customer_id]) }}" method="POST">
            @csrf
            <div class="modal-header">
              <h5 class="modal-title" id="resetPointModalLabel">Reset Point</h5>
              <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>
            </div>
            <div class="modal-body">
              <p>Reset Point customer : {{ $modal->customer_name }} </p>
              <div class="form-group">
                <label for="jumlah_point">Masukkan Jumlah Point yang Ingin Direset:</label>
                <input type="number" class="form-control" id="jumlah_point" value="{{$modal->total_points}}" name="jumlah_point" required>
              </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
              <button type="submit" class="btn btn-primary">Reset Point</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    @endforeach
     @endif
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
                 dom: 'Bfrtip', // Menyertakan tombol-tombol DataTables Buttons
                buttons: [
                    {
                        extend: 'pdfHtml5',
                        text: 'PDF', // Teks tombol
                        title: 'Jastip Habibi Reward Point', // Judul untuk PDF
                        exportOptions: {
                            columns: [0,1,2]
                        }
                    } 
                ]

            });



        });
    </script>
@endsection
