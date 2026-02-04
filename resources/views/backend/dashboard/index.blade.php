@extends('layouts.backend')
@section('nav-dashboard', 'active')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="callout callout-info">
            <span class="text-dark">
                <i class="fa-solid fa-gauge mr-2"></i>Main Dashboard & Expertise
            </span>
        </div>
    </div>
</div>

{{-- BAGIAN 1: TABEL PROFIL UTAMA --}}
<div class="row">
    <div class="col-sm-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title text-bold">Profil Utama</h3>
                <div class="card-tools">
                    <a href="{{ route('dashboard.create') }}" class="btn btn-success btn-sm">Tambah/Atur Profil</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px">No</th>
                                <th style="width: 100px">Aksi</th>
                                <th style="width: 150px">Foto</th>
                                <th>Profil & Kontak</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td class="text-nowrap">{{ number_format($loop->iteration) }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('dashboard.edit', $item->id_dashboard) }}"
                                        class=" btn btn-sm btn-warning"><i class="fa-solid fa-edit"></i></a>
                                    <a href="{{ route('dashboard.confirmDelete', $item->id_dashboard) }}"
                                        class=" btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
                                </td>
                                <td class="text-center">
                                    @if($item->foto)
                                    <img src="{{ asset('storage/' . $item->foto) }}" class="img-thumbnail" style="width: 80px; height: 80px; object-fit: cover;">
                                    @else
                                    <span class="text-muted">No Photo</span>
                                    @endif
                                </td>
                                <td>
                                    <strong>{{ $item->dashboard ?? '-' }}</strong><br>
                                    <small class="text-muted">
                                        <i class="fas fa-map-marker-alt"></i> {{ $item->location ?? '-' }} |
                                        <i class="fas fa-phone"></i> {{ $item->phone ?? '-' }} |
                                        <i class="fas fa-envelope"></i> {{ $item->email ?? '-' }}
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- BAGIAN 2: TABEL EXPERTISE --}}
<div class="row">
    <div class="col-sm-12">
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title text-bold">Daftar Keahlian (Expertise)</h3>
                <div class="card-tools">
                    <a href="{{ route('expertise.create') }}" class="btn btn-success btn-sm">Tambah Keahlian</a>
                </div>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th style="width: 50px">No</th>
                                <th style="width: 100px">Aksi</th>
                                <th>Nama Keahlian</th>
                                <th>Tingkat (Bulatan)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($expertises as $exp)
                            <tr>
                                <td class="text-nowrap">{{ number_format($loop->iteration) }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('expertise.edit', $exp->id_expertise) }}"
                                        class=" btn btn-sm btn-warning"><i class="fa-solid fa-edit"></i></a>
                                    <a href="{{ route('expertise.confirmDelete', $exp->id_expertise) }}"
                                        class=" btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
                                </td>
                                <td>{{ $exp->skill_name }}</td>
                                <td>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <i class="{{ $i <= $exp->level ? 'fa-solid' : 'fa-regular' }} fa-circle fa-xs"></i>
                                        @endfor
                                        <span class="ml-2 small">({{ $exp->level }}/5)</span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection