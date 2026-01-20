@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="mb-8">
    <h1 class="text-3xl font-bold text-slate-800 mb-2">Dashboard</h1>
    <p class="text-slate-600">Selamat datang kembali, {{ Auth::user()->name }}!</p>
</div>

<div class="grid md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="bg-emerald-100 p-3 rounded-full mr-4">
                <i data-lucide="clipboard-list" class="w-6 h-6 text-emerald-600"></i>
            </div>
            <div>
                <p class="text-sm text-slate-600">Total Penyewaan</p>
                <p class="text-2xl font-bold text-slate-800">{{ Auth::user()->rentals->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="bg-blue-100 p-3 rounded-full mr-4">
                <i data-lucide="clock" class="w-6 h-6 text-blue-600"></i>
            </div>
            <div>
                <p class="text-sm text-slate-600">Sedang Disewa</p>
                <p class="text-2xl font-bold text-slate-800">{{ Auth::user()->rentals()->whereIn('status', ['paid', 'ready_for_pickup', 'on_rent'])->count() }}</p>
            </div>
        </div>
    </div>
    
    <div class="bg-white p-6 rounded-lg shadow-md">
        <div class="flex items-center">
            <div class="bg-green-100 p-3 rounded-full mr-4">
                <i data-lucide="check-circle" class="w-6 h-6 text-green-600"></i>
            </div>
            <div>
                <p class="text-sm text-slate-600">Selesai</p>
                <p class="text-2xl font-bold text-slate-800">{{ Auth::user()->rentals()->where('status', 'completed')->count() }}</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-lg shadow-md">
    <div class="p-6 border-b">
        <h2 class="text-xl font-bold text-slate-800">Penyewaan Terbaru</h2>
    </div>
    <div class="p-6">
        @if(Auth::user()->rentals->count() > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">ID</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Peralatan</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Tanggal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Total</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Status</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-slate-500 uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-slate-200">
                        @foreach(Auth::user()->rentals()->latest()->limit(5)->get() as $rental)
                            <tr>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">#{{ $rental->id }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">{{ $rental->equipment->name }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">{{ $rental->start_date->format('d M Y') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-900">Rp {{ number_format($rental->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                                        @if($rental->status === 'completed') bg-green-100 text-green-800
                                        @elseif($rental->status === 'cancelled') bg-red-100 text-red-800
                                        @elseif($rental->status === 'on_rent') bg-blue-100 text-blue-800
                                        @else bg-yellow-100 text-yellow-800
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $rental->status)) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <a href="{{ route('rentals.show', $rental) }}" class="text-emerald-600 hover:text-emerald-900">Lihat</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="mt-4 text-center">
                <a href="{{ route('rentals.index') }}" class="text-emerald-600 hover:text-emerald-900 font-medium">Lihat Semua Penyewaan →</a>
            </div>
        @else
            <div class="text-center py-8">
                <i data-lucide="inbox" class="w-12 h-12 text-slate-400 mx-auto mb-4"></i>
                <p class="text-slate-600">Anda belum melakukan penyewaan.</p>
                <a href="{{ route('equipments.index') }}" class="mt-4 inline-block bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">
                    Mulai Menyewa
                </a>
            </div>
        @endif
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        lucide.createIcons();
    });
</script>
@endsection