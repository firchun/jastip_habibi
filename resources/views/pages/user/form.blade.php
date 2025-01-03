<div class="form-group">
    <label>Name <span class="text-danger">*</span></label>
    {!! Form::text('name', null, ['class' => 'form-control', 'placeholder' => 'Name', 'required']) !!}
    <span class="form-text text-muted">Masukan nama lengkap</span>
</div>

<div class="form-group">
    <label>Email <span class="text-danger">*</span></label>
    {!! Form::email('email', null, ['class' => 'form-control', 'placeholder' => 'Email', 'required']) !!}
    <span class="form-text text-muted">We'll never share your email with anyone else.</span>
</div>

<div class="form-group row">
    <label class="col-3">Cabang <span class="text-danger">*</span></label>
    <div class="col-9">
        {!! Form::select('subdivision_id', $subdivisions, null, ['class' => 'form-control form-control-solid']) !!}
    </div>
</div>

<div class="form-group">
    <label>Phone <span class="text-danger">*</span></label>
    {!! Form::text('phone', null, ['class' => 'form-control', 'placeholder' => 'Phone']) !!}
</div>

<div class="form-group">
    <label>Address</label>
    {!! Form::textarea('address', null, ['class' => 'form-control', 'rows' => '3']) !!}
</div>

<div class="form-group">
    <label>Role</label>
    {!! Form::select(
        'role',
        ['1' => 'Administrator', '3' => 'Admin', '2' => 'Operator', '5' => 'Kurir', '4' => 'Disable User'],
        null,
        ['class' => 'form-control', 'id' => 'role'],
    ) !!}
</div>

<div class="image-input image-input-outline" id="kt_image_1">

    @if (isset($user))
        <div class="image-input-wrapper"
            style="background-image: url({{ URL::to('/') }}/img/user/{{ $user->avatar }})"></div>
    @else
        <div class="image-input-wrapper" style="background-image: url({{ URL::to('/') }}/img/user/default.jpg)"></div>
    @endif

    <label class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="change"
        data-toggle="tooltip" title="" data-original-title="Change avatar">
        <i class="fa fa-pen icon-sm text-muted"></i>

        {!! Form::file('avatar', null, ['accept' => '.png, .jpg, .jpeg']) !!}

        <input type="hidden" name="profile_avatar_remove" />
    </label>

    <span class="btn btn-xs btn-icon btn-circle btn-white btn-hover-text-primary btn-shadow" data-action="cancel"
        data-toggle="tooltip" title="Cancel avatar">
        <i class="ki ki-bold-close icon-xs text-muted"></i>
    </span>
</div>
