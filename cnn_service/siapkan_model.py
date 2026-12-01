"""Menyiapkan model SawoVision (v1) untuk layanan Flask.

Model tidak ikut git karena besar. Unduh dulu dari Google Drive, lalu jalankan
skrip ini dari folder cnn_service:

    py siapkan_model.py "C:\\Users\\NAMA\\Downloads\\VGG16_final.keras"

Sumber bisa berupa:
  - VGG16_final.keras (arsip zip berisi model.weights.h5, config.json, metadata.json),
  - arsip .zip yang berisi model.weights.h5 (boleh di dalam satu folder), atau
  - model.weights.h5 saja.

Yang dilakukan skrip:
  1. membaca / mengekstrak berkas ke folder sementara,
  2. membandingkan MD5 model.weights.h5 dengan model v1 yang dipakai website
     (kalau cocok, berarti berkasnya utuh dan benar),
  3. baru kalau cocok, menaruhnya di cnn_service/vgg16_extracted/.
Kalau ada yang tidak cocok, isi folder vgg16_extracted yang lama tidak disentuh.
"""
import argparse
import hashlib
import os
import shutil
import sys
import tempfile
import time
import zipfile
from pathlib import Path, PurePosixPath

# MD5 model.weights.h5 milik model v1 (PPL/model_5kelas/VGG16_final.keras).
MD5_V1 = "be3655785945b255aa14bf43fcec1f70"

FOLDER_TUJUAN = Path(__file__).resolve().parent / "vgg16_extracted"
NAMA_BOBOT = "model.weights.h5"
BERKAS_ARSIP = [NAMA_BOBOT, "config.json", "metadata.json"]
TANDA_HDF5 = b"\x89HDF\r\n\x1a\n"   # 8 byte pertama setiap berkas HDF5


def md5_berkas(path, blok=1024 * 1024):
    h = hashlib.md5()
    with open(path, "rb") as f:
        while True:
            b = f.read(blok)
            if not b:
                break
            h.update(b)
    return h.hexdigest()


def gagal(pesan):
    print("GAGAL:", pesan)
    sys.exit(1)


def pindahkan(sumber, tujuan, percobaan=10, jeda=0.5):
    """os.replace dengan percobaan ulang. Di Windows, antivirus atau program lain
    kadang menahan berkas yang baru ditulis selama beberapa detik (WinError 32).
    Mengembalikan True jika berhasil."""
    for _ in range(percobaan):
        try:
            os.replace(sumber, tujuan)
            return True
        except PermissionError:
            time.sleep(jeda)
    return False


