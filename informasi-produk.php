<?php
require_once __DIR__ . '/includes/fungsi.php';
wajib_login();

$info = [
    ['Oli mesin',    'Ganti tiap 2.000–3.000 km (motor) atau 5.000–10.000 km (mobil), sesuai rekomendasi pabrikan.'],
    ['Kampas rem',   'Periksa tiap 10.000 km. Ganti bila tebal kampas sudah tipis atau rem berdecit.'],
    ['Ban',          'Periksa tekanan tiap minggu. Ganti bila alur ban hampir habis atau usia lebih dari 5 tahun.'],
    ['Aki',          'Umumnya awet 2–3 tahun. Cek tegangan bila starter terasa berat.'],
    ['Busi',         'Ganti tiap 8.000–12.000 km agar pembakaran tetap efisien.'],
    ['Filter udara', 'Bersihkan tiap 5.000 km dan ganti tiap 15.000–20.000 km.'],
];

$judul = 'Informasi Produk';
$sub = 'Panduan umum interval perawatan komponen';
$aktif = 'informasi-produk.php';
require __DIR__ . '/includes/header.php';
?>
      <div class="grid3">
<?php foreach ($info as [$nama, $isi]): ?>
        <div class="card">
          <div class="ic" style="margin-bottom:12px"><?= ikon(IKON_PRODUK) ?></div>
          <b style="font-size:18px"><?= e($nama) ?></b>
          <p class="mut" style="line-height:1.6"><?= e($isi) ?></p>
        </div>
<?php endforeach; ?>
      </div>

      <p class="mut">Interval bersifat umum; ikuti buku manual kendaraan Anda.</p>
<?php require __DIR__ . '/includes/footer.php'; ?>
