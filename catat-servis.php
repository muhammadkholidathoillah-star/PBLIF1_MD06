<?php
require_once __DIR__ . '/includes/fungsi.php';
$uid = wajib_login();

$jenisUmum = ['Ganti oli mesin', 'Servis berkala', 'Ganti kampas rem', 'Ganti ban', 'Ganti aki', 'Ganti busi', 'Servis CVT', 'Ganti filter udara'];
$kendaraan = q('SELECT id, nama FROM kendaraan WHERE user_id = ? ORDER BY id', [$uid])->fetchAll();
$error = '';

if (adalah_post()) {
    csrf_cek();
    $kid   = (int)post('v');
    $tgl   = post('date');
    $jenis = post('type');
    $km    = post('km');
    $biaya = post('cost') === '' ? '0' : post('cost');
    $bengkel = post('shop');
    $kerja = post('work');
    $cat   = post('note');

    $milik = q('SELECT COUNT(*) FROM kendaraan WHERE id = ? AND user_id = ?', [$kid, $uid])->fetchColumn() > 0;

    if (!$milik) {
        $error = 'Pilih kendaraan terlebih dahulu.';
    } elseif (!tanggal_valid($tgl)) {
        $error = 'Isi tanggal yang benar, contoh: 05/03/2026.';
    } elseif ($jenis === '' || mb_strlen($jenis) > 80) {
        $error = 'Jenis perawatan wajib diisi (maksimal 80 karakter).';
    } elseif (!ctype_digit($km) || !ctype_digit($biaya) || strlen($km) > 9 || strlen($biaya) > 9) {
        $error = 'Odometer dan biaya harus berupa angka bulat (tanpa titik atau koma).';
    } elseif (mb_strlen($bengkel) > 100) {
        $error = 'Nama bengkel maksimal 100 karakter.';
    } else {
        $ket = $kerja !== '' ? trim(preg_split('/[.,\n]/', $kerja)[0]) : $jenis;
        q('INSERT INTO servis (user_id, kendaraan_id, tanggal, jenis, odometer, biaya, keterangan, bengkel, pekerjaan, catatan)
           VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
          [$uid, $kid, $tgl, $jenis, (int)$km, (int)$biaya, mb_substr($ket, 0, 255) ?: $jenis,
           $bengkel ?: null, $kerja ?: null, $cat ?: null]);
        flash('Catatan servis tersimpan');
        redirect('riwayat.php');
    }
}

$pilihJenis = old('type', $jenisUmum[0]);
$lain       = adalah_post() && !in_array($pilihJenis, $jenisUmum, true);

$judul = 'Catat Servis';
$sub = 'Tambahkan catatan perawatan baru';
$aktif = 'catat-servis.php';
require __DIR__ . '/includes/header.php';
?>
<?php if ($error): ?>
      <p class="notice-err" role="alert"><?= e($error) ?></p>
<?php endif; ?>

      <div class="card">
<?php if (!$kendaraan): ?>
        <p>Anda belum punya kendaraan. <a class="lnk" href="kendaraan.php">Tambahkan kendaraan</a> terlebih dahulu.</p>
<?php else: ?>
        <form method="post" action="catat-servis.php" id="fs">
          <?= csrf_field() ?>
          <label>Tanggal
            <input type="text" id="tgl-ketik" inputmode="numeric" maxlength="10" placeholder="hh/bb/tttt" autocomplete="off" required>
            <input type="date" name="date" value="<?= e(old('date', date('Y-m-d'))) ?>" style="display:none">
          </label>

          <label>Kendaraan
            <select name="v" required>
<?php foreach ($kendaraan as $k): ?>
              <option value="<?= (int)$k['id'] ?>"<?= (int)old('v') === (int)$k['id'] ? ' selected' : '' ?>><?= e($k['nama']) ?></option>
<?php endforeach; ?>
            </select>
          </label>

          <label>Jenis perawatan
            <select name="type">
<?php foreach ($jenisUmum as $j): ?>
              <option<?= !$lain && $pilihJenis === $j ? ' selected' : '' ?>><?= e($j) ?></option>
<?php endforeach; ?>
              <option id="opsi-lain" value="Lainnya"<?= $lain ? ' selected' : '' ?>>Lainnya</option>
            </select>
          </label>

          <label id="kotak-lain" hidden style="display:none">Isi jenis perawatan lainnya
            <input type="text" id="jenis-lain" maxlength="80" placeholder="Contoh: Ganti rantai" value="<?= $lain ? e($pilihJenis) : '' ?>">
          </label>

          <label>Odometer (km)
            <input type="number" name="km" min="0" value="<?= e(old('km')) ?>" required>
          </label>

          <label>Biaya (Rp)
            <input type="number" name="cost" min="0" value="<?= e(old('cost', '0')) ?>">
          </label>

          <label class="w">Bengkel
            <input type="text" name="shop" maxlength="100" placeholder="Opsional" value="<?= e(old('shop')) ?>">
          </label>

          <label class="w">Yang dikerjakan
            <textarea name="work" rows="3" placeholder="Opsional"><?= e(old('work')) ?></textarea>
          </label>

          <label class="w">Catatan
            <textarea name="note" rows="3" placeholder="Opsional"><?= e(old('note')) ?></textarea>
          </label>

          <div class="w">
            <button class="btn">Simpan catatan</button>
          </div>
        </form>
<?php endif; ?>
      </div>
<?php
ob_start(); ?>
  <script>
    // Tampilkan kotak isian saat "Lainnya" dipilih
    (function () {
      const form = document.getElementById('fs');
      if (!form) return;
      const jenis = form.querySelector('[name="type"]');
      const opsi = document.getElementById('opsi-lain');
      const kotak = document.getElementById('kotak-lain');
      const isian = document.getElementById('jenis-lain');

      function perbarui() {
        const lain = opsi.selected;
        kotak.hidden = !lain;
        kotak.style.display = lain ? '' : 'none';
        isian.required = lain;
        // teks yang diketik ikut tersimpan sebagai jenis perawatan
        opsi.value = (lain && isian.value.trim()) || 'Lainnya';
      }

      jenis.addEventListener('change', function () {
        perbarui();
        if (opsi.selected) isian.focus();
      });
      isian.addEventListener('input', perbarui);
      perbarui();
    })();
  </script>
  <script>
    // Tanggal diketik bebas: 05/03/2026, 5-3-2026, atau 05032026
    (function () {
      const form = document.getElementById('fs');
      if (!form) return;
      const ketik = document.getElementById('tgl-ketik');
      const asli = form.querySelector('[name="date"]'); // nilai ISO yang dikirim ke server

      function baca() {
        const t = ketik.value.trim();
        const m = t.match(/^(\d{1,2})[\/.\- ](\d{1,2})[\/.\- ](\d{4})$/) || t.match(/^(\d{2})(\d{2})(\d{4})$/);
        let iso = '';
        if (m) {
          const h = +m[1], b = +m[2], th = +m[3];
          const d = new Date(Date.UTC(th, b - 1, h));
          if (th >= 1900 && d.getUTCMonth() === b - 1 && d.getUTCDate() === h) {
            iso = d.toISOString().slice(0, 10);
          }
        }
        asli.value = iso;
        ketik.setCustomValidity(t && !iso ? 'Isi tanggal yang benar, contoh: 05/03/2026' : '');
      }

      function tampilkan() {
        ketik.value = asli.value ? asli.value.split('-').reverse().join('/') : '';
        ketik.setCustomValidity('');
      }

      ketik.addEventListener('input', baca);
      ketik.addEventListener('change', function () { if (asli.value) tampilkan(); });
      tampilkan();
    })();
  </script>
<?php
$skripTambahan = ob_get_clean();
require __DIR__ . '/includes/footer.php';
