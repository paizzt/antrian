<!DOCTYPE html>
<html>
<head>
    <title>Petugas Loket</title>
    <link rel="stylesheet" href="style.css">
    <style>body { background-color: #f0f8ff; }</style> </head>
<body>
    <div class="container">
        <h1>Panel Petugas</h1>
        <div class="card">
            <h2>Sedang Melayani</h2>
            <div id="display-nomor" class="nomor-besar">-</div>
        </div>
        <button onclick="panggilNext()" class="btn-panggil">PANGGIL BERIKUTNYA</button>
    </div>

    <script>
        function updateDisplay() {
            fetch('api.php?action=cek_status')
                .then(response => response.json())
                .then(data => {
                    document.getElementById('display-nomor').innerText = data.sedang_dilayani;
                });
        }
        setInterval(updateDisplay, 2000);

        function panggilNext() {
            fetch('api.php?action=panggil_next')
                .then(response => response.json())
                .then(data => {
                    if(data.status == 'empty') {
                        alert("Tidak ada antrian menunggu!");
                    } else {
                        // Di sini nanti bisa tambah suara "Ting Tung"
                        updateDisplay();
                    }
                });
        }
        updateDisplay();
    </script>
</body>
</html>