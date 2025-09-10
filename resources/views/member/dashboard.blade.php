{{--
    File: resources/views/member/dashboard.blade.php

    Deskripsi:
    Halaman dasbor untuk anggota (user biasa). Menampilkan informasi profil,
    QR code untuk absensi, dan tautan untuk mengedit profil. Desain ini
    menggunakan Tailwind CSS untuk menciptakan antarmuka yang bersih dan personal.

    Skema Warna:
    - Primer: #799EFF (untuk tombol utama dan aksen)
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kontainer: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">

                        {{-- Bagian Kiri: Foto & Info Profil --}}
                        <div class="md:col-span-1 flex flex-col items-center text-center">
                            @php
                                $photo = Auth::user()->profile?->photo_path;
                            @endphp

                            @if ($photo)
                                <img src="{{ asset('storage/' . $photo) }}" alt="Foto Profil"
                                    class="w-32 h-32 object-cover rounded-full border-4 border-white shadow-lg">
                            @else
                                <div
                                    class="w-32 h-32 flex items-center justify-center bg-slate-100 rounded-full text-slate-500 border-4 border-white shadow-lg">
                                    <svg class="w-12 h-12" xmlns="http://www.w3.org/2000/svg" fill="none"
                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </div>
                            @endif

                            <h3 class="text-2xl font-bold text-slate-800 mt-4">{{ Auth::user()->name }}</h3>
                            <p class="text-slate-500">{{ Auth::user()->email }}</p>

                            <a href="{{ route('member.profile.edit') }}"
                                class="mt-4 w-full text-center px-4 py-2 border border-slate-300 text-slate-700 font-semibold rounded-lg hover:bg-slate-50 transition-all duration-300">
                                Edit Profil
                            </a>
                        </div>

                        {{-- Bagian Kanan: QR Code & Sambutan --}}
                        <div
                            class="md:col-span-2 bg-slate-50 p-8 rounded-lg text-center md:text-left flex flex-col items-center md:items-start">
                            <h4 class="text-3xl font-bold text-slate-800">Selamat Datang {{ Auth::user()->name }} !</h4>
                            <p class="text-slate-600 mt-1 mb-6">Gunakan QR code di bawah ini untuk melakukan absensi.
                            </p>

                            <div class="p-4 bg-white border-2 border-slate-200 rounded-lg shadow-inner inline-block">
                                {!! QrCode::size(150)->generate(Auth::user()->unique_key) !!}
                            </div>

                            <a href="{{ route('qr.download', Auth::id()) }}"
                                class="mt-6 w-full md:w-auto inline-flex items-center justify-center gap-2 px-6 py-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold rounded-lg shadow-md transition-all duration-300">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Download QR Code</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
