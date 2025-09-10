{{--
    File: resources/views/admin/attendance/report.blade.php

    Deskripsi:
    Halaman untuk menampilkan laporan absensi dengan filter berdasarkan user, bulan, atau tanggal.
    Desain ini menggunakan Tailwind CSS untuk menciptakan antarmuka yang bersih,
    fungsional, dan konsisten secara visual.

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
            Laporan Absensi
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            {{-- Card untuk Filter Laporan --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="p-6">
                    <h3 class="text-2xl font-bold text-slate-800 mb-6">Filter Laporan</h3>
                    <form method="GET" action="{{ route('admin.attendance.report') }}"
                        class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 items-end">

                        {{-- Filter User --}}
                        <div>
                            <label for="user_id" class="block font-medium text-sm text-slate-700">Pilih User</label>
                            <select name="user_id" id="user_id"
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                                <option value="">Semua User</option>
                                @foreach ($users as $user)
                                    <option value="{{ $user->id }}"
                                        {{ $selectedUser == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        {{-- Filter Bulan & Tahun --}}
                        <div>
                            <label for="month" class="block font-medium text-sm text-slate-700">Pilih Bulan &
                                Tahun</label>
                            <input type="month" id="month" name="month" value="{{ $selectedMonth }}"
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                        </div>

                        {{-- Filter Tanggal Spesifik --}}
                        <div>
                            <label for="date" class="block font-medium text-sm text-slate-700">Atau Pilih
                                Tanggal</label>
                            <input type="date" id="date" name="date" value="{{ $selectedDate }}"
                                class="mt-2 block w-full px-4 py-2 text-slate-700 bg-white border border-slate-300 rounded-lg focus:border-[#799EFF] focus:ring focus:ring-[#799EFF]/50 transition duration-200 ease-in-out">
                        </div>

                        {{-- Tombol Filter --}}
                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-[#799EFF] hover:bg-[#6289E8] text-white font-bold rounded-lg shadow-md transition-all duration-300">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.572a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                                </svg>
                                <span>Filter</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Hasil Laporan --}}
            @if (request()->has('month') || request()->has('date'))
                @if ($attendances->isNotEmpty())
                    <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                        {{-- Header Hasil Laporan --}}
                        <div
                            class="p-6 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 border-b border-gray-200">
                            <div>
                                <h3 class="text-2xl font-bold text-slate-800">Hasil Laporan</h3>
                                <p class="mt-1 text-sm text-slate-500">Menampilkan data untuk {{ $reportTitle }}.</p>
                            </div>
                            <a href="{{ route('admin.attendance.report.export.csv', request()->query()) }}"
                                class="inline-flex items-center justify-center gap-2 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-bold rounded-lg shadow-md transition-all duration-300">
                                <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none"
                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                </svg>
                                <span>Export CSV</span>
                            </a>
                        </div>

                        {{-- Rekap Keseluruhan --}}
                        <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="bg-green-50 p-4 rounded-lg border border-green-200">
                                <p class="text-sm font-medium text-green-800">Total Hadir Tepat Waktu</p>
                                <p class="text-3xl font-bold text-green-700">{{ $totalHadir }}</p>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg border border-red-200">
                                <p class="text-sm font-medium text-red-800">Total Terlambat</p>
                                <p class="text-3xl font-bold text-red-700">{{ $totalTelat }}</p>
                            </div>
                        </div>

                        {{-- Tabel Detail Laporan --}}
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-slate-50">
                                    <tr>
                                        @if (!$selectedUser)
                                            <th scope="col"
                                                class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Nama User</th>
                                        @endif
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Tanggal</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Check In</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Check Out</th>
                                        <th scope="col"
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Status</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($attendances as $a)
                                        <tr class="hover:bg-slate-50 transition-colors duration-200">
                                            @if (!$selectedUser)
                                                <td
                                                    class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                    {{ $a->user->name }}</td>
                                            @endif
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                                {{ \Carbon\Carbon::parse($a->attendance_date)->isoFormat('D MMMM YYYY') }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                                {{ \Carbon\Carbon::parse($a->check_in)->isoFormat('HH:mm:ss') }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                                {{ $a->check_out ? \Carbon\Carbon::parse($a->check_out)->isoFormat('HH:mm:ss') : '-' }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                @if ($a->status === 'late')
                                                    <span
                                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Terlambat</span>
                                                @else
                                                    <span
                                                        class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Tepat
                                                        Waktu</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @else
                    {{-- State jika tidak ada data ditemukan --}}
                    <div class="text-center bg-white p-12 rounded-xl shadow-md">
                        <div class="flex flex-col items-center">
                            <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                                viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m.75 12.75h.008v.008H9v-.008m0-4.5h.008v.008H9v-.008m-1.5 8.25h.008v.008H7.5v-.008m0-4.5h.008v.008H7.5v-.008m6.75-4.5h.008v.008h-.008v-.008m0 4.5h.008v.008h-.008v-.008m-4.5-4.5h.008v.008h-.008v-.008m0 4.5h.008v.008h-.008v-.008m-1.5 4.5h.008v.008h-.008v-.008m-1.5-4.5h.008v.008h-.008v-.008m6-8.25h.008v.008h-.008V6.375m0 4.5h.008v.008h-.008v-.008m-4.5 4.5h.008v.008h-.008v-.008m0-4.5h.008v.008h-.008v-.008m-1.5 4.5h.008v.008h-.008v-.008M5.25 6.375h.008v.008H5.25v-.008m0 4.5h.008v.008H5.25v-.008m0 4.5h.008v.008H5.25v-.008m0 4.5h.008v.008H5.25v-.008m.75-12h.008v.008H6v-.008m0 4.5h.008v.008H6v-.008m0 4.5h.008v.008H6v-.008m7.5-4.5h.008v.008h-.008v-.008m0 4.5h.008v.008h-.008v-.008m-1.5 4.5h.008v.008h-.008v-.008m-1.5-4.5h.008v.008h-.008v-.008m-1.5-4.5h.008v.008h-.008v-.008m-1.5 4.5h.008v.008h-.008v-.008" />
                            </svg>
                            <p class="text-xl font-semibold text-slate-700">Data Tidak Ditemukan</p>
                            <p class="text-slate-500 mt-2">Tidak ada data absensi yang cocok dengan filter yang Anda
                                pilih.</p>
                        </div>
                    </div>
                @endif
            @else
                {{-- State Awal sebelum filter --}}
                <div class="text-center bg-white p-12 rounded-xl shadow-md">
                    <div class="flex flex-col items-center">
                        <svg class="w-16 h-16 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none"
                            viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 3c2.755 0 5.455.232 8.083.678.533.09.917.556.917 1.096v1.044a2.25 2.25 0 01-.659 1.591l-5.432 5.432a2.25 2.25 0 00-.659 1.591v2.927a2.25 2.25 0 01-1.244 2.013L9.75 21v-6.572a2.25 2.25 0 00-.659-1.591L3.659 7.409A2.25 2.25 0 013 5.818V4.774c0-.54.384-1.006.917-1.096A48.32 48.32 0 0112 3z" />
                        </svg>
                        <p class="text-xl font-semibold text-slate-700">Mulai Mencari Laporan</p>
                        <p class="text-slate-500 mt-2">Silakan gunakan filter di atas untuk menampilkan laporan
                            absensi.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
