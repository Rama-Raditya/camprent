@extends('layouts.admin')

@section('title', 'Detail User: ' . $user->name)

@section('content')
<div class="container-fluid">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="h3 mb-0 text-gray-800">Detail User</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- User Info Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Informasi Pengguna</h6>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-sm btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama:</strong> {{ $user->name }}</p>
                            <p><strong>Email:</strong> {{ $user->email }}</p>
                            <p><strong>Telepon:</strong> {{ $user->phone ?? '-' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Alamat:</strong> {{ $user->address ?? '-' }}</p>
                            <p><strong>Tanggal Bergabung:</strong> {{ $user->created_at->format('d M Y') }}</p>
                            <p><strong>Status KTP:</strong>
                                @if($user->ktp_verified)
                                    <span class="badge badge-success">Terverifikasi</span>
                                @else
                                    <span class="badge badge-warning">Belum Diverifikasi</span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- User Rentals -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Riwayat Penyewaan</h6>
                </div>
                <div class="card-body">
                    @if($user->rentals->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-bordered" width="100%" cellspacing="0">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Peralatan</th>
                                        <th>Tanggal</th>
                                        <th>Total</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->rentals as $rental)
                                    <tr>
                                        <td>{{ $rental->id }}</td>
                                        <td>{{ $rental->equipment->name }}</td>
                                        <td>{{ $rental->start_date->format('d/m/Y') }} - {{ $rental->end_date->format('d/m/Y') }}</td>
                                        <td>Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                        <td>
                                            <span class="badge badge-{{ $rental->status === 'completed' ? 'success' : ($rental->status === 'cancelled' ? 'danger' : 'primary') }}">
                                                {{ ucfirst(str_replace('_', ' ', $rental->status)) }}
                                            </span>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p>Pengguna ini belum pernah melakukan penyewaan.</p>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- KTP Verification Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Verifikasi KTP</h6>
                </div>
                <div class="card-body text-center">
                    @if($user->ktp_image)
                        <img src="{{ Storage::url('public/ktp/' . $user->ktp_image) }}" alt="KTP Image" class="img-fluid mb-3" style="max-height: 300px;">
                        
                        @if($user->ktp_verified)
                            <p class="text-success"><i class="fas fa-check-circle"></i> KTP telah diverifikasi.</p>
                            <form method="POST" action="{{ route('admin.users.reject-ktp', $user) }}" onsubmit="return confirm('Apakah Anda yakin ingin menolak verifikasi KTP ini?')">
                                @csrf
                                <button type="submit" class="btn btn-warning btn-sm">Tolak Verifikasi</button>
                            </form>
                        @else
                            <p class="text-warning"><i class="fas fa-exclamation-triangle"></i> Menunggu verifikasi.</p>
                            <div class="d-flex justify-content-center gap-2">
                                <form method="POST" action="{{ route('admin.users.verify-ktp', $user) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-success btn-sm">Verifikasi</button>
                                </form>
                                <form method="POST" action="{{ route('admin.users.reject-ktp', $user) }}" onsubmit="return confirm('Ini akan menghapus gambar KTP. Lanjutkan?')">
                                    @csrf
                                    <button type="submit" class="btn btn-danger btn-sm">Tolak & Hapus</button>
                                </form>
                            </div>
                        @endif
                    @else
                        <p class="text-muted">Pengguna belum mengupload foto KTP.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection