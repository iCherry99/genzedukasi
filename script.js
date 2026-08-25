let indeksSoal = 0;
let skor = 0;

const startBtn = document.getElementById("start-btn");
const kuisArea = document.getElementById("kuis-area");
const hasilArea = document.getElementById("hasil-area");
const bgMusic = document.getElementById("bg-music");

startBtn.addEventListener("click", () => {
    startBtn.style.display = "none";
    kuisArea.style.display = "block";
    
    // Memulai musik latar
    bgMusic.volume = 0.3;
    bgMusic.play();
    
    tampilkanSoal();
});

function tampilkanSoal() {
    if (indeksSoal < dataSoal.length) {
        let soalSaatIni = dataSoal[indeksSoal];
        
        document.getElementById("pertanyaan").innerText = soalSaatIni.pertanyaan;
        document.getElementById("opsi-a").innerText = soalSaatIni.opsi_a;
        document.getElementById("opsi-b").innerText = soalSaatIni.opsi_b;
        document.getElementById("opsi-c").innerText = soalSaatIni.opsi_c;

        // Kucing membacakan soal (Text-to-Speech)
        bacakanTeks(soalSaatIni.pertanyaan);
    } else {
        tampilkanHasil();
    }
}

function bacakanTeks(teks) {
    if ('speechSynthesis' in window) {
        let ucapan = new SpeechSynthesisUtterance(teks);
        ucapan.lang = 'id-ID'; // Bahasa Indonesia
        ucapan.rate = 0.9;     // Kecepatan membaca
        window.speechSynthesis.cancel(); // Hentikan suara sebelumnya jika ada
        window.speechSynthesis.speak(ucapan);
    }
}

function cekJawaban(jawabanDipilih) {
    let jawabanBenar = dataSoal[indeksSoal].jawaban_benar;

    if (jawabanDipilih === jawabanBenar) {
        document.getElementById("correct-sound").play();
        skor += 100; // Tambah nilai
    } else {
        document.getElementById("wrong-sound").play();
    }

    indeksSoal++;
    
    // Beri jeda sebentar sebelum soal berikutnya muncul agar efek suara terdengar
    setTimeout(() => {
        tampilkanSoal();
    }, 1000); 
}

function tampilkanHasil() {
    kuisArea.style.display = "none";
    hasilArea.style.display = "block";
    
    bgMusic.pause();
    document.getElementById("result-sound").play();
    
    document.getElementById("skor-akhir").innerText = skor;
}