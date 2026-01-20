<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Profile') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <div class="max-w-xl">
                    <header>
                        <h2 class="text-lg font-medium text-gray-900">Informasi Profil</h2>
                        <p class="mt-1 text-sm text-gray-600">
                            Perbarui informasi akun dan alamat email Anda.
                        </p>
                    </header>

                    <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-6" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <!-- Name -->
                        <div>
                            <x-input-label for="name" :value="__('Name')" />
                            <x-text-input id="name" name="name" type="text" class="block mt-1 w-full" :value="old('name', $user->name)" required autofocus autocomplete="name" />
                            <x-input-error :messages="$errors->get('name')" class="mt-2" />
                        </div>

                        <!-- Email -->
                        <div>
                            <x-input-label for="email" :value="__('Email')" />
                            <x-text-input id="email" name="email" type="email" class="block mt-1 w-full" :value="old('email', $user->email)" required autocomplete="username" />
                            <x-input-error :messages="$errors->get('email')" class="mt-2" />
                        </div>

                        <!-- Phone -->
                        <div>
                            <x-input-label for="phone" :value="__('Nomor Telepon')" />
                            <x-text-input id="phone" name="phone" type="text" class="block mt-1 w-full" :value="old('phone', $user->phone)" autocomplete="tel" />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <!-- Address (SUDAH DIPERBAIKI) -->
                        <div>
                            <x-input-label for="address" :value="__('Alamat')" />
                            <textarea id="address" name="address" class="block mt-1 w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-500 focus:ring-emerald-500" rows="3" autocomplete="street-address">{{ old('address', $user->address) }}</textarea>
                            <x-input-error :messages="$errors->get('address')" class="mt-2" />
                        </div>
                    </form>
                </div>
            </div>

            <!-- KTP Verification Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <header>
                    <h2 class="text-lg font-medium text-gray-900">Verifikasi KTP</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Upload foto KTP Anda untuk dapat menyewa peralatan.
                    </p>
                </header>

                <div class="mt-6">
                    @if($user->ktp_verified)
                        <div class="p-4 bg-green-50 border border-green-200 rounded-md">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <!-- Ganti dengan SVG jika ikon lucide tidak muncul -->
                                    <svg class="h-5 w-5 text-green-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-green-800">Terverifikasi</h3>
                                    <div class="mt-2 text-sm text-green-700">
                                        KTP Anda telah diverifikasi oleh admin.
                                    </div>
                                </div>
                            </div>
                        </div>
                    @else
                        <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data">
                            @csrf
                            @method('PUT')
                            
                            <div>
                                <x-input-label for="ktp_image" :value="__('Upload Foto KTP')" />
                                <input id="ktp_image" name="ktp_image" type="file" class="block mt-1 w-full text-sm text-slate-500
                                    file:mr-4 file:py-2 file:px-4
                                    file:rounded-full file:border-0
                                    file:text-sm file:font-semibold
                                    file:bg-emerald-50 file:text-emerald-700
                                    hover:file:bg-emerald-100" />
                                <x-input-error :messages="$errors->get('ktp_image')" class="mt-2" />
                                <p class="mt-2 text-xs text-gray-500">Format: JPEG, PNG. Maksimal: 2MB.</p>
                            </div>

                            @if($user->ktp_image)
                                <div class="mt-4">
                                    <p class="text-sm font-medium text-gray-700">KTP Saat Ini (Menunggu Verifikasi):</p>
                                    <img src="{{ Storage::url('public/ktp/' . $user->ktp_image) }}" alt="KTP" class="mt-2 h-48 w-auto rounded-md shadow-sm border">
                                </div>
                            @endif

                            <div class="mt-4">
                                <x-primary-button>Simpan</x-primary-button>
                            </div>
                        </form>
                    @endif
                </div>
            </div>
            
            <!-- Delete Account Section -->
            <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                <header>
                    <h2 class="text-lg font-medium text-gray-900">Hapus Akun</h2>
                    <p class="mt-1 text-sm text-gray-600">
                        Setelah akun Anda dihapus, semua sumber daya dan datanya akan dihapus secara permanen.
                    </p>
                </header>

                <div class="mt-6">
                    <x-danger-button
                        x-data="{ confirm: false }"
                        x-on:click.prevent="confirm = ! confirm"
                    >
                        Hapus Akun
                    </x-danger-button>

                    <div x-show="confirm" class="mt-2">
                        <form method="POST" action="{{ route('profile.destroy') }}" class="inline-block">
                            @csrf
                            @method('DELETE')
                            <x-secondary-button type="submit" class="ml-2">
                                Ya, Hapus
                            </x-secondary-button>
                        </form>

                        <x-secondary-button
                            x-on:click.prevent="confirm = false"
                            class="ml-2"
                        >
                            Batal
                        </x-secondary-button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>document.addEventListener('DOMContentLoaded', () => { lucide.createIcons(); });</script>
</x-app-layout>