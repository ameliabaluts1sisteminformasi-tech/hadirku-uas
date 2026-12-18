<?php

/**
 * Uji white-box (uji jalur) untuk simulasi_bolos() di includes/kehadiran.php.
 *
 * Jalankan: php tests/uji_jalur.php
 */

require_once __DIR__ . '/../includes/kehadiran.php';

/**
 * Salinan bertanda simulasi_bolos(): logika sama persis, ditambah pencatatan
 * nomor simpul ke $jejak setiap kali simpul dieksekusi.
 *
 * @param mixed $total
 * @param mixed $berjalan
 * @param mixed $hadir
 * @param mixed $n
 * @param array $jejak
 * @return array
 */
function simulasi_bolos_jejak($total, $berjalan, $hadir, $n, array &$jejak)
{
    $catat = function ($id) use (&$jejak) {
        $jejak[] = $id;
    };

    // Simpul 1: inisialisasi $hasil dan $dasar = cek_kelayakan_uas(...)
    $catat(1);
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
    $dasar = cek_kelayakan_uas($total, $berjalan, $hadir);

    // Simpul 2: keputusan if (!$dasar['ok'])
    $catat(2);
    if (!$dasar['ok']) {
        // Simpul 3: pesan dari $dasar lalu return
        $catat(3);
        $hasil['pesan'] = $dasar['pesan'];
        return $hasil;
    }

    // Simpul 4: ubah total, berjalan, n ke bilangan bulat; hitung $batas_n
    $catat(4);
    $total    = ubah_ke_bilangan_bulat($total);
    $berjalan = ubah_ke_bilangan_bulat($berjalan);
    $n        = ubah_ke_bilangan_bulat($n);
    $batas_n  = $total - $berjalan;

    // Pembantu: catat nomor simpul keputusan tepat saat kondisinya dievaluasi.
    $kondisi = function ($id, $nilai) use (&$jejak) {
        $jejak[] = $id;
        return $nilai;
    };

    // Simpul 5, 6, 7: keputusan $n === null || $n < 0 || $n > $batas_n (short-circuit)
    if ($kondisi(5, $n === null) || $kondisi(6, $n < 0) || $kondisi(7, $n > $batas_n)) {
        // Simpul 8: pesan batas N lalu return
        $catat(8);
        $hasil['pesan'] = 'Rencana absen berikutnya harus bilangan bulat antara 0 sampai ' . $batas_n . '.';
        return $hasil;
    }

    // Simpul 9: hitung $berjalan_baru dan $simulasi = cek_kelayakan_uas(...)
    $catat(9);
    $berjalan_baru = $berjalan + $n;
    $simulasi      = cek_kelayakan_uas($total, $berjalan_baru, $hadir);

    // Simpul 10: keputusan if (!$simulasi['ok'])
    $catat(10);
    if (!$simulasi['ok']) {
        // Simpul 11: pesan dari $simulasi lalu return
        $catat(11);
        $hasil['pesan'] = $simulasi['pesan'];
        return $hasil;
    }

    // Simpul 12: isi status, persen, min_hadir, sisa_absen, berjalan_baru, n
    $catat(12);
    $hasil['ok']            = true;
    $hasil['status']        = $simulasi['status'];
    $hasil['persen']        = $simulasi['persen'];
    $hasil['min_hadir']     = $simulasi['min_hadir'];
    $hasil['sisa_absen']    = $simulasi['sisa_absen'];
    $hasil['berjalan_baru'] = $berjalan_baru;
    $hasil['n']             = $n;

    // Simpul 13: keputusan $simulasi['sisa_absen'] >= 0
    if ($kondisi(13, $simulasi['sisa_absen'] >= 0)) {
        // Simpul 14: kalimat "Kamu masih boleh absen X kali lagi"
        $catat(14);
        $hasil['kalimat'] = 'Kamu masih boleh absen ' . $simulasi['sisa_absen'] . ' kali lagi';
    } else {
        // Simpul 15: kalimat "Rencana ini melewati batas absen"
        $catat(15);
        $hasil['kalimat'] = 'Rencana ini melewati batas absen';
    }

    // Simpul 16: return $hasil
    $catat(16);
    return $hasil;
}

/**
 * Memformat urutan simpul menjadi teks dengan tanda panah.
 *
 * @param array $urutan
 * @return string
 */
function format_urutan(array $urutan)
{
    return implode(' -> ', $urutan);
}

/**
 * Memformat nilai PHP untuk ditampilkan.
 *
 * @param mixed $nilai
 * @return string
 */
