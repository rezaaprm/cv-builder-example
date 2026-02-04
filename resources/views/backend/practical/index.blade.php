@extends('layouts.backend')
@section('nav-practical', 'active')
@section('content')

<div class="row">
    <div class="col-sm-12">
        <div class="callout callout-info">
            <span class="text-dark">
                <i class="fa-solid fa-book mr-2"></i>Practical
            </span>
        </div>
        {{-- Callout --}}
    </div>
    {{-- Col --}}
</div>
{{-- Row --}}

<div class="row">
    <div class="col-sm-12">
        <div class="card card-outline card-info">
            <div class="card-header">
                <a href="{{ route('practical.create') }}" class="btn btn-success">Tambah Data</a>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Aksi</th>
                                <th>Practical</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            <tr>
                                <td class="text-nowrap">{{ number_format($loop->iteration) }}</td>
                                <td class="text-nowrap">
                                    <a href="{{ route('practical.edit', $item->id_practical) }}"
                                        class=" btn btn-sm btn-warning"><i class="fa-solid fa-edit"></i></a>
                                    <a href="{{ route('practical.confirmDelete', $item->id_practical) }}"
                                        class=" btn btn-sm btn-danger"><i class="fa-solid fa-trash"></i></a>
                                </td>
                                <td>{{ $item->practical ?? '-' }}</td>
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