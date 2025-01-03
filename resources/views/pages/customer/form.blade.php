<div class="form-group">
    <label>Name <span class="text-danger">*</span></label>
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Name', 'required']) !!}    
    <span class="form-text text-muted">Masukan nama jabatan</span>
</div>

<div class="form-group">
    <label>Phone <span class="text-danger">*</span></label>
    {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'Phone', 'required']) !!}
    <span class="form-text text-muted">Gunakan +62</span> 
</div>

<div class="form-group">
    <label>Address</label>
    {!! Form::textarea('address', null, ['class'=>'form-control', 'rows' => '3']) !!}
</div>