@use('Illuminate\Support\Facades\Storage')
@extends('layouts.app')

@section('title', 'Katalog Peralatan Camping')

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
                <span class="ml-1 text-sm font-medium text-gray-500 md:ml-2">Katalog</span>
            </div>
        </li>
    </ol>
</nav>

<!-- Header Section -->
<div class="bg-gradient-to-r from-emerald-600 to-teal-600 rounded-lg p-8 mb-8 text-white">
    <div class="max-w-3xl">
        <h1 class="text-4xl font-bold mb-4">Katalog Peralatan Camping</h1>
        <p class="text-lg opacity-90">Temukan berbagai peralatan camping berkualitas, dari tenda hingga alat masak, untuk mendukung petualangan Anda.</p>
    </div>
</div>

<!-- Filter Section -->
<div class="bg-white p-6 rounded-lg shadow-sm border border-slate-200 mb-8">
    <form method="GET" action="{{ route('equipments.index') }}" class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
        <div class="md:col-span-6">
            <label for="search" class="block text-sm font-medium text-slate-700 mb-2">Cari Peralatan</label>
            <div class="relative">
                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                    <i data-lucide="search" class="w-5 h-5 text-slate-400"></i>
                </div>
                <input type="text" name="search" id="search" value="{{ request('search') }}" placeholder="Cari nama peralatan..." 
                       class="block w-full pl-10 pr-3 py-2 border border-slate-300 rounded-lg leading-5 bg-white placeholder-slate-400 focus:outline-none focus:placeholder-slate-500 focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition">
            </div>
        </div>
        <div class="md:col-span-4">
            <label for="category" class="block text-sm font-medium text-slate-700 mb-2">Kategori</label>
            <select name="category" id="category" class="block w-full px-3 py-2 border border-slate-300 rounded-lg leading-5 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 sm:text-sm transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="md:col-span-2 flex gap-2">
            <button type="submit" class="flex-1 bg-emerald-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                Cari
            </button>
            <a href="{{ route('equipments.index') }}" class="px-4 py-2 border border-slate-300 rounded-lg text-sm font-medium text-slate-700 bg-white hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                Reset
            </a>
        </div>
    </form>
</div>

<!-- Results Count -->
<div class="flex justify-between items-center mb-6">
    <p class="text-sm text-slate-600">
        Menampilkan <span class="font-semibold">{{ $equipments->count() }}</span> dari <span class="font-semibold">{{ $equipments->total() }}</span> peralatan
    </p>
</div>

<!-- Equipment Grid -->
@if($equipments->count() > 0)
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
        @foreach($equipments as $equipment)
            <div class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden hover:shadow-lg hover:border-emerald-300 transition-all duration-300 flex flex-col">
                <div class="relative h-56 bg-slate-100">
                    @if($equipment->image)
                        <img src="{{ Storage::url('public/equipments/' . $equipment->image) }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center bg-gradient-to-br from-slate-100 to-slate-200">
                            <i data-lucide="package" class="w-16 h-16 text-slate-400"></i>
                        </div>
                    @endif
                    <div class="absolute top-3 left-3">
                        <span class="bg-white/90 backdrop-blur-sm text-emerald-700 text-xs font-semibold px-2.5 py-1 rounded-full shadow-sm">
                            {{ $equipment->category->name }}
                        </span>
                    </div>
                    <div class="absolute top-3 right-3">
                        <span class="bg-emerald-600 text-white text-xs font-bold px-2.5 py-1 rounded-lg shadow-md">
                            Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
                <div class="p-5 flex flex-col flex-grow">
                    <h3 class="font-bold text-lg text-slate-800 mb-2 line-clamp-2">{{ $equipment->name }}</h3>
                    <p class="text-sm text-slate-600 mb-4 line-clamp-2">{{ $equipment->description }}</p>
                    
                    <div class="mt-auto space-y-3">
                        <div class="flex items-center justify-between text-sm">
                            <span class="flex items-center text-slate-500">
                                <i data-lucide="package-open" class="w-4 h-4 mr-1"></i>
                                Stok: {{ $equipment->stock }}
                            </span>
                            <span class="flex items-center text-emerald-600 font-semibold">
                                <i data-lucide="tag" class="w-4 h-4 mr-1"></i>
                                /hari
                            </span>
                        </div>
                        <a href="{{ route('equipments.show', $equipment) }}" class="block w-full bg-emerald-600 text-white text-center py-2.5 rounded-lg font-medium hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
                            Lihat Detail
                        </a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <!-- Custom Pagination -->
    <div class="mt-12">
        {{ $equipments->links('vendor.pagination.tailwind') }}
    </div>
@else
    <!-- Empty State -->
    <div class="bg-white rounded-xl p-12 text-center border border-slate-200">
        <i data-lucide="search-x" class="w-20 h-20 text-slate-300 mx-auto mb-5"></i>
        <h3 class="text-2xl font-bold text-slate-800 mb-3">Peralatan Tidak Ditemukan</h3>
        <p class="text-slate-600 mb-6 max-w-md mx-auto">Sepertinya tidak ada peralatan yang cocok dengan pencarian atau filter yang Anda gunakan. Coba kata kunci lain atau reset filter.</p>
        <a href="{{ route('equipments.index') }}" class="inline-flex items-center bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-emerald-500 transition">
            <i data-lucide="refresh-cw" class="w-5 h-5 mr-2"></i>
            Reset Filter
        </a>
    </div>
@endif

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Re-initialize Lucide icons for dynamically loaded content
        lucide.createIcons();
    });
</script>
@endsection