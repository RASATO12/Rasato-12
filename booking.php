<?php include 'includes/header.php'; ?>

<section class="booking-section">
    <h2>Detail Pemesanan Mobil</h2>
    <div class="booking-layout">
        <div class="booking-summary">
            <h3>Mobil: Toyota Avanza</h3>
            <p>Periode: 15 Okt - 17 Okt (2 hari)</p>
            <p>Total: **Rp 700.000**</p>
        </div>
        <div class="booking-form-container">
            <h3>Lengkapi Data Diri</h3>
            <form action="konfirmasi.php" method="POST" class="checkout-form">
                <input type="text" name="nama" placeholder="Nama Lengkap" required>
                <input type="email" name="email" placeholder="Email" required>
                <input type="tel" name="telepon" placeholder="Nomor HP (WA)" required>

                <h3>Metode Pembayaran (Keamanan)</h3>
                <select name="pembayaran" required>
                    <option value="">Pilih Metode</option>
                    <option value="transfer">Transfer Bank</option>
                    <option value="virtual_account">Virtual Account</option>
                </select>

                <label>
                    <input type="checkbox" required> Saya setuju dengan Syarat & Ketentuan.
                </label>

                <button type="submit" class="btn-primary">Lanjutkan Pembayaran</button>
            </form>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>