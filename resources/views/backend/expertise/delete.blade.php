@extends('layouts.backend')
@section('nav-dashboard', 'active')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="callout callout-danger">
            <span class="text-dark">
                <i class="fa-solid fa-trash mr-2"></i>Konfirmasi Hapus Keahlian
            </span>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-danger shadow">
            <div class="card-header">
                <h3 class="card-title text-bold text-danger">Apakah Anda yakin?</h3>
            </div>

            <form action="{{ route('expertise.destroy', $data->id_expertise) }}" method="POST">
                @csrf
                @method('DELETE')

                <div class="card-body">
                    <div class="alert alert-warning">
                        <h5><i class="icon fas fa-exclamation-triangle"></i> Peringatan!</h5>
                        Data keahlian <strong>{{ $data->skill_name }}</strong> dengan tingkat <strong>{{ $data->level }}/5</strong> akan dihapus secara permanen dari daftar CV Anda.
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-2">
                            <a href="{{ route('dashboard.index') }}" class="btn btn-block btn-secondary">
                                <i class="fas fa-undo mr-2"></i>Batal
                            </a>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-block btn-danger">
                                <i class="fas fa-trash mr-2"></i>Ya, Hapus
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection