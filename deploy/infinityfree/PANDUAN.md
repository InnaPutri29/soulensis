# Deploy Soulensis ke InfinityFree (gratis, tanpa kartu)

Hasil akhir: website online 24 jam di subdomain gratis, misalnya `https://soulensis.infinityfreeapp.com`, lengkap dengan admin.

**Batasan hosting gratis ini:**
- Lebih lambat daripada di laptop.
- Pembayaran masih mode **demo**.
- Email belum terkirim sungguhan.

Cocok untuk demo. Untuk jualan sungguhan, pindah ke hosting berbayar.

---

## 1. Buat akun & hosting

1. Daftar di **https://www.infinityfree.com** (cukup email), lalu verifikasi email.
2. Klik **Create Account** (akun hosting).
3. Pilih **subdomain gratis**, misalnya `soulensis` + `.infinityfreeapp.com`. Kalau sudah dipakai orang, coba nama lain seperti `soulensis-id`.
4. Tunggu sampai status akun **Active**.
5. Buka akun itu (**Manage**). Catat **versi PHP** yang tertera, lalu kirim ke Claude bersama alamat website-nya.

## 2. Buat database MySQL

1. Di halaman akun → **MySQL Databases** → buat database baru, misalnya `soulensis`.
2. Catat 4 data ini (terlihat di halaman yang sama):

| Data | Contoh |
|---|---|
| MySQL Hostname | `sql123.infinityfree.com` |
| MySQL Database Name | `if0_12345678_soulensis` |
| MySQL Username | `if0_12345678` |
| MySQL Password | (tombol *Show* di bagian akun / *Account details*) |

3. Kirim ke Claude, supaya paket upload langsung terisi. Atau isi sendiri di file `.env` (langkah 5).

## 3. Import database

1. Di sebelah database tadi klik **phpMyAdmin** → **Connect Now**.
2. Pilih database `if0_..._soulensis` di kolom kiri.
3. Tab **Import** → **Choose file** → pilih `database.sql` dari folder `D:\soulensis-infinityfree\` → klik **Import** (atau *Go*).
4. Pastikan muncul pesan sukses, lalu tabel-tabel (products, orders, pages, ...) tampil di kiri.

## 4. Upload file website

1. Di halaman akun → **File Manager** → buka folder **htdocs**.
2. **Hapus** file bawaan di dalam `htdocs` (misalnya `index2.html`).
3. Klik **Upload** → **Files**. Pilih **semua** file di `D:\soulensis-infinityfree\upload\`:
   - `soulensis-part01.zip`, `soulensis-part02.zip`, … (semua part)
   - `extract.php`
4. Tunggu semua upload selesai (100%).
5. Buka di browser: `https://ALAMAT-ANDA.infinityfreeapp.com/extract.php`
   - Tunggu sampai muncul tulisan **Done**.
   - File zip dan `extract.php` otomatis terhapus.

> Lakukan langkah 5 segera setelah upload selesai, karena zip berisi pengaturan rahasia.

## 5. Cek pengaturan `.env`

Jika data database belum dikirim ke Claude sebelum paket dibuat:
1. Di File Manager, buka `htdocs/.env` → **Edit**.
2. Ganti nilai yang berawalan `ISI_...` dan `APP_URL` dengan data dari langkah 1 dan 2.
3. **Save**.

## 6. Selesai 🎉

- Website: `https://ALAMAT-ANDA.infinityfreeapp.com`
- Admin: `https://ALAMAT-ANDA.infinityfreeapp.com/admin`
- Email: `admin@soulensis.id`
- Password: ada di file `D:\soulensis-infinityfree\ADMIN.txt`

---

## Jika ada masalah

| Gejala | Solusi |
|---|---|
| Halaman putih / "500 Internal Server Error" | Cek isi `.env` (data database). Jika masih error, buka `htdocs/storage/logs/laravel.log`, lalu kirim isinya ke Claude. |
| Tampilan berantakan tanpa gaya | Pastikan `APP_URL` di `.env` memakai `https://` dan alamatnya benar. |
| SSL / "Not secure" | Di halaman akun → **SSL Certificates** → pasang SSL gratis untuk subdomain Anda (kadang butuh beberapa menit). |
| `extract.php` menampilkan "ZipArchive is not available" | Upload isi folder `D:\soulensis-infinityfree\app\` pakai **FileZilla** (data FTP ada di halaman akun → *FTP Details*). |

## Memperbarui website setelah ada perubahan

Minta Claude membuat paket baru, lalu upload ulang zip + `extract.php` dan buka `/extract.php`.
Untuk perubahan database, Claude akan memberi file SQL tambahan.
