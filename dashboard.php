<?php
require_once __DIR__ . '/includes/fungsi.php';
require_once __DIR__ . '/includes/contoh.php';
$uid = wajib_login();

if (adalah_post() && post('aksi') === 'reset') {
    csrf_cek();
    isi_data_contoh($uid);
    flash('Data contoh dipulihkan');
    redirect('dashboard.php');
}

$total    = (int)q('SELECT COUNT(*) FROM servis WHERE user_id = ?', [$uid])->fetchColumn();
$odo      = (int)q('SELECT COALESCE(MAX(odometer), 0) FROM servis WHERE user_id = ?', [$uid])->fetchColumn();
$terakhir = q('SELECT jenis, tanggal FROM servis WHERE user_id = ? ORDER BY tanggal DESC, odometer DESC, id DESC LIMIT 1', [$uid])->fetch();
$terbaru  = q('SELECT s.tanggal, s.jenis, s.odometer, k.nama AS kendaraan
               FROM servis s JOIN kendaraan k ON k.id = s.kendaraan_id
               WHERE s.user_id = ? ORDER BY s.tanggal DESC, s.odometer DESC, s.id DESC LIMIT 4', [$uid])->fetchAll();
$akan     = q('SELECT judul, tanggal, km FROM pengingat WHERE user_id = ? AND tanggal >= ? ORDER BY tanggal ASC LIMIT 3',
              [$uid, date('Y-m-d')])->fetchAll();
$kend     = q('SELECT nama, jenis, plat FROM kendaraan WHERE user_id = ? ORDER BY id LIMIT 1', [$uid])->fetch();

$next  = $akan[0] ?? null;
$nextN = $next ? fmt_tanggal($next['tanggal'], true) : '—';
if ($next) {
    $h = hari_menuju($next['tanggal']);
    $nextE = $h === 0 ? 'hari ini' : $h . ' hari lagi';
} else {
    $nextE = 'belum ada pengingat';
}

$judul = 'Dashboard';
$sub = 'Ringkasan riwayat servis kendaraan Anda';
$aktif = 'dashboard.php';
$tombol = true;
require __DIR__ . '/includes/header.php';
?>
      <div class="stats">
        <div class="card stat"><small>Total servis</small><div class="n"><?= $total ?></div><small>sejak pertama dicatat</small></div>
        <div class="card stat"><small>Servis terakhir</small><div class="n"><?= $terakhir ? e(fmt_tanggal($terakhir['tanggal'], true)) : '—' ?></div><small><?= $terakhir ? e($terakhir['jenis']) : 'belum ada data' ?></small></div>
        <div class="card stat"><small>Odometer digital</small><div class="n"><?= number_format($odo, 0, ',', '.') ?></div><small>kilometer</small></div>
        <div class="card stat dark"><small>Servis berikutnya</small><div class="n"><?= e($nextN) ?></div><em><?= e($nextE) ?></em></div>
      </div>

      <div class="cols">
        <div class="card">
          <div class="row" style="margin-bottom:12px">
            <h2 style="margin:0">Riwayat terbaru</h2>
            <a class="lnk" href="riwayat.php">Lihat semua</a>
          </div>
          <div class="tw">
            <table>
              <thead><tr><th>Tanggal</th><th>Kendaraan</th><th>Jenis perawatan</th><th class="r">Odometer</th></tr></thead>
              <tbody>
<?php foreach ($terbaru as $s): ?>
                <tr>
                  <td><?= e(fmt_tanggal($s['tanggal'])) ?></td>
                  <td><b><?= e(nama_pendek($s['kendaraan'])) ?></b></td>
                  <td><?= e($s['jenis']) ?></td>
                  <td class="r"><?= e(fmt_km($s['odometer'])) ?></td>
                </tr>
<?php endforeach; ?>
<?php if (!$terbaru): ?>
                <tr><td colspan="4" class="mut">Belum ada catatan servis.</td></tr>
<?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="stack">
          <div class="card">
            <h2>Pengingat mendatang</h2>
<?php foreach ($akan as $i => $r): ?>
            <div class="rem">
              <div class="ic <?= $i ? 't' : '' ?>"><?= ikon(IKON_LONCENG) ?></div>
              <div><b><?= e($r['judul']) ?></b><span><?= e(fmt_tanggal($r['tanggal'])) ?> atau <?= number_format($r['km'], 0, ',', '.') ?> km</span></div>
            </div>
<?php endforeach; ?>
<?php if (!$akan): ?>
            <p class="mut">Tidak ada pengingat mendatang.</p>
<?php endif; ?>
          </div>

          <div class="card">
            <h2>Kendaraan aktif</h2>
<?php if ($kend): ?>
            <b style="font-size:20px"><?= e($kend['nama']) ?></b>
            <div class="mut"><?= e($kend['jenis']) ?>, <?= e($kend['plat']) ?></div>
<?php else: ?>
            <p class="mut">Belum ada kendaraan.</p>
<?php endif; ?>
          </div>
        </div>
      </div>

      <form method="post" action="dashboard.php" class="inline" style="margin-top:22px"
            onsubmit="return confirm('Semua data Anda akan diganti dengan data contoh. Lanjutkan?')">
        <?= csrf_field() ?>
        <input type="hidden" name="aksi" value="reset">
        <button type="submit" class="lnk">Kembalikan data contoh</button>
      </form>
<?php require __DIR__ . '/includes/footer.php'; ?>
