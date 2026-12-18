<?php

/**
 * Uji cepat tanpa framework untuk fungsi di includes/kehadiran.php.
 *
 * Jalankan: php tests/uji_cepat.php
 */

require __DIR__ . '/../includes/kehadiran.php';

$jumlah_uji = 0;
$jumlah_gagal = 0;

/**
 * Mencatat satu pemeriksaan dan mencetak LULUS atau GAGAL.
 *
 * @param string $nama
 * @param bool   $kondisi
 * @param string $detail
 * @return void
 */
function uji($nama, $kondisi, $detail = '')
{
    global $jumlah_uji, $jumlah_gagal;

    $jumlah_uji++;

    if ($kondisi) {
        echo 'LULUS  ' . $nama . PHP_EOL;
        return;
    }

    $jumlah_gagal++;
    echo 'GAGAL  ' . $nama;
    if ($detail !== '') {
        echo ' (' . $detail . ')';
    }
    echo PHP_EOL;
}

echo '== Fitur 1: Cek kelayakan UAS ==' . PHP_EOL;

$kasus_fitur1 = [
    'aman (16,8,7)'         => [16, 8, 7, 'aman', 3],
    'waspada (16,8,5)'      => [16, 8, 5, 'waspada', 1],
    'kritis (16,8,4)'       => [16, 8, 4, 'kritis', 0],
    'tidak layak (16,8,3)'  => [16, 8, 3, 'tidak_layak', -1],
];

foreach ($kasus_fitur1 as $nama => $kasus) {
    $hasil = cek_kelayakan_uas($kasus[0], $kasus[1], $kasus[2]);
    uji(
        $nama . ' -> ' . $kasus[3],
        $hasil['ok'] === true
            && $hasil['status'] === $kasus[3]
            && $hasil['sisa_absen'] === $kasus[4],
        'status=' . var_export($hasil['status'], true) . ', sisa=' . var_export($hasil['sisa_absen'], true)
    );
}

$hasil_error = cek_kelayakan_uas(33, 1, 1);
uji(
    'error (33,1,1) -> pesan total pertemuan',
    $hasil_error['ok'] === false
        && $hasil_error['pesan'] === 'Total pertemuan harus bilangan bulat antara 1 sampai 32.',
    'pesan=' . var_export($hasil_error['pesan'], true)
);

echo PHP_EOL . '== Fitur 2: Simulasi bolos ==' . PHP_EOL;

$sim2 = simulasi_bolos(16, 8, 7, 2);
uji(
    'simulasi (16,8,7,N=2) -> sisa 1, waspada',
    $sim2['ok'] === true
        && $sim2['sisa_absen'] === 1
        && $sim2['status'] === 'waspada'
        && $sim2['kalimat'] === 'Kamu masih boleh absen 1 kali lagi',
    'sisa=' . var_export($sim2['sisa_absen'], true)
        . ', status=' . var_export($sim2['status'], true)
        . ', kalimat=' . var_export($sim2['kalimat'], true)
);

$sim5 = simulasi_bolos(16, 8, 7, 5);
uji(
    'simulasi (16,8,7,N=5) -> sisa -2, tidak layak, lewat batas',
    $sim5['ok'] === true
        && $sim5['sisa_absen'] === -2
        && $sim5['status'] === 'tidak_layak'
        && $sim5['kalimat'] === 'Rencana ini melewati batas absen',
    'sisa=' . var_export($sim5['sisa_absen'], true)
        . ', status=' . var_export($sim5['status'], true)
);

$sim_n = simulasi_bolos(16, 8, 7, 9);
uji(
    'simulasi N di luar batas (16,8,7,N=9) -> error',
    $sim_n['ok'] === false && $sim_n['pesan'] !== '',
    'pesan=' . var_export($sim_n['pesan'], true)
);

echo PHP_EOL . '== Fitur 3: Rekap mata kuliah ==' . PHP_EOL;

$daftar = [
    ['nama' => 'Basis Data', 'total' => 16, 'berjalan' => 8, 'hadir' => 7],
    ['nama' => 'Jaringan Komputer', 'total' => 16, 'berjalan' => 8, 'hadir' => 5],
    ['nama' => 'Algoritma', 'total' => 16, 'berjalan' => 8, 'hadir' => 3],
    ['nama' => 'Statistika', 'total' => 40, 'berjalan' => 8, 'hadir' => 8],
    ['nama' => '', 'total' => '', 'berjalan' => '', 'hadir' => ''],
];

$rekap = rekap_mata_kuliah($daftar);

uji(
    'rekap: 4 baris terisi, baris kosong diabaikan',
    $rekap['ok'] === true && $rekap['jumlah'] === 4 && count($rekap['baris']) === 4,
    'jumlah=' . var_export($rekap['jumlah'], true)
);

uji(
    'rekap: ringkasan aman/waspada/kritis/tidak_layak/error = 1/1/0/1/1',
    $rekap['ringkasan']['aman'] === 1
        && $rekap['ringkasan']['waspada'] === 1
        && $rekap['ringkasan']['kritis'] === 0
        && $rekap['ringkasan']['tidak_layak'] === 1
        && $rekap['ringkasan']['error'] === 1,
    'ringkasan=' . json_encode($rekap['ringkasan'])
);

uji(
    'rekap: status tiap mata kuliah sesuai aturan',
    $rekap['baris'][0]['status'] === 'aman'
        && $rekap['baris'][1]['status'] === 'waspada'
        && $rekap['baris'][2]['status'] === 'tidak_layak'
        && $rekap['baris'][3]['error'] !== null,
    'baris=' . json_encode($rekap['baris'])
);

$rekap_kosong = rekap_mata_kuliah([['nama' => '', 'total' => '', 'berjalan' => '', 'hadir' => '']]);
uji(
    'rekap: tanpa baris terisi -> "Isi minimal satu mata kuliah."',
    $rekap_kosong['ok'] === false
        && $rekap_kosong['pesan'] === 'Isi minimal satu mata kuliah.'
        && $rekap_kosong['jumlah'] === 0,
    'pesan=' . var_export($rekap_kosong['pesan'], true)
);

echo PHP_EOL;
echo 'Total: ' . $jumlah_uji . ' uji, ' . $jumlah_gagal . ' gagal.' . PHP_EOL;

exit($jumlah_gagal === 0 ? 0 : 1);
