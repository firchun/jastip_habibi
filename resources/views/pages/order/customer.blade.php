{{-- Extends layout --}}

@extends('layout.default')



{{-- Content --}}

@section('content')

   
    <div class="card card-custom">

        <div class="card-header flex-wrap border-0 pt-6 pb-0">

            <div class="card-title">

                <h3 class="card-label">Cari Karton

                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->

                </h3>

            </div>

         
        </div>



        <div class="card-body">


           
            <!--end::Search Form-->

            <div class="table-responsive">



                <table class="table table-bordered table-hover" id="datatable-ajax">

                    <thead>

                        <tr>

                            <th>#</th>
                            <th>Action</th>

                            <th>Bayar</th>

                            <th>Karton</th>
                          
                            <th>Resi</th>

                            <th>Customer</th>

                          

                            <th>Berat</th>

                          

                            <th>Total</th>

                        </tr>

                    </thead>



                    <tbody>



                    </tbody>

                    <tfoot>

                        <tr>

                             <th>#</th>
                             <th>Action</th>

                            <th>Bayar</th>

                            <th>Karton</th>
                          
                            <th>Resi</th>
                            <th>Customer</th>

                          

                            <th>Berat</th>

                          

                            <th>Total</th>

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




        

    <script>

       


        /**

         * Get data...

         */

       




            /** Remove */



            if ($.fn.DataTable.isDataTable('#datatable-ajax')) {

                $('#datatable-ajax').DataTable().destroy();

            }



            $('#datatable-ajax tbody').empty();


            var table = $('#datatable-ajax').DataTable({

                processing: true,

                serverSide: true,

               ajax: `{{ url('order/customer-datatable') }}`,

                order: [

                    [0, "desc"]

                ], //or asc 

                columns: [{

                        data: 'id',

                        name: 'id'

                    },
                    {

                        data: null,

                        className: "center",

                        width: '5%',

                        defaultContent: `

                        <div style="width:50px;">

                            <button class="btn btn-sm btn-clean btn-icon editor_show"><i class="la la-eye"></i></button>

                        </div>

                        `

                    },

                    {

                        data: 'bayar',
                        searchable: false,
                        orderable: false,

                        render: function(data, type, row) {



                            var paid = false;



                            $.each(row.statuses, function(key, val) {



                                if (val.id == 5)

                                    paid = true;

                            });



                            if (paid) {

                                return '<span class="text-success">Sudah</span>';

                            } else {

                                return '<span class="text-danger">Belum</span>';

                                // <a href="#" class="btn btn-sm btn-clean btn-icon updatebayar_view"><i class="la la-check"></i></a>

                            }



                        }

                    },

                    {

                        data: 'carton',
                        searchable: false,
                        orderable: false,

                        render: function(data, type, row) {



                            // order_cartons

                            var carton = false;

                            var carton_name = '';

                            $.each(row.order_cartons, function(key, val) {



                                carton = true;

                                carton_name = val.name + '<br/><i style="font-size:10px;">' + val

                                    .date + '</i>';

                            });



                            if (carton) {

                                return `<span class="text-success">${carton_name}</span>`;

                            } else {

                                return '<span class="text-danger">Belum</span>';

                            }

                        }

                    },

                    {

                        data: 'no_resi',

                        name: 'no_resi'

                    },


                    {

                        data: 'customer.name',

                        name: 'customer.name'

                    },

                   
                    {

                        data: 'weight',

                        name: 'weight'

                    },

                    

                    {

                        data: 'total_fee',

                        name: 'total_fee'

                    },

                ],

                fixedHeader: true,

                scrollX: true,

                initComplete: function() {

                    // Apply the search

                    this.api().columns().every(function() {

                        var that = this;

                        $('input', this.footer()).on('keyup change clear', function() {

                            if (that.search() !== this.value) {

                                that

                                    .search(this.value)

                                    .draw();

                            }

                        });

                    });

                }

            });
             $('#datatable-ajax').on('click', 'button.editor_show', function(e) {

                    let id = $(this).closest('tr').find('td:eq( 0 )').text();



                    console.log(id);



                    window.location.href = '' + id;

                });



    </script>

@endsection

