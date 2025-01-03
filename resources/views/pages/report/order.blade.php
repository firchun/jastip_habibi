{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')

    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Report Jastip berdasarkan tanggal
                    <div class="text-muted pt-2 font-size-sm">Ada tiga pilihan type tangga, berdasarkan tanggal jastip di input, tanggal di ambil pelanggan dan tanggal jastip di bayar.</div>
                </h3>
            </div>
            <div class="card-toolbar">                    
               
            </div>
        </div>

        <div class="card-body">

            
            <!--begin::Search Form-->
            <div class="mt-2 mb-5 mt-lg-5 mb-lg-10">
                <div class="row align-items-center">
                    <div class="col-md-10 col-lg-10 col-xl-10">
                        <div class="row align-items-center">
                            <div class="col-md-2 my-2 my-md-0">
                                <div class="d-flex align-items-center">                                    
                                    {!! Form::text('date', null, ['class' => 'form-control', 'placeholder' => 'Date', 'id' => 'txt_date', 'data-date-format' => 'yyyy-mm-dd', 'autocomplete' => 'off']) !!}
                                </div>
                            </div>
                            
                            <div class="col-md-3 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    {!! Form::select('type', ['1' => 'Tanggal di input', '2' => 'Tanggal di ambil', '3' => 'Tanggal bayar'], 1, ['class' => 'form-control', 'id' => 'filter_type']) !!}
                                </div>
                            </div>

                            <div class="col-md-3 my-2 my-md-0">
                                <div class="d-flex align-items-center">
                                    {!! Form::select('transportation_type', ['0' => 'Semua', '1' => 'Udara', '2' => 'Laut'], 1, ['class' => 'form-control', 'id' => 'filter_transportation_type']) !!}
                                </div>
                            </div>

                            <div class="col-md-3 my-2 my-md-0">
                                Tujuan: 
                                <div class="d-flex align-items-center">
                                    {!! Form::select('subdivision_id', $subdivisions, null, ['class' => 'form-control form-control-solid', 'id' => 'select_subdivision']) !!}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2 col-lg-2 mt-4 mt-lg-0">
                        <a href="#" class="btn btn-light-primary px-6 font-weight-bold" onclick="exportExcel()">
                            <i class="fa fa-search"></i> Cari
                        </a>
                    </div>
                </div>
            </div>
            <!--end::Search Form-->


        </div>

    </div>





@endsection

{{-- Styles Section --}}
@section('styles')
    <link href="{{ asset('plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet" type="text/css"/>
@endsection


{{-- Scripts Section --}}
@section('scripts')
    {{-- vendors --}}
    <script src="{{ asset('plugins/custom/datatables/datatables.bundle.js') }}" type="text/javascript"></script>

    {{-- page scripts --}}
    <script src="{{ asset('js/pages/crud/datatables/basic/basic.js') }}" type="text/javascript"></script>
    <script src="{{ asset('js/app.js') }}" type="text/javascript"></script>


    <script>
        
        function exportExcel() {

            var date = $('#txt_date').val();
            var type = $('#filter_type').val();
            var transportation_type = $('#filter_transportation_type').val();
            var subdivision = $('#select_subdivision').val();
            
            var url = '{{ url("/") }}/order/export-by-date/'+date+'/'+type+'/'+transportation_type+'/'+subdivision;
            window.location = url;
        }

    </script>
@endsection
