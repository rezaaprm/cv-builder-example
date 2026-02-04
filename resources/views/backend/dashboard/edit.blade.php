@extends('layouts.backend')
@section('nav-dashboard', 'active')
@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="callout callout-warning">
            <span class="text-dark"><i class="fa-solid fa-gauge mr-2"></i>Edit Dashboard</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card card-outline card-success">
            <div class="card-header"><span class="text-muted">Harap isi data dengan benar</span></div>
            <div class="card-body">
                <form action="{{ route('dashboard.update', $data->id_dashboard) }}" method="post" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    @include('templates.form_dashboard')
                    <div class="row mt-4">
                        <div class="col-sm-2"><a href="{{ route('dashboard.index') }}" class="btn btn-block btn-danger"><i class="fas fa-undo mr-2"></i>Kembali</a></div>
                        <div class="col-sm-2"><button type="submit" class="btn btn-block btn-success"><i class="fas fa-save mr-2"></i>Update</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection