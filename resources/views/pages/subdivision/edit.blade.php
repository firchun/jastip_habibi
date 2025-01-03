{{-- Extends layout --}}
@extends('layout.default')

{{-- Content --}}
@section('content')


    {!! Form::model($subdivision, ['method' => 'PATCH', 'route' => ['subdivision.update', $subdivision->id], 'files' => true]) !!}
        @csrf

        <div class="card card-custom">
            <div class="card-header flex-wrap border-0 pt-6 pb-0">
                <div class="card-title">
                    <h3 class="card-label">Edit Cabang
                        <!-- <div class="text-muted pt-2 font-size-sm">Datatable initialized from HTML table</div> -->
                    </h3>
                </div>
                <div class="card-toolbar">

                    <a href="{{ url('/subdivision') }}" type="button" class="btn btn-default btn-sm">
                        <span class="fas fa-arrow-left"></span> Back
                    </a>

                    <button type="submit" class="btn btn-primary btn-sm">
                        <span class="fas fa-save"></span> Update
                    </button>
                </div>
            </div>

            <div class="card-body">
  
                @include('pages.subdivision.form')

            </div>

        </div>

    {!! Form::close() !!}

@endsection
