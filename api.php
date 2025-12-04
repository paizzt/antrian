<?php
include 'db.php';
header('Content-Type: application/json');

$action = $_GET['action'];

// 1. Ambil Antrian Baru (Untuk Pengunjung)
if ($action == 'ambil_antrian') {
    // Cek nomor terakhir
    $result = mysqli_query($conn, "SELECT id FROM antrian ORDER BY id DESC LIMIT 1");
    $row = mysqli_fetch_assoc($result);
    $next_num = $row ? $row['id'] + 1 : 1;
    $nomor_baru = "A-" . str_pad($next_num, 3, '0', STR_PAD_LEFT); // Format A-001

    $query = "INSERT INTO antrian (nomor_antrian, status) VALUES ('$nomor_baru', 'menunggu')";
    if (mysqli_query($conn, $query)) {
        echo json_encode(['status' => 'success', 'nomor' => $nomor_baru]);
    } else {
        echo json_encode(['status' => 'error']);
    }
}

// 2. Cek Status Terkini (Untuk Tampilan Realtime)
elseif ($action == 'cek_status') {
    // Ambil yang sedang dilayani
    $served = mysqli_query($conn, "SELECT nomor_antrian FROM antrian WHERE status='dilayani' ORDER BY id DESC LIMIT 1");
    $row_served = mysqli_fetch_assoc($served);

    // Hitung sisa antrian menunggu
    $waiting = mysqli_query($conn, "SELECT count(*) as total FROM antrian WHERE status='menunggu'");
    $row_waiting = mysqli_fetch_assoc($waiting);

    echo json_encode([
        'sedang_dilayani' => $row_served ? $row_served['nomor_antrian'] : '-',
        'sisa_antrian' => $row_waiting['total']
    ]);
}

// 3. Panggil Antrian Selanjutnya (Untuk Petugas)
elseif ($action == 'panggil_next') {
    // Ubah status yang sedang dilayani menjadi 'selesai'
    mysqli_query($conn, "UPDATE antrian SET status='selesai' WHERE status='dilayani'");

    // Ambil antrian menunggu paling lama (FIFO), ubah jadi 'dilayani'
    $next = mysqli_query($conn, "SELECT id, nomor_antrian FROM antrian WHERE status='menunggu' ORDER BY id ASC LIMIT 1");
    $row = mysqli_fetch_assoc($next);

    if ($row) {
        $id = $row['id'];
        mysqli_query($conn, "UPDATE antrian SET status='dilayani' WHERE id=$id");
        echo json_encode(['status' => 'success', 'pesan' => 'Memanggil ' . $row['nomor_antrian']]);
    } else {
        echo json_encode(['status' => 'empty', 'pesan' => 'Antrian habis']);
    }
}
?>