<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampRent - Sewa Alat Camping Berkualitas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/lucide@latest"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'wood-brown': '#8B4513',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-slate-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-md sticky top-0 z-50">
        <div class="container mx-auto px-4">
            <div class="flex justify-between items-center py-4">
                <div class="flex items-center space-x-2">
                    <i data-lucide="tent" class="w-8 h-8 text-emerald-600"></i>
                    <a href="{{ route('home') }}" class="text-2xl font-bold text-slate-800">CampRent</a>
                </div>
                
                <div class="hidden md:flex space-x-8">
                    <a href="{{ route('home') }}" class="text-slate-700 hover:text-emerald-600 transition">Beranda</a>
                    <a href="{{ route('equipments.index') }}" class="text-slate-700 hover:text-emerald-600 transition">Katalog</a>
                    <a href="#how-it-works" class="text-slate-700 hover:text-emerald-600 transition">Cara Kerja</a>
                    <a href="#about" class="text-slate-700 hover:text-emerald-600 transition">Tentang</a>
                </div>
                
                <div class="flex items-center space-x-4">
                    @guest
                        <a href="{{ route('login') }}" class="text-slate-700 hover:text-emerald-600 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-emerald-600 text-white px-4 py-2 rounded-lg hover:bg-emerald-700 transition">Daftar</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="text-slate-700 hover:text-emerald-600 transition">Dashboard</a>
                        @if(Auth::user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="bg-wood-brown text-white px-4 py-2 rounded-lg hover:bg-amber-800 transition">Admin</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="text-slate-700 hover:text-emerald-600 transition">Keluar</button>
                        </form>
                    @endguest
                </div>
                
                <!-- Mobile menu button -->
                <div class="md:hidden">
                    <button id="mobile-menu-button" class="text-slate-700">
                        <i data-lucide="menu" class="w-6 h-6"></i>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile menu -->
        <div id="mobile-menu" class="hidden md:hidden bg-white border-t">
            <div class="container mx-auto px-4 py-2">
                <a href="{{ route('home') }}" class="block py-2 text-slate-700">Beranda</a>
                <a href="{{ route('equipments.index') }}" class="block py-2 text-slate-700">Katalog</a>
                <a href="#how-it-works" class="block py-2 text-slate-700">Cara Kerja</a>
                <a href="#about" class="block py-2 text-slate-700">Tentang</a>
                @guest
                    <a href="{{ route('login') }}" class="block py-2 text-slate-700">Masuk</a>
                    <a href="{{ route('register') }}" class="block py-2 text-slate-700">Daftar</a>
                @else
                    <a href="{{ route('dashboard') }}" class="block py-2 text-slate-700">Dashboard</a>
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="block py-2 text-slate-700">Admin</a>
                    @endif
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block py-2 text-slate-700">Keluar</button>
                    </form>
                @endguest
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-emerald-600 to-teal-600 text-white">
        <div class="container mx-auto px-4 py-20 md:py-32">
            <div class="max-w-3xl">
                <h1 class="text-4xl md:text-5xl font-bold mb-6">Sewa Alat Camping Berkualitas untuk Petualangan Anda</h1>
                <p class="text-xl mb-8">Nikmati pengalaman camping tanpa repot membeli peralatan. Kami menyediakan berbagai alat camping berkualitas dengan harga terjangkau.</p>
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="{{ route('equipments.index') }}" class="bg-white text-emerald-600 px-6 py-3 rounded-lg font-semibold hover:bg-slate-100 transition text-center">Lihat Katalog</a>
                    <a href="#how-it-works" class="border-2 border-white text-white px-6 py-3 rounded-lg font-semibold hover:bg-white hover:text-emerald-600 transition text-center">Cara Kerja</a>
                </div>
            </div>
        </div>
        <div class="absolute bottom-0 left-0 right-0 h-16 bg-slate-50" style="clip-path: polygon(0 50%, 100% 0, 100% 100%, 0% 100%);"></div>
    </section>

    <!-- Features Section -->
    <section class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-4">Mengapa Memilih CampRent?</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">Kami menyediakan solusi lengkap untuk kebutuhan camping Anda dengan kualitas terjamin dan harga yang bersaing.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="bg-emerald-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="shield-check" class="w-8 h-8 text-emerald-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mb-2">Kualitas Terjamin</h3>
                    <p class="text-slate-600">Semua peralatan kami dalam kondisi terbaik dan selalu diperiksa sebelum disewakan.</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="bg-emerald-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="calendar" class="w-8 h-8 text-emerald-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mb-2">Fleksibel</h3>
                    <p class="text-slate-600">Sewa sesuai kebutuhan Anda. Harian, mingguan, atau untuk durasi khusus.</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md hover:shadow-lg transition">
                    <div class="bg-emerald-100 w-16 h-16 rounded-full flex items-center justify-center mb-4">
                        <i data-lucide="credit-card" class="w-8 h-8 text-emerald-600"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-slate-800 mb-2">Pembayaran Mudah</h3>
                    <p class="text-slate-600">Berbagai metode pembayaran yang aman dan nyaman. Proses cepat dan transparan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Popular Equipment Section -->
    <section class="py-16 bg-slate-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-4">Peralatan Populer</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">Peralatan camping yang paling sering disewa oleh pelanggan kami.</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-6">
                <!-- Equipment cards will be loaded here -->
                @php
                    $popularEquipments = \App\Models\Equipment::with('category')
                        ->where('is_available', true)
                        ->inRandomOrder()
                        ->limit(8)
                        ->get();
                @endphp
                
                @foreach($popularEquipments as $equipment)
                    <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition">
                        <div class="h-48 bg-slate-200 relative">
                            @if($equipment->image)
                                <img src="{{ Storage::url('public/equipments/' . $equipment->image) }}" alt="{{ $equipment->name }}" class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center">
                                    <i data-lucide="package" class="w-16 h-16 text-slate-400"></i>
                                </div>
                            @endif
                            <div class="absolute top-2 right-2 bg-emerald-600 text-white px-2 py-1 rounded text-sm">
                                Rp {{ number_format($equipment->price_per_day, 0, ',', '.') }}/hari
                            </div>
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-slate-800 mb-1">{{ $equipment->name }}</h3>
                            <p class="text-sm text-slate-600 mb-3">{{ $equipment->category->name }}</p>
                            <a href="{{ route('equipments.show', $equipment) }}" class="text-emerald-600 font-medium hover:text-emerald-700 transition">Lihat Detail</a>
                        </div>
                    </div>
                @endforeach
            </div>
            
            <div class="text-center mt-10">
                <a href="{{ route('equipments.index') }}" class="bg-emerald-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-emerald-700 transition">Lihat Semua Peralatan</a>
            </div>
        </div>
    </section>

    <!-- How It Works Section -->
    <section id="how-it-works" class="py-16">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-4">Cara Kerja</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">Proses penyewaan alat camping yang mudah dan cepat di CampRent.</p>
            </div>
            
            <div class="grid md:grid-cols-4 gap-8">
                <div class="text-center">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">1</div>
                    <h3 class="font-semibold text-slate-800 mb-2">Pilih Peralatan</h3>
                    <p class="text-slate-600">Jelajahi katalog kami dan pilih peralatan yang Anda butuhkan.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">2</div>
                    <h3 class="font-semibold text-slate-800 mb-2">Tentukan Tanggal</h3>
                    <p class="text-slate-600">Pilih tanggal mulai dan akhir penyewaan sesuai rencana Anda.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">3</div>
                    <h3 class="font-semibold text-slate-800 mb-2">Lakukan Pembayaran</h3>
                    <p class="text-slate-600">Selesaikan pembayaran dengan metode yang tersedia.</p>
                </div>
                
                <div class="text-center">
                    <div class="bg-emerald-600 text-white w-12 h-12 rounded-full flex items-center justify-center mx-auto mb-4 text-xl font-bold">4</div>
                    <h3 class="font-semibold text-slate-800 mb-2">Ambil Peralatan</h3>
                    <p class="text-slate-600">Ambil peralatan di lokasi kami pada tanggal yang ditentukan.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials Section -->
    <section class="py-16 bg-slate-100">
        <div class="container mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl font-bold text-slate-800 mb-4">Apa Kata Pelanggan Kami</h2>
                <p class="text-slate-600 max-w-2xl mx-auto">Testimoni dari pelanggan yang telah menggunakan layanan kami.</p>
            </div>
            
            <div class="grid md:grid-cols-3 gap-8">
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <img src="https://picsum.photos/seed/person1/50/50.jpg" alt="User" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-slate-800">Ahmad Rizki</h4>
                            <div class="flex text-amber-400">
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-600">"Peralatan yang disewakan sangat berkualitas dan bersih. Proses penyewaan juga mudah dan cepat. Recommended!"</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <img src="https://picsum.photos/seed/person2/50/50.jpg" alt="User" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-slate-800">Siti Nurhaliza</h4>
                            <div class="flex text-amber-400">
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-600">"Harga sewa terjangkau dengan kualitas yang bagus. Staff juga ramah dan membantu. Pasti akan sewa lagi di sini."</p>
                </div>
                
                <div class="bg-white p-6 rounded-lg shadow-md">
                    <div class="flex items-center mb-4">
                        <img src="https://picsum.photos/seed/person3/50/50.jpg" alt="User" class="w-12 h-12 rounded-full mr-4">
                        <div>
                            <h4 class="font-semibold text-slate-800">Budi Santoso</h4>
                            <div class="flex text-amber-400">
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4 fill-current"></i>
                                <i data-lucide="star" class="w-4 h-4"></i>
                            </div>
                        </div>
                    </div>
                    <p class="text-slate-600">"Sangat membantu untuk kegiatan camping bersama teman-teman. Tidak perlu membeli peralatan yang mahal."</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="py-16 bg-gradient-to-r from-emerald-600 to-teal-600 text-white">
        <div class="container mx-auto px-4 text-center">
            <h2 class="text-3xl font-bold mb-4">Siap untuk Petualangan Anda?</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto">Sewa peralatan camping berkualitas dari kami dan nikmati pengalaman camping yang tak terlupakan.</p>
            <a href="{{ route('equipments.index') }}" class="bg-white text-emerald-600 px-8 py-3 rounded-lg font-semibold hover:bg-slate-100 transition">Sewa Sekarang</a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-800 text-white py-12">
        <div class="container mx-auto px-4">
            <div class="grid md:grid-cols-4 gap-8">
                <div>
                    <div class="flex items-center space-x-2 mb-4">
                        <i data-lucide="tent" class="w-8 h-8 text-emerald-400"></i>
                        <span class="text-2xl font-bold">CampRent</span>
                    </div>
                    <p class="text-slate-400">Penyedia layanan penyewaan alat camping berkualitas untuk petualangan Anda.</p>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Tautan Cepat</h3>
                    <ul class="space-y-2">
                        <li><a href="{{ route('home') }}" class="text-slate-400 hover:text-white transition">Beranda</a></li>
                        <li><a href="{{ route('equipments.index') }}" class="text-slate-400 hover:text-white transition">Katalog</a></li>
                        <li><a href="#how-it-works" class="text-slate-400 hover:text-white transition">Cara Kerja</a></li>
                        <li><a href="#about" class="text-slate-400 hover:text-white transition">Tentang</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Layanan</h3>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Sewa Tenda</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Sewa Sleeping Bag</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Sewa Matras</a></li>
                        <li><a href="#" class="text-slate-400 hover:text-white transition">Sewa Kompor</a></li>
                    </ul>
                </div>
                
                <div>
                    <h3 class="font-semibold mb-4">Kontak</h3>
                    <ul class="space-y-2 text-slate-400">
                        <li class="flex items-center">
                            <i data-lucide="map-pin" class="w-4 h-4 mr-2"></i>
                            Jl. Camping No. 123, Jakarta
                        </li>
                        <li class="flex items-center">
                            <i data-lucide="phone" class="w-4 h-4 mr-2"></i>
                            +62 812-3456-7890
                        </li>
                        <li class="flex items-center">
                            <i data-lucide="mail" class="w-4 h-4 mr-2"></i>
                            info@camprent.com
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-slate-700 mt-8 pt-8 text-center text-slate-400">
                <p>&copy; {{ date('Y') }} CampRent. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Initialize Lucide icons
        lucide.createIcons();
        
        // Mobile menu toggle
        document.getElementById('mobile-menu-button').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            mobileMenu.classList.toggle('hidden');
        });
    </script>
</body>
</html>