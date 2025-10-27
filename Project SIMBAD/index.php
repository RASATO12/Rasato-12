<?php include 'includes/header.php'; ?>

<section class="hero-search">
    <h1 style="color: var(--primary-color); background-color: rgba(255, 255, 255, 0.9); display: inline-block; padding: 10px 20px; border-radius: 5px; margin-bottom: 20px;">
        Temukan Mobil Terbaik untuk Perjalanan Anda
    </h1>

    <form action="katalog.php" method="GET" class="search-form">

        <div class="form-group">
            <label for="lokasi-ambil">Lokasi Ambil</label>
            <input type="text" name="lokasi" id="lokasi-ambil" placeholder="Cth: Jakarta">
        </div>

        <div class="form-group date-input">
            <label for="tgl-ambil">Tanggal Ambil</label>
            <input type="date" name="tgl_ambil" id="tgl-ambil" required>
        </div>

        <div class="form-group date-input">
            <label for="tgl-kembali">Tanggal Kembali</label>
            <input type="date" name="tgl_kembali" id="tgl-kembali" required>
        </div>

        <div class="form-group">
            <label for="tipe-mobil">Kelas Mobil</label>
            <select name="kelas_mobil" id="tipe-mobil">
                <option value="all">Semua Kelas Mobil</option>
                <option value="mpv">1. MPV (Populer)</option>
                <option value="innova">2. MPV Premium</option>
                <option value="citycar">3. City Car/LCGC</option>
                <option value="suv">4. SUV</option>
                <option value="minibus">5. Minibus/Van</option>
                <option value="mewah">6. Kelas Mewah</option>
            </select>
        </div>

        <button type="submit" class="btn-primary search-btn">Cari Mobil</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>