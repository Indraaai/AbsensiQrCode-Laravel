{{--
    File: resources/views/member/profile/create.blade.php

    Deskripsi:
    Halaman formulir untuk anggota baru melengkapi detail profil mereka.
    Desain ini menggunakan Tailwind CSS untuk menciptakan antarmuka yang bersih,
    fungsional, dan ramah pengguna.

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
            Lengkapi Profil Anda
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <form method="POST" action="{{ route('member.profile.submit') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="p-8 space-y-6">
                        <div class="text-center">
                            <h3 class="text-2xl font-bold text-slate-800">Satu Langkah Lagi!</h3>
                            <p class="mt-2 text-slate-600">Harap lengkapi informasi profil Anda di bawah ini untuk
                                melanjutkan.</p>
                        </div>

                        {{-- Nomor HP --}}
                        <div>
                            <label for="phone_number" class="block font-medium text-sm text-slate-700">No.
                                Handphone</label>
                            <input type="text" name="phone_number" id="phone_number" required
                                value="{{ old('phone_number') }}"
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out"
                                placeholder="Contoh: 081234567890">
                            @error('phone_number')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Alamat --}}
                        <div>
                            <label for="address" class="block font-medium text-sm text-slate-700">Alamat
                                Lengkap</label>
                            <textarea name="address" id="address" rows="3" required
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out"
                                placeholder="Masukkan alamat lengkap Anda">{{ old('address') }}</textarea>
                            @error('address')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Foto Profil --}}
                        <div>
                            <label class="block font-medium text-sm text-slate-700">Foto Profil (Opsional)</label>
                            <div class="mt-2 flex items-center gap-6">
                                <div id="preview-container" class="hidden">
                                    <img id="preview-image"
                                        class="w-20 h-20 object-cover rounded-full border-2 border-slate-200"
                                        alt="Preview Foto Profil">
                                </div>
                                <span id="preview-placeholder"
                                    class="inline-flex items-center justify-center h-20 w-20 rounded-full bg-slate-100 border-2 border-slate-200">
                                    <svg class="h-10 w-10 text-slate-400" xmlns="http://www.w3.org/2000/svg"
                                        fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round"
                                            d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
                                    </svg>
                                </span>
                                <input type="file" name="photo" id="photo" accept="image/*"
                                    class="block w-full text-sm text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-[#E4E9FF] file:text-[#799EFF] hover:file:bg-[#d1d9ff]">
                            </div>
                            @error('photo')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Footer Aksi Form --}}
                    <div class="px-8 py-4 bg-slate-50 border-t border-slate-200 flex justify-end">
                        <button type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center px-6 py-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold rounded-lg shadow-md transition-all duration-300">
                            Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Script untuk Preview Gambar --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const photoInput = document.getElementById('photo');
                const previewImage = document.getElementById('preview-image');
                const previewContainer = document.getElementById('preview-container');
                const previewPlaceholder = document.getElementById('preview-placeholder');

                photoInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(event) {
                            previewImage.src = event.target.result;
                            previewContainer.classList.remove('hidden');
                            previewPlaceholder.classList.add('hidden');
                        }
                        reader.readAsDataURL(file);
                    } else {
                        previewImage.src = '';
                        previewContainer.classList.add('hidden');
                        previewPlaceholder.classList.remove('hidden');
                    }
                });
            });
        </script>
    @endpush
</x-app-layout>
