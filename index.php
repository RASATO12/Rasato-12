<?php include 'includes/header.php'; ?>

<section class="hero-search">
    <h1>Temukan Mobil Terbaik untuk Perjalanan Anda</h1>
    
    <form class="search-form" id="car-search-form">
        
        <div class="form-group">
            <label for="lokasi-ambil">Lokasi Ambil</label>
            <input type="text" id="lokasi-ambil" placeholder="Cth: Jakarta">
        </div>

        <div class="form-group date-input">
            <label for="tgl-ambil">Tanggal Ambil</label>
            <input type="date" id="tgl-ambil" required>
        </div>

        <div class="form-group date-input">
            <label for="tgl-kembali">Tanggal Kembali</label>
            <input type="date" id="tgl-kembali" required>
        </div>

        <div class="form-group">
            <label for="tipe-mobil">Tipe Mobil</label>
            <select id="tipe-mobil">
                <option value="">Semua Tipe</option>
                <option value="sedan">Sedan</option>
                <option value="suv">SUV</option>
            </select>
        </div>

        <button type="submit" class="btn-primary search-btn">Cari Mobil</button>
    </form>
</section>