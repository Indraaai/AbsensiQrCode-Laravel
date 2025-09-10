<!DOCTYPE html>
<html>

<head>
    <title>Scan Absensi</title>
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
</head>

<body>
    <h2>Scan QR Code untuk Absensi</h2>
    <div id="reader" style="width: 300px;"></div>
    <div id="result"></div>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            document.getElementById('result').innerHTML = "QR Terdeteksi: " + decodedText;

            fetch('/api/absensi/scan', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        unique_key: decodedText
                    })
                })
                .then(response => response.json())
                .then(data => {
                    alert('Status: ' + data.message);
                })
                .catch(error => {
                    alert('Gagal absen!');
                    console.error(error);
                });

            html5QrcodeScanner.clear(); // Optional: hentikan kamera setelah scan
        }

        let html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: 250
            });
        html5QrcodeScanner.render(onScanSuccess);
    </script>
</body>

</html>
