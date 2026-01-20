@extends('layouts.app')

@section('title', 'Konfirmasi Penyewaan')

@section('content')
<!-- Breadcrumb -->
<nav class="flex mb-6" aria-label="Breadcrumb">
    <ol class="inline-flex items-center space-x-1 md:space-x-3">
        <li class="inline-flex items-center">
            <a href="{{ route('home') }}" class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-emerald-600">
                <i data-lucide="home" class="w-4 h-4 mr-2"></i>
                Beranda
            </a>
        </li>
        <li>
            <div class="flex items-center">
                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                <a href="{{ route('equipments.show', $equipment) }}" class="ml-1 text-sm font-medium text-gray-700 hover:text-emerald-600 md:ml-2">{{ $equipment->name }}</a>
            </div>
        </li>
        <li>
            <div class="flex items-center">
                <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Konfirmasi</span>
            </div>
        </li>
    </ol>
</nav>

<div class="max-w-5xl mx-auto">
    <h1 class="text-3xl font-bold text-slate-800 mb-8">Konfirmasi Penyewaan</h1>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Ringkasan Penyewaan -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Detail Peralatan -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
                <div class="flex">
                    <div class="w-48 h-48 bg-slate-100 flex-shrink-0">
                        <img src="{{ $equipment->image_url }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                    </div>
                    <div class="p-6 flex-grow">
                        <div class="mb-2">
                            <span class="bg-emerald-100 text-emerald-800 text-xs font-semibold px-2.5 py-0.5 rounded">
                                {{ $equipment->category->name }}
                            </span>
                        </div>
                        <h2 class="text-2xl font-bold text-slate-800 mb-3">{{ $equipment->name }}</h2>
                        <p class="text-slate-600 text-sm leading-relaxed">{{ $equipment->description }}</p>
                    </div>
                </div>
            </div>

            <!-- Rincian Biaya -->
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                <h3 class="text-xl font-bold text-slate-800 mb-4 flex items-center">
                    <i data-lucide="receipt" class="w-5 h-5 mr-2 text-emerald-600"></i>
                    Rincian Biaya
                </h3>
                <dl class="space-y-3">
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-slate-600">Harga Sewa / Hari</dt>
                        <dd class="text-sm font-semibold text-slate-800">Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-slate-600">Jumlah</dt>
                        <dd class="text-sm font-semibold text-slate-800">{{ $quantity }} unit</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-slate-600">Durasi Sewa</dt>
                        <dd class="text-sm font-semibold text-slate-800">{{ $days }} hari</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-slate-600">Tanggal Sewa</dt>
                        <dd class="text-sm font-semibold text-slate-800">{{ \Carbon\Carbon::parse($startDate)->format('d M Y') }} - {{ \Carbon\Carbon::parse($endDate)->format('d M Y') }}</dd>
                    </div>
                    <div class="border-t pt-3 flex justify-between">
                        <dt class="text-base font-medium text-slate-700">Total Harga Sewa</dt>
                        <dd class="text-base font-bold text-emerald-600">Rp {{ number_format($totalPrice, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex justify-between">
                        <dt class="text-sm font-medium text-slate-600">Jaminan (Deposit)</dt>
                        <dd class="text-sm font-semibold text-slate-800">Rp {{ number_format($securityDeposit, 0, ',', '.') }}</dd>
                    </div>
                    <div class="border-t pt-3 flex justify-between">
                        <dt class="text-lg font-bold text-slate-800">Total Pembayaran</dt>
                        <dd class="text-lg font-bold text-emerald-600">Rp {{ number_format($totalPrice + $securityDeposit, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>
        </div>

        <!-- Form Konfirmasi -->
        <div class="lg:col-span-1">
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6 sticky top-24">
                <h3 class="text-xl font-bold text-slate-800 mb-4">Informasi Penyewa</h3>
                
                <!-- Status KTP -->
                <div class="mb-6 p-4 rounded-lg @if(Auth::user()->ktp_verified) bg-green-50 border border-green-200 @else bg-yellow-50 border border-yellow-200 @endif">
                    <div class="flex items-start">
                        <div class="flex-shrink-0">
                            @if(Auth::user()->ktp_verified)
                                <i data-lucide="shield-check" class="w-5 h-5 text-green-600"></i>
                            @else
                                <i data-lucide="alert-triangle" class="w-5 h-5 text-yellow-600"></i>
                            @endif
                        </div>
                        <div class="ml-3">
                            <h4 class="text-sm font-medium @if(Auth::user()->ktp_verified) text-green-800 @else text-yellow-800 @endif">
                                Verifikasi KTP
                            </h4>
                            <div class="mt-2 text-sm @if(Auth::user()->ktp_verified) text-green-700 @else text-yellow-700 @endif">
                                @if(Auth::user()->ktp_verified)
                                    KTP Anda telah diverifikasi. Anda dapat melanjutkan penyewaan.
                                @else
                                    KTP Anda belum diverifikasi. Silakan upload KTP di halaman profil untuk melanjutkan.
                                    <a href="{{ route('profile.edit') }}" class="font-medium underline">Upload Sekarang</a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Form Submit -->
                <form action="{{ route('rentals.store') }}" method="POST" class="space-y-4">
                    @csrf
                    <!-- Hidden Fields -->
                    <input type="hidden" name="equipment_id" value="{{ $equipment->id }}">
                    <input type="hidden" name="start_date" value="{{ $startDate }}">
                    <input type="hidden" name="end_date" value="{{ $endDate }}">
                    <input type="hidden" name="quantity" value="{{ $quantity }}">

                    <!-- Catatan -->
                    <div>
                        <label for="notes" class="block text-sm font-medium text-slate-700 mb-2">Catatan (Opsional)</label>
                        <textarea name="notes" id="notes" rows="3" class="block w-full px-3 py-2 border border-slate-300 rounded-lg shadow-sm focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm" placeholder="Berikan catatan khusus jika ada..."></textarea>
                    </div>

                    <!-- Syarat dan Ketentuan -->
                    <div class="flex items-start">
                        <input id="terms" name="terms" type="checkbox" required class="h-4 w-4 rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                        <div class="ml-3 text-sm">
                            <label for="terms" class="font-medium text-gray-700">
                                Saya menyetujui <a href="#" class="text-emerald-600 hover:text-emerald-500">syarat dan ketentuan</a> yang berlaku.
                            </label>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="space-y-3">
                        @if(Auth::user()->ktp_verified)
                            <button type="submit" class="w-full bg-emerald-600 text-white py-3 px-4 rounded-lg font-semibold hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition flex items-center justify-center">
                                <i data-lucide="credit-card" class="w-5 h-5 mr-2"></i>
                                Lanjut ke Pembayaran
                            </button>
                        @else
                            <button type="button" disabled class="w-full bg-gray-400 text-white py-3 px-4 rounded-lg font-semibold cursor-not-allowed flex items-center justify-center">
                                <i data-lucide="lock" class="w-5 h-5 mr-2"></i>
                                Belum Dapat Melanjutkan
                            </button>
                        @endif
                        
                        <a href="{{ route('equipments.show', $equipment) }}" class="block w-full text-center border border-slate-300 text-slate-700 py-3 px-4 rounded-lg font-medium hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                            Kembali
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });
</script>
@endsection