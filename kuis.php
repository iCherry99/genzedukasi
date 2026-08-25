<?php
include 'koneksi.php';

// Ambil soal dari database
$query = "SELECT * FROM tb_soal ORDER BY RAND()";
$result = $conn->query($query);

$soal_array = array();

while ($row = $result->fetch_assoc()) {
    $soal_array[] = $row;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Kuis - GenZ Edukasi</title>

    <link rel="stylesheet" href="style.css">
</head>

<body class="kuis-page">

    <!-- =========================
         AUDIO
    ========================== -->

    <audio id="bg-music" src="asset/mbg.mp3" loop></audio>

    <audio id="correct-sound" src="asset/benar.mp3"></audio>

    <audio id="wrong-sound" src="asset/salah.mp3"></audio>

    <audio id="result-sound" src="asset/skor.mp3"></audio>


    <!-- =========================
         KUCING
    ========================== -->

    <div class="cat-top">

        <img
            src="asset/kucing_karakter.png"
            alt="Kucing Edukasi"
            class="karakter-kucing-besar"
        >

    </div>


    <!-- =========================
         AREA UTAMA KUIS
    ========================== -->

    <div class="kuis-content">


        <!-- =========================
             TOMBOL MULAI
        ========================== -->

        <div id="start-area">

            <button
                id="start-btn"
                class="start-kuis"
            >
                ▶ Mulai Kuis
            </button>

        </div>


        <!-- =========================
             AREA PERTANYAAN
        ========================== -->

        <div
            id="kuis-area"
            style="display:none;"
        >

            <div class="label-kucing">
                🐱 GenZ Edukasi
            </div>


            <h2
                id="pertanyaan"
                class="judul-kuis"
            >
                Pertanyaan muncul di sini
            </h2>


            <!-- =========================
                 PILIHAN JAWABAN
            ========================== -->

            <div id="opsi-jawaban">


                <button
                    class="opsi-kuis"
                    onclick="cekJawaban('a')"
                    id="opsi-a"
                >

                    <span class="huruf">
                        A
                    </span>

                    <span class="teks-jawaban">
                        Opsi A
                    </span>

                </button>


                <button
                    class="opsi-kuis"
                    onclick="cekJawaban('b')"
                    id="opsi-b"
                >

                    <span class="huruf">
                        B
                    </span>

                    <span class="teks-jawaban">
                        Opsi B
                    </span>

                </button>


                <button
                    class="opsi-kuis"
                    onclick="cekJawaban('c')"
                    id="opsi-c"
                >

                    <span class="huruf">
                        C
                    </span>

                    <span class="teks-jawaban">
                        Opsi C
                    </span>

                </button>


            </div>

        </div>


        <!-- =========================
             HASIL KUIS
        ========================== -->

        <div
            id="hasil-area"
            style="display:none;"
            class="hasil-kuis"
        >

            <h1 id="skor-akhir">
                0
            </h1>


            <h2>
                Skor Kamu!
            </h2>


            <div class="hasil-tombol">

                <a
                    href="kuis.php"
                    class="tombol-hasil"
                >
                    🔄 Main Lagi
                </a>


                <a
                    href="menu.php"
                    class="tombol-hasil"
                >
                    🏠 Kembali ke Menu
                </a>

            </div>

        </div>

    </div>


    <script>
        const dataSoal = <?php echo json_encode($soal_array); ?>;
    </script>

    <script src="script.js"></script>

</body>
</html>