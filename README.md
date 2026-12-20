# Pengumpulan UAS Pemrograman Web Dasar

## Identitas Mahasiswa

- Nama: Bhakti Saputra
- NIM: 2405101090
- Kelas: 5E
- Program Studi: Teknik Informatika
- Mata Kuliah: Pemrograman Web Dasar
- Tahun Akademik: 2026/2027

## Deskripsi Aplikasi

GameVault adalah website toko online untuk top up game (Roblox, Mobile Legends, Valorant) dan isi pulsa (Telkomsel, Indosat, XL, Tri).

Saya membuatnya karena jual beli item game di toko kecil atau komunitas biasanya masih lewat WhatsApp atau Discord. Pembeli mengetik ID game di chat, jadi gampang salah. Harga dan stok harus ditanyakan satu-satu, catatan penjualan tercecer di riwayat chat, dan pembeli tidak tahu pesanannya sudah diproses atau belum. Dengan GameVault pembeli bisa memesan sendiri, membayar, dan memantau pesanannya, sedangkan penjual mengelola produk, stok, dan pesanan di satu panel admin. Isi pulsa saya tambahkan atas permintaan dosen.

Harga item game saya ambil dari beberapa situs top up sebagai acuan, sebagian hanya perkiraan. QR, nomor pembayaran, dan pengiriman kode reset password di aplikasi ini hanya simulasi untuk keperluan tugas.

## Teknologi yang Digunakan

- Frontend: HTML, CSS, dan JavaScript (tanpa framework)
- Backend: PHP Native (koneksi PDO, prepared statement, session)
- Database: PostgreSQL
- Tools: Visual Studio Code, XAMPP (Apache), pgAdmin 4, Git dan GitHub

## Fitur yang Diimplementasikan

1. Landing page yang menjelaskan GameVault, logo game dan provider bisa diklik langsung ke katalog
2. Daftar akun dan login memakai email (Gmail) dan password, kolom yang salah ditandai merah dengan pesan tepat di bawah kolomnya
3. Lupa password: reset password lewat kode 6 angka yang berlaku 15 menit (kode ditampilkan di layar sebagai simulasi pengiriman email)
4. Login memakai session PHP dan password disimpan dalam bentuk hash
5. Halaman terpisah untuk pembeli (`index.php`) dan admin (`admin.php`)
6. Katalog item dengan pencarian dan filter per game atau provider
7. Form pesan dengan pengecekan ID, Zone ID, dan nomor HP, total harga otomatis, dan konfirmasi sebelum pesanan dibuat
8. Tagihan setelah memesan, lalu nota pembayaran bertulisan LUNAS yang terbit setelah pembeli membayar dan admin memverifikasi (`nota.php`, bisa dicetak atau disimpan PDF)
9. Rincian harga: harga dasar, biaya layanan 5%, dan PPN 11% (pulsa tanpa PPN), dihitung oleh server
10. Pilihan bayar QRIS, DANA, GoPay, OVO, dan transfer BCA
11. Request jumlah top up yang tidak ada di katalog
12. Riwayat dan status pesanan (Pending, Diproses, Sukses, Batal)
13. Panel admin: antrean pesanan dan verifikasi pembayaran
14. Pengelolaan data produk (CRUD): tampil, tambah, ubah, dan hapus produk, termasuk harga dan stok
15. Laporan transaksi dari query JOIN beberapa tabel (`laporan.php`)
16. Chat antara pembeli dan admin untuk tiap pesanan, bisa kirim gambar dan resi
17. Pusat bantuan berisi FAQ dan form pertanyaan ke admin
18. Tampilan gelap yang bisa dibuka di HP

## Struktur Folder

```
gamevault/
├── config/
│   ├── database.php                  # konfigurasi koneksi PostgreSQL
│   └── database.local.example.php    # contoh file untuk mengisi password
├── css/
│   └── style.css
├── database/
│   ├── database.sql                  # struktur tabel dan data awal
│   └── README.md                     # informasi database
├── fonts/                            # font Poppins
├── img/                              # logo game dan provider
├── js/
│   ├── script.js                     # logika tampilan
│   └── qrcode.min.js                 # library pembuat QR
├── screenshots/                      # bukti hasil implementasi
├── admin.php                         # panel admin
├── api.php                           # proses data ke database
├── config.php                        # session dan fungsi bantu
├── index.php                         # halaman pembeli
├── laporan.php                       # laporan transaksi (JOIN)
├── nota.php                          # tagihan dan nota pembayaran
├── README.md
└── .gitignore
```

## Cara Instalasi dan Menjalankan Aplikasi

