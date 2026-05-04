<div class="form-group">
    <label>Name <span class="text-danger">*</span></label>
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Name', 'required']) !!}    
    <span class="form-text text-muted">Masukan nama jabatan</span>
</div>

<div class="form-group">
    <label>Type</label>
    {!! Form::select('type', ['1' => 'Udara', '2' => 'Laut', '3' => 'Darat'], null, ['class' => 'form-control', 'id' => 'type']) !!}
</div>

<div class="form-group">
    <label>Phone <span class="text-danger">*</span></label>
    {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'Phone', 'required']) !!}
</div>

<div class="form-group">
    <label>Description</label>
    {!! Form::textarea('description', null, ['class'=>'form-control', 'rows' => '3']) !!}
</div>