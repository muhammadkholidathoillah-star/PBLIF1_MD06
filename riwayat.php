<?php
require_once __DIR__ . '/includes/fungsi.php';
$uid = wajib_login();

if (adalah_post() && post('aksi') === 'hapus') {
    csrf_cek();
    q('DELETE FROM servis WHERE id = ? AND user_id = ?', [(int)post('id'), $uid]);
    flash('Catatan dihapus');
    redirect('riwayat.php');
}

$daftar = q('SELECT s.*, k.nama AS kendaraan
             FROM servis s JOIN kendaraan k ON k.id = s.kendaraan_id
             WHERE s.user_id = ? ORDER BY s.tanggal DESC, s.odometer DESC, s.id DESC', [$uid])->fetchAll();

$judul = 'Riwayat Servis';
$sub = 'Seluruh catatan perawatan kendaraan Anda';
$aktif = 'riwayat.php';
$tombol = true;
require __DIR__ . '/includes/header.php';
?>
      <div class="card">
        <p class="mut" style="margin:0 0 14px">Klik “Lihat rincian” pada kolom Keterangan untuk melihat apa saja yang dikerjakan pada setiap servis.</p>
        <div class="tw" id="riwayat">
          <table class="wide">
            <thead>
              <tr><th>Tanggal</th><th>Kendaraan</th><th>Jenis perawatan</th><th class="r">Odometer</th><th class="r">Biaya</th><th>Keterangan</th></tr>
            </thead>
            <tbody>
<?php foreach ($daftar as $s): ?>
              <tr>
                <td><?= e(fmt_tanggal($s['tanggal'])) ?></td>
                <td><b><?= e(nama_pendek($s['kendaraan'])) ?></b></td>
                <td><?= e($s['jenis']) ?></td>
                <td class="r"><?= e(fmt_km($s['odometer'])) ?></td>
                <td class="r"><?= e(idr($s['biaya'])) ?></td>
                <td class="ket">
                  <span class="ketr"><?= e($s['keterangan'] ?: $s['jenis']) ?></span>
                  <details>
                    <summary>Lihat rincian</summary>
                    <dl>
<?php if ($s['bengkel']): ?>
                      <dt>Bengkel</dt><dd><?= e($s['bengkel']) ?></dd>
<?php endif; ?>
<?php if ($s['pekerjaan']): ?>
                      <dt>Yang dikerjakan</dt><dd><?= e($s['pekerjaan']) ?></dd>
<?php endif; ?>
<?php if ($s['catatan']): ?>
                      <dt>Catatan</dt><dd><?= e($s['catatan']) ?></dd>
<?php endif; ?>
<?php if (!$s['bengkel'] && !$s['pekerjaan'] && !$s['catatan']): ?>
                      <dt>Tidak ada rincian</dt>
<?php endif; ?>
                    </dl>
                    <form method="post" action="riwayat.php" class="inline" onsubmit="return confirm('Hapus catatan servis ini?')">
                      <?= csrf_field() ?>
                      <input type="hidden" name="aksi" value="hapus">
                      <input type="hidden" name="id" value="<?= (int)$s['id'] ?>">
                      <button type="submit" class="del">Hapus catatan</button>
                    </form>
                  </details>
                </td>
              </tr>
<?php endforeach; ?>
<?php if (!$daftar): ?>
              <tr><td colspan="6" class="mut">Belum ada catatan servis.</td></tr>
<?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
<?php require __DIR__ . '/includes/footer.php'; ?>
