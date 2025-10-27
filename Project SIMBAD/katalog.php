<?php
include 'includes/header.php';

// === LOGIKA PENANGANAN PENCARIAN DARI INDEX.PHP (Formulir GET) ===
// Mengambil data dari URL.
$lokasi = isset($_GET['lokasi']) ? htmlspecialchars($_GET['lokasi']) : 'Semua Lokasi';
$kelas = isset($_GET['kelas_mobil']) ? htmlspecialchars($_GET['kelas_mobil']) : 'all';

// Fungsi bantuan untuk memeriksa apakah kelas mobil harus ditampilkan
function shouldDisplayCar($current_class, $selected_class)
{
    // Jika user memilih 'all' (Semua Kelas), tampilkan semua mobil
    if ($selected_class == 'all' || $selected_class == 'Semua Kelas') {
        return true;
    }

    // Perlakuan Khusus untuk SUV, karena SUV_Premium juga masuk kategori 'SUV'
    if ($selected_class == 'suv') {
        return ($current_class == 'suv' || $current_class == 'suv_premium');
    }

    // Untuk kelas lain, bandingkan langsung
    if ($current_class == $selected_class) {
        return true;
    }
    return false;
}
// =================================================================

?>

<section class="catalog-page-header" style="text-align: center; padding: 40px 0;">
    <h1>Pilih Mobil Terbaik untuk Perjalanan Anda</h1>
    <p>
        Menampilkan hasil untuk: **<?php echo $lokasi; ?>** dan Kelas **<?php echo $kelas == 'all' ? 'Semua Kelas' : strtoupper($kelas); ?>**.
        <?php if ($kelas != 'all' || $lokasi != 'Semua Lokasi') echo '<br>(Cari ulang untuk melihat semua mobil)'; ?>
    </p>
</section>

