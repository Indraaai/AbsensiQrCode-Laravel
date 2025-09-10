{{--
    File: resources/views/admin/users/index.blade.php

    Deskripsi:
    Halaman untuk menampilkan dan mengelola data master user.
    Desain ini menggunakan Tailwind CSS dengan gaya yang konsisten dengan dasbor,
    menampilkan data dalam tabel yang bersih dan modern.

    Skema Warna:
    - Primer: #799EFF (digunakan untuk tombol utama dan aksen)
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kontainer: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
    - Sukses: Hijau lembut (bg-green-50, text-green-700)
    - Bahaya: Merah lembut (bg-red-50, text-red-700)
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Master Data User
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Tombol Tambah User dan Notifikasi --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-6 gap-4">
                <a href="{{ route('admin.users.create') }}"
                    class="flex items-center gap-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold py-2 px-4 rounded-lg shadow-md transition-all duration-300">
                    <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                        stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    <span>Tambah User</span>
                </a>

                @if (session('success'))
                    <div class="w-full sm:w-auto p-4 bg-green-50 text-green-800 border border-green-200 rounded-lg shadow-sm"
                        role="alert">
                        {{ session('success') }}
                    </div>
                @endif
            </div>

            {{-- Kontainer Tabel --}}
            <div class="bg-white overflow-hidden shadow-md sm:rounded-xl">
                {{-- Wrapper untuk responsivitas tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    #</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Email</th>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @forelse ($users as $user)
                                <tr class="hover:bg-gray-50 transition-colors duration-200">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                        {{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $user->email }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center space-x-4">
                                            <a href="{{ route('admin.users.edit', $user) }}"
                                                class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}"
                                                onsubmit="return confirm('Apakah Anda yakin ingin menghapus user ini?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="text-red-600 hover:text-red-900">Hapus</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                        <div class="flex flex-col items-center">
                                            {{-- Ikon untuk state kosong --}}
                                            <svg class="w-12 h-12 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg"
                                                fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15.182 16.318A4.486 4.486 0 0012.016 15a4.486 4.486 0 00-3.166 1.318m0 0A11.955 11.955 0 0112 2.016a11.955 11.955 0 013.166 14.302m-6.332 0a11.955 11.955 0 00-3.166-14.302" />
                                            </svg>
                                            <p class="text-lg">Belum ada data user.</p>
                                            <p class="text-sm">Silakan tambahkan user baru.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
