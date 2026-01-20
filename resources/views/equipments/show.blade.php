@extends('layouts.app')

@section('title', $equipment->name)

@section('content')
<div class="grid md:grid-cols-2 gap-8">
    <!-- Equipment Image -->
    <div>
        <div class="bg-white rounded-lg shadow-md overflow-hidden">
            <div class="h-96 bg-slate-200">
                @if($equipment->image)
                    <img src="{{ Storage::url('public/equipments/' . $equipment->image) }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                @else
                    <div class="w-full h-full flex items-center justify-center">
                        <i data-lucide="package" class="w-24 h-24 text-slate-400"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Equipment Details -->
    <div>
        <div class="bg-white p-6 rounded-lg shadow-md">
            <div class="mb-4">
                <span class="bg-emerald-100 text-emerald-800 text-xs font-medium px-2.5 py-0.5 rounded">
                    {{ $equipment->category->name }}
                </span>
            </div>
            
            <h1 class="text-3xl font-bold text-slate-800 mb-4">{{ $equipment->name }}</h1>
            
            <div class="mb-6">
                <p class="text-2xl font-semibold text-emerald-600">Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }} <span class="text-sm font-normal text-slate-600">/hari</span></p>
                <p class="text-sm text-slate-600 mt-1">Stok tersedia: {{ $equipment->stock }} unit</p>
            </div>
            
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-2">Deskripsi</h3>
                <p class="text-slate-600">{{ $equipment->description }}</p>
            </div>
            
            <div class="mb-6">
                <h3 class="text-lg font-semibold text-slate-800 mb-2">Informasi</h3>
                <ul class="space-y-2 text-slate-600">
                    <li class="flex items-center">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 mr-2"></i>
                        Kondisi: Baru / Terawat
                    </li>
                    <li class="flex items-center">
                        <i data-lucide="check-circle" class="w-4 h-4 text-emerald-600 mr-2"></i>
                        Cocok untuk: {{ $equipment->category->description }}
                    </li>
                </ul>
            </div>
            
            @auth
                <form action="{{ route('rentals.create', $equipment) }}" method="GET" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Mulai</label>
                        <input type="date" name="start_date" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Tanggal Selesai</label>
                        <input type="date" name="end_date" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-1">Jumlah</label>
                        <input type="number" name="quantity" value="1" min="1" max="{{ $equipment->stock }}" required class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500">
                    </div>
                    <button type="submit" class="w-full bg-emerald-600 text-white py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">
                        Sewa Sekarang
                    </button>
                </form>
            @else
                <div class="bg-slate-100 p-4 rounded-lg text-center">
                    <p class="text-slate-600 mb-4">Silakan login terlebih dahulu untuk menyewa peralatan ini.</p>
                    <a href="{{ route('login') }}" class="bg-emerald-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-emerald-700 transition">Masuk</a>
                </div>
            @endauth
        </div>
    </div>
</div>

<!-- Related Equipments -->
@if($relatedEquipments->count() > 0)
    <div class="mt-12">
        <h2 class="text-2xl font-bold text-slate-800 mb-6">Peralatan Terkait</h2>
        <div class="grid md:grid-cols-4 gap-6">
            @foreach($relatedEquipments as $relatedEquipment)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                    <div class="h-32 bg-slate-200 relative">
                        @if($relatedEquipment->image)
                            <img src="{{ Storage::url('public/equipments/' . $relatedEquipment->image) }}" alt="{{ $relatedEquipment->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center">
                                <i data-lucide="package" class="w-8 h-8 text-slate-400"></i>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-800 mb-1 text-sm">{{ $relatedEquipment->name }}</h3>
                        <p class="text-xs text-slate-600 mb-2">{{ $relatedEquipment->category->name }}</p>
                        <a href="{{ route('equipments.show', $relatedEquipment) }}" class="text-emerald-600 font-medium hover:text-emerald-700 transition text-xs">Lihat Detail →</a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });
</script>
@endsection