# SawoVision — Layanan CNN (VGG16)

Kebutuhan: Windows, Python 3.13, sekitar 2 GB disk kosong, sekitar 1 GB RAM kosong.

## A. Pemasangan (sekali, untuk komputer baru)

Jalankan `git pull` dulu, lalu:

**1. Unduh model**
Tautan Drive: **https://drive.google.com/file/d/16j5rm3RFO8RMTM7A2nj8WZYGbXIlaUul/view?usp=sharing**
File yang benar: `VGG16_final.keras`, sekitar 128 MB. Simpan di folder Downloads. Jika ukurannya hanya
beberapa KB, itu halaman web Drive, bukan filenya. Unduh ulang.

**2. Pasang pustaka** (di Laragon klik **Terminal**)
```
cd C:\laragon\www\sawovision-backend\cnn_service
py -m venv venv
venv\Scripts\activate
py -m pip install -r requirements.txt
```
Awal baris harus menampilkan `(venv)`. Pemasangan TensorFlow lama, tunggu sampai selesai.

**3. Pasang model**
```
py siapkan_model.py "C:\Users\NAMA_ANDA\Downloads\VGG16_final.keras"
```
Hasil benar: ada baris `MD5 berkas : be3655785945b255aa14bf43fcec1f70` dan `Berhasil`.
Jika muncul `GAGAL: MD5 berbeda`, file salah atau rusak. Unduh ulang.
Hasil akhirnya harus berupa file `cnn_service\vgg16_extracted\model.weights.h5`.

**4. Jalankan dan cek**
```
py app.py
```
Tunggu tulisan `Model VGG16 berhasil dimuat`, lalu buka `http://127.0.0.1:5000/health`.
Harus tampil `status: ok` dan lima kelas.

> `app.py` harus dijalankan dari dalam folder `cnn_service`.

## B. Menyalakan website (setiap kali)

1. Laragon: klik **Start All** (MySQL harus menyala).
2. Terminal 1, model:
   ```
   cd C:\laragon\www\sawovision-backend\cnn_service
   venv\Scripts\activate
   py app.py
   ```
3. Terminal 2, website:
   ```
   cd C:\laragon\www\sawovision-backend
   php artisan serve --port=8000
   ```
   Buka `http://127.0.0.1:8000`.

Di `.env` Laravel (folder proyek) pastikan ada:
```
CNN_MIN_CONFIDENCE=70
CNN_MIN_CONFIDENCE_HEALTHY=90
```
Setelah mengubah `.env`, jalankan `php artisan config:clear`.

## C. Akses dari HP atau perangkat lain (Cloudflare Tunnel)

Hanya untuk demo. Laptop harus menyala dan online, dan alamatnya berganti setiap tunnel dimulai ulang.

**Persiapan (sekali)**
1. Pasang cloudflared: `winget install --id Cloudflare.cloudflared`, lalu tutup dan buka terminal baru.
   Jika winget tidak menemukan, unduh dari https://developers.cloudflare.com/tunnel/downloads/
2. Di `.env` Laravel: `APP_DEBUG=false`.
3. Di `bootstrap\app.php`, dalam `->withMiddleware(function (Middleware $middleware) {` tambahkan:
   ```php
   $middleware->trustProxies(at: '*');
   ```
4. Di folder proyek: `npm run build`. Jika ada file `public\hot`, hapus: `del public\hot`.
5. `php artisan storage:link` (jika error, jalankan Laragon sebagai Administrator).

**Setiap kali dinyalakan** (setelah bagian B jalan)
- Terminal 3:
  ```
  cloudflared tunnel --url http://localhost:8000
  ```
- Salin alamat `https://....trycloudflare.com` yang muncul ke `APP_URL=` di `.env`, lalu
  `php artisan config:clear`.
- Buka alamat itu dari HP.

## D. Verifikasi (centang semua sebelum dipakai)

- [ ] `http://127.0.0.1:5000/health` menampilkan `status: ok` dan 5 kelas
- [ ] Hash model cocok: `certutil -hashfile vgg16_extracted\model.weights.h5 MD5` menghasilkan
      `be3655785945b255aa14bf43fcec1f70`
- [ ] Di website lokal, unggah foto sawo, hasil klasifikasi muncul
- [ ] Unggah foto bukan sawo, hasilnya ditolak
- [ ] Dari HP dengan **data seluler**, alamat tunnel terbuka dengan tampilan lengkap, login berhasil,
      unggah foto menghasilkan klasifikasi

## Masalah umum

| Gejala | Solusi |
| --- | --- |
| `No such file ... vgg16_extracted/model.weights.h5` | Langkah A3 belum dilakukan, atau `py app.py` dijalankan dari luar `cnn_service` |
| `No module named 'tensorflow'` | Lupa `venv\Scripts\activate` di terminal itu |
| Website: layanan tidak dapat dihubungi | `py app.py` belum jalan atau belum selesai memuat. Cek `/health` |
| Halaman tunnel tanpa CSS | `public\hot` ada (hapus), `npm run build` belum dijalankan, atau C3 belum dilakukan |
| Error 502 atau 1033 di alamat tunnel | `php artisan serve` mati. Jalankan lagi |
| Gambar artikel tidak tampil | `php artisan storage:link` belum dijalankan (lihat C5) |

## Jangan di-commit

`.env`, `vgg16_extracted/`, `*.keras`, `*.h5`, `venv/`. Jangan pernah `git push --force`.

## Untuk pemilik proyek

1. Di Google Drive, buka `PPL/model_5kelas`, klik kanan `VGG16_final.keras`, **Bagikan**, tambahkan email
   teman sebagai Pelihat. Bagikan file itu saja, bukan folder `PPL` (isinya dataset).
2. Push:
   ```
   git add cnn_service/README.md cnn_service/siapkan_model.py cnn_service/requirements.txt cnn_service/.gitignore
   git status
   git commit -m "Perbarui README cnn_service"
   git push
   ```
   Pastikan `git status` hanya menampilkan file di atas sebelum commit.
3. Beri tahu teman: `git pull`, lalu ikuti bagian A.
