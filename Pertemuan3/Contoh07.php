<html>

<head>
    <title>Menghitung Luas Lingkaran</title>
</head>

<body>
    <?php
    //Konstanta Untuk Nilai Judul
    define("Judul", "Hitung Luas Lingkaran");
    //Konstanta Untuk Nilai Phi
    define("PHI", 3.14);
    echo Judul;
    $r = 10;
    echo "<br>Jari-Jari = $r<br>\n";
    $luas = PHI * $r * $r;
    echo "luas Lingkaran = $luas"
    ?>
</body>

</html>