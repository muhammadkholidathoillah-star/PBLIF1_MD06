<?php
require_once __DIR__ . '/includes/fungsi.php';

if (user_id()) {
    redirect('dashboard.php');
}

$error = '';
if (adalah_post()) {
    csrf_cek();
    $username = post('user');
    $sandi    = isset($_POST['pass']) && is_string($_POST['pass']) ? $_POST['pass'] : '';
    $ulang    = isset($_POST['pass2']) && is_string($_POST['pass2']) ? $_POST['pass2'] : '';

    if (!preg_match('/^[A-Za-z0-9_.]{3,50}$/', $username)) {
        $error = 'Nama pengguna 3–50 karakter: huruf, angka, titik, atau garis bawah.';
    } elseif (strlen($sandi) < 6) {
        $error = 'Kata sandi minimal 6 karakter.';
    } elseif ($sandi !== $ulang) {
        $error = 'Konfirmasi kata sandi tidak sama.';
    } else {
        try {
            q('INSERT INTO users (username, password) VALUES (?, ?)', [$username, password_hash($sandi, PASSWORD_DEFAULT)]);
            session_regenerate_id(true);
            $_SESSION['uid']  = (int)$GLOBALS['pdo']->lastInsertId();
            $_SESSION['nama'] = $username;
            flash('Akun berhasil dibuat. Selamat datang!');
            redirect('dashboard.php');
        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                $error = 'Nama pengguna sudah dipakai.';
            } else {
                throw $e;
            }
        }
    }
}

$judul = 'Daftar';
require __DIR__ . '/includes/auth_atas.php';
?>
        <h2 style="font-size:28px">Daftar</h2>
        <p class="sub" style="margin-bottom:22px">Buat akun baru untuk mulai mencatat servis.</p>

        <form method="post" action="daftar.php">
          <?= csrf_field() ?>
          <label>Nama pengguna
            <input name="user" autocomplete="username" value="<?= e(old('user')) ?>" required autofocus>
          </label>

          <label>Kata sandi
            <input name="pass" type="password" autocomplete="new-password" minlength="6" required>
          </label>

          <label>Ulangi kata sandi
            <input name="pass2" type="password" autocomplete="new-password" minlength="6" required>
          </label>

          <p class="err" role="alert"><?= e($error) ?></p>

          <button class="btn" style="justify-content:center">Buat akun</button>
        </form>

        <p class="hint">Sudah punya akun? <a class="lnk" href="login.php">Masuk</a>.</p>
<?php require __DIR__ . '/includes/auth_bawah.php'; ?>
