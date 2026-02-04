@extends('layouts.backend')
@section('nav-dashboard', 'active')
@section('content')
<div class="row">
    <div class="col-sm-12">
        <div class="callout callout-danger">
            <span class="text-dark"><i class="fa-solid fa-gauge mr-2"></i>Hapus Dashboard</span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-sm-12">
        <div class="card card-outline card-danger">
            <div class="card-header"><span class="text-danger fw-bold">Apakah Anda yakin ingin menghapus data ini?</span></div>
            <div class="card-body">
                <form action="{{ route('dashboard.destroy', $data->id_dashboard) }}" method="post">
                    @csrf
                    @method('DELETE')

                    <div class="alert alert-warning">
                        <p>Data berikut akan dihapus secara permanen:</p>
                        <ul>
                            <li><strong>Deskripsi:</strong> {{ Str::limit($data->dashboard, 100) }}</li>
                        </ul>
                    </div>

                    <div class="row mt-4">
                        <div class="col-sm-2"><a href="{{ route('dashboard.index') }}" class="btn btn-block btn-secondary">Batal</a></div>
                        <div class="col-sm-2"><button type="submit" class="btn btn-block btn-danger"><i class="fas fa-trash mr-2"></i>Hapus Sekarang</button></div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection