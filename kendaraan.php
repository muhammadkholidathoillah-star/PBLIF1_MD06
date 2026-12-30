<?php
require_once __DIR__ . '/includes/fungsi.php';
$uid = wajib_login();

$jenisValid = ['Sepeda motor', 'Mobil', 'Lainnya'];

if (adalah_post()) {
    csrf_cek();
    $aksi = post('aksi');

    if ($aksi === 'tambah') {
        $nama  = post('name');
        $jenis = post('type');
        $plat  = mb_strtoupper(post('plat'));
        if ($nama === '' || mb_strlen($nama) > 100 || $plat === '' || mb_strlen($plat) > 15 || !in_array($jenis, $jenisValid, true)) {
            flash('Data kendaraan belum lengkap atau terlalu panjang.', 'err');
        } else {
            q('INSERT INTO kendaraan (user_id, nama, jenis, plat) VALUES (?, ?, ?, ?)', [$uid, $nama, $jenis, $plat]);
            flash('Kendaraan tersimpan');
        }
    } elseif ($aksi === 'hapus') {
        q('DELETE FROM kendaraan WHERE id = ? AND user_id = ?', [(int)post('id'), $uid]);
        flash('Kendaraan dihapus');
    }
    redirect('kendaraan.php');
}

$daftar = q('SELECT k.id, k.nama, k.jenis, k.plat, COUNT(s.id) AS jml
             FROM kendaraan k LEFT JOIN servis s ON s.kendaraan_id = k.id
             WHERE k.user_id = ? GROUP BY k.id ORDER BY k.id', [$uid])->fetchAll();

$judul = 'Kendaraan Saya';
$sub = 'Kelola kendaraan pribadi Anda';
$aktif = 'kendaraan.php';
require __DIR__ . '/includes/header.php';
?>
      <div class="grid3" id="vlist">
<?php foreach ($daftar as $v): ?>
        <div class="card">
          <div class="ic" style="margin-bottom:14px"><?= ikon(IKON_MOBIL, 26) ?></div>
          <b style="font-size:20px"><?= e($v['nama']) ?></b>
          <div class="mut"><?= e($v['jenis']) ?> · <?= e($v['plat']) ?></div>
          <p><?= (int)$v['jml'] ?> catatan servis</p>
          <form method="post" action="kendaraan.php" class="inline"
                onsubmit="return confirm('Hapus kendaraan ini<?= $v['jml'] ? ' beserta ' . (int)$v['jml'] . ' catatan servisnya' : '' ?>?')">
            <?= csrf_field() ?>
            <input type="hidden" name="aksi" value="hapus">
            <input type="hidden" name="id" value="<?= (int)$v['id'] ?>">
            <button type="submit" class="del">Hapus kendaraan</button>
          </form>
        </div>
<?php endforeach; ?>
      </div>
<?php if (!$daftar): ?>
      <p class="mut">Belum ada kendaraan. Tambahkan di bawah.</p>
<?php endif; ?>

      <div class="card" style="margin-top:22px">
        <h2>Tambah kendaraan</h2>
        <form method="post" action="kendaraan.php" id="fv">
          <?= csrf_field() ?>
          <input type="hidden" name="aksi" value="tambah">
          <label>Nama &amp; tahun
            <input name="name" placeholder="Honda Vario 2022" maxlength="100" required>
          </label>

          <label>Jenis
            <select name="type">
<?php foreach ($jenisValid as $j): ?>
              <option><?= e($j) ?></option>
<?php endforeach; ?>
            </select>
          </label>

          <label>Plat nomor
            <input name="plat" placeholder="B 1234 XYZ" maxlength="15" required>
          </label>

          <div style="align-self:end">
            <button class="btn">Simpan kendaraan</button>
          </div>
        </form>
      </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
