# Deploy Soulensis ke Oracle Cloud (Always Free)

Hasil akhir: website online 24 jam di `https://<ip-server>.sslip.io` (gratis, dengan HTTPS), lengkap dengan admin, database, antrean email, dan backup database harian. Nanti bisa diganti ke domain sendiri.

Perkiraan waktu: 30–45 menit setelah akun Oracle aktif.

---

## 1. Daftar akun Oracle Cloud

1. Buka **https://signup.cloud.oracle.com**.
2. Isi data diri. Nama dan alamat harus **sama dengan data kartu**.
3. **Home Region:** pilih **Singapore** (atau region Asia terdekat yang tersedia). Region ini tidak bisa diganti setelah dipilih.
4. Verifikasi kartu. Ada potongan kecil sementara yang dikembalikan otomatis.
5. Tunggu email "Your account is ready". Biasanya beberapa menit, kadang sampai 1–2 hari.

> ⚠️ **Jangan klik "Upgrade to Pay As You Go".** Selama tetap di Always Free, akun tidak akan ditagih.

---

## 2. Buat server (VM)

1. Login ke **cloud.oracle.com**, buka menu ☰ → **Compute** → **Instances** → **Create instance**.
2. **Name:** `soulensis`
3. **Image and shape** → **Edit**:
   - **Image:** klik *Change image* → **Ubuntu** → **Canonical Ubuntu 24.04**.
   - **Shape:** klik *Change shape* → **Ampere** → **VM.Standard.A1.Flex**, isi **2 OCPU** dan **12 GB memory**. Pastikan ada label *Always Free-eligible*.
   - Jika muncul *"Out of capacity"*: coba pilih **Availability Domain** lain, atau ulangi beberapa jam kemudian. Alternatif lainnya adalah shape **VM.Standard.E2.1.Micro** (gratis, tapi lebih lambat).
4. **Add SSH keys:** pilih **Generate a key pair for me**, lalu klik **Save private key**. Simpan file `.key` itu baik-baik, misalnya di `D:\soulensis-server.key`. **Tanpa file ini Anda tidak bisa masuk ke server.**
5. Klik **Create**. Tunggu sampai statusnya **Running**, lalu catat **Public IP address**-nya.

---

## 3. Buka port website (80 dan 443)

1. Di halaman instance, klik nama **Virtual cloud network** (di bagian *Primary VNIC*).
2. Buka **Security** (atau **Security Lists**) → **Default Security List** → **Add Ingress Rules**.
3. Tambahkan 2 aturan:

| Source CIDR | IP Protocol | Destination Port Range |
|---|---|---|
| `0.0.0.0/0` | TCP | `80` |
| `0.0.0.0/0` | TCP | `443` |

4. Klik **Add Ingress Rules**.

---

## 4. Siapkan akses GitHub

Server mengambil kode dari GitHub `InnaPutri29/soulensis`.

1. Pastikan branch terbaru sudah di-*push* ke GitHub. Claude bisa melakukannya setelah Anda izinkan.
2. **Jika repo-nya private**, buat token khusus baca:
   - GitHub → foto profil → **Settings** → **Developer settings** → **Personal access tokens** → **Fine-grained tokens** → **Generate new token**.
   - **Repository access:** *Only select repositories* → `soulensis`.
   - **Permissions** → *Contents*: **Read-only**.
   - Salin token-nya (diawali `github_pat_...`). Token hanya ditampilkan sekali.

---

## 5. Masuk ke server dan jalankan instalasi

Buka **PowerShell** di laptop:

```powershell
# Sekali saja: batasi izin file key supaya diterima ssh
icacls D:\soulensis-server.key /inheritance:r /grant:r "$($env:USERNAME):R"

# Masuk ke server (ganti 1.2.3.4 dengan Public IP Anda)
ssh -i D:\soulensis-server.key ubuntu@1.2.3.4
```

Ketik `yes` jika ditanya. Setelah masuk (muncul `ubuntu@soulensis:~$`), jalankan baris di bawah ini.
Ganti `TOKEN` dengan token dari langkah 4. **Jika repo public**, hapus bagian `TOKEN@`.

```bash
REPO=https://TOKEN@github.com/InnaPutri29/soulensis.git
git clone -b fase-3-storefront "$REPO" ~/soulensis-setup
sudo bash ~/soulensis-setup/deploy/oracle/setup-server.sh "$REPO" fase-3-storefront
```

Instalasi berjalan sekitar 10–15 menit. Di akhir akan muncul:

```
 Soulensis is live: https://1-2-3-4.sslip.io
 Admin:             https://1-2-3-4.sslip.io/admin
 Admin email:       admin@soulensis.id
 Admin password:    xxxxxxxxxxxxxxxx   <- save this now
```

**Simpan password admin itu.** Password tersebut berbeda dari password di laptop.

---

## 6. Memperbarui website setelah ada perubahan

Setelah perubahan baru di-*push* ke GitHub, masuk ke server lalu jalankan:

```bash
sudo -u www-data bash /var/www/soulensis/deploy/oracle/deploy.sh
```

Perintah ini mengambil kode terbaru, membangun ulang tampilan, menjalankan migrasi database, lalu membersihkan cache. Selama prosesnya, website menampilkan halaman "sedang perawatan" kurang dari 1 menit.

---

## Catatan penting

- **Pembayaran masih mode DEMO.** Siapa pun bisa menekan "bayar" tanpa membayar sungguhan. Jangan terima pesanan asli sampai Midtrans dipasang.
- **Email belum terkirim sungguhan** (`MAIL_MAILER=log`). Isi pengaturan SMTP Brevo di `/var/www/soulensis/.env`, lalu jalankan `deploy.sh` lagi.
- **Backup database** dibuat setiap hari pukul 02.30 (waktu server) di `/var/backups/soulensis/` dan disimpan 14 hari.
- **Ganti ke domain sendiri** (misalnya soulensis.id): arahkan DNS domain ke IP server, lalu jalankan:
  ```bash
  sudo sed -i 's/server_name .*/server_name soulensis.id www.soulensis.id;/' /etc/nginx/sites-available/soulensis
  sudo sed -i 's|^APP_URL=.*|APP_URL=https://soulensis.id|' /var/www/soulensis/.env
  sudo certbot --nginx -d soulensis.id -d www.soulensis.id --redirect
  sudo -u www-data bash /var/www/soulensis/deploy/oracle/deploy.sh
  ```
- **Log error:** `/var/www/soulensis/storage/logs/laravel.log`