<section class="car-catalog">
    <div class="catalog-grid" id="catalog-grid">

        <?php
        // Variabel untuk melacak apakah ada mobil yang ditampilkan 
        $cars_displayed = false;
        ?>

        <?php if (shouldDisplayCar('mpv', $kelas)) : ?>
            <h2 style="grid-column: 1 / -1; margin-top: 20px;">1. Kelas MPV Populer</h2>
            <?php $cars_displayed = true; ?>

            <div class="car-card" data-class="mpv">
                <img src="https://www.mpm-rent.com/_next/image?url=https%3A%2F%2Fcms.mpm-rent.com%2Fapi%2Fshow-image%3Fpath_file%3Dnews%2F3%2F1695786549.webp&w=1920&q=75" alt="Toyota Avanza">
                <div class="car-info">
                    <h3>Toyota Avanza <span class="badge mpv">MPV Populer</span></h3>
                    <p>Otomatis | 7 Penumpang | Populer</p>
                    <div class="price">Rp 350.000 / hari</div>
                    <a href="booking.php?car=avanza" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="mpv">
                <img src="https://www.daya-daihatsu.com/library/2022/02/15-ads-1644319183.png" alt="Daihatsu Xenia">
                <div class="car-info">
                    <h3>Daihatsu Xenia <span class="badge mpv">MPV Populer</span></h3>
                    <p>Manual | 7 Penumpang | Ekonomis</p>
                    <div class="price">Rp 340.000 / hari</div>
                    <a href="booking.php?car=xenia" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="mpv">
                <img src="https://storage.googleapis.com/gcmkscsp001/public/media-assets/483f91da-09c5-4fc8-9e8f-6de540f6949d/conversions/26my-xp-exterior-front-left-rhd-u33-f-optimized-optimized.webp?GoogleAccessId=bsidevops%40gp-prod-mmksi-web-01.iam.gserviceaccount.com&Expires=1760996127&Signature=FMs6LgCDdjsDD4aQz%2FmPmXtsOJ9JZCJEATqZiyabY1%2BLhSLedy4k06FMpNMoGJ%2B3lR2dEmyEJNrVlelzvpseNMtz8%2FowQNDegCeBNzPAMW3mfzW90ZynTL0dGkGCVOpQvUBNbNx%2BSd5BlZvpZRIGa%2BaweoWseGdCaL2e4M7GM5LmBvww6TlqFKwRK48E76jyXWGAkUSEJJAADpdtrYy%2Bipuw7d9zAEzUM1N0fRyRS6akKEcUIbU84SJaHFUk3TMTLPcAt0HH9ZM%2BHh4A8S90nKMPGU%2FPlC3oPEnJ5W78zvLKnNvYnmaT%2F2dvjHchYaYsKt8x4H9x3%2BU8Op9vGfsPVg%3D%3D" alt="Mitsubishi Xpander">
                <div class="car-info">
                    <h3>Mitsubishi Xpander <span class="badge mpv">MPV Populer</span></h3>
                    <p>Otomatis | 7 Penumpang | Modern</p>
                    <div class="price">Rp 400.000 / hari</div>
                    <a href="booking.php?car=xpander" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="mpv">
                <img src="https://suzukidealerdepok.com/storage/2025/02/suzuki_suzuki_full01.jpg.webp" alt="Suzuki Ertiga">
                <div class="car-info">
                    <h3>Suzuki Ertiga <span class="badge mpv">MPV Populer</span></h3>
                    <p>Manual | 7 Penumpang | Nyaman</p>
                    <div class="price">Rp 370.000 / hari</div>
                    <a href="booking.php?car=ertiga" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="mpv">
                <img src="https://hondapradana.com/wp-content/uploads/2018/07/x4aKGsbTqFNHAvH3KaYq_honda_id_modernsteel.png" alt="Honda Mobilio">
                <div class="car-info">
                    <h3>Honda Mobilio <span class="badge mpv">MPV Populer</span></h3>
                    <p>Otomatis | 7 Penumpang | Fleksibel</p>
                    <div class="price">Rp 380.000 / hari</div>
                    <a href="booking.php?car=mobilio" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>
        <?php endif; // End MPV Populer 
        ?>

        <?php if (shouldDisplayCar('innova', $kelas)) : ?>
            <h2 style="grid-column: 1 / -1; margin-top: 30px;">2. Kelas MPV Menengah/Premium</h2>
            <?php $cars_displayed = true; ?>

            <div class="car-card" data-class="innova">
                <img src="https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/101/MTA-179161364/toyota_booking_fee_toyota_innova_zenix_-tdp-_full01_dnijsab4.jpg" alt="Toyota Innova Zenix">
                <div class="car-info">
                    <h3>Toyota Kijang Innova (Zenix) <span class="badge premium">Premium</span></h3>
                    <p>Otomatis | 7 Penumpang | Kenyamanan Ekstra</p>
                    <div class="price">Rp 750.000 / hari</div>
                    <a href="booking.php?car=zenix" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>
        <?php endif; // End MPV Premium 
        ?>

        <?php if (shouldDisplayCar('citycar', $kelas)) : ?>
            <h2 style="grid-column: 1 / -1; margin-top: 30px;">3. Kelas City Car/LCGC</h2>
            <?php $cars_displayed = true; ?>

            <div class="car-card" data-class="citycar">
                <img src="https://hondamuliacianjur.co.id/wp-content/uploads/2019/05/BRIO_3per4-Front-1.png" alt="Honda Brio">
                <div class="car-info">
                    <h3>Honda Brio <span class="badge citycar">City Car</span></h3>
                    <p>Otomatis | 4 Penumpang | Lincah Kota</p>
                    <div class="price">Rp 280.000 / hari</div>
                    <a href="booking.php?car=brio" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="citycar">
                <img src="https://res.cloudinary.com/mufautoshow/image/upload/f_auto,w_1200/v1704781778/mos/news/1704781481_toyota-agya-gr-sport-produk-lcgc-favorit-konsumen-indonesia.jpg" alt="Toyota Agya">
                <div class="car-info">
                    <h3>Toyota Agya <span class="badge citycar">LCGC</span></h3>
                    <p>Manual | 5 Penumpang | Irit</p>
                    <div class="price">Rp 260.000 / hari</div>
                    <a href="booking.php?car=agya" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="citycar">
                <img src="https://static.wixstatic.com/media/403b0a_6312571a262d409abda44210428e1064~mv2.png/v1/fill/w_980,h_588,al_c,q_90,usm_0.66_1.00_0.01,enc_avif,quality_auto/403b0a_6312571a262d409abda44210428e1064~mv2.png" alt="Daihatsu Sigra">
                <div class="car-info">
                    <h3>Daihatsu Sigra <span class="badge citycar">LCGC 7S</span></h3>
                    <p>Otomatis | 7 Penumpang | Irit & Hemat</p>
                    <div class="price">Rp 290.000 / hari</div>
                    <a href="booking.php?car=sigra" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>
        <?php endif; // End City Car 
        ?>

        <?php
        // Cek apakah ada mobil SUV atau SUV Premium yang harus ditampilkan
        if (shouldDisplayCar('suv', $kelas) || shouldDisplayCar('suv_premium', $kelas)) :
            $cars_displayed = true;
        ?>
            <h2 style="grid-column: 1 / -1; margin-top: 30px;">4. Kelas SUV (Jarak Jauh & Medan Sulit)</h2>

            <?php if (shouldDisplayCar('suv', $kelas)) : ?>
                <div class="car-card" data-class="suv">
                    <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/color_option_images/Jd1QSPjw4UZasrWzpmQu2fGXsYzOvpjX8FuG3mkF.png" alt="Toyota Rush">
                    <div class="car-info">
                        <h3>Toyota Rush <span class="badge suv">SUV Menengah</span></h3>
                        <p>Otomatis | 7 Penumpang | Ground Clearance Tinggi</p>
                        <div class="price">Rp 480.000 / hari</div>
                        <a href="booking.php?car=rush" class="btn-secondary">Pesan Sekarang</a>
                        <button class="btn-whatsapp">Chat WA</button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (shouldDisplayCar('suv', $kelas)) : ?>
                <div class="car-card" data-class="suv">
                    <img src="https://res.cloudinary.com/mufautoshow/image/upload/f_auto,f_auto/w_1200/v1635405013/moas/news/1635405007_review-daihatsu-all-new-terios-mobil-suv-murah-yang-bisa-diandalkan.png" alt="Daihatsu Terios">
                    <div class="car-info">
                        <h3>Daihatsu Terios <span class="badge suv">SUV Menengah</span></h3>
                        <p>Manual | 7 Penumpang | Tangguh</p>
                        <div class="price">Rp 470.000 / hari</div>
                        <a href="booking.php?car=terios" class="btn-secondary">Pesan Sekarang</a>
                        <button class="btn-whatsapp">Chat WA</button>
                    </div>
                </div>
            <?php endif; ?>

            <?php if (shouldDisplayCar('suv_premium', $kelas)) : ?>
                <div class="car-card" data-class="suv_premium">
                    <img src="https://www.static-src.com/wcsstore/Indraprastha/images/catalog/full/catalog-image/98/MTA-178403731/toyota_toyota_full06.jpg" alt="Toyota Fortuner">
                    <div class="car-info">
                        <h3>Toyota Fortuner <span class="badge luxury">SUV Premium</span></h3>
                        <p>Otomatis | 7 Penumpang | Powerful</p>
                        <div class="price">Rp 1.200.000 / hari</div>
                        <a href="booking.php?car=fortuner" class="btn-secondary">Pesan Sekarang</a>
                        <button class="btn-whatsapp">Chat WA</button>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; // End SUV Category Group 
        ?>

        <?php if (shouldDisplayCar('minibus', $kelas)) : ?>
            <h2 style="grid-column: 1 / -1; margin-top: 30px;">5. Kelas Minibus/Van (Rombongan)</h2>
            <?php $cars_displayed = true; ?>

            <div class="car-card" data-class="minibus">
                <img src="https://d1g6w7sntckt92.cloudfront.net/public/images/car_gallery_images/NyAkRE6YcSKvUKH7M8i8PCVoQ4uuqkBFpaG4Piy2.jpg" alt="Toyota Hiace">
                <div class="car-info">
                    <h3>Toyota Hiace Commuter <span class="badge minibus">Minibus Besar</span></h3>
                    <p>Manual | 14 Penumpang | Nyaman Rombongan</p>
                    <div class="price">Rp 1.100.000 / hari</div>
                    <a href="booking.php?car=hiace" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="minibus">
                <img src="https://www.liburan.gustibalitours.com/wp-content/uploads/2020/12/Elf-LONG-GIGA.png" alt="Isuzu Elf">
                <div class="car-info">
                    <h3>Isuzu Elf Long <span class="badge minibus">Minibus Besar</span></h3>
                    <p>Manual | 19 Penumpang | Kapasitas Maksimal</p>
                    <div class="price">Rp 1.300.000 / hari</div>
                    <a href="booking.php?car=elf" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>
        <?php endif; // End Minibus/Van 
        ?>

        <?php if (shouldDisplayCar('mewah', $kelas)) : ?>
            <h2 style="grid-column: 1 / -1; margin-top: 30px;">6. Kelas Mewah (Acara Khusus & VIP)</h2>
            <?php $cars_displayed = true; ?>

            <div class="car-card" data-class="mewah">
                <img src="https://medias.auto2000.co.id/sys-master-hybrismedia/h32/hec/8868548902942/black-metallic_thumbnail_2024_optimized.png" alt="Toyota Alphard">
                <div class="car-info">
                    <h3>Toyota Alphard/Vellfire <span class="badge luxury">Mewah VIP</span></h3>
                    <p>Otomatis | 7 Penumpang | Kenyamanan Eksekutif</p>
                    <div class="price">Rp 2.500.000 / hari</div>
                    <a href="booking.php?car=alphard" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>

            <div class="car-card" data-class="mewah">
                <img src="https://imgcdnblog.carbay.com/wp-content/uploads/2025/02/17160839/New-Toyota-Camry-HEV-2025-3.jpeg" alt="Toyota Camry">
                <div class="car-info">
                    <h3>Toyota Camry <span class="badge luxury">Sedan Mewah</span></h3>
                    <p>Otomatis | 5 Penumpang | Bisnis/Pernikahan</p>
                    <div class="price">Rp 1.800.000 / hari</div>
                    <a href="booking.php?car=camry" class="btn-secondary">Pesan Sekarang</a>
                    <button class="btn-whatsapp">Chat WA</button>
                </div>
            </div>
        <?php endif; // End Kelas Mewah 
        ?>

        <?php
        // Pesan jika tidak ada mobil yang cocok
        if (!$cars_displayed) {
            echo '<p style="grid-column: 1 / -1; text-align: center; padding: 50px; font-size: 1.2em; color: #555;">Maaf, tidak ditemukan mobil dengan kelas **' . strtoupper($kelas) . '** di lokasi **' . $lokasi . '**. Silakan coba pencarian lain.</p>';
        }
        ?>

    </div>
</section>

<?php include 'includes/footer.php'; ?>