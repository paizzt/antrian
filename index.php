<!DOCTYPE html>
<html>
<head>
    <title>Ambil Antrian</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h1>Sistem Antrian Klinik</h1>
        <div class="card">
            <h2>Nomor Saat Ini</h2>
            <div id="display-nomor" class="nomor-besar">-</div>
            <p>Sisa Antrian: <span id="sisa-antrian">0</span></p>
        </div>
        <button onclick="ambilAntrian()" class="btn-ambil">AMBIL NOMOR ANTRIAN</button>
    </div>

    <script>
        // Fungsi Update Layar Realtime setiap 2 detik
        function updateDisplay() {
            fetch('api.php?action=cek_status')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('display-nomor').innerText = data.sedang_dilayani;
                    document.getElementById('sisa-antrian').innerText = data.sisa_antrian;
                });
        }
        setInterval(updateDisplay, 2000); // Polling setiap 2 detik

        // Fungsi Ambil Antrian
        function ambilAntrian() {
            fetch('api.php?action=ambil_antrian')
                .then(response => response.json())
                .then(data => {
                    alert("Nomor Antrian Anda: " + data.nomor);
                    updateDisplay();
                });
        }
        updateDisplay(); // Jalankan saat pertama load
    </script>
</body>
</html>