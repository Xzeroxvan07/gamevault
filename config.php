<?php
// koneksi database ada di config/database.php
require __DIR__ . '/config/database.php';

date_default_timezone_set('Asia/Jakarta');

// sesi toko dan admin dipisah supaya bisa login dua-duanya di satu browser
$area_admin = ($_GET['area'] ?? '') === 'admin' || basename($_SERVER['SCRIPT_NAME']) === 'laporan.php';
session_name($area_admin ? 'gv_admin' : 'gv_toko');
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();

class Galat extends Exception
{
    public string $kolom = '';
}

// galat yang menandai kolom isian mana yang salah (dipakai untuk garis merah di form)
function galat_kolom(string $pesan, string $kolom): Galat
{
    $g = new Galat($pesan);
    $g->kolom = $kolom;
    return $g;
}

function pengguna(): ?array
{
    if (empty($_SESSION['uid'])) {
        return null;
    }
    $s = db()->prepare('SELECT id_user, username, role FROM users WHERE id_user = ?');
    $s->execute([$_SESSION['uid']]);
    return $s->fetch() ?: null;
}

// harga dasar + biaya layanan 5% + ppn 11% atas biaya layanan (pulsa: biaya admin 1000, tanpa ppn)
function hitung_harga(int $d, bool $pulsa): array
{
    $fee = $pulsa ? 1000 : (int) round($d * 0.05);
    $ppn = $pulsa ? 0 : (int) round($fee * 0.11);
    return ['d' => $d, 'fee' => $fee, 'ppn' => $ppn, 'h' => $d + $fee + $ppn];
}

function naik_versi(): void
{
    db()->exec("UPDATE pengaturan SET nilai = nilai + 1 WHERE kunci = 'versi'");
}

function rupiah(int $n): string
{
    return 'Rp' . number_format($n, 0, ',', '.');
}

function format_tanggal(?string $waktu): string
{
    $bln = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
    $t = strtotime($waktu ?? 'now');
    return date('j', $t) . ' ' . $bln[(int) date('n', $t) - 1] . ' ' . date('Y, H.i', $t);
}

// panjang dan potong teks, tetap jalan walau ekstensi mbstring tidak aktif
function panjang(string $s): int
{
    return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
}

function potong(string $s, int $mulai, int $maks): string
{
    return function_exists('mb_substr') ? mb_substr($s, $mulai, $maks) : substr($s, $mulai, $maks);
}
