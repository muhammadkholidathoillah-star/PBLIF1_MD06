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

    $u = q('SELECT id, username, password FROM users WHERE username = ?', [$username])->fetch();
    if ($u && password_verify($sandi, $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['uid']  = (int)$u['id'];
        $_SESSION['nama'] = $u['username'];
        redirect('dashboard.php');
    }
    $error = 'Nama pengguna atau kata sandi salah.';
}

$judul = 'Masuk';
require __DIR__ . '/includes/auth_atas.php';
?>
        <h2 style="font-size:28px">Masuk</h2>
        <p class="sub" style="margin-bottom:22px">Selamat datang kembali! Silakan masuk ke akun Anda.</p>

        <form method="post" action="login.php" id="lf">
          <?= csrf_field() ?>
          <label>Nama pengguna
            <input name="user" autocomplete="username" placeholder="mahasiswa" value="<?= e(old('user')) ?>" required autofocus>
          </label>

          <label>Kata sandi
            <input name="pass" type="password" autocomplete="current-password" placeholder="••••••" required>
          </label>

          <p class="err" id="err" role="alert"><?= e($error) ?></p>

          <button class="btn" style="justify-content:center">Masuk</button>
        </form>

        <p class="hint">Akun contoh: <b>mahasiswa</b> / <b>mahasiswa123</b>.<br>
          Belum punya akun? <a class="lnk" href="daftar.php">Daftar di sini</a>.</p>
<?php require __DIR__ . '/includes/auth_bawah.php'; ?>
