<?php
require __DIR__ . '/config.php';
cek_database();
$u = pengguna();
if (!$u) {
    header('Location: ' . (($_GET['area'] ?? '') === 'admin' ? 'admin.php' : 'index.php#/auth'));
    exit;
}
$h = fn($s) => htmlspecialchars((string) $s);

// data nota dari gabungan transaksi, users, produk, dan kategori
$s = db()->prepare('SELECT t.*, u.username, u.email, p.nama_item, k.nama_game
    FROM transaksi t
    JOIN users u ON u.id_user = t.id_user
    JOIN produk p ON p.id_produk = t.id_produk
    JOIN kategori k ON k.id_kategori = p.id_kategori
    WHERE t.id_transaksi = ?');
$s->execute([(int) ($_GET['id'] ?? 0)]);
$t = $s->fetch();
if (!$t || ($u['role'] !== 'admin' && (int) $t['id_user'] !== (int) $u['id_user'])) {
    http_response_code(404);
    exit('Nota tidak ditemukan');
}
$nomor = 'GV-' . str_pad($t['id_transaksi'], 4, '0', STR_PAD_LEFT);
// nota pembayaran terbit setelah admin memverifikasi pembayaran, sebelum itu dokumen ini hanya tagihan
$lunas = $t['diverifikasi_pada'] && in_array($t['status'], ['diproses', 'sukses'], true);
$judul = $lunas ? 'Nota Pembayaran' : ($t['status'] === 'batal' ? 'Pesanan Dibatalkan' : 'Tagihan');
if ($lunas) {
    $info = ['ok-banner', 'Pembayaran sudah diverifikasi admin pada ' . format_tanggal($t['diverifikasi_pada']) . '. Nota ini bukti bahwa pesanan sudah dibayar.'];
} elseif ($t['status'] === 'batal') {
    $info = ['warn-banner', 'Pesanan ini dibatalkan.'];
} elseif ($t['dibayar_pada']) {
    $info = ['warn-banner', 'Pembayaran sudah dikonfirmasi pembeli dan menunggu verifikasi admin. Nota pembayaran terbit setelah diverifikasi.'];
} else {
    $info = ['warn-banner', 'Menunggu pembayaran. Nota pembayaran terbit setelah pembayaran dikonfirmasi dan diverifikasi admin.'];
}
$baris = [
    [$lunas ? 'Nomor nota' : 'Nomor tagihan', $nomor],
    ['Tanggal pesan', format_tanggal($t['tanggal'])],
    ['Pembeli', $t['username'] . ' (' . $t['email'] . ')'],
    ['Game atau provider', $t['nama_game']],
    ['Item', $t['request_teks'] ?: $t['nama_item']],
    ['Tujuan', $t['target_id_game']],
    ['Metode bayar', $t['metode_bayar']],
    ['Harga dasar', rupiah((int) $t['harga_dasar'])],
    ['Biaya layanan', rupiah((int) $t['biaya_layanan'])],
    ['PPN', $t['ppn'] ? rupiah((int) $t['ppn']) : 'tidak dikenakan'],
];
?>
<!doctype html>
<html lang="id" data-tema="hijau">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $h($judul) ?> <?= $h($nomor) ?> | GameVault</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    @media print {
      body { background: #fff; color: #000; }
      .noprint { display: none !important; }
      .cd { background: #fff; border: 1px solid #999; color: #000; box-shadow: none; }
      .mu, .row span:first-child { color: #333 !important; }
    }
  </style>
</head>
<body>
  <main class="wr">
    <div class="pg" style="max-width:560px;margin:30px auto">
      <div class="cd">
        <h2><?= $h($judul) ?> <?= $h($nomor) ?></h2>
        <?php if ($lunas): ?><span class="cap">LUNAS</span><?php endif; ?>
        <p class="<?= $h($info[0]) ?>"><?= $h($info[1]) ?></p>
        <div style="margin:12px 0">
          <?php foreach ($baris as [$nama, $isi]): ?>
            <div class="row"><span><?= $h($nama) ?></span><span><?= $h($isi) ?></span></div>
          <?php endforeach; ?>
          <div class="row"><span>Total bayar</span><span><b><?= rupiah((int) $t['total']) ?></b></span></div>
          <div class="row"><span>Status</span><span><span class="bd <?= $h($t['status']) ?>"><?= $h($t['status']) ?></span></span></div>
          <div class="row"><span>Dikonfirmasi pembeli</span><span><?= $t['dibayar_pada'] ? $h(format_tanggal($t['dibayar_pada'])) : 'belum' ?></span></div>
          <div class="row"><span>Diverifikasi admin</span><span><?= $t['diverifikasi_pada'] ? $h(format_tanggal($t['diverifikasi_pada'])) : 'belum' ?></span></div>
        </div>
        <p class="mu" style="font-size:12.5px">Dokumen ini dibuat oleh server pada <?= $h(format_tanggal(null)) ?> dari data di database.</p>
        <div class="rw noprint" style="margin-top:16px">
          <button class="bt" onclick="window.print()"><?= $lunas ? 'Cetak nota atau simpan PDF' : 'Cetak tagihan' ?></button>
          <button class="bt gh" onclick="window.close()">Tutup</button>
        </div>
      </div>
    </div>
  </main>
</body>
</html>
