{{--
    File: resources/views/admin/qr/index.blade.php

    Deskripsi:
    Halaman untuk menampilkan katalog QR code untuk setiap anggota.
    Desain ini menggunakan Tailwind CSS untuk menciptakan galeri kartu yang
    bersih, modern, dan responsif.

    Skema Warna:
    - Primer: #799EFF (digunakan untuk tombol utama)
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kartu: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Katalog QR Code Anggota
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if ($users->isNotEmpty())
                {{-- Grid responsif untuk kartu QR Code --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
                    @foreach ($users as $user)
                        <div
                            class="bg-white p-6 rounded-xl shadow-lg text-center flex flex-col items-center transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl">
                            {{-- Informasi User --}}
                            <h3 class="text-lg font-bold text-slate-800 mb-1 truncate w-full" title="{{ $user->name }}">
                                {{ $user->name }}</h3>
                            <p class="text-sm text-slate-500 mb-4 truncate w-full" title="{{ $user->email }}">
                                {{ $user->email }}</p>

                            {{-- Tampilan QR Code dengan border --}}
                            <div class="p-3 bg-white border-2 border-slate-100 rounded-lg mb-5 shadow-inner">
                                {!! QrCode::size(160)->generate($user->unique_key) !!}
                            </div>

                            {{-- Tombol Download --}}
                            <form action="{{ route('qr.download', $user->id) }}" method="GET" class="mt-auto w-full">
                                <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold rounded-lg shadow-md transition-all duration-300">
                                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                    </svg>
                                    <span>Download</span>
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @else
                {{-- Tampilan jika tidak ada user --}}
                <div class="text-center bg-white p-12 rounded-xl shadow-md">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3.75 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5A1.125 1.125 0 013.75 9.375v-4.5zM3.75 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 4.875c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5zM13.5 14.625c0-.621.504-1.125 1.125-1.125h4.5c.621 0 1.125.504 1.125 1.125v4.5c0 .621-.504 1.125-1.125 1.125h-4.5a1.125 1.125 0 01-1.125-1.125v-4.5z" />
                        </svg>
                        <p class="text-xl font-semibold text-slate-700">Katalog Kosong</p>
                        <p class="text-slate-500 mt-2">Tidak ada data user yang dapat ditampilkan untuk dibuatkan QR
                            code.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
