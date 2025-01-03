


<script>

        
        $(function() {
            summary();
        });

        function getById(id) {
            
            resetForm();

            // loading
            $('.add-loading').addClass('active');
            $('.item-unit-hidden').removeClass('hidden');

            /**
             * get by id with orders
             */

            $.getJSON( "{{ url("/") }}/carton/get-by-id-api/"+id, function( data ) {

                $('#txt_id').val(data['data']['id']);
                $('#txt_name').val(data['data']['name']);
                $('#select_transportation_id').val(data['data']['transportation_id']);
                $('#select_type').val(data['data']['type']);
                $('#select_subdivision_id_from').val(data['data']['subdivision_id_from']);
                $('#select_subdivision_id').val(data['data']['subdivision_id']);
                $('#txt_date').val(data['data']['date']);
                $('#txt_weight').val(data['data']['weight']);
                $('#txt_description').val(data['data']['description']);
                $('#txt_date_estimation').val(data['data']['date_estimation']);
                $('#input_foto1').val(data['data']['foto']);

                // if(data['data']['date_delivery'] != null && data['data']['date_delivery'] != '') {
                //     $('#txt_date_delivery').prop('checked', true);
                // }
                $('#txt_date_delivery').val(data['data']['date_delivery']);

                // if(data['data']['date_reached'] != null && data['data']['date_reached'] != '') {
                //     $('#txt_date_reached').prop('checked', true);
                // }
                $('#txt_date_reached').val(data['data']['date_reached']);

                if(data['data']['date_ready'] != null && data['data']['date_ready'] != '') {
                    $('#txt_date_ready').prop('checked', true);
                }


                if(data['data']['type'] == 2) {
                    // $('.item-unit-hidden').addClass('hidden');
                    $('.item-unit-hidden-tujuan').addClass('hidden');
                }

                /**
                 * 
                 */
                var items = [];

                $.each( data['data']['order_cartons'], function( key, val ) {
                    items.push( `
                        <tr>
                            <td>${val.id}</td>
                            <td>${val.date}</td>
                            <td><strong>${val.customer.name}</strong><br/>${val.customer.phone}</td>
                            <td>${val.postal_fee}</td>
                            <td>${val.weight}</td>
                            <td><i class="la la-trash" onclick="deleteOrder(this)"></i></td>
                        </tr>
                    ` );
                });

                $('#table-list-order tbody').html('').append(items);

                $('.add-loading').removeClass('active');
            });

            $('#save').html('Update');
            
            // check first if user is user destination
            // $('.item-unit-hidden-create').removeClass('hidden');

            $('#addModal').modal('show');
        }

        function removeById(id) {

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
            showCancelButton: true,
            }).then(function(isConfirm) {
                if (isConfirm.value) {
                    
                    $.ajax(
                    {
                        url: "{{ url("/") }}/carton/"+id,
                        type: 'POST',
                        data: {
                            _method: 'delete',
                            _token : "{{ csrf_token() }}"
                        },
                        success: function (){
                            Swal.fire("Deleted", "Data sudah di hapus", "success");

                            // table.ajax.reload();
                            getCartons();
                            summary();

                            // table_order.ajax.reload();
                        }
                    });
                    
                } else {
                    // swal("Cancelled", "Your imaginary file is safe :)", "error");
                }
            });
        }





        // get transportation
        $.getJSON( "{{ url("/") }}/transportation/all", function( data ) {

            var items = [];

            $.each( data['data'], function( key, val ) {
                items.push( "<option value='" + val.id + "'>" + val.name + "</option>" );
            });

            $('#select_transportation_id').html('').append(items);

        });

        // get subdivision
        $.getJSON("{{ url('/') }}/subdivision/all", function(data) {
    
            var items = [];
    
            $.each(data['data'], function(key, val) {
                items.push("<option value='" + val.id + "'>" + val.name + "</option>");
            });
    
            $('#select_subdivision_id').html('').append(items);
    
            
           
    
        });
    
    
        // get subdivision from
        $.getJSON("{{ url('/') }}/subdivision/from", function(data) {
            var options = '<option value="">-- Select --</option>'; // Opsi default
            // Iterasi melalui data dan tambahkan opsi untuk setiap item
            $.each(data.data, function(index, item) {
                options += '<option value="' + item.id + '">' + item.name + '</option>';
            });
            // Masukkan opsi ke dalam dropdown
            $('#select_subdivision_id_from').html(options);
    
            // Set nilai default ke array pertama dalam data JSON
             if (data.data.length > 0)  {
                var defaultId = data.data[0].id;
                $('#select_subdivision_id_from').val(defaultId);
            }
        });





        /**
         * -------------------------------------
         * Save Carton..
         * -------------------------------------
         */
        $('#save').click(function() {

            $('.add-save-loading').addClass('active');
            $('#submit').attr("disabled", true);

            var id = $('#txt_id').val();
            var name = $('#txt_name').val();
            var transportation_id = $('#select_transportation_id').val();
            var type = $('#select_type').val();
            var subdivision_id_from = $('#select_subdivision_id_from').val();
            var subdivision_id = $('#select_subdivision_id').val();
            var date = $('#txt_date').val();
            var weight = $('#txt_weight').val();
            var description = $('#txt_description').val();
            var date_estimation = $('#txt_date_estimation').val();
            var input_foto1 = $('#input_foto1').val();
            
            /**
             * 
             */
            var date_delivery = $('#txt_date_delivery').val();
            var date_reached = $('#txt_date_reached').val();

            // var date_delivery = null;
            // var date_reached = null;
            var date_ready = null;

            // if ($('#txt_date_delivery').is(":checked")) {
            //     date_delivery = true;
            // }

            // if ($('#txt_date_reached').is(":checked")) {
            //     date_reached = true;
            // }

            if ($('#txt_date_ready').is(":checked")) {
                date_ready = true;
            }

            /**
             * 
             */

            var orders = [];

            var listOrders = $("#table-list-order tbody tr");

            listOrders.each(function(idx, item) {

                var val = $(item);

                var id = val.find('td:eq( 0 )').text();

                // and the rest of your code
                orders.push(id);
            });





            var url = '';
            var message = '';

            if(id > 0 && $('#save').text() == 'Update') {

                // Update...

                url = '{{ url("/") }}/carton/update-api/'+id;
                message = 'Data berhasil di update';

            } else {

                // Save...

                url = '{{ url("/") }}/carton/store-api';
                message = 'Data berhasil di tambah';
            }
            

            $.post( url, 
                { 
                    name: name,
                    transportation_id: transportation_id,
                    type: type,
                    subdivision_id_from: subdivision_id_from,
                    subdivision_id: subdivision_id,
                    date: date,
                    weight: weight,
                    description: description,
                    date_estimation: date_estimation,
                    date_delivery: date_delivery,
                    date_reached: date_reached,
                    date_ready: date_ready,
                    orders: orders,
                    input_foto1: input_foto1,
                    _token: "{{ csrf_token() }}"
                })
                .done(function( data ) {

                    $('.add-save-loading').removeClass('active');
                    $('#submit').attr("disabled", false);

                    if(data['success'] == true) {
                        
                        Swal.fire("Save", message, "success");
                        // table.ajax.reload();
                        getCartons();
                        
                        $("#addModal .close").click();

                        resetForm();
                        summary();

                        // table_order.ajax.reload();

                    } else {

                        Swal.fire("Save", "Proses gagal: "+data['message'], "error");
                    }
                });

        });








        /**
         * Get Order...
         * 
         */
        // getOrders();

        $('#select_transportation_id').on('change', function() {
            // getOrders();
        });

        var table_order = null;

        // function getOrders() {
        $('#orderModal').on('shown.bs.modal', function () {

        // $('#addJastip').click(function() {

            var transportation_id = $('#select_transportation_id').val() != ''? $('#select_transportation_id').val(): null;
            var type = $('#select_type').val() != ''? $('#select_type').val(): null;
            var subdivision_id = $('#select_subdivision_id').val() != ''? $('#select_subdivision_id').val(): null;

            /** Order already selected */
            var orders = [];
            var listOrders = $("#table-list-order tbody tr");
            listOrders.each(function(idx, item) {

                var val = $(item);

                var id = val.find('td:eq( 0 )').text();

                // and the rest of your code
                orders.push(id);
            });

            if(orders.length == 0) {
                orders = null;
            } else {
                orders = JSON.stringify(orders);
            }


            /** Remove */

            if ( $.fn.DataTable.isDataTable('#datatable-order') ) {
                $('#datatable-order').DataTable().destroy();
            }

            $('#datatable-order tbody').empty();




            /** Recreate */

            $('#datatable-order tfoot th').each( function (index, value) {
                var title = $(this).text();

                if(index != 0 && index != 8) // id and action
                $(this).html( '<input type="text" placeholder="Search '+title+'" />' );
            } );

            table_order = $('#datatable-order').DataTable({
                processing: true,
                // serverSide: true,
                ajax: '{{ url("/") }}/order/get-not-mapping-carton/'+transportation_id+'/'+orders+'/'+type+'/'+subdivision_id,
                order: [[ 1, "asc" ], [0, "asc"]], //or asc 
                columns: [
                    { data: 'id', name: 'id' },
                    { data: 'date', name: 'date' },
                    { data: 'customer.name', name: 'customer.name' },
                    { data: 'customer.phone', name: 'customer.phone' },
                    { data: 'postal_fee', name: 'postal_fee' },
                    { data: 'weight', name: 'weight' }
                    /*,
                    {
                        data: null,
                        className: "center",
                        defaultContent: `
                        <a href="#" class="btn btn-sm btn-clean btn-icon select_view"><i class="la la-check"></i></a> 
                        `
                    }
                    */
                ],
                fixedHeader: true,
                scrollX: true,
                initComplete: function () {
                    // Apply the search
                    this.api().columns().every( function () {
                        var that = this;
        
                        $( 'input', this.footer() ).on( 'keyup change clear', function () {
                            if ( that.search() !== this.value ) {
                                that
                                    .search( this.value )
                                    .draw();
                            }
                        } );
                    } );
                },
                scrollY: '300px',
                select: {
                    style: 'multi'
                }
            });
            // $('#container').css( 'display', 'block' );
            // table_order.columns.adjust(); // .draw();
            // table_order.columns.adjust().draw(); // datatable di dilog karna hidden

        });

                // Action
                /*
                $('#datatable-order').on('click', 'a.select_view', function (e) {
                    let id = $(this).closest('tr').find('td:eq( 0 )').text();
                    let date = $(this).closest('tr').find('td:eq( 1 )').text();
                    let pelanggan_name = $(this).closest('tr').find('td:eq( 2 )').text();
                    let pelanggan_phone = $(this).closest('tr').find('td:eq( 3 )').text();
                    let berat = $(this).closest('tr').find('td:eq( 4 )').text();
                    let harga = $(this).closest('tr').find('td:eq( 5 )').text();
                    
                    var item = `
                        <tr>
                            <td>${id}</td>
                            <td>${date}</td>
                            <td><strong>${pelanggan_name}</strong><br/>${pelanggan_phone}</td>
                            <td>${berat}</td>
                            <td>${harga}</td>
                            <td><i class="la la-trash" onclick="deleteOrder(this)"></i></td>
                        </tr>
                    `;

                    $('#table-list-order tbody').append(item);

                    $("#orderModal .close").click();
                });
                */

                $('#datatable-order tbody').on( 'click', 'tr', function () {
                    console.log( table_order.row( this ).data() );

                    var item = table_order.row( this ).data();


                    // check first, this click or unclick
                    var selected = false;
                    $.each(table_order.rows('.selected').data(), function(key, val) {
                        if(val.id == item.id) {
                            selected = true;
                        }
                    });

                    if(selected == false) {

                        var item = `
                            <tr id="order-id-${item.id}">
                                <td>${item.id}</td>
                                <td>${item.date}</td>
                                <td><strong>${item.customer.name}</strong><br/>${item.customer.phone}</td>
                                <td>${item.postal_fee}</td>
                                <td>${item.weight}</td>
                                <td><i class="la la-trash" onclick="deleteOrder(this)"></i></td>
                            </tr>
                        `;

                        $('#table-list-order tbody').append(item);

                    } else {

                        $(`#table-list-order #order-id-${item.id}`).remove();

                    }

                } );

        // unused
        $('#select-order').click( function () {
            
            // alert( table_order.rows('.selected').data().length +' row(s) selected' );

            $.each(table_order.rows('.selected').data(), function(key, val) {

                // check if order already on drop table ignore it

                var item = `
                        <tr id="order-id-${val.id}">
                            <td>${val.id}</td>
                            <td>${val.date}</td>
                            <td><strong>${val.customer.name}</strong><br/>${val.customer.phone}</td>
                            <td>${val.postal_fee}</td>
                            <td>${val.weight}</td>
                            <td><i class="la la-trash" onclick="deleteOrder(this)"></i></td>
                        </tr>
                    `;

                    $('#table-list-order tbody').append(item);

            });

            $("#orderModal .close").click();

        } );



            
        function deleteOrder(elmnt) {
            elmnt.parentElement.parentElement.remove();
        }







        $('#btn-add-carton').click(function() {

            resetForm();
        });
        
        function resetForm() {

            $('#txt_id').val('');
            $('#txt_name').val('');
            $('#select_transportation_id').val('');
            $('#select_type').val('');
            // $('#select_subdivision_id_from').val('');
            // $('#select_subdivision_id').val('');
            // $('#txt_date').val('');
            $('#txt_weight').val('');
            $('#txt_description').val('');
            // $('#select_type').val('');
            $('#txt_date_estimation').val('');
            $('#input_foto1').val('');

            // $('#txt_date_delivery').prop('checked', false);
            $('#txt_date_delivery').val('');
            // $('#txt_date_reached').prop('checked', false);
            $('#txt_date_reached').val('');
            $('#txt_date_ready').prop('checked', false);

            $('#table-list-order tbody').html('');

            // $('.item-unit-hidden-create').addClass('hidden');
            $('.item-unit-hidden').addClass('hidden');
            $('#save').html('Save');
        }








        



        function summary() {
            $.getJSON( "{{ url("/") }}/carton/get-summary", function( data ) {

                $('#not_send').html('').append(data['data']['not_send']);
                $('#not_reched').html('').append(data['data']['not_reched']);
                $('#not_done').html('').append(data['data']['not_done']);
            });
        }


        $('#select_type').on('change', function() {
            
            var btn_type = $('#save').text();
            var type = $('#select_type').val();

            if(type == 2 || btn_type == 'Save') {

                $('.item-unit-hidden').addClass('hidden');
                
            } else {
                $('.item-unit-hidden').removeClass('hidden');
            }







        });

</script>