   
    <!-- Modal-->
    <div class="modal fade" id="customerModal" tabindex="-1" role="dialog" aria-labelledby="customerModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Pelanggan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                    <table class="table table-bordered table-hover" id="datatable-customer" width="100%">
                        <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Phone</th>
                            <th>Address</th>
                            <th>Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        
                        </tbody>
                    </table>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                </div>
            </div>

        </div>
    </div>


    <!-- Modal-->
    <div class="modal fade" id="customerAddModal" tabindex="-1" role="dialog" aria-labelledby="customerAddModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content" style="background-color:#cce5ff;">
                <div class="modal-header">
                    <h5 class="modal-title" id="addModalLabel">Pelanggan</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <i aria-hidden="true" class="ki ki-close"></i>
                    </button>
                </div>
                <div class="modal-body">

                <form>
                    <div class="form-group">
                        <label>Nama <span class="text-danger">*</span></label>
                        {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Name', 'id' => 'txt_add_customer_name']) !!}    
                    </div>

                    <div class="form-group">
                        <label>Telepon <span class="text-danger">*</span></label>
                        {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'Phone', 'id' => 'txt_add_customer_phone']) !!}   
                        <span class="form-text text-muted">Gunakan +62</span> 
                    </div>

                    <div class="form-group">
                        <label>Alamat</label>
                        {!! Form::textarea('address', null, ['class'=>'form-control', 'rows' => '3', 'id' => 'txt_add_customer_address']) !!}
                    </div>
                </form>

                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light-primary font-weight-bold" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary font-weight-bold" id="save_customer">Simpan Pelanggan</button>
                    <div class="spinner-border spinner-border-sm add-customer-loading" role="status">
                        <span class="sr-only">Loading...</span>
                    </div>
                </div>
            </div>

        </div>
    </div>