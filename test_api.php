<?php
// Skrip sederhana untuk Unit Testing API
// Cara pakai: Buka localhost/antrian/test_api.php

function test_api($url) {
    $response = file_get_contents($url);
    return json_decode($response, true);
}

$base_url = "http://localhost/antrian/api.php"; 

echo "<h2>Mulai Unit Testing...</h2>";

// TEST 1: Cek Status
$data = test_api($base_url . "?action=cek_status");
if (isset($data['sedang_dilayani']) && isset($data['sisa_antrian'])) {
    echo "[PASS] Endpoint cek_status merespon dengan benar.<br>";
} else {
    echo "[FAIL] Endpoint cek_status bermasalah.<br>";
}

// TEST 2: Ambil Antrian
$data = test_api($base_url . "?action=ambil_antrian");
if ($data['status'] == 'success' && strpos($data['nomor'], 'A-') !== false) {
    echo "[PASS] Endpoint ambil_antrian berhasil generate nomor: " . $data['nomor'] . "<br>";
} else {
    echo "[FAIL] Gagal ambil antrian.<br>";
}

// TEST 3: Panggil Next
$data = test_api($base_url . "?action=panggil_next");
if ($data['status'] == 'success' || $data['status'] == 'empty') {
    echo "[PASS] Endpoint panggil_next berjalan. Pesan: " . $data['pesan'] . "<br>";
} else {
    echo "[FAIL] Gagal memanggil antrian.<br>";
}
?>