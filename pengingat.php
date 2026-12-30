<?php
require_once __DIR__ . '/includes/fungsi.php';
$uid = wajib_login();

if (adalah_post()) {
    csrf_cek();
    $aksi = post('aksi');

    if ($aksi === 'tambah') {
        $judulR = post('title');
        $tgl    = post('date');
        $km     = post('km');
        if ($judulR === '' || mb_strlen($judulR) > 100 || !tanggal_valid($tgl) || !ctype_digit($km)) {
            flash('Isi judul, tanggal yang benar, dan odometer target (angka).', 'err');
        } else {
            q('INSERT INTO pengingat (user_id, judul, tanggal, km) VALUES (?, ?, ?, ?)', [$uid, $judulR, $tgl, (int)$km]);
            flash('Pengingat tersimpan');
        }
    } elseif ($aksi === 'hapus') {
        q('DELETE FROM pengingat WHERE id = ? AND user_id = ?', [(int)post('id'), $uid]);
        flash('Pengingat dihapus');
    }
    redirect('pengingat.php');
}

$daftar = q('SELECT id, judul, tanggal, km FROM pengingat WHERE user_id = ? ORDER BY tanggal ASC, id ASC', [$uid])->fetchAll();

$judul = 'Pengingat';
$sub = 'Jadwal servis yang akan datang';
$aktif = 'pengingat.php';
require __DIR__ . '/includes/header.php';
?>
      <div class="cols">
        <div class="card">
          <h2>Daftar pengingat</h2>
          <div id="rlist">
<?php foreach ($daftar as $i => $r):
    $d = hari_menuju($r['tanggal']);
    $st = $d < 0 ? 'terlambat ' . (-$d) . ' hari' : ($d === 0 ? 'hari ini' : $d . ' hari lagi');
?>
            <div class="rem">
              <div class="ic <?= $i % 2 ? 't' : '' ?>"><?= ikon(IKON_LONCENG) ?></div>
              <div><b><?= e($r['judul']) ?></b><span><?= e(fmt_tanggal($r['tanggal'])) ?> atau <?= number_format($r['km'], 0, ',', '.') ?> km · <?= e($st) ?></span></div>
              <form method="post" action="pengingat.php" class="inline" style="margin-left:auto">
                <?= csrf_field() ?>
                <input type="hidden" name="aksi" value="hapus">
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
                <button type="submit" class="del">Hapus</button>
              </form>
            </div>
<?php endforeach; ?>
<?php if (!$daftar): ?>
            <p class="mut">Belum ada pengingat.</p>
<?php endif; ?>
          </div>
        </div>

        <div class="card">
          <h2>Tambah pengingat</h2>
          <form method="post" action="pengingat.php" id="fr" style="grid-template-columns:1fr">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="tambah">
            <label>Judul
              <input name="title" required maxlength="100" placeholder="Ganti oli mesin">
            </label>

            <label>Tanggal
              <input type="date" name="date" min="<?= e(date('Y-m-d')) ?>" required>
            </label>

            <label>Odometer target (km)
              <input type="number" name="km" min="0" required>
            </label>

            <button class="btn">Simpan</button>
          </form>
        </div>
      </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
