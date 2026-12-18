<?php

/**
 * Mengubah masukan menjadi bilangan bulat tak negatif, atau null bila bukan
 * bilangan bulat yang sah.
 *
 * Menerima int asli maupun string digit (boleh berspasi di tepi). Pecahan,
 * boolean, dan string lain ditolak.
 *
 * @param mixed $nilai
 * @return int|null
 */
function ubah_ke_bilangan_bulat($nilai)
{
    if (is_int($nilai)) {
        return $nilai;
    }

    if (is_string($nilai) && preg_match('/^\s*\d+\s*$/', $nilai) === 1) {
        return (int) trim($nilai);
    }

    return null;
}

/**
 * Menentukan status kelayakan dari sisa jatah absen.
 *
 * @param int $sisa_absen
 * @return string aman|waspada|kritis|tidak_layak
 */
function tentukan_status($sisa_absen)
{
    if ($sisa_absen < 0) {
        return 'tidak_layak';
    }

    if ($sisa_absen === 0) {
        return 'kritis';
    }

    if ($sisa_absen === 1) {
        return 'waspada';
    }

    return 'aman';
}

/**
 * Menghitung jumlah pertemuan minimal yang harus dihadiri (ceil 75%).
 *
 * Bilangan bulat: ceil(total * 0,75) = intdiv(total * 3 + 3, 4).
 *
 * @param int $total
 * @return int
 */
function hitung_min_hadir($total)
{
    return intdiv($total * 3 + 3, 4);
}

/**
 * Menghitung batas maksimal absen satu semester.
 *
 * @param int $total
 * @param int $min_hadir
 * @return int
 */
function hitung_maks_absen($total, $min_hadir)
{
    return $total - $min_hadir;
}

/**
 * Menghitung persentase kehadiran dari pertemuan yang sudah berlangsung.
 *
 * @param int $hadir
 * @param int $berjalan
 * @return float
 */
function hitung_persen($hadir, $berjalan)
{
    if ($berjalan === 0) {
        return 0.0;
    }

    return round($hadir / $berjalan * 100, 1);
}

/**
 * Menghitung kelayakan ikut UAS berdasarkan aturan kehadiran minimal 75%.
 *
 * Fungsi murni: tidak membaca $_POST dan tidak mencetak apa pun.
 *
 * @param mixed $total    Total pertemuan satu semester (1-32)
 * @param mixed $berjalan Pertemuan yang sudah berlangsung (0-total)
 * @param mixed $hadir    Pertemuan yang dihadiri (0-berjalan)
 * @return array{ok: bool, pesan: string, status: string, persen: float|null, min_hadir: int|null, sisa_absen: int|null}
 */
function cek_kelayakan_uas($total, $berjalan, $hadir)
{
    $hasil = [
        'ok'         => false,
        'pesan'      => '',
        'status'     => '',
        'persen'     => null,
        'min_hadir'  => null,
        'sisa_absen' => null,
    ];

    // Validasi: setiap masukan harus bilangan bulat.
    $total    = ubah_ke_bilangan_bulat($total);
    $berjalan = ubah_ke_bilangan_bulat($berjalan);
    $hadir    = ubah_ke_bilangan_bulat($hadir);

    if ($total === null || $total < 1 || $total > 32) {
        $hasil['pesan'] = 'Total pertemuan harus bilangan bulat antara 1 sampai 32.';
        return $hasil;
    }

    if ($berjalan === null || $berjalan < 0 || $berjalan > $total) {
        $hasil['pesan'] = 'Pertemuan yang sudah berlangsung harus bilangan bulat antara 0 sampai ' . $total . '.';
        return $hasil;
    }

    if ($hadir === null || $hadir < 0 || $hadir > $berjalan) {
        $hasil['pesan'] = 'Jumlah pertemuan yang dihadiri harus bilangan bulat antara 0 sampai ' . $berjalan . '.';
        return $hasil;
    }

    $min_hadir  = hitung_min_hadir($total);
    $maks_absen = hitung_maks_absen($total, $min_hadir);
    $absen      = $berjalan - $hadir;
    $sisa_absen = $maks_absen - $absen;

    $hasil['ok']         = true;
    $hasil['status']     = tentukan_status($sisa_absen);
    $hasil['persen']     = hitung_persen($hadir, $berjalan);
    $hasil['min_hadir']  = $min_hadir;
    $hasil['sisa_absen'] = $sisa_absen;

    return $hasil;
}

/**
 * Menghitung kondisi seandainya mahasiswa absen N kali lagi.
 *
 * Fungsi murni: tidak membaca $_POST dan tidak mencetak apa pun. Memakai
 * aturan yang sama dengan cek_kelayakan_uas().
 *
 * @param mixed $total    Total pertemuan satu semester (1-32)
 * @param mixed $berjalan Pertemuan yang sudah berlangsung (0-total)
 * @param mixed $hadir    Pertemuan yang dihadiri (0-berjalan)
 * @param mixed $n        Rencana absen berikutnya (0 sampai total - berjalan)
 * @return array{ok: bool, pesan: string, status: string, persen: float|null, min_hadir: int|null, sisa_absen: int|null, kalimat: string, berjalan_baru: int|null, n: int|null}
 */
