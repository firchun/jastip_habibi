{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')
    <div class="card card-custom">
        <div class="card-header flex-wrap border-0 pt-6 pb-0">
            <div class="card-title">
                <h3 class="card-label">Karyawan
                    <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                </h3>
            </div>
            <div class="card-toolbar">

                <!--begin::Button-->
                <a href="#" class="btn btn-primary font-weight-bolder" data-toggle="modal" data-target="#addModal">
                    <span class="svg-icon svg-icon-md">
                        <!--begin::Svg Icon | path:assets/media/svg/icons/Design/Flatten.svg-->
                        <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24"
                            version="1.1">
                            <g stroke="none" stroke-width="1" fill="none" fill-rule="evenodd">
                                <rect x="0" y="0" width="24" height="24" />
                                <circle fill="#000000" cx="9" cy="15" r="6" />
                                <path
                                    d="M8.8012943,7.00241953 C9.83837775,5.20768121 11.7781543,4 14,4 C17.3137085,4 20,6.6862915 20,10 C20,12.2218457 18.7923188,14.1616223 16.9975805,15.1987057 C16.9991904,15.1326658 17,15.0664274 17,15 C17,10.581722 13.418278,7 9,7 C8.93357256,7 8.86733422,7.00080962 8.8012943,7.00241953 Z"
                                    fill="#000000" opacity="0.3" />
                            </g>
                        </svg>
                        <!--end::Svg Icon-->
                    </span>Tambah</a>
                <!--end::Button-->
            </div>
        </div>

        <div class="card-body">

            <table class="table table-bordered table-hover" id="datatable-ajax">
                <thead>
                    <tr>
                        <th>#</th>
                        <th></th>
                        <th>Name</th>
                        <th>Cabang</th>
                        <th>Phone</th>
                        <th>Actions</th>
                    </tr>
                </thead>


                <tbody>

                </tbody>
            </table>

        </div>

    </div>






    <!-- Modal-->
    <div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="addModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-scrollable" role="document">

            <form method="POST" action="{{ route('user.store') }}" enctype="multipart/form-data">
                @csrf

                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="addModalLabel">Add Employee</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <i aria-hidden="true" class="ki ki-close"></i>
                        </button>
                    </div>
                    <div class="modal-body">

                        @include('pages.user.form')

                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light-primary font-weight-bold"
                            data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary font-weight-bold">Save</button>
                    </div>
                </div>

            </form>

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
        console.log('Test...');

        var table = $('#datatable-ajax').DataTable({
            processing: true,
            serverSide: true,
            ajax: 'user/datatable',
            columns: [{
                    data: 'id',
                    name: 'id'
                },
                {
                    data: 'image',
                    render: function(data, type, row) {

                        let avatar = row.avatar;
                        if (row.avatar == null) {
                            avatar = 'default.jpg';
                        }

                        return '<img class="custom-img-thumbnail" src="{{ url('/') }}/img/user/' +
                            avatar + '" height="50" />';
                    }
                },
                {
                    data: 'name',
                    render: function(data, type, row) {
                        return '<strong>' + row.name + '</strong><br>' + row.email + '';
                    }
                },
                {
                    data: 'subdivision.name',
                    render: function(data, type, row) {

                        let role = row.role;

                        switch (row.role) {
                            case '1':
                                role = 'Administrator';
                                break;
                            case '2':
                                role = 'Operator';
                                break;
                            case '3':
                                role = 'Admin Cabang';
                                break;
                            default:
                                role = '-';
                        }

                        return row.subdivision.name + '<br/><strong>' + role + '</strong>';
                    }
                },
                {
                    data: 'phone',
                    name: 'phone'
                },
                {
                    data: null,
                    className: "center",
                    defaultContent: `
                    <a href="#" class="btn btn-sm btn-clean btn-icon editor_view"><i class="la la-edit"></i></a> 
                    <a href="#" class="btn btn-sm btn-clean btn-icon editor_show"><i class="la la-eye"></i></a>
                    <a href="" class="btn btn-sm btn-clean btn-icon editor_remove" ><i class="la la-trash"></i></a>
                    `
                }
            ],
            fixedHeader: true,
            scrollX: true,
        });


        // edit  record
        $('#datatable-ajax').on('click', 'a.editor_view', function(e) {
            let id = $(this).closest('tr').find('td:eq( 0 )').text();

            window.location.href = 'user/' + id + '/edit';
        });

        // view record
        $('#datatable-ajax').on('click', 'a.editor_show', function(e) {
            let id = $(this).closest('tr').find('td:eq( 0 )').text();

            console.log(id);

            window.location.href = 'user/' + id;
        });


        $('#datatable-ajax').on('click', 'a.editor_remove', function(e) {

            e.preventDefault(); // <--- prevent form from submitting

            var id = $(this).closest('tr').find('td:eq( 0 )').text();
            var token = $("meta[name='csrf-token']").attr("content");

            Swal.fire({
                title: "Are you sure?",
                text: "You will not be able to recover this imaginary file!",
                icon: "warning",
                buttons: [
                    'No, cancel it!',
                    'Yes, I am sure!'
                ],
                dangerMode: true,

            }).then(function(isConfirm) {
                if (isConfirm.value) {


                    $.ajax({
                        url: "user/" + id,
                        type: 'POST',
                        data: {
                            _method: 'delete',
                            _token: "{{ csrf_token() }}"
                        },
                        success: function() {
                            Swal.fire("Deleted", "Data sudah di hapus", "success");

                            table.ajax.reload();
                        }
                    });

                } else {
                    // swal("Cancelled", "Your imaginary file is safe :)", "error");
                }
            })




        });






        var avatar1 = new KTImageInput('kt_image_1');
    </script>
@endsection