function format_nilai($nilai)
{
    return var_export($nilai, true);
}

/**
 * Memformat masukan, termasuk tipe data N.
 *
 * @param array $args
 * @return string
 */
function format_masukan(array $args)
{
    $bagian = [];
    foreach ($args as $i => $nilai) {
        $label = $i === 3 ? 'N' : ['total', 'berjalan', 'hadir'][$i];
        $tipe = is_object($nilai) ? get_class($nilai) : gettype($nilai);
        $bagian[] = $label . '=' . format_nilai($nilai) . ' (' . $tipe . ')';
    }
    return implode(', ', $bagian);
}

/**
 * Memformat ringkasan hasil (ok, status, sisa_absen, persen, pesan/kalimat).
 *
 * @param array $h
 * @return string
 */
function format_hasil(array $h)
{
    $teks = 'ok=' . format_nilai($h['ok'])
        . ', status=' . format_nilai($h['status'])
        . ', sisa_absen=' . format_nilai($h['sisa_absen'])
        . ', persen=' . format_nilai($h['persen']);
    if ($h['ok'] === true) {
        $teks .= ', kalimat=' . format_nilai($h['kalimat']);
    } else {
        $teks .= ', pesan=' . format_nilai($h['pesan']);
    }
    return $teks;
}

// Data tetap: hasil yang diharapkan ditulis sebelum menjalankan fungsi.
$kasus = [
    [
        'nama'   => 'P1',
        'args'   => [33, 8, 7, 2],
        'urutan' => [1, 2, 3],
        'hasil'  => [
            'ok'         => false,
            'pesan'      => 'Total pertemuan harus bilangan bulat antara 1 sampai 32.',
            'status'     => '',
            'persen'     => null,
            'sisa_absen' => null,
            'kalimat'    => '',
        ],
    ],
    [
        'nama'   => 'P2',
        'args'   => [16, 8, 7, 'abc'],
        'urutan' => [1, 2, 4, 5, 8],
        'hasil'  => [
            'ok'         => false,
            'pesan'      => 'Rencana absen berikutnya harus bilangan bulat antara 0 sampai 8.',
            'status'     => '',
            'persen'     => null,
            'sisa_absen' => null,
            'kalimat'    => '',
        ],
    ],
    [
        'nama'   => 'P3',
        'args'   => [16, 8, 7, -1],
        'urutan' => [1, 2, 4, 5, 6, 8],
        'hasil'  => [
            'ok'         => false,
            'pesan'      => 'Rencana absen berikutnya harus bilangan bulat antara 0 sampai 8.',
            'status'     => '',
            'persen'     => null,
            'sisa_absen' => null,
            'kalimat'    => '',
        ],
    ],
    [
        'nama'   => 'P4',
        'args'   => [16, 8, 7, 9],
        'urutan' => [1, 2, 4, 5, 6, 7, 8],
        'hasil'  => [
            'ok'         => false,
            'pesan'      => 'Rencana absen berikutnya harus bilangan bulat antara 0 sampai 8.',
            'status'     => '',
            'persen'     => null,
            'sisa_absen' => null,
            'kalimat'    => '',
        ],
    ],
    [
        'nama'   => 'P6',
        'args'   => [16, 8, 7, 2],
        'urutan' => [1, 2, 4, 5, 6, 7, 9, 10, 12, 13, 14, 16],
        'hasil'  => [
            'ok'            => true,
            'pesan'         => '',
            'status'        => 'waspada',
            'persen'        => 70.0,
            'sisa_absen'    => 1,
            'kalimat'       => 'Kamu masih boleh absen 1 kali lagi',
            'berjalan_baru' => 10,
            'n'             => 2,
        ],
    ],
    [
        'nama'   => 'P7',
        'args'   => [16, 8, 7, 5],
        'urutan' => [1, 2, 4, 5, 6, 7, 9, 10, 12, 13, 15, 16],
        'hasil'  => [
            'ok'            => true,
            'pesan'         => '',
            'status'        => 'tidak_layak',
            'persen'        => 53.8,
            'sisa_absen'    => -2,
            'kalimat'       => 'Rencana ini melewati batas absen',
            'berjalan_baru' => 13,
            'n'             => 5,
        ],
    ],
];

$jumlah_uji = 0;
$jumlah_gagal = 0;

echo '== Uji jalur simulasi_bolos() ==' . PHP_EOL . PHP_EOL;

