@extends('layouts.backend')
@section('nav-dashboard', 'active')
@section('content')

<div class="row">
    <div class="col-md-12">
        <div class="card card-outline card-warning shadow">
            <div class="card-header">
                <h3 class="card-title text-bold"><i class="fa-solid fa-edit mr-2"></i>Edit Keahlian</h3>
            </div>

            <form action="{{ route('expertise.update', $data->id_expertise) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="card-body">
                    <div class="form-group">
                        <label for="skill_name">Nama Keahlian</label>
                        <input type="text" name="skill_name" class="form-control @error('skill_name') is-invalid @enderror"
                            id="skill_name" value="{{ old('skill_name', $data->skill_name) }}" required>
                        @error('skill_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="level">Tingkat Keahlian (1 - 5)</label>
                        <select name="level" id="level" class="form-control" required>
                            @for($i = 1; $i <= 5; $i++)
                                <option value="{{ $i }}" {{ $data->level == $i ? 'selected' : '' }}>
                                {{ $i }} - {{ $i }} Bulatan
                                </option>
                                @endfor
                        </select>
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
                                <i class="fas fa-save mr-2"></i>Update Skill
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection