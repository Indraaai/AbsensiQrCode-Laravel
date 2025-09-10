<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Scan QR Code untuk Absensi</title>

    {{-- Tailwind CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- Library QR Code Scanner --}}
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    {{-- Konfigurasi Kustom Tailwind --}}
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#799EFF',
                            light: '#E4E9FF',
                            dark: '#6289E8',
                        },
                        slate: {
                            50: '#f8fafc',
                            100: '#f1f5f9',
                            200: '#e2e8f0',
                            300: '#cbd5e1',
                            400: '#94a3b8',
                            500: '#64748b',
                            600: '#475569',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0f172a',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        /* Animasi untuk garis pemindai */
        #reader__scan_region {
            position: relative;
            overflow: hidden;
        }

        #reader__scan_region::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 4px;
            background: linear-gradient(90deg, transparent, #799EFF, transparent);
            animation: scan 2s infinite linear;
            box-shadow: 0 0 10px #799EFF;
        }

        @keyframes scan {
            0% {
                transform: translateY(-10px);
            }

            50% {
                transform: translateY(calc(100% - 4px));
            }

            100% {
                transform: translateY(-10px);
            }
        }

        /* Perbaikan tampilan scanner */
        #reader {
            width: 100%;
            max-width: 400px;
            margin: 0 auto;
        }

        #reader__dashboard_section {
            padding: 10px;
        }

        #reader__camera_selection {
            width: 100%;
            margin-bottom: 10px;
        }

        video {
            width: 100% !important;
            height: auto !important;
            object-fit: cover;
        }
    </style>
</head>

<body class="bg-slate-50 flex items-center justify-center min-h-screen p-4">
    <main class="w-full max-w-6xl bg-white rounded-2xl shadow-2xl grid lg:grid-cols-2">
        <div
            class="hidden lg:flex flex-col items-center justify-center p-12 bg-indigo-500 text-white text-center rounded-l-2xl">
            <div class="w-3/4">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo Sistem Absensi"
                    class="w-full h-full object-cover rounded-full border-4 border-indigo-400 shadow-lg">
            </div>

            <h2 class="mt-8 text-3xl font-bold tracking-tight">
                Sistem Absensi Digital
            </h2>
            <p class="mt-4 text-indigo-200 max-w-md">
                Selamat datang! Lakukan absensi dengan cepat dan efisien hanya dengan memindai QR code Anda.
            </p>

            <div class="mt-10 pt-8 border-t border-indigo-500 w-full max-w-xs">
                <p class="text-sm text-indigo-300">Belum memiliki Qr code ?</p>
                <a href="{{ route('login') }}"
                    class="mt-2 inline-block px-6 py-2 text-sm font-semibold bg-white text-indigo-600 rounded-full hover:bg-slate-100 transition-colors">
                    Login untuk melihat qr code anda
                </a>
            </div>
        </div>

        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <div class="text-center">

                <h1 class="text-3xl font-bold text-slate-800">Scan untuk Absen</h1>
                <p class="text-slate-500 mt-2 mb-6">Arahkan kamera ke QR code atau unggah gambar.</p>

                {{-- Area Pembaca QR Code --}}
                <div id="reader"
                    class="w-full max-w-xs mx-auto border-4 border-slate-200 rounded-xl overflow-hidden shadow-inner bg-slate-100">
                    {{-- Konten scanner akan dimuat di sini oleh JavaScript --}}
                </div>

                {{-- Area Hasil Scan --}}
                <div id="result"
                    class="mt-6 p-4 rounded-lg text-sm font-semibold min-h-[56px] flex items-center justify-center bg-slate-100 text-slate-600">
                    Arahkan kamera atau pilih gambar untuk memulai.
                </div>

                {{-- Kontrol Kamera & Upload --}}
                <div class="mt-6 max-w-xs mx-auto">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <button id="start"
                            class="w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-primary hover:bg-primary-dark text-white font-bold rounded-lg shadow-md transition-all duration-300">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z" />
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 12.75a4.5 4.5 0 11-9 0 4.5 4.5 0 019 0zM18.75 10.5h.008v.008h-.008V10.5z" />
                            </svg>
                            <span>Mulai</span>
                        </button>
                        <label for="upload"
                            class="cursor-pointer w-full inline-flex items-center justify-center gap-2 px-4 py-3 bg-slate-600 hover:bg-slate-700 text-white font-bold rounded-lg shadow-md transition-all duration-300">
                            <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                            </svg>
                            <span>Unggah</span>
                        </label>
                        <input type="file" id="upload" accept="image/*" class="hidden" />
                    </div>
                    <button id="stop"
                        class="hidden mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-bold rounded-lg shadow-md transition-all duration-300">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25v13.5m-7.5-13.5v13.5" />
                        </svg>
                        <span>Hentikan Kamera</span>
                    </button>

                    <button id="toggleFlash"
                        class="hidden mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2 bg-yellow-500 hover:bg-yellow-600 text-white font-bold rounded-lg shadow-md transition-all duration-300">
                        <svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                            stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" />
                        </svg>
                        <span>Nyalakan Flash</span>
                    </button>
                </div>

            </div>
        </div>
    </main>


    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const html5QrCode = new Html5Qrcode("reader");
            const resultDiv = document.getElementById("result");
            const startBtn = document.getElementById("start");
            const stopBtn = document.getElementById("stop");
            const toggleFlashBtn = document.getElementById("toggleFlash");
            const uploadInput = document.getElementById("upload");

            let isScanning = false;
            let isFlashOn = false;
            let currentCameraId = null;

            function showResult(message, type = "info") {
                resultDiv.innerHTML = message;
                resultDiv.classList.remove('bg-slate-100', 'text-slate-600', 'bg-green-100', 'text-green-800',
                    'bg-red-100', 'text-red-800', 'bg-orange-100', 'text-orange-800');

                switch (type) {
                    case 'success':
                        resultDiv.classList.add('bg-green-100', 'text-green-800');
                        break;
                    case 'error':
                        resultDiv.classList.add('bg-red-100', 'text-red-800');
                        break;
                    case 'warning':
                        resultDiv.classList.add('bg-orange-100', 'text-orange-800');
                        break;
                    default:
                        resultDiv.classList.add('bg-slate-100', 'text-slate-600');
                }
            }

            function sendToBackend(decodedText) {
                showResult("Mengirim data ke server...", "warning");

                fetch("{{ route('absensi.submit') }}", {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        body: JSON.stringify({
                            code: decodedText
                        })
                    })
                    .then(async response => {
                        const data = await response.json();

                        // Tampilkan di kotak result
                        showResult(`<strong>${data.message}</strong>`, data.type);

                        // SweetAlert berdasarkan status dan pesan
                        if (data.type === "success") {
                            Swal.fire({
                                icon: 'success',
                                title: 'Absen Berhasil!',
                                text: data.message,
                                timer: 2500,
                                showConfirmButton: false
                            });
                        } else if (data.message.includes("telat")) {
                            Swal.fire({
                                icon: 'warning',
                                title: 'Anda Terlambat',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else if (data.message.includes("ditutup")) {
                            Swal.fire({
                                icon: 'error',
                                title: 'Absensi Ditutup',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else if (data.type === "info") {
                            Swal.fire({
                                icon: 'info',
                                title: 'Informasi Absensi',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire({
                                icon: 'error',
                                title: 'Gagal',
                                text: data.message,
                                timer: 3000,
                                showConfirmButton: false
                            });
                        }
                    })
                    .catch(err => {
                        showResult(`<strong>❌ Terjadi Kesalahan:</strong> Gagal terhubung ke server.`, "error");
                        Swal.fire({
                            icon: 'error',
                            title: 'Server Error',
                            text: 'Gagal mengirim data ke server.',
                            timer: 3000,
                            showConfirmButton: false
                        });
                        console.error('Fetch error:', err);
                    });
            }


            const qrCodeSuccessCallback = (decodedText, decodedResult) => {
                if (isScanning) {
                    html5QrCode.stop().then(() => {
                        isScanning = false;
                        stopBtn.classList.add('hidden');
                        toggleFlashBtn.classList.add('hidden');
                        startBtn.classList.remove('hidden');
                        sendToBackend(decodedText);
                    }).catch(console.error);
                }
            };

            const config = {
                fps: 20, // Meningkatkan frame rate untuk deteksi lebih cepat
                qrbox: {
                    width: 250,
                    height: 250
                },
                aspectRatio: 1.0, // Rasio aspek 1:1 untuk fokus yang lebih baik
                disableFlip: false, // Memungkinkan deteksi dari berbagai orientasi
                experimentalFeatures: {
                    useBarCodeDetectorIfSupported: true
                },
                rememberLastUsedCamera: true // Mengingat kamera terakhir yang digunakan
            };

            // Fungsi untuk toggle flash/torch
            async function toggleFlash() {
                if (!currentCameraId) return;

                try {
                    if (isFlashOn) {
                        await html5QrCode.applyVideoConstraints(currentCameraId, {
                            advanced: [{
                                torch: false
                            }]
                        });
                        isFlashOn = false;
                        toggleFlashBtn.innerHTML =
                            '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75 2.383a14.406 14.406 0 01-3 0M14.25 18v-.192c0-.983.658-1.823 1.508-2.316a7.5 7.5 0 10-7.517 0c.85.493 1.509 1.333 1.509 2.316V18" /></svg><span>Nyalakan Flash</span>';
                    } else {
                        await html5QrCode.applyVideoConstraints(currentCameraId, {
                            advanced: [{
                                torch: true
                            }]
                        });
                        isFlashOn = true;
                        toggleFlashBtn.innerHTML =
                            '<svg class="w-5 h-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg><span>Matikan Flash</span>';
                    }
                } catch (err) {
                    console.error("Error toggling flash:", err);
                    showResult("Gagal mengontrol flash", "error");
                }
            }

            startBtn.addEventListener("click", async () => {
                if (isScanning) return;

                showResult("Mengaktifkan kamera...", "info");

                try {
                    // Dapatkan daftar kamera yang tersedia
                    const cameras = await Html5Qrcode.getCameras();
                    if (cameras && cameras.length > 0) {
                        // Cari kamera belakang (environment) atau gunakan kamera pertama
                        let cameraId = null;
                        const backCamera = cameras.find(cam =>
                            cam.label.toLowerCase().includes('back') ||
                            cam.label.toLowerCase().includes('rear') ||
                            cam.label.toLowerCase().includes('environment')
                        );

                        if (backCamera) {
                            cameraId = backCamera.id;
                        } else {
                            cameraId = cameras[0].id;
                        }
                        currentCameraId = cameraId;

                        // Mulai scanner dengan kamera yang dipilih
                        await html5QrCode.start(
                            cameraId,
                            config,
                            qrCodeSuccessCallback,
                            (errorMessage) => {
                                // Pesan error ditangani di sini
                                console.log(`QR Code error: ${errorMessage}`);
                            }
                        ).then(() => {
                            isScanning = true;
                            startBtn.classList.add('hidden');
                            stopBtn.classList.remove('hidden');

                            // Periksa apakah kamera mendukung flash
                            const device = cameras.find(d => d.id === cameraId);
                            if (device && device.getCapabilities && device.getCapabilities()
                                .torch) {
                                toggleFlashBtn.classList.remove('hidden');
                            }

                            showResult("Arahkan kamera ke QR Code", "info");
                        });
                    } else {
                        throw new Error("Tidak ada kamera yang ditemukan");
                    }
                } catch (err) {
                    showResult(`Gagal mengakses kamera: ${err}. Pastikan Anda memberi izin.`, "error");
                    console.error(err);
                }
            });

            stopBtn.addEventListener("click", () => {
                if (!isScanning) return;
                html5QrCode.stop().then(() => {
                    isScanning = false;
                    isFlashOn = false;
                    stopBtn.classList.add('hidden');
                    toggleFlashBtn.classList.add('hidden');
                    startBtn.classList.remove('hidden');
                    showResult("Kamera dihentikan.", "info");
                }).catch(err => {
                    showResult(`Gagal menghentikan kamera.`, "error");
                });
            });

            toggleFlashBtn.addEventListener("click", toggleFlash);

            uploadInput.addEventListener("change", e => {
                const file = e.target.files[0];
                if (!file) return;

                const processFile = () => {
                    html5QrCode.scanFile(file, true)
                        .then(decodedText => {
                            if (decodedText) {
                                sendToBackend(decodedText);
                            } else {
                                showResult("Tidak dapat menemukan QR code dalam gambar", "error");
                            }
                        })
                        .catch(err => showResult(`Gagal membaca QR dari gambar: ${err}`, "error"));
                };

                if (isScanning) {
                    html5QrCode.stop().then(() => {
                        isScanning = false;
                        stopBtn.classList.add('hidden');
                        toggleFlashBtn.classList.add('hidden');
                        startBtn.classList.remove('hidden');
                        processFile();
                    });
                } else {
                    processFile();
                }
            });
        });
    </script>
</body>

</html>
