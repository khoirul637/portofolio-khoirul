<?php
// Ganti semua data contoh di file ini dengan data kamu
$nama="Muhammad Khoirul Arifin"; $peran="Statistics Enthusiast & Data Analyst";
$bio="Mahasiswa matematika yang berfokus pada analisis statistik, didukung kemampuan pemrograman untuk mengolah dan memvisualisasikan data.";
$stat=[["2+","Tahun belajar"],["10+","Proyek"],["10+","Prestasi"],["Scholarship","Penerima Beasiswa Unggulan Kemendikdasmen 2025"]];
$pendidikan=[["2024 - sekarang","Universitas Negeri Malang","S1 Matematika | IPK : 3,90/4,00"]];
// [nama, persen, logo]. logo: kode devicon ("python") atau file di aset ("assets/skill/excel.svg")
$skill=[["Excel",95,"assets/skill/excel.svg"],["Minitab",90,"assets/skill/minitab.svg"],["Python",90,"python"],["Looker Studio",85,"assets/skill/looker.svg"],["Google Colab",85,"assets/skill/colab.svg"],["SPSS",85,"assets/skill/spss.svg"],["SQL",80,"mysql"],["PHP",75,"php"]];
$proses=[
  ["Pahami masalah","Menentukan pertanyaan, tujuan, dan data yang dibutuhkan."],
  ["Kumpulkan data","Mengambil data lewat survei, Google Forms, atau sumber terbuka."],
  ["Bersihkan data","Merapikan data, menangani data hilang dan pencilan."],
  ["Analisis","Uji statistik dan pemodelan dengan SPSS, Minitab, atau Python."],
  ["Visualisasi","Mengubah angka jadi dashboard atau poster yang mudah dibaca."],
  ["Insight & laporan","Menyimpulkan temuan menjadi rekomendasi."],
];
function h($s){ return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
// Achievement per tahun. Urutan tahun = urutan titik di peta (kiri ke kanan).
// Isi tiap baris: [nama prestasi, posisi, penyelenggara]  (tanpa sertifikat)
$achievement=[
  "2025"=>[
    ["National Essay Competition 3","Juara Harapan 1 Esai","Setara Prisma Nusantara"],
    ["National Essay Competition 3","Gold Medal Esai","Setara Prisma Nusantara"],
    ["Cipta Nusantara Fest","Bronze Medal Business Plan","Eduhub Incubator dan Universitas Negeri Yogyakarta"],
    ["Ideafest 3","Bronze Medal Esai","Sentosa Foundation"],
  ],
  "2026"=>[
    ["KPP Mining Youth in Action 2","Finalis Kategori Pariwisata","PT. Kalimantan Prima Persada"],
    ["Kewirausahaan Internal UM","Penerima Hibah","Universitas Negeri Malang"],
    ["Kompetisi Poster dan Teknologi Tepat Guna 2026","Silver Medal","Universitas Negeri Malang"],
    ["Edutalk Fair Competition","Silver Medal Esai","Eduhub Incubator dan Universitas Diponegoro"],
    ["Edutalk Fair Competition","Favorite Poster Business Plan","Eduhub Incubator dan Universitas Diponegoro"],
    ["IPB Mathematics Challenge","Finalis","IPB University"],
    ["PKM AMLI 2026","Gold Medal Skim Kewirausahaan","Asosiasi MIPA LPTK Indonesia"],
    ["PKM AMLI 2026","Juara Umum 2 Skim Kewirausahaan","Asosiasi MIPA LPTK Indonesia"],
  ],
];
// Pengalaman organisasi: [nama, peran, periode, file gambar, deskripsi singkat]
// Gambar: taruh di folder assets, contoh "assets/org1.jpg"
// Kosongkan "" jika belum ada.

$organisasi = [
    [
        "Forum Studi Sains dan Teknologi FMIPA UM",
        "Wakil Ketua Umum",
        "2026",
        "assets/org1.jpeg",
        "Mengkoordinasikan internal organisasi melalui sistem SP, penyaluran aspirasi, dan pemerataan kepanitiaan untuk menciptakan lingkungan kepengurusan yang suportif serta mendorong keberlanjutan estafet kepemimpinan."
    ],
    [
        "Forum Studi Sains dan Teknologi FMIPA UM",
        "Staf Pengembangan Karya Tulis",
        "2025",
        "assets/org2.jpeg",
        "Menjadi Ketua Pelaksana FRIC, kompetisi esai tingkat nasional yang berhasil diselenggarakan dengan lancar, mengoordinasikan dua sponsor, serta memperoleh feedback positif dari 98% peserta."
    ],
    [
        "Forum Awardee Beasiswa Unggulan Malang Raya",
        "Staf Divisi Media dan Informasi",
        "2026",
        "assets/org4.jpeg",
        "Mengelola media publikasi organisasi melalui pembuatan poster dan bumper acara serta berhasil mempublikasikan lebih dari 10 konten melalui Instagram Feed dan Story."
    ],
    [
        "BEM FMIPA Universitas Negeri Malang",
        "Staf Ahli Bidang Data",
        "2025",
        "assets/org3.jpeg",
        "Mengumpulkan dan menganalisis aspirasi mahasiswa melalui Google Forms serta memvisualisasikan data menggunakan PowerPoint dan Looker Studio sebagai landasan penyusunan program kerja, sehingga 20+ program kerja berjalan sesuai kebutuhan mahasiswa."
    ],
];
// gambar: taruh di folder assets, contoh "assets/proyek1.jpg"
// ===== FOTO PROYEK =====
// Ukuran kartu: rasio 3:4 (portrait). Siapkan gambar 720 x 960 px (minimal 480 x 640 px).
// Format: JPG / PNG / WEBP, usahakan di bawah 300 KB per file.
// Bagian penting (judul/inti dashboard) taruh di tengah karena tepi gambar bisa terpotong (object-fit: cover).
// Simpan di folder assets/proyek/ dengan nama sesuai kolom terakhir tiap baris di bawah ini,
// atau ubah nama di kode ini agar cocok dengan nama file aset kamu.
// Kalau file belum ada, kartu otomatis menampilkan judul proyek.
// Urutan kolom: [judul, keterangan, link, file gambar]
$proyek=[
  ["Ecotrawas Tourism","Project pariwisata berkelanjutan","https://www.instagram.com/ecotrawas.tourism?evlk=NXhmeWk5dTNhZGxn","assets/proyek/9.png"],
  ["Frutiva","Project kewirausahaan (PKM)","https://www.instagram.com/frutiva_pkmkum?avpt=MW43cWcxcnJvNWppcQ==","assets/proyek/10.png"],
  ["Prediksi Kelulusan Mahasiswa","Machine Learning dengan XGBoost","https://github.com/khoirul637/prediksikelulusansiswa/","assets/proyek/13.png"],
  ["Dashboard Analisis Penjualan","Dashboard Excel","https://docs.google.com/spreadsheets/d/1QR9EbF9GqAJCA8KXQP2cBeZwQ5vw43Gs/edit?usp=sharing&ouid=117891857030837444410&rtpof=true&sd=true","assets/proyek/12.png"],
  ["Cleaning Data Penjualan","Pengolahan Data Excel","https://docs.google.com/spreadsheets/d/1P2VnEvfeSo9R7C8cuBhLIiGsaiLbE4zw/edit?usp=sharing&ouid=117891857030837444410&rtpof=true&sd=true","assets/proyek/11.png"],
  ["Distribusi Penjualan Kopi 2026","Dashboard Looker Studio","https://datastudio.google.com/reporting/aaada7af-2e8b-4c43-8910-8871bf5fc71f","assets/proyek/Screenshot 2026-12-27 142445.png"],
  ["Dashboard Analisis Bencana Jawa Timur 2023-2025","Dashboard Looker Studio","https://datastudio.google.com/reporting/2fa785ee-5984-43c1-b776-59ec6c93bd83","assets/proyek/Screenshot 2026-12-27 202856.png"],
  ["Distribusi Mahasiswa FMIPA TA 2025/2026","Dashboard Looker Studio","https://datastudio.google.com/reporting/ab95b32d-8f52-4a81-8515-1c5c97d262df","assets/proyek/1.png"],
  ["Distribusi Bakat Minat Mahasiswa FMIPA TA 2025/2026","Dashboard Looker Studio","https://datastudio.google.com/reporting/5e44b4a0-eada-4047-b2da-78b28914c382","assets/proyek/2.png"],
  ["Dashboard Analisis Online Retail","Dashboard Looker Studio","https://datastudio.google.com/reporting/a8310ca5-2d57-4689-8bdb-403bf6de1fea","assets/proyek/3.png"],
  ["Platform Business Intelligence VISTRA untuk UMKM","Aplikasi web (Google Apps Script)","https://script.google.com/macros/s/AKfycbzRhlFBUTnq_UX_l62Wp5bWh8NafkL8_1ou8NQNYExwrtXG05dhh0pUgcpiErRZmIhQFw/exec","assets/proyek/4.png"],
  ["PanenBid: Platform Lelang Hasil Panen Jawa Timur","Aplikasi web (InfinityFree dan PHP)","https://panenbid.infinityfreeapp.com/","assets/proyek/Screenshot 2026-12-30 210817 - Copy.png"],
  ["Poster Analisis KPI Malang","Poster analisis data","https://drive.google.com/file/d/1E_oVAPljdX2GP-R7U8jw4KSpdO0dT9vI/view?usp=sharing","assets/proyek/5.png"],
  ["Laporan Pemodelan ARMA, ARIMA, dan SARIMA pada Data Deret Waktu","Laporan analisis","https://drive.google.com/file/d/1iY2tu4lykbYL5ZP-hvuXbB8ymPP1TRtL/view?usp=sharing","assets/proyek/6.png"],
  ["Laporan Analisis Preferensi Penggunaan Smart Gate UM Menggunakan AHP","Laporan analisis","https://drive.google.com/file/d/1PbVy7o_V8StoPCx001uM_o0utg_T1bKY/view?usp=drivesdk","assets/proyek/7.png"],
  ["Poster Kewirausahaan Internal UM","Poster","https://canva.link/ghjfott3svon3oh","assets/proyek/8.png"],
];
$email="mcoirularifin@gmail.com"; $github="https://github.com/khoirul637"; $linkedin="https://www.linkedin.com/in/khoirul-arifin-262803305?utm_source=share_via&utm_content=profile&utm_medium=member_android"; $wa="628819358407"; $kota="Mojokerto";