def main():
    ap = argparse.ArgumentParser(description="Pasang model SawoVision ke cnn_service/vgg16_extracted/")
    ap.add_argument("sumber", help="jalur ke VGG16_final.keras atau model.weights.h5")
    ap.add_argument("--md5", default=MD5_V1,
                    help="MD5 yang diharapkan untuk model.weights.h5 (bawaan: model v1)")
    ap.add_argument("--abaikan-md5", action="store_true",
                    help="tetap pasang walau MD5 berbeda (mis. kalau memang memakai model baru)")
    args = ap.parse_args()

    sumber = Path(args.sumber.strip().strip('"').strip("'"))
    if not sumber.is_file():
        gagal(f"berkas tidak ditemukan: {sumber}")

    FOLDER_TUJUAN.parent.mkdir(parents=True, exist_ok=True)
    tmp = Path(tempfile.mkdtemp(prefix="_siapkan_", dir=FOLDER_TUJUAN.parent))
    try:
        # 1) siapkan berkas di folder sementara
        if zipfile.is_zipfile(sumber):
            with zipfile.ZipFile(sumber) as z:
                nama = z.namelist()
                # cari berdasarkan nama berkas, jadi arsip yang membungkus folder
                # (mis. vgg16_extracted/model.weights.h5) juga bisa dibaca
                cocok = [n for n in nama if PurePosixPath(n).name == NAMA_BOBOT]
                if not cocok:
                    gagal(f"arsip tidak berisi {NAMA_BOBOT}. Isi arsip: {nama}")
                if len(cocok) > 1:
                    gagal(f"arsip berisi lebih dari satu {NAMA_BOBOT}: {cocok}. "
                          "Pakai arsip yang hanya berisi satu model.")
                folder_arsip = PurePosixPath(cocok[0]).parent
                for n in BERKAS_ARSIP:
                    isi = str(folder_arsip / n) if str(folder_arsip) != "." else n
                    if isi in nama:
                        with z.open(isi) as src, open(tmp / n, "wb") as dst:
                            shutil.copyfileobj(src, dst)
        elif sumber.suffix.lower() == ".h5":
            shutil.copyfile(sumber, tmp / NAMA_BOBOT)
        else:
            gagal("sumber harus berupa .keras (zip) atau .h5. Kemungkinan unduhan dari Drive "
                  "tidak lengkap, atau yang terunduh halaman web, bukan filenya.")

        bobot = tmp / NAMA_BOBOT

        # catatan: berkas ini besar karena ikut menyimpan status optimizer hasil training,
        # ukurannya hampir sama dengan VGG16_final.keras (sekitar 128 MB di Explorer)
        ukuran_mb = bobot.stat().st_size / (1024 * 1024)
        print(f"{NAMA_BOBOT}: {ukuran_mb:.1f} MB")

        # 2) cocokkan MD5 (kalau cocok, berkas otomatis utuh dan benar)
        md5 = md5_berkas(bobot)
        print("MD5 berkas  :", md5)
        print("MD5 harapan :", args.md5)
        if md5 != args.md5:
            if not args.abaikan_md5:
                gagal("MD5 berbeda, jadi ini bukan model v1 yang dipakai website "
                      "(atau unduhan rusak). "
                      "Pastikan mengunduh PPL/model_5kelas/VGG16_final.keras. "
                      "Folder vgg16_extracted tidak diubah. "
                      "(Tambahkan --abaikan-md5 hanya kalau memang sengaja memakai model lain.)")
            # dipasang walau MD5 berbeda: minimal pastikan ini berkas HDF5
            with open(bobot, "rb") as f:
                if f.read(8) != TANDA_HDF5:
                    gagal(f"{NAMA_BOBOT} bukan berkas HDF5 yang valid (unduhan rusak?).")
            print("PERINGATAN: MD5 berbeda, tetap dipasang karena --abaikan-md5.")

        # 3) pasang. Bobot wajib berhasil; config.json dan metadata.json tidak dipakai app.py,
        #    jadi kalau gagal hanya diberi peringatan.
        FOLDER_TUJUAN.mkdir(exist_ok=True)
        if not pindahkan(tmp / NAMA_BOBOT, FOLDER_TUJUAN / NAMA_BOBOT):
            gagal(f"tidak bisa menimpa {FOLDER_TUJUAN / NAMA_BOBOT}. Berkas itu sedang dipakai program lain. "
                  "Hentikan layanan Flask (Ctrl+C di jendela py app.py), tutup editor yang membuka "
                  "folder vgg16_extracted, lalu jalankan skrip ini lagi. Isi folder lama tidak berubah.")
        for n in BERKAS_ARSIP[1:]:
            if (tmp / n).exists() and not pindahkan(tmp / n, FOLDER_TUJUAN / n):
                print(f"PERINGATAN: {n} tidak bisa ditimpa (sedang dipakai program lain). "
                      "Tidak masalah, berkas ini tidak dipakai oleh app.py.")
        print("Berhasil. Model terpasang di:", FOLDER_TUJUAN)
        print("Langkah berikutnya: py app.py")
    finally:
        shutil.rmtree(tmp, ignore_errors=True)


if __name__ == "__main__":
    main()