foreach ($kasus as $k) {
    $jumlah_uji++;
    $args = $k['args'];

    $jejak = [];
    $hasil_asli  = simulasi_bolos($args[0], $args[1], $args[2], $args[3]);
    $hasil_jejak = simulasi_bolos_jejak($args[0], $args[1], $args[2], $args[3], $jejak);

    // (a) urutan simpul aktual sama persis dengan yang diharapkan
    $cek_urutan = ($jejak === $k['urutan']);

    // (b) hasil fungsi asli sama dengan hasil yang diharapkan
    $cek_hasil = true;
    foreach ($k['hasil'] as $kunci => $nilai) {
        if (!array_key_exists($kunci, $hasil_asli) || $hasil_asli[$kunci] !== $nilai) {
            $cek_hasil = false;
            break;
        }
    }

    // (c) hasil salinan jejak sama dengan hasil fungsi asli
    $cek_salinan = ($hasil_jejak === $hasil_asli);

    $lulus = $cek_urutan && $cek_hasil && $cek_salinan;
    if (!$lulus) {
        $jumlah_gagal++;
    }

    echo 'Jalur         : ' . $k['nama'] . PHP_EOL;
    echo 'Masukan       : ' . format_masukan($args) . PHP_EOL;
    echo 'Urutan harap  : ' . format_urutan($k['urutan']) . PHP_EOL;
    echo 'Urutan aktual : ' . format_urutan($jejak) . PHP_EOL;
    echo 'Hasil harap   : ' . format_hasil($k['hasil']) . PHP_EOL;
    echo 'Hasil aktual  : ' . format_hasil($hasil_asli) . PHP_EOL;
    echo 'Salinan jejak : ' . ($cek_salinan ? 'sama dengan hasil asli' : 'BERBEDA dari hasil asli') . PHP_EOL;
    if (!$cek_urutan) {
        echo 'Catatan       : urutan simpul tidak sama dengan harapan' . PHP_EOL;
    }
    if (!$cek_hasil) {
        echo 'Catatan       : hasil aktual tidak sama dengan harapan' . PHP_EOL;
    }
    echo 'Status        : ' . ($lulus ? 'LULUS' : 'GAGAL') . PHP_EOL . PHP_EOL;
}

echo '== Jalur P5 (simpul 11) ==' . PHP_EOL;

$jumlah_kombinasi = 0;
$jumlah_simpul11 = 0;

for ($total = 1; $total <= 32; $total++) {
    for ($berjalan = 0; $berjalan <= $total; $berjalan++) {
        for ($hadir = 0; $hadir <= $berjalan; $hadir++) {
            for ($n = 0; $n <= ($total - $berjalan); $n++) {
                $jejak = [];
                simulasi_bolos_jejak($total, $berjalan, $hadir, $n, $jejak);
                $jumlah_kombinasi++;
                if (in_array(11, $jejak, true)) {
                    $jumlah_simpul11++;
                }
            }
        }
    }
}

echo 'Kombinasi diuji        : ' . $jumlah_kombinasi . PHP_EOL;
echo 'Mencapai simpul 11     : ' . $jumlah_simpul11 . PHP_EOL;
echo 'Alasan                 : Setelah validasi, total 1..32, berjalan_baru = berjalan + n <= total, dan hadir <= berjalan <= berjalan_baru sehingga validasi di cek_kelayakan_uas() selalu lolos.' . PHP_EOL . PHP_EOL;

echo '== Informasi pelengkap ==' . PHP_EOL;

$args_info = [16, 8, 7, '-1'];
$jejak_info = [];
$hasil_info = simulasi_bolos($args_info[0], $args_info[1], $args_info[2], $args_info[3]);
$hasil_info_jejak = simulasi_bolos_jejak($args_info[0], $args_info[1], $args_info[2], $args_info[3], $jejak_info);

echo 'Kasus informasi : P5 info, N bertipe string' . PHP_EOL;
echo 'Masukan         : ' . format_masukan($args_info) . PHP_EOL;
echo 'Urutan harap    : ' . format_urutan([1, 2, 4, 5, 8]) . PHP_EOL;
echo 'Urutan aktual   : ' . format_urutan($jejak_info) . PHP_EOL;
echo 'Hasil aktual    : ' . format_hasil($hasil_info) . PHP_EOL;
echo 'Salinan jejak   : ' . ($hasil_info_jejak === $hasil_info ? 'sama dengan hasil asli' : 'BERBEDA dari hasil asli') . PHP_EOL . PHP_EOL;

echo 'Total: ' . $jumlah_uji . ' uji, ' . $jumlah_gagal . ' gagal.' . PHP_EOL;

exit($jumlah_gagal === 0 ? 0 : 1);
