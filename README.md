# HadirKu — Cek Kehadiran Kuliah

**HadirKu** (*Pantau kehadiran, aman sampai UAS*) adalah aplikasi web PHP sederhana untuk mengecek apakah kehadiran kuliah masih memenuhi syarat ikut UAS, menyimulasikan rencana absen, dan merekap banyak mata kuliah sekaligus.

## Masalah

Mahasiswa sering baru menyadari kehadirannya kurang saat mendekati UAS. Syarat ikut UAS umumnya kehadiran minimal **75%** dari total pertemuan satu semester, tetapi tidak ada yang menghitung **sisa jatah absen**. Aplikasi ini menjawab tiga pertanyaan: apakah kehadiran masih aman, berapa kali lagi boleh absen, dan bagaimana rekap semua mata kuliah.

## Fitur

Aplikasi punya tiga fitur yang bisa dipilih lewat menu `?menu=cek|simulasi|rekap` (default `cek`).

### 1. Cek kelayakan UAS

Masukan:

1. Total pertemuan satu semester (1–32)
2. Pertemuan yang sudah berlangsung (0–total)
3. Jumlah pertemuan yang dihadiri (0–berlangsung)

Aturan perhitungan (bilangan bulat, tanpa galat pembulatan):

- `min_hadir = ceil(75% × total)` = `intdiv(total × 3 + 3, 4)`
- `maks_absen = total − min_hadir`
- `absen = berlangsung − hadir`
- `sisa_absen = maks_absen − absen`
- `persen = hadir / berlangsung × 100` (satu angka desimal, `0` jika belum ada pertemuan)

Status:

| Kondisi | Status |
| --- | --- |
| `sisa_absen < 0` | `tidak_layak` |
| `sisa_absen = 0` | `kritis` |
| `sisa_absen = 1` | `waspada` |
| `sisa_absen ≥ 2` | `aman` |

Masukan di luar rentang ditolak dengan pesan error yang jelas, tanpa menghitung.

Formulir sudah terisi contoh: total 16, berlangsung 8, hadir 7 → status **aman**, minimal hadir 12, sisa absen 3, persen 87.5. Tersedia juga tombol contoh untuk status waspada, kritis, dan tidak layak yang langsung mengirim formulir.

### 2. Simulasi bolos

Masukan:

1. Total pertemuan (1–32)
2. Pertemuan yang sudah berlangsung (0–total)
3. Jumlah pertemuan yang dihadiri (0–berlangsung)
4. Rencana absen berikutnya N (0 sampai total − berlangsung)

Perilaku:

- Berlangsung baru = berlangsung + N, hadir tetap.
- Aturan perhitungan dan status sama persis dengan Fitur 1.
- Tampil sisa absen setelah simulasi, status, dan kalimat **"Kamu masih boleh absen X kali lagi"** atau **"Rencana ini melewati batas absen"**.

Validasi masukan sama seperti Fitur 1, ditambah N harus bilangan bulat 0 sampai total − berlangsung.

Contoh cepat yang tersedia: total 16, berlangsung 8, hadir 7, N = 2.

### 3. Rekap mata kuliah

Masukan: daftar 1 sampai 8 mata kuliah. Tiap baris berisi nama mata kuliah (wajib, maksimal 40 karakter), total pertemuan, pertemuan berlangsung, dan hadir. Formulir menyediakan 8 baris; baris yang nama dan semua angkanya kosong diabaikan.

Perilaku:

- Untuk tiap baris terisi, panggil `cek_kelayakan_uas()` lalu tampilkan tabel: nama, persentase, minimal hadir, sisa absen, dan status (warna dan teks).
- Jika satu baris tidak valid, pesan error tampil di baris itu tanpa menghentikan baris lain.
- Di atas tabel tampil ringkasan jumlah mata kuliah aman, waspada, kritis, tidak layak, dan error.
- Jika tidak ada baris terisi, tampil pesan **"Isi minimal satu mata kuliah."**
- Maksimal 8 mata kuliah.

Formulir sudah terisi tiga contoh: "Basis Data" 16/8/7, "Jaringan Komputer" 16/8/5, dan "Algoritma" 16/8/3.

## Mode Tema

HadirKu punya lima mode tampilan yang bisa dipilih dari kontrol **Mode Tema** di pojok atas panel kanan: **Terang** (tampilan bawaan), **Gelap**, **Aurora** (latar malam dengan tiga gumpalan cahaya yang bergerak sangat pelan dan kartu kaca), **Senja** (hero ungu-magenta-oranye dengan kartu hangat), dan **Kontras** (hitam-putih dengan aksen kuning, border tebal, tanpa gradasi maupun animasi). Pilihan disimpan di `localStorage` dengan kunci `hadirku-tema` dan diterapkan oleh skrip inline di `<head>` sebelum halaman digambar sehingga tidak berkedip; bila belum ada pilihan tersimpan, tema mengikuti `prefers-color-scheme` (gelap atau terang). Semua warna didefinisikan sebagai CSS custom properties per tema, teks status tetap memenuhi kontras minimal 4.5:1, dan animasi dimatikan saat `prefers-reduced-motion: reduce` atau saat tema Kontras aktif.

## Cara Menjalankan

Butuh PHP 7.4 atau lebih baru.

```bash
php -S localhost:8000
```

Buka <http://localhost:8000> di browser.

## Pengujian

Cek sintaks semua file PHP:

```bash
php -l index.php
php -l includes/kehadiran.php
php -l tests/uji_cepat.php
php -l tests/uji_jalur.php
```

Jalankan uji cepat CLI (tanpa framework), yang mencetak `LULUS` atau `GAGAL` untuk ketiga fitur:

```bash
php tests/uji_cepat.php
```

Jalankan uji jalur (white-box) untuk `simulasi_bolos()`:

```bash
php tests/uji_jalur.php
```

Laporan UAS (PDF), hasil uji, gambar CFG, dan salinan sesi chat ada di folder `docs/`.

## Struktur Folder

```
.
├── index.php              # Antarmuka, navigasi tiga menu, dan alur formulir
├── includes/
│   └── kehadiran.php      # Semua logika sebagai fungsi murni
├── tests/
│   ├── uji_cepat.php      # Uji CLI tanpa framework
│   └── uji_jalur.php      # Uji jalur white-box simulasi_bolos()
├── docs/
│   ├── laporan-uas-hadirku.pdf
│   ├── laporan-uas-hadirku.docx
│   ├── hasil-uji-uas.txt
│   ├── cfg-simulasi-bolos.png
│   └── sesi-freebuff-uas.md
├── README.md
└── .gitignore
```

Fungsi murni di `includes/kehadiran.php` tidak membaca `$_POST` dan tidak mencetak apa pun:

- `ubah_ke_bilangan_bulat($nilai)` — mengubah masukan menjadi bilangan bulat atau `null`.
- `tentukan_status($sisa_absen)` — memetakan sisa absen ke status.
- `hitung_min_hadir($total)`, `hitung_maks_absen($total, $min_hadir)`, `hitung_persen($hadir, $berjalan)` — potongan perhitungan.
- `cek_kelayakan_uas($total, $berjalan, $hadir)` — hasil Fitur 1, mengembalikan `ok`, `pesan`, `status`, `persen`, `min_hadir`, `sisa_absen`.
- `simulasi_bolos($total, $berjalan, $hadir, $n)` — hasil Fitur 2, memanggil `cek_kelayakan_uas()`.
- `rekap_mata_kuliah(array $daftar)` — hasil Fitur 3, memanggil `cek_kelayakan_uas()` per baris.