Yang dibutuhkan: XAMPP (hanya Apache yang dipakai, dengan PHP 8 ke atas), PostgreSQL, dan pgAdmin 4.

1. Clone repository GitHub: `git clone https://github.com/Xzeroxvan07/gamevault.git`
2. Pindahkan folder `gamevault` ke `C:\xampp\htdocs\` sehingga alamatnya menjadi `C:\xampp\htdocs\gamevault`.
3. Jalankan web server dan database server:
   - Di XAMPP Control Panel klik **Start** pada Apache (MySQL tidak perlu).
   - Pastikan PostgreSQL berjalan (buka aplikasi Services di Windows, cari `postgresql-x64-...`, status harus Running).
   - Aktifkan ekstensi PostgreSQL di PHP: di XAMPP Control Panel klik **Config** pada baris Apache, pilih **PHP (php.ini)**, cari `pdo_pgsql` dan `pgsql`, lalu hapus tanda `;` di depan `extension=pdo_pgsql` dan `extension=pgsql`. Simpan, lalu **Stop** dan **Start** lagi Apache.
4. Buat database sesuai konfigurasi aplikasi: buka pgAdmin 4, klik kanan **Databases**, pilih **Create** lalu **Database...**, isi nama `gamevault`, klik **Save**.
5. Import file `database/database.sql`: klik database `gamevault`, buka **Tools** lalu **Query Tool**, klik ikon folder (Open File), pilih `database/database.sql`, lalu klik **Execute** (atau F5). Tunggu sampai muncul **Query returned successfully**. Cara lain lewat terminal: `psql -U postgres -d gamevault -f database/database.sql`
6. Sesuaikan konfigurasi koneksi database: di folder `config`, salin `database.local.example.php` menjadi `database.local.php`, lalu isi password PostgreSQL pada baris `'pass'`. File ini tidak ikut ke GitHub.
7. Jalankan aplikasi melalui browser:
   - Toko (pembeli): `http://localhost/gamevault/index.php`
   - Panel admin: `http://localhost/gamevault/admin.php`

Akun untuk mencoba:

- Admin: `admin@gamevault.test` / `admin123`
- Pembeli: `pembeli@gamevault.test` / `pembeli123` (atau daftar akun baru dengan email sendiri)

Kalau halaman menampilkan **Database belum siap**, baca tulisan kecil di bawahnya: `could not find driver` berarti ekstensi `pdo_pgsql` belum aktif (langkah 3), `password authentication failed` berarti password di `database.local.php` salah (langkah 6), `database "gamevault" does not exist` berarti langkah 4 belum dilakukan, dan `relation "produk" does not exist` berarti langkah 5 belum dijalankan.

## Database

- DBMS: PostgreSQL
- Versi Database: 16 (versi yang saya pakai saat menguji aplikasi)
- Nama Database: gamevault
- File Database: `database/database.sql`

File database berisi struktur 7 tabel (`users`, `kategori`, `produk`, `transaksi`, `pesan`, `tiket`, `pengaturan`), relasi antartabel (foreign key), dan data awal berupa 7 kategori, 68 produk, serta 2 akun contoh. Mengimpor ulang file ini akan menghapus data lama dan mengembalikan data awal. Informasi lebih rinci ada di `database/README.md`.

## Screenshot Hasil Implementasi

Seluruh screenshot hasil implementasi aplikasi tersedia di folder `screenshots/`. Isinya:

- `01-beranda` sampai `02-katalog`: halaman utama dan katalog
- `03-form-order` sampai `08-riwayat-pembeli`: proses pesan, tagihan, nota pembayaran, dan riwayat
- `09-chat-pembeli-admin` dan `10-pusat-bantuan`: chat dan bantuan
- `11-login-email-salah` sampai `14-login-admin`: login, penanda merah, lupa password, dan login admin
- `15-admin-antrean-pesanan`: antrean dan verifikasi pembayaran
- `16-admin-data-produk` sampai `19-admin-hapus-produk`: tampil, tambah, ubah, dan hapus data produk
- `20-admin-laporan-transaksi`: laporan dari query JOIN
- `21-tampilan-hp`: tampilan di HP

## Referensi

- qrcode-generator oleh Kazuhiko Arase (lisensi MIT): library pembuat QR pembayaran di `js/qrcode.min.js`
- Poppins (SIL Open Font License) di `fonts/`, dari paket @fontsource/poppins
- telkomsel.com: daftar nominal pulsa
- Lapakgaming dan VCGamers: referensi harga item game
- pajak.go.id: ketentuan PPN pulsa dan voucer
- Logo game dan provider di `img/`: milik masing-masing pemilik merek, dipakai hanya untuk keperluan tugas
