<?php
// Data produk Gunpla
$gunpla = [
    [
        "nama" => "RX-78-2 Gundam",
        "harga" => 350000,
        "gambar" => "img/rx78.jpg"
    ],
    [
        "nama" => "MS-06S Zaku II",
        "harga" => 177000,
        "gambar" => "img/zaku2.jpg",
        "grade" => "HG"
    ],
    [
        "nama" => "Unicorn Gundam",
        "harga" => 553000,
        "gambar" => "img/unicorn.jpg",
    ],
    [
        "nama" => "Gundam Barbatos",
        "harga" => 548000,
        "gambar" => "img/barbatos.jpg"
    ],
    [
        "nama" => "Gundam Exia",
        "harga" => 277000,
        "gambar" => "img/exia.jpg",
        "grade" => "RG"
    ],
    [
        "nama" => "Astray Red Frame Kai",
        "harga" => 553000,
        "gambar" => "img/astray.jpg"
    ],
    [
        "nama" => "Strike Freedom Gundam",
        "harga" => 531000,
        "gambar" => "img/strikefreedom.jpg",
        "grade" => "MG"
    ],
    [
        "nama" => "Freedom Gundam MGSD",
        "harga" => 475000,
        "gambar" => "img/freedommgsd.jpg",
        "grade" => "SD"
    ],
    [
        "nama" => "Gundam Wing Zero EW Ver.Ka",
        "harga" => 609000,
        "gambar" => "img/wingzeroew.jpg",
        "grade" => "MG Ver.Ka"
    ],
    [
        "nama" => "Gundam F91",
        "harga" => 133000,
        "gambar" => "img/f91.jpg"
    ]
];
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Gunpla</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="container">
        <h1>Katalog Gunpla</h1>
        <input type="text" id="search" placeholder="Cari Gunpla..." onkeyup="filterProducts()">
        <div class="category-filter">
            <label for="grade-filter">Kategori:</label>
            <select id="grade-filter" onchange="filterByGrade()">
                <option value="all">Semua</option>
                <option value="SD">Super Deformed (SD)</option>
                <option value="HG">High Grade (HG)</option>
                <option value="RG">Real Grade (RG)</option>
                <option value="MG">Master Grade (MG)</option>
                <option value="PG">Perfect Grade (PG)</option>
                <option value="Ver.Ka">Version Katoki (Ver.Ka)</option>
            </select>
        </div>
        <div id="product-list">
            <?php foreach ($gunpla as $item): ?>
                <?php
                // Sistem grade otomatis & manual:
                // Jika properti 'grade' ada di data produk, gunakan grade manual.
                // Jika tidak, grade otomatis berdasarkan harga.
                if (isset($item['grade']) && $item['grade'] !== '') {
                    $grade = $item['grade'];
                } else {
                    $harga = $item['harga'];
                    if ($harga < 350000) {
                        $grade = 'HG';
                    } elseif ($harga < 400000) {
                        $grade = 'RG';
                    } elseif ($harga < 800000) {
                        $grade = 'MG';
                    } else {
                        $grade = 'PG';
                    }
                }
                ?>
                <div class="card" data-grade="<?= $grade ?>">
                    <img src="<?= htmlspecialchars($item['gambar']) ?>" alt="<?= htmlspecialchars($item['nama']) ?>" class="product-img">
                    <h2 class="product-name"><?= htmlspecialchars($item['nama']) ?></h2>
                    <p class="product-grade">Grade: <?= $grade ?></p>
                    <p class="product-price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <script src="script.js"></script>
    <script>
        function filterByGrade() {
            var selected = document.getElementById('grade-filter').value;
            var cards = document.querySelectorAll('.card');
            cards.forEach(function(card) {
                if (selected === 'all' || card.getAttribute('data-grade') === selected) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }
            });
            // Reset pencarian
            document.getElementById('search').value = '';
        }
    </script>
</body>

</html>