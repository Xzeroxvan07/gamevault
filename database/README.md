# Informasi Database

- DBMS: PostgreSQL (diuji di versi 16)
- Nama database: `gamevault`
- File: `database.sql` (struktur tabel, relasi, dan data awal)

## Cara import

Lewat pgAdmin 4:

1. Buat database kosong bernama `gamevault` (klik kanan Databases, Create, Database).
2. Klik database `gamevault`, buka Tools, lalu Query Tool.
3. Klik ikon folder (Open File), pilih `database.sql`, lalu klik Execute (F5).

Lewat terminal (psql):

```
psql -U postgres -c "CREATE DATABASE gamevault"
psql -U postgres -d gamevault -f database/database.sql
```

Mengimpor ulang akan menghapus tabel lama dan membuat ulang, jadi data kembali ke data awal.

## Tabel

| Tabel | Isi |
| --- | --- |
| `users` | akun pembeli dan admin (username, email, password hash, role, kode reset password) |
| `kategori` | game dan provider (Roblox, Mobile Legends, Valorant, Telkomsel, Indosat, XL, Tri) |
| `produk` | item atau nominal yang dijual (harga dasar, biaya layanan, PPN, harga jual, stok) |
| `transaksi` | pesanan pembeli (tujuan, metode bayar, status, waktu dibayar dan diverifikasi) |
| `pesan` | chat antara pembeli dan admin untuk tiap transaksi |
| `tiket` | pertanyaan dari pusat bantuan dan balasan admin |
| `pengaturan` | penanda perubahan data untuk pembaruan otomatis tampilan |

## Relasi

- `kategori` 1 ke banyak `produk`
- `produk` 1 ke banyak `transaksi`
- `users` 1 ke banyak `transaksi` dan `tiket`
- `transaksi` 1 ke banyak `pesan`

## Data awal

7 kategori, 68 produk, dan 2 akun contoh: `admin@gamevault.test` / `admin123` dan `pembeli@gamevault.test` / `pembeli123`.
