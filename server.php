<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Menangkap data 'nama' dari request POST dan menghapus spasi berlebih di awal/akhir
    $nama = isset($_POST['nama']) ? trim($_POST['nama']) : '';

    // Validasi input tidak boleh kosong
    if ($nama === '') {
        echo "Input nama tidak boleh kosong!";
    } else {
        // Mengamankan karakter khusus HTML untuk mencegah celah XSS
        $namaAman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        echo "Halo, " . $namaAman . "! Selamat datang di AJAX!";
    }
}
?>