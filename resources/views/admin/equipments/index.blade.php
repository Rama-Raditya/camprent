@extends('layouts.app')

@section('title', 'Manajemen Peralatan')

@section('content')
<div class="container-fluid">
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Manajemen Peralatan</h1>
        <a href="{{ route('admin.equipments.create') }}" class="d-none d-sm-inline-block btn btn-sm btn-primary shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Peralatan
        </a>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>Gambar</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Harga/Hari</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($equipments as $equipment)
                        <tr>
                            <td>
                                @if($equipment->image)
                                    <img src="{{ Storage::url('public/equipments/' . $equipment->image) }}" alt="{{ $equipment->name }}" class="img-thumbnail" style="max-width: 80px; max-height: 80px;">
                                @else
                                    <span class="text-muted">No Image</span>
                                @endif
                            </td>
                            <td>{{ $equipment->name }}</td>
                            <td>{{ $equipment->category->name }}</td>
                            <td>Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}</td>
                            <td>{{ $equipment->stock }}</td>
                            <td>
                                @if($equipment->is_available)
                                    <span class="badge badge-success">Tersedia</span>
                                @else
                                    <span class="badge badge-secondary">Tidak Tersedia</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.equipments.edit', $equipment) }}" class="btn btn-sm btn-info"><i class="fas fa-edit"></i></a>
                                <form method="POST" action="{{ route('admin.equipments.destroy', $equipment) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection