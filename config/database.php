<?php
// pengaturan koneksi PostgreSQL (aman untuk repository publik, password tidak ditulis di sini)
$konfigurasi = [
    'host' => 'localhost',
    'port' => '5432',
    'nama' => 'gamevault',
    'user' => 'postgres',
    'pass' => '',
];

// password dan pengaturan lain diisi di config/database.local.php (file ini tidak ikut ke GitHub)
if (is_file(__DIR__ . '/database.local.php')) {
    $konfigurasi = array_merge($konfigurasi, require __DIR__ . '/database.local.php');
}

// koneksi memakai PDO, semua query di aplikasi memakai prepared statement
function db(): PDO
{
    global $konfigurasi;
    static $pdo = null;
    if ($pdo === null) {
        $dsn = "pgsql:host={$konfigurasi['host']};port={$konfigurasi['port']};dbname={$konfigurasi['nama']};options='--client_encoding=UTF8'";
        $pdo = new PDO($dsn, $konfigurasi['user'], $konfigurasi['pass'], [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        $pdo->exec("SET TIME ZONE 'Asia/Jakarta'");
    }
    return $pdo;
}

function cek_database(): void
{
    try {
        db()->query('SELECT 1 FROM produk LIMIT 1');
    } catch (Throwable $e) {
        http_response_code(500);
        echo '<!DOCTYPE html><meta charset="utf-8"><title>Database belum siap</title>'
            . '<body style="font-family:sans-serif;max-width:560px;margin:60px auto;line-height:1.6">'
            . '<h2>Database belum siap</h2>'
            . '<p>Cek empat hal ini: PostgreSQL sudah berjalan, ekstensi <code>pdo_pgsql</code> aktif di php.ini XAMPP, password PostgreSQL sudah diisi di <code>config/database.local.php</code>, dan <code>database/database.sql</code> sudah dijalankan lewat pgAdmin.</p>'
            . '<p><small>' . htmlspecialchars($e->getMessage()) . '</small></p></body>';
        exit;
    }
}
