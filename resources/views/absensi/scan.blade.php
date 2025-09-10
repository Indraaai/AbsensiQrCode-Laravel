<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Scan Absensi QR Code</title>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding-top: 40px;
            background-color: #f4f4f4;
        }

        #reader {
            width: 1000px;
            margin: auto;
        }

        #result {
            margin-top: 20px;
            font-size: 18px;
            font-weight: bold;
        }

        .alert-success {
            color: green;
        }

        .alert-error {
            color: red;
        }
    </style>
</head>

<body>

    <h1>Scan QR Code untuk Absensi</h1>
    <div id="reader"></div>
    <div id="result"></div>

    <script>
        function onScanSuccess(decodedText, decodedResult) {
            html5QrcodeScanner.clear().then(() => {
                fetch('/api/absensi/scan', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                        },
                        body: JSON.stringify({
                            unique_key: decodedText
                        })
                    })
                    .then(response => response.json())
                    .then(data => {
                        let resultDiv = document.getElementById('result');

                        if (data.status === 'success') {
                            resultDiv.innerHTML = `<div class="alert-success">${data.message}</div>`;
                        } else {
                            resultDiv.innerHTML =
                                `<div class="alert-error">${data.message || 'Terjadi kesalahan!'}</div>`;
                        }
                    })
                    .catch(error => {
                        document.getElementById('result').innerHTML =
                            `<div class="alert-error">Gagal mengirim data ke server.</div>`;
                        console.error(error);
                    });
            });
        }

        const html5QrcodeScanner = new Html5QrcodeScanner(
            "reader", {
                fps: 10,
                qrbox: {
                    width: 1000,
                    height: 1000
                }
            },
            false
        );
        html5QrcodeScanner.render(onScanSuccess);
    </script>

</body>

</html>
