<?php
require_once __DIR__ . '/includes/fungsi.php';
$uid = wajib_login();

$tahunList = array_map('intval', q('SELECT DISTINCT YEAR(tanggal) FROM servis WHERE user_id = ? ORDER BY 1 DESC', [$uid])->fetchAll(PDO::FETCH_COLUMN));
$tahun = isset($_GET['tahun']) ? (int)$_GET['tahun'] : 0;
if (!in_array($tahun, $tahunList, true)) {
    $tahun = $tahunList[0] ?? (int)date('Y');
}
if (!$tahunList) {
    $tahunList = [$tahun];
}

$ring  = q('SELECT COALESCE(SUM(biaya), 0) AS total, COUNT(*) AS n FROM servis WHERE user_id = ?', [$uid])->fetch();
$total = (int)$ring['total'];
$n     = (int)$ring['n'];

$perBulan = q('SELECT MONTH(tanggal) AS m, SUM(biaya) AS t FROM servis
               WHERE user_id = ? AND YEAR(tanggal) = ? GROUP BY m ORDER BY m', [$uid, $tahun])->fetchAll();
$maks = 1;
foreach ($perBulan as $b) {
    $maks = max($maks, (int)$b['t']);
}

function singkat(int $n): string
{
    return $n >= 1000000 ? number_format($n / 1000000, 1, ',', '') . 'jt' : round($n / 1000) . 'rb';
}

$judul = 'Laporan';
$sub = 'Ringkasan biaya perawatan';
$aktif = 'laporan.php';
$cssTambahan = ['laporan.css'];
require __DIR__ . '/includes/header.php';
?>
      <div class="stats" style="grid-template-columns:repeat(3,1fr)">
        <div class="card stat"><small>Total biaya</small><div class="n" style="font-size:30px"><?= e(idr($total)) ?></div></div>
        <div class="card stat"><small>Rata-rata per servis</small><div class="n" style="font-size:30px"><?= e(idr($n ? $total / $n : 0)) ?></div></div>
        <div class="card stat"><small>Jumlah servis</small><div class="n" style="font-size:30px"><?= $n ?></div></div>
      </div>

      <div class="card">
        <div class="row" style="margin-bottom:12px">
          <h2 style="margin:0">Biaya per bulan (<?= $tahun ?>)</h2>
          <form method="get" action="laporan.php" class="inline">
            <select name="tahun" aria-label="Tahun" style="width:auto" onchange="this.form.submit()">
<?php foreach ($tahunList as $y): ?>
              <option<?= $y === $tahun ? ' selected' : '' ?>><?= $y ?></option>
<?php endforeach; ?>
            </select>
          </form>
        </div>
<?php if ($perBulan): ?>
        <div class="bars">
<?php foreach ($perBulan as $b): $t = (int)$b['t']; ?>
          <div class="bar">
            <span><?= e(singkat($t)) ?></span>
            <i style="height:<?= max(4, (int)round($t / $maks * 90)) ?>%"></i>
            <span><?= e(BULAN[(int)$b['m'] - 1] . ' ' . substr((string)$tahun, 2)) ?></span>
          </div>
<?php endforeach; ?>
        </div>
<?php else: ?>
        <p class="mut">Belum ada data pada tahun ini.</p>
<?php endif; ?>
      </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
