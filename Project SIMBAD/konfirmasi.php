<?php
// konfirmasi.php

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Ambil dan Bersihkan Data (Sanitasi)
    $nama = htmlspecialchars($_POST['nama']);
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    $telepon = htmlspecialchars($_POST['telepon']);
    $pembayaran = htmlspecialchars($_POST['pembayaran']);

    // 2. Lakukan Validasi Sisi Server
    if (empty($nama) || empty($email) || empty($telepon)) {
        die("Semua field wajib diisi.");
    }

    // 3. Logika PHP untuk Penyimpanan ke Database (DB Connection harus ada)
    // $stmt = $pdo->prepare("INSERT INTO bookings (nama, email, phone, payment_method) VALUES (?, ?, ?, ?)");
    // $stmt->execute([$nama, $email, $telepon, $pembayaran]);

    // 4. Tampilkan Halaman Sukses
    include 'includes/header.php';
    echo '<section class="info-section success-page" style="text-align: center; padding: 50px;">';
    echo '<h2>✅ Pemesanan Berhasil!</h2>';
    echo '<p>Terima kasih, ' . $nama . '. Detail pemesanan dan instruksi pembayaran telah dikirim ke email <strong>' . $email . '</strong>.</p>';
    echo '<p>Metode Pembayaran: <strong>' . $pembayaran . '</strong>.</p>';
    echo '<a href="index.php" class="btn-primary" style="margin-top: 20px;">Kembali ke Katalog</a>';
    echo '</section>';
    include 'includes/footer.php';
} else {
    // Jika diakses tanpa POST
    header("Location: booking.php");
    exit();
}
