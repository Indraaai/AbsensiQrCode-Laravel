{{--
    File: resources/views/admin/users/create.blade.php

    Deskripsi:
    Halaman formulir untuk menambah user baru. Desain ini menggunakan Tailwind CSS
    untuk menciptakan tampilan yang bersih, modern, dan konsisten dengan
    halaman lainnya dalam aplikasi admin.

    Skema Warna:
    - Primer: #799EFF (digunakan untuk tombol utama dan status focus)
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kontainer Form: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
    - Border Input: Abu-abu terang (border-slate-300)
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Tambah User Baru
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="p-8">
                    <h3 class="text-2xl font-bold text-slate-800 mb-6">Formulir User Baru</h3>

                    <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
                        @csrf

                        {{-- Input untuk Nama --}}
                        <div>
                            <label for="name" class="block font-medium text-sm text-slate-700">Nama Lengkap</label>
                            <input type="text" name="name" id="name" value="{{ old('name') }}" required
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                            @error('name')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Input untuk Email --}}
                        <div>
                            <label for="email" class="block font-medium text-sm text-slate-700">Alamat Email</label>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                            @error('email')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Input untuk Password --}}
                        <div>
                            <label for="password" class="block font-medium text-sm text-slate-700">Password</label>
                            <input type="password" name="password" id="password" required
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                            @error('password')
                                <span class="text-red-600 text-sm mt-1">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Tombol Aksi --}}
                        <div class="flex justify-end items-center gap-4 pt-4">
                            <a href="{{ route('admin.users.index') }}" class="text-slate-600 hover:underline">Batal</a>
                            <button type="submit"
                                class="inline-flex items-center px-6 py-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold rounded-lg shadow-md transition-all duration-300">
                                Simpan User
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
