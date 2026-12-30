<?php
/**
 * fungsi.php – fungsi bantu yang dipakai semua halaman:
 * koneksi, sesi, CSRF, flash message, format tanggal/uang.
 */
require_once __DIR__ . '/../koneksi.php';

date_default_timezone_set('Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
    session_start();
}

const BULAN = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

const IKON_MOBIL    = 'M5 11l1.5-4.5A2 2 0 0 1 8.4 5h7.2a2 2 0 0 1 1.9 1.5L19 11M3 11h18v5H3zM6 16v2M18 16v2';
const IKON_LONCENG  = 'M6 16V11a6 6 0 0 1 12 0v5l2 2H4zM10 21h4';
const IKON_PRODUK   = 'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9';
const IKON_CARI     = 'M11 4a7 7 0 1 0 0 14 7 7 0 0 0 0-14zM20 20l-4-4';
const IKON_TAMBAH   = 'M12 5v14M5 12h14';

/* ---------- Database ---------- */
/** Jalankan query berparameter dan kembalikan PDOStatement. */
function q(string $sql, array $params = []): PDOStatement
{
    $st = $GLOBALS['pdo']->prepare($sql);
    $st->execute($params);
    return $st;
}

/* ---------- Tampilan ---------- */
function e($s): string
{
    return htmlspecialchars((string)($s ?? ''), ENT_QUOTES, 'UTF-8');
}

function ikon(string $path, int $ukuran = 22): string
{
    return '<svg width="' . $ukuran . '" height="' . $ukuran . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" '
         . 'stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="' . $path . '"/></svg>';
}

/* ---------- Sesi & keamanan ---------- */
function redirect(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function user_id(): ?int
{
    return isset($_SESSION['uid']) ? (int)$_SESSION['uid'] : null;
}

function user_nama(): string
{
    return (string)($_SESSION['nama'] ?? '');
}

/** Wajib login; kembalikan id pengguna, atau arahkan ke halaman login. */
function wajib_login(): int
{
    $id = user_id();
    if (!$id) {
        redirect('login.php');
    }
    return $id;
}

function adalah_post(): bool
{
    return ($_SERVER['REQUEST_METHOD'] ?? '') === 'POST';
}

function csrf_token(): string
{
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf" value="' . e(csrf_token()) . '">';
}

function csrf_cek(): void
{
    $t = $_POST['csrf'] ?? '';
    if (!is_string($t) || !hash_equals(csrf_token(), $t)) {
        http_response_code(400);
        exit('Permintaan tidak valid. Muat ulang halaman lalu coba lagi.');
    }
}

/** Ambil nilai input POST sebagai teks yang sudah di-trim. */
function post(string $k): string
{
    return isset($_POST[$k]) && is_string($_POST[$k]) ? trim($_POST[$k]) : '';
}

/** Nilai lama form (untuk mengisi ulang saat ada error). */
function old(string $k, string $default = ''): string
{
    return isset($_POST[$k]) && is_string($_POST[$k]) ? $_POST[$k] : $default;
}

/* ---------- Pesan sekali tampil ---------- */
function flash(string $pesan, string $tipe = 'ok'): void
{
    $_SESSION['flash'] = ['pesan' => $pesan, 'tipe' => $tipe];
}

function ambil_flash(): ?array
{
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}

/* ---------- Format ---------- */
function tanggal_valid(string $iso): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $iso);
    return $d && $d->format('Y-m-d') === $iso && (int)$d->format('Y') >= 1900;
}

function fmt_tanggal(string $iso, bool $tanpaTahun = false): string
{
    [$y, $m, $d] = array_map('intval', explode('-', $iso));
    $s = sprintf('%02d', $d) . ' ' . BULAN[$m - 1];
    return $tanpaTahun ? $s : $s . ' ' . $y;
}

function idr($n): string
{
    return 'Rp ' . number_format((float)$n, 0, ',', '.');
}

function fmt_km($n): string
{
    return number_format((float)$n, 0, ',', '.') . ' km';
}

/** Selisih hari dari hari ini (negatif = sudah lewat). */
function hari_menuju(string $iso): int
{
    $a = new DateTimeImmutable('today');
    $b = new DateTimeImmutable($iso);
    return (int)$a->diff($b)->format('%r%a');
}

/** "Honda Beat 2021" -> "Honda Beat" */
function nama_pendek(?string $nama): string
{
    return $nama ? preg_replace('/\s+\d{4}$/', '', $nama) : '—';
}
