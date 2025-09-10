{{--
    File: resources/views/member/profile/edit.blade.php

    Deskripsi:
    Halaman formulir untuk anggota mengedit profil mereka sendiri.
    Desain ini menggunakan Tailwind CSS untuk menciptakan antarmuka yang bersih,
    fungsional, dan konsisten secara visual dengan bagian lain dari aplikasi.

    Skema Warna:
    - Primer: #799EFF (untuk tombol utama dan status focus)
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kontainer: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Edit Profil Saya
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

            {{-- Notifikasi Sukses --}}
            @if (session('success'))
                <div class="mb-6 p-4 bg-green-50 text-green-800 border border-green-200 rounded-lg shadow-sm"
                    role="alert">
                    {{ session('success') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <form method="POST" action="{{ route('member.profile.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PATCH')

                    <div class="p-8 space-y-6">
                        <h3 class="text-2xl font-bold text-slate-800">Informasi Akun & Profil</h3>

                        {{-- Foto Profil --}}
                        <div>
                            <label class="block font-medium text-sm text-slate-700">Foto Profil</label>
                            <div class="mt-2 flex items-center gap-6">
                                @if ($profile->photo_path)
                                    <img src="{{ asset('storage/' . $profile->photo_path) }}" alt="Foto Profil Saat Ini"
                                        class="w-20 h-20 object-cover rounded-full border-2 border-slate-200">
                                @else
                                    <span
                                        class="inline-flex items-center justify-center h-20 w-20 rounded-full bg-slate-100 border-2 border-slate-200">
                                        <svg class="h-10 w-10 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                            fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                        </svg>
                                    </span>
                                @endif
                                <input type="file" name="photo" id="photo"
                                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#E4E9FF] file:text-[#799EFF] hover:file:bg-[#d1d9ff]">
                            </div>
                            @error('photo')
                                <p class="text-sm text-red-600 mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Grid untuk Form Input --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            {{-- Nama Lengkap --}}
                            <div>
                                <label for="name" class="block font-medium text-sm text-slate-700">Nama
                                    Lengkap</label>
                                <input type="text" name="name" id="name"
                                    value="{{ old('name', Auth::user()->name) }}" required
                                    class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                                @error('name')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label for="email" class="block font-medium text-sm text-slate-700">Email</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', Auth::user()->email) }}" required
                                    class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                                @error('email')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- No HP --}}
                            <div>
                                <label for="phone_number" class="block font-medium text-sm text-slate-700">No.
                                    Handphone</label>
                                <input type="text" name="phone_number" id="phone_number"
                                    value="{{ old('phone_number', $profile->phone_number) }}"
                                    class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                                @error('phone_number')
                                    <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        {{-- Alamat --}}
                        <div>
                            <label for="address" class="block font-medium text-sm text-slate-700">Alamat</label>
                            <textarea name="address" id="address" rows="3"
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">{{ old('address', $profile->address) }}</textarea>
                            @error('address')
                                <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Ubah Password --}}
                        <div class="border-t border-slate-200 pt-6">
                            <h4 class="text-lg font-bold text-slate-800">Ubah Password</h4>
                            <p class="text-sm text-slate-500 mb-4">Isi hanya jika Anda ingin mengubah password.</p>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="password" class="block font-medium text-sm text-slate-700">Password
                                        Baru</label>
                                    <input type="password" name="password" id="password"
                                        class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                                    @error('password')
                                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                                <div>
                                    <label for="password_confirmation"
                                        class="block font-medium text-sm text-slate-700">Konfirmasi Password
                                        Baru</label>
                                    <input type="password" name="password_confirmation" id="password_confirmation"
                                        class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Footer Aksi Form --}}
                    <div class="px-8 py-4 bg-slate-50 border-t border-slate-200 flex justify-end items-center gap-4">
                        <a href="{{ route('member.dashboard') }}" class="text-slate-600 hover:underline">Batal</a>
                        <button type="submit"
                            class="inline-flex items-center px-6 py-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold rounded-lg shadow-md transition-all duration-300">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