function simulasi_bolos($total, $berjalan, $hadir, $n)
{
    $hasil = [
        'ok'            => false,
        'pesan'         => '',
        'status'        => '',
        'persen'        => null,
        'min_hadir'     => null,
        'sisa_absen'    => null,
        'kalimat'       => '',
        'berjalan_baru' => null,
        'n'             => null,
    ];

    // Validasi dasar memakai aturan Fitur 1 agar pesannya identik.
    $dasar = cek_kelayakan_uas($total, $berjalan, $hadir);
    if (!$dasar['ok']) {
        $hasil['pesan'] = $dasar['pesan'];
        return $hasil;
    }

    $total    = ubah_ke_bilangan_bulat($total);
    $berjalan = ubah_ke_bilangan_bulat($berjalan);
    $n        = ubah_ke_bilangan_bulat($n);
    $batas_n  = $total - $berjalan;

    if ($n === null || $n < 0 || $n > $batas_n) {
        $hasil['pesan'] = 'Rencana absen berikutnya harus bilangan bulat antara 0 sampai ' . $batas_n . '.';
        return $hasil;
    }

    $berjalan_baru = $berjalan + $n;
    $simulasi      = cek_kelayakan_uas($total, $berjalan_baru, $hadir);

    if (!$simulasi['ok']) {
        $hasil['pesan'] = $simulasi['pesan'];
        return $hasil;
    }

    $hasil['ok']            = true;
    $hasil['status']        = $simulasi['status'];
    $hasil['persen']        = $simulasi['persen'];
    $hasil['min_hadir']     = $simulasi['min_hadir'];
    $hasil['sisa_absen']    = $simulasi['sisa_absen'];
    $hasil['berjalan_baru'] = $berjalan_baru;
    $hasil['n']             = $n;
    $hasil['kalimat']       = $simulasi['sisa_absen'] >= 0
        ? 'Kamu masih boleh absen ' . $simulasi['sisa_absen'] . ' kali lagi'
        : 'Rencana ini melewati batas absen';

    return $hasil;
}

/**
 * Menghitung panjang teks dalam karakter (fallback ke strlen bila mbstring
 * tidak tersedia).
 *
 * @param string $teks
 * @return int
 */
function hitung_panjang_teks($teks)
{
    if (function_exists('mb_strlen')) {
        return mb_strlen($teks, 'UTF-8');
    }

    return strlen($teks);
}

/**
 * Memeriksa apakah sebuah nilai masukan dianggap kosong.
 *
 * @param mixed $nilai
 * @return bool
 */
function nilai_kosong($nilai)
{
    if ($nilai === null) {
        return true;
    }

    return trim((string) $nilai) === '';
}

/**
 * Menyusun rekap kelayakan UAS untuk daftar mata kuliah.
 *
 * Fungsi murni: tidak membaca $_POST dan tidak mencetak apa pun. Baris yang
 * nama dan semua angkanya kosong diabaikan. Baris Tidak valid tidak
 * menghentikan baris lain.
 *
 * @param array $daftar Daftar baris: ['nama' => string, 'total' => mixed, 'berjalan' => mixed, 'hadir' => mixed]
 * @return array{ok: bool, pesan: string, ringkasan: array<string, int>, baris: array<int, array<string, mixed>>, jumlah: int}
 */
function rekap_mata_kuliah(array $daftar)
{
    $hasil = [
        'ok'        => false,
        'pesan'     => '',
        'ringkasan' => [
            'aman'        => 0,
            'waspada'     => 0,
            'kritis'      => 0,
            'tidak_layak' => 0,
            'error'       => 0,
        ],
        'baris'     => [],
        'jumlah'    => 0,
    ];

    if (count($daftar) > 8) {
        $hasil['pesan'] = 'Maksimal 8 mata kuliah.';
        return $hasil;
    }

    foreach ($daftar as $masukan) {
        if (!is_array($masukan)) {
            continue;
        }

        $nama = isset($masukan['nama']) ? trim((string) $masukan['nama']) : '';
        $total    = isset($masukan['total']) ? $masukan['total'] : '';
        $berjalan = isset($masukan['berjalan']) ? $masukan['berjalan'] : '';
        $hadir    = isset($masukan['hadir']) ? $masukan['hadir'] : '';

        // Baris kosong sepenuhnya diabaikan.
        if ($nama === '' && nilai_kosong($total) && nilai_kosong($berjalan) && nilai_kosong($hadir)) {
            continue;
        }

        $baris = [
            'nama'       => $nama,
            'error'      => null,
            'status'     => '',
            'persen'     => null,
            'min_hadir'  => null,
            'sisa_absen' => null,
        ];

        if ($nama === '') {
            $baris['error'] = 'Nama mata kuliah wajib diisi.';
        } elseif (hitung_panjang_teks($nama) > 40) {
            $baris['error'] = 'Nama mata kuliah maksimal 40 karakter.';
        } else {
            $cek = cek_kelayakan_uas($total, $berjalan, $hadir);

            if (!$cek['ok']) {
                $baris['error'] = $cek['pesan'];
            } else {
                $baris['status']     = $cek['status'];
                $baris['persen']     = $cek['persen'];
                $baris['min_hadir']  = $cek['min_hadir'];
                $baris['sisa_absen'] = $cek['sisa_absen'];
            }
        }

        if ($baris['error'] === null) {
            $hasil['ringkasan'][$baris['status']]++;
        } else {
            $hasil['ringkasan']['error']++;
        }

        $hasil['baris'][] = $baris;
    }

    $hasil['jumlah'] = count($hasil['baris']);

    if ($hasil['jumlah'] === 0) {
        $hasil['pesan'] = 'Isi minimal satu mata kuliah.';
        return $hasil;
    }

    $hasil['ok'] = true;

    return $hasil;
}
