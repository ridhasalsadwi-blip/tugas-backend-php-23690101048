<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Pastikan semua field ada
    if (!isset($_POST['name'], $_POST['message'], $_POST['email'], $_POST['nohp'])) {
        echo "❌ Data form belum dikirim dengan benar";
        exit;
    }

    // Ambil & sanitasi
    $name    = htmlspecialchars(trim($_POST['name']));
    $message = htmlspecialchars(trim($_POST['message']));
    $email   = htmlspecialchars(trim($_POST['email']));
    $nohp    = trim($_POST['nohp']);

    // VALIDASI KOSONG
    if ($name === '') {
        echo "❌ Nama tidak boleh kosong";
        exit;
    }

    if ($message === '') {
        echo "❌ Pesan tidak boleh kosong";
        exit;
    }

    // VALIDASI PANJANG
    if (strlen($name) < 3) {
        echo "❌ Nama minimal 3 karakter";
        exit;
    }

    if (strlen($message) < 10) {
        echo "❌ Pesan minimal 10 karakter";
        exit;
    }

    // VALIDASI FORMAT
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "❌ Email tidak valid";
        exit;
    }

    if ($nohp === '' || ! is_numeric($nohp)) {
        echo "❌ Nomor HP harus diisi dan berupa angka";
        exit;
    }

    // OUTPUT SESUAI TUGAS
    echo "Terima kasih <b>$name</b>, pesan <i>$message</i> telah diterima.<br>";
    echo "Email: $email<br>";
    echo "No HP: $nohp";

} else {
    echo "Metode Request Tidak Valid";
}
?>