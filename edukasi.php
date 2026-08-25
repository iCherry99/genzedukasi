<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Edukasi - GenZ Edukasi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body class="edukasi-page">

    <!-- Dekorasi background -->
    <div class="edukasi-dekorasi dekorasi-bintang">★</div>
    <div class="edukasi-dekorasi dekorasi-bintang bintang-2">★</div>
    <div class="edukasi-dekorasi dekorasi-hati">♥</div>

    <div class="awan awan-1"></div>
    <div class="awan awan-2"></div>

    <main class="edukasi-card">

        <!-- Judul -->
        <div class="judul-edukasi">
            <span class="judul-bintang">★</span>
            <h1>Video Edukasi Motivasi</h1>
            <span class="judul-bintang pink">★</span>
        </div>

        <!-- Deskripsi -->
        <p class="deskripsi-edukasi">
            Yuk, tonton video ini untuk belajar cara
            <strong>membagi waktu dengan baik!</strong>
        </p>

        <!-- Area video -->
        <div class="video-wrapper">

            <!-- Karakter kucing -->
            <img 
                src="asset/kucing.png" 
                alt="Karakter kucing"
                class="kucing-edukasi"
            >

            <video controls>
                <source src="asset/motivasi.mp4" type="video/mp4">
                Browser Anda tidak mendukung tag video.
            </video>

        </div>

        <!-- Pesan kecil -->
        <div class="pesan-edukasi">
            <span>💡</span>
            <p>Jangan lupa simak videonya sampai selesai ya!</p>
        </div>

        <!-- Tombol kembali -->
        <a href="menu.php" class="btn-edukasi">
            <span class="icon-rumah">🏠</span>
            Kembali ke Menu
        </a>

    </main>

</body>
</html>