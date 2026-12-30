<?php
/**
 * header.php – kerangka halaman (sidebar + judul). Dipakai semua halaman dalam.
 * Set sebelum include:  $judul, $sub, $aktif (nama file), $tombol (bool), $cssTambahan (array)
 */
$judul       = $judul ?? '';
$sub         = $sub ?? '';
$aktif       = $aktif ?? '';
$tombol      = $tombol ?? false;
$cssTambahan = $cssTambahan ?? [];

$flash = ambil_flash();
$menu = [
    ['dashboard.php',       'Dashboard',        'M3 3h8v10H3zM13 3h8v6h-8zM13 11h8v10h-8zM3 15h8v6H3z'],
    ['kendaraan.php',       'Kendaraan Saya',   IKON_MOBIL],
    ['catat-servis.php',    'Catat Servis',     IKON_TAMBAH],
    ['riwayat.php',         'Riwayat Servis',   'M12 3a9 9 0 1 0 0 18 9 9 0 0 0 0-18zM12 7v5l3 2'],
    ['pengingat.php',       'Pengingat',        IKON_LONCENG],
    ['informasi-produk.php', 'Informasi Produk', IKON_PRODUK],
    ['laporan.php',         'Laporan',          'M4 4v16h16M8 16v-4M12 16V8M16 16v-6'],
];
$nama = user_nama();
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title><?= e($judul) ?> – Catat Servis</title>
  <link rel="icon" type="image/png" href="assets/favicon.png">
  <link rel="apple-touch-icon" href="assets/apple-touch-icon.png">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/base.css">
  <link rel="stylesheet" href="css/components.css">
<?php foreach ($cssTambahan as $css): ?>
  <link rel="stylesheet" href="css/<?= e($css) ?>">
<?php endforeach; ?>
</head>
<body>
  <div class="shell">

    <!-- ================= Sidebar ================= -->
    <aside>
      <div class="brand">
        <div class="logo"><img src="assets/logo.png" alt="Logo Catat Servis" width="48" height="48"></div>
        <div>
          <b>Catat Servis</b>
          <span>Kendaraan Pribadi</span>
        </div>
      </div>

      <nav>
<?php foreach ($menu as [$href, $label, $path]): ?>
        <a href="<?= e($href) ?>" class="<?= $href === $aktif ? 'on' : '' ?>">
          <?= ikon($path) ?>
          <?= e($label) ?>
        </a>
<?php endforeach; ?>
      </nav>

      <div class="user">
        <div class="av"><?= e(mb_strtoupper(mb_substr($nama, 0, 1))) ?></div>
        <div>
          <b><?= e($nama) ?></b>
          <small>Pengguna</small>
        </div>
        <a href="logout.php">Keluar</a>
      </div>
    </aside>

    <!-- ================= Main ================= -->
    <main>
      <div class="head">
        <div>
          <h1><?= e($judul) ?></h1>
          <p class="sub"><?= e($sub) ?></p>
        </div>
        <div class="tools">
          <div class="search">
            <?= ikon(IKON_CARI, 18) ?>
            <input id="q" type="search" placeholder="Cari servis, pengingat… (Enter = cari di Riwayat)" aria-label="Cari" autocomplete="off">
          </div>
<?php if ($tombol): ?>
          <a class="btn" href="catat-servis.php">
            <?= ikon(IKON_TAMBAH, 20) ?>
            Catat Servis
          </a>
<?php endif; ?>
        </div>
      </div>

<?php if ($flash && $flash['tipe'] === 'err'): ?>
      <p class="notice-err" role="alert"><?= e($flash['pesan']) ?></p>
<?php endif; ?>

