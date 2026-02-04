@extends('layouts.backend')
@section('nav-dashboard', 'active')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-success shadow">
            <div class="card-header">
                <h3 class="card-title text-bold"><i class="fa-solid fa-star mr-2"></i>Tambah Keahlian Baru</h3>
            </div>

            <form action="{{ route('expertise.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    <div class="form-group">
                        <label for="skill_name">Nama Keahlian</label>
                        <input type="text" name="skill_name" class="form-control @error('skill_name') is-invalid @enderror"
                            id="skill_name" placeholder="Contoh: Microsoft Office, Web Design, dll" required>
                        @error('skill_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="level">Tingkat Keahlian (1 - 5)</label>
                        <select name="level" id="level" class="form-control" required>
                            <option value="1">1 - Sangat Dasar (1 Bulatan)</option>
                            <option value="2">2 - Dasar (2 Bulatan)</option>
                            <option value="3">3 - Menengah (3 Bulatan)</option>
                            <option value="4">4 - Mahir (4 Bulatan)</option>
                            <option value="5">5 - Ahli (5 Bulatan)</option>
                        </select>
                        <small class="text-muted">Tingkatan ini akan muncul sebagai jumlah bulatan di profil Anda.</small>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="row">
                        <div class="col-sm-2">
                            <a href="{{ route('dashboard.index') }}" class="btn btn-block btn-danger">
                                <i class="fas fa-undo mr-2"></i>Batal
                            </a>
                        </div>
                        <div class="col-sm-2">
                            <button type="submit" class="btn btn-block btn-success">
                                <i class="fas fa-save mr-2"></i>Simpan Skill
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection