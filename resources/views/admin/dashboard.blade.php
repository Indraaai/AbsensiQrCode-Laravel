{{--
    File: resources/views/dashboard.blade.php

    Deskripsi:
    Ini adalah file view Blade untuk dasbor admin yang telah didesain ulang.
    Fokus utama adalah pada antarmuka yang bersih, modern, dan responsif
    menggunakan Tailwind CSS dengan skema warna kustom.

    Skema Warna:
    - Primer: #799EFF (digunakan untuk aksen, ikon, dan hover)
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kartu: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Dashboard Admin
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Bagian Sambutan Pengguna --}}
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-2xl font-bold text-slate-800">Halo, {{ Auth::user()->name }} 👋</h3>
                <p class="mt-2 text-slate-600">Selamat datang di dasbor admin. Kelola semua data sistem absensi dari
                    sini.</p>
            </div>

            {{-- Grid untuk Menu Navigasi --}}
            {{-- Grid ini responsif: 1 kolom di mobile, 2 di tablet, dan 4 di desktop --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                {{-- Kartu 1: Kelola User --}}
                <a href="{{ route('admin.users.index') }}" class="group block">
                    <div
                        class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 ease-in-out">
                        <div class="flex items-center justify-center bg-[#E4E9FF] rounded-lg w-14 h-14 mb-4">
                            {{-- Ikon SVG untuk User --}}
                            <svg class="w-8 h-8 text-[#799EFF]" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-2.308M15 19.128v-3.86a2.25 2.25 0 01.9-1.755M15 19.128a2.25 2.25 0 01-2.25-2.25V6.75A2.25 2.25 0 0115 4.5h2.25a2.25 2.25 0 012.25 2.25v6.75a2.25 2.25 0 01-2.25 2.25H15M9.75 15.75A3.75 3.75 0 0013.5 12h-7.5a3.75 3.75 0 003.75 3.75zM3 13.5h7.5M3 12h10.5c.621 0 1.125-.504 1.125-1.125V6.75c0-.621-.504-1.125-1.125-1.125H3.75A2.25 2.25 0 001.5 6.75v4.5A2.25 2.25 0 003.75 13.5h.375z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800">Kelola User</h4>
                        <p class="text-slate-500 mt-1">Atur data pengguna sistem.</p>
                    </div>
                </a>

                {{-- Kartu 2: Katalog QR Code --}}
                <a href="{{ route('admin.qr.index') }}" class="group block">
                    <div
                        class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 ease-in-out">
                        <div class="flex items-center justify-center bg-[#E4E9FF] rounded-lg w-14 h-14 mb-4">
                            {{-- Ikon SVG untuk QR Code --}}
                            <svg class="w-8 h-8 text-[#799EFF]" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800">Katalog QR Code</h4>
                        <p class="text-slate-500 mt-1">Lihat dan kelola QR code.</p>
                    </div>
                </a>

                {{-- Kartu 3: Absensi Hari Ini --}}
                <a href="{{ route('admin.attendance.today') }}" class="group block">
                    <div
                        class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 ease-in-out">
                        <div class="flex items-center justify-center bg-[#E4E9FF] rounded-lg w-14 h-14 mb-4">
                            {{-- Ikon SVG untuk Kalender --}}
                            <svg class="w-8 h-8 text-[#799EFF]" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0h18M12 12.75h.008v.008H12v-.008z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800">Absensi Hari Ini</h4>
                        <p class="text-slate-500 mt-1">Lihat daftar kehadiran hari ini.</p>
                    </div>
                </a>

                {{-- Kartu 4: Rekap Absensi --}}
                <a href="{{ route('admin.attendance.report') }}" class="group block">
                    <div
                        class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg hover:-translate-y-1 transition-all duration-300 ease-in-out">
                        <div class="flex items-center justify-center bg-[#E4E9FF] rounded-lg w-14 h-14 mb-4">
                            {{-- Ikon SVG untuk Laporan/Dokumen --}}
                            <svg class="w-8 h-8 text-[#799EFF]" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" />
                            </svg>
                        </div>
                        <h4 class="text-xl font-bold text-slate-800">Rekap Absensi</h4>
                        <p class="text-slate-500 mt-1">Laporan lengkap absensi.</p>
                    </div>
                </a>

                {{-- Tambahkan kartu untuk fitur lainnya di sini dengan format yang sama --}}

            </div>
        </div>
    </div>
</x-app-layout>
