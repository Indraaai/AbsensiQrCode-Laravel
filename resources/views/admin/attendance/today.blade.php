{{--
    File: resources/views/admin/attendance/today.blade.php

    Deskripsi:
    Halaman untuk menampilkan daftar kehadiran secara real-time untuk hari ini.
    Desain ini menggunakan Tailwind CSS untuk menyajikan data dalam tabel yang
    bersih, modern, dan diperbarui secara otomatis menggunakan JavaScript.

    Skema Warna:
    - Primer: #799EFF
    - Latar Belakang: Putih lembut (bg-slate-50)
    - Kontainer: Putih (bg-white)
    - Teks: Abu-abu gelap (text-slate-800)
    - Sukses: Hijau (untuk status 'tepat waktu')
    - Bahaya: Merah (untuk status 'terlambat')
--}}

<x-app-layout>
    {{-- Slot Header untuk Judul Halaman --}}
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Daftar Kehadiran Hari Ini
        </h2>
    </x-slot>

    {{-- Konten Utama Halaman --}}
    <div class="py-12 bg-slate-50">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- Kontainer Tabel --}}
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-xl">
                <div class="p-6 bg-white border-b border-gray-200">
                    <h3 class="text-2xl font-bold text-slate-800">Live Absensi</h3>
                    <p class="mt-1 text-sm text-slate-500">Data diperbarui secara otomatis setiap 10 detik.</p>
                </div>
                {{-- Wrapper untuk responsivitas tabel --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200" id="attendance-table">
                        <thead class="bg-slate-50">
                            <tr>
                                <th scope="col"
                                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Nama</th>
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
                        <tbody class="bg-white divide-y divide-gray-200" id="attendance-body">
                            {{-- State Awal: Memuat Data --}}
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                                    <div class="flex flex-col items-center">
                                        <svg class="animate-spin h-8 w-8 text-[#799EFF] mb-4"
                                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10"
                                                stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor"
                                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                            </path>
                                        </svg>
                                        <p class="text-lg">Memuat data...</p>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- JavaScript untuk Polling Data Real-time --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const attendanceBody = document.getElementById('attendance-body');

                // Fungsi untuk membuat baris tabel dari data
                function createTableRow(row) {
                    let statusBadge;
                    switch (row.status) {
                        case 'late':
                            statusBadge =
                                `<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Terlambat</span>`;
                            break;
                        case 'on_time':
                            statusBadge =
                                `<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Tepat Waktu</span>`;
                            break;
                        default:
                            statusBadge =
                                `<span class="px-3 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-slate-100 text-slate-800">${row.status}</span>`;
                    }

                    // Gabungkan tanggal + waktu agar bisa diparse oleh new Date()
                    const checkInTime = new Date(`${row.attendance_date}T${row.check_in}`);
                    const checkOutTime = row.check_out ? new Date(`${row.attendance_date}T${row.check_out}`) : null;

                    const checkIn = checkInTime.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    });

                    const checkOut = checkOutTime ? checkOutTime.toLocaleTimeString('id-ID', {
                        hour: '2-digit',
                        minute: '2-digit',
                        second: '2-digit'
                    }) : '<span class="text-slate-400">-</span>';

                    return `
        <tr class="hover:bg-slate-50 transition-colors duration-200">
            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">${row.user.name}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${checkIn}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">${checkOut}</td>
            <td class="px-6 py-4 whitespace-nowrap text-sm">${statusBadge}</td>
        </tr>
    `;
                }


                // Fungsi untuk menampilkan state kosong
                function showEmptyState() {
                    attendanceBody.innerHTML = `
                    <tr>
                        <td colspan="4" class="px-6 py-12 text-center text-gray-500">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-gray-300 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                     <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0h18M12 12.75h.008v.008H12v-.008z" />
                                </svg>
                                <p class="text-lg">Belum ada absensi hari ini.</p>
                                <p class="text-sm">Data akan muncul di sini setelah ada yang melakukan check-in.</p>
                            </div>
                        </td>
                    </tr>
                `;
                }

                // Fungsi utama untuk mengambil dan menampilkan data
                async function fetchAttendance() {
                    try {
                        const response = await fetch("{{ route('admin.attendance.live') }}", {
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest', // Header penting untuk request AJAX
                            }
                        });
                        const data = await response.json();

                        if (data.length === 0) {
                            showEmptyState();
                            return;
                        }

                        attendanceBody.innerHTML = data.map(createTableRow).join('');

                    } catch (error) {
                        console.error('Gagal mengambil data absensi:', error);
                        attendanceBody.innerHTML = `
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-red-500">
                                Gagal memuat data. Silakan coba muat ulang halaman.
                            </td>
                        </tr>
                    `;
                    }
                }

                // Panggil fungsi saat halaman dimuat dan set interval
                fetchAttendance();
                setInterval(fetchAttendance, 10000); // refresh setiap 10 detik
            });
        </script>
    @endpush
</x-app-layout>
