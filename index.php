<?php
require __DIR__ . '/includes/kehadiran.php';

$menu_sah = ['cek', 'simulasi', 'rekap'];
$menu     = isset($_GET['menu']) ? (string) $_GET['menu'] : 'cek';

if (!in_array($menu, $menu_sah, true)) {
    $menu = 'cek';
}

$contoh = [
    'total'    => '16',
    'berjalan' => '8',
    'hadir'    => '7',
];

$nilai  = $contoh;
$hasil  = null;
$error  = '';

$sim_contoh = [
    'total'    => '16',
    'berjalan' => '8',
    'hadir'    => '7',
    'n'        => '2',
];

$sim_nilai = $sim_contoh;
$sim_hasil = null;
$sim_error = '';

$baris_kosong = [
    'nama'     => '',
    'total'    => '',
    'berjalan' => '',
    'hadir'    => '',
];

$rekap_contoh = [
    ['nama' => 'Basis Data', 'total' => '16', 'berjalan' => '8', 'hadir' => '7'],
    ['nama' => 'Jaringan Komputer', 'total' => '16', 'berjalan' => '8', 'hadir' => '5'],
    ['nama' => 'Algoritma', 'total' => '16', 'berjalan' => '8', 'hadir' => '3'],
    $baris_kosong,
    $baris_kosong,
    $baris_kosong,
    $baris_kosong,
    $baris_kosong,
];

$rekap_nilai = $rekap_contoh;
$rekap_hasil = null;
$rekap_error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $menu_post = isset($_POST['menu']) ? (string) $_POST['menu'] : 'cek';

    if (in_array($menu_post, $menu_sah, true)) {
        $menu = $menu_post;
    }

    if ($menu === 'cek') {
        $nilai = [
            'total'    => isset($_POST['total']) ? trim((string) $_POST['total']) : '',
            'berjalan' => isset($_POST['berjalan']) ? trim((string) $_POST['berjalan']) : '',
            'hadir'    => isset($_POST['hadir']) ? trim((string) $_POST['hadir']) : '',
        ];

        $hasil = cek_kelayakan_uas($nilai['total'], $nilai['berjalan'], $nilai['hadir']);

        if (!$hasil['ok']) {
            $error = $hasil['pesan'];
        }
    } elseif ($menu === 'simulasi') {
        $sim_nilai = [
            'total'    => isset($_POST['total']) ? trim((string) $_POST['total']) : '',
            'berjalan' => isset($_POST['berjalan']) ? trim((string) $_POST['berjalan']) : '',
            'hadir'    => isset($_POST['hadir']) ? trim((string) $_POST['hadir']) : '',
            'n'        => isset($_POST['n']) ? trim((string) $_POST['n']) : '',
        ];

        $sim_hasil = simulasi_bolos($sim_nilai['total'], $sim_nilai['berjalan'], $sim_nilai['hadir'], $sim_nilai['n']);

        if (!$sim_hasil['ok']) {
            $sim_error = $sim_hasil['pesan'];
        }
    } else {
        $nama     = isset($_POST['nama']) && is_array($_POST['nama']) ? $_POST['nama'] : [];
        $total    = isset($_POST['total']) && is_array($_POST['total']) ? $_POST['total'] : [];
        $berjalan = isset($_POST['berjalan']) && is_array($_POST['berjalan']) ? $_POST['berjalan'] : [];
        $hadir    = isset($_POST['hadir']) && is_array($_POST['hadir']) ? $_POST['hadir'] : [];

        $rekap_nilai = [];

        for ($i = 0; $i < 8; $i++) {
            $rekap_nilai[] = [
                'nama'     => isset($nama[$i]) ? trim((string) $nama[$i]) : '',
                'total'    => isset($total[$i]) ? trim((string) $total[$i]) : '',
                'berjalan' => isset($berjalan[$i]) ? trim((string) $berjalan[$i]) : '',
                'hadir'    => isset($hadir[$i]) ? trim((string) $hadir[$i]) : '',
            ];
        }

        $rekap_hasil = rekap_mata_kuliah($rekap_nilai);

        if (!$rekap_hasil['ok']) {
            $rekap_error = $rekap_hasil['pesan'];
        }
    }
}

$label_status = [
    'aman'        => 'Aman',
    'waspada'     => 'Waspada',
    'kritis'      => 'Kritis',
    'tidak_layak' => 'Tidak Layak',
];

$saran_status = [
    'aman'        => 'Kehadiranmu aman, pertahankan.',
    'waspada'     => 'Tinggal satu kali absen yang aman. Jaga kehadiranmu.',
    'kritis'      => 'Kamu tidak boleh absen lagi sampai akhir semester.',
    'tidak_layak' => 'Absenmu melewati batas. Hubungi dosen atau akademik untuk kebijakan susulan.',
];

$arti_status = [
    'aman' => [
        'nama' => 'Aman',
        'arti' => 'Sisa absen 2 atau lebih.',
    ],
    'waspada' => [
        'nama' => 'Waspada',
        'arti' => 'Sisa absen tinggal 1.',
    ],
    'kritis' => [
        'nama' => 'Kritis',
        'arti' => 'Jatah absen sudah habis.',
    ],
    'tidak_layak' => [
        'nama' => 'Tidak layak',
        'arti' => 'Kehadiran di bawah 75%.',
    ],
];

$tombol_contoh = [
    ['status' => 'aman', 'nama' => 'Aman', 'total' => 16, 'berjalan' => 8, 'hadir' => 7],
    ['status' => 'waspada', 'nama' => 'Waspada', 'total' => 16, 'berjalan' => 8, 'hadir' => 5],
    ['status' => 'kritis', 'nama' => 'Kritis', 'total' => 16, 'berjalan' => 8, 'hadir' => 4],
    ['status' => 'tidak_layak', 'nama' => 'Tidak memenuhi syarat', 'total' => 16, 'berjalan' => 8, 'hadir' => 3],
];

$menu_judul = [
    'cek'      => 'Cek kelayakan UAS',
    'simulasi' => 'Simulasi bolos',
    'rekap'    => 'Rekap mata kuliah',
];

$menu_deskripsi = [
    'cek'      => 'Masukkan data kehadiran satu semester. Hasil langsung dihitung tanpa disimpan.',
    'simulasi' => 'Uji rencanamu: berapa kali lagi boleh absen sebelum kehadiran di bawah 75%.',
    'rekap'    => 'Isi sampai 8 mata kuliah sekaligus. Setiap baris dihitung dengan aturan yang sama.',
];

function e($teks)
{
    return htmlspecialchars((string) $teks, ENT_QUOTES, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>HadirKu &mdash; Pantau kehadiran, aman sampai UAS</title>
<script>
(function () {
    var tersimpan = null;

    try {
        tersimpan = window.localStorage.getItem('hadirku-tema');
    } catch (e) {
        tersimpan = null;
    }

    var sah = ['terang', 'gelap', 'aurora', 'senja', 'kontras'];
    var tema = sah.indexOf(tersimpan) !== -1 ? tersimpan : null;

    if (tema === null) {
        try {
            tema = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'gelap' : 'terang';
        } catch (e) {
            tema = 'terang';
        }
    }

    document.documentElement.setAttribute('data-tema', tema);
})();
</script>
<style>
    @property --p {
        syntax: "<number>";
        inherits: false;
        initial-value: 0;
    }

    /*
     * Token warna. Semua komponen di bawah hanya membaca variabel ini;
     * tidak ada warna yang ditulis langsung di dalam komponen.
     */
    :root,
    :root[data-tema="terang"] {
        color-scheme: light;

        --ink: #0B1F3A;
        --muted: #55707A;
        --page: #F2F7F7;
        --teal: #0E7490;
        --mint: #34D399;
        --accent: #FFB547;
        --line: #DCE8E8;
        --card: #FFFFFF;
        --font: "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
        --border-w: 1px;

        --aman: #16A34A;
        --waspada: #D97706;
        --kritis: #EA580C;
        --tidak-layak: #DC2626;
        --aman-ink: #166534;
        --waspada-ink: #92400E;
        --kritis-ink: #9A3412;
        --tidak-layak-ink: #991B1B;
        --aman-tint: #E9F8EF;
        --waspada-tint: #FCF1DF;
        --kritis-tint: #FDEEE4;
        --tidak-layak-tint: #FCEAEA;

        --body-bg: #FFFFFF;
        --panel-bg: #FFFFFF;

        --hero-bg: linear-gradient(135deg, #0B1F3A 0%, #0E7490 68%, #34D399 100%);
        --hero-glow: radial-gradient(620px 420px at 8% 0%, rgba(255, 255, 255, 0.13), transparent 62%);
        --hero-stripe: repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.045) 0 1px, transparent 1px 16px);
        --hero-arc: conic-gradient(from 205deg, rgba(255, 255, 255, 0.3) 0 61%, rgba(255, 255, 255, 0.06) 61% 100%);
        --hero-arc-mask: radial-gradient(circle, transparent 0 57%, #000 58%);
        --hero-blur: none;
        --hero-ink: #FFFFFF;
        --hero-lead: #D9EFEC;
        --hero-desc: #CDE6E3;
        --hero-line: rgba(255, 255, 255, 0.18);
        --hero-line-strong: rgba(255, 255, 255, 0.22);
        --hero-key-line: rgba(255, 255, 255, 0.16);
        --hero-num-line: rgba(255, 255, 255, 0.34);
        --hero-key-heading: #E8F8F4;
        --hero-dot-ring: rgba(255, 255, 255, 0.3);
        --hero-panel-bg: #0B1F3A;
        --hero-panel-line: rgba(255, 255, 255, 0.18);

        --brand-bg: #FFB547;
        --brand-ink: #0B1F3A;
        --brand-shadow: 0 10px 22px -12px rgba(0, 0, 0, 0.65);

        --title-ink: #FFFFFF;
        --title-grad: none;
        --judul-ink: #0B1F3A;
        --judul-grad: none;

        --tabs-bg: #F4FAFA;
        --tab-hover: #EAF4F4;
        --tab-active: #FFFFFF;
        --tab-active-line: #DCEDED;
        --tab-active-shadow: 0 8px 18px -14px rgba(11, 31, 58, 0.9);

        --input-line: #CFE0E0;
        --input-bg: #FBFDFD;
        --input-focus: #FFFFFF;
        --focus-ring: rgba(14, 116, 144, 0.14);
        --focus-outline: #0B1F3A;

        --btn-bg: #FFB547;
        --btn-hover: #FFAC33;
        --btn-ink: #0B1F3A;
        --btn-line: rgba(11, 31, 58, 0.08);
        --btn-shadow: 0 14px 26px -18px rgba(180, 110, 0, 0.9);

        --soft-bg: #FBFDFD;
        --result-bg: #F7FBFB;
        --donut-track: #E2EDEC;
        --donut-hole: #F7FBFB;
        --donut-hole-shadow: inset 0 1px 5px rgba(11, 31, 58, 0.07);
        --stat-bg: #FFFFFF;
        --stat-line: #E4EEEE;

        --error-bg: #FEF2F2;
        --error-line: #F3C4C4;
        --error-ink: #8F1D1D;
        --error-heading: #991B1B;
        --error-row: #FEF2F2;
        --table-line: #E8F0F0;

        --footer-bg: linear-gradient(90deg, rgba(11, 31, 58, 0) 0 45%, #FFFFFF 45% 100%);
        --foot-ink: rgba(255, 255, 255, 0.8);
        --foot-strong: #FFFFFF;
        --mobile-footer-bg: #0B1F3A;

        --card-blur: none;
        --card-glow: none;
        --aurora-1: #34D399;
        --aurora-2: #22D3EE;
        --aurora-3: #8B5CF6;

        --warna-terang: linear-gradient(135deg, #FFFFFF 0 50%, #0E7490 50% 100%);
        --warna-gelap: #0A1220;
        --warna-aurora: linear-gradient(135deg, #34D399, #22D3EE 50%, #8B5CF6);
        --warna-senja: linear-gradient(135deg, #1E1B4B, #C026D3 55%, #FB923C);
        --warna-kontras: #FFE600;
    }

    /* Gelap: biru malam tenang dengan aksen mint dan tombol amber. */
    :root[data-tema="gelap"] {
        color-scheme: dark;

        --ink: #E6EEF5;
        --muted: #94A7B8;
        --page: #0A1220;
        --teal: #22D3EE;
        --mint: #34D399;
        --accent: #34D399;
        --line: #22314A;
        --card: #121C2E;

        --aman-ink: #6EE7B7;
        --waspada-ink: #FCD34D;
        --kritis-ink: #FDBA74;
        --tidak-layak-ink: #FCA5A5;
        --aman-tint: #0F2A1F;
        --waspada-tint: #2A210D;
        --kritis-tint: #2B1A0D;
        --tidak-layak-tint: #2C1214;

        --body-bg: #0A1220;
        --panel-bg: #0A1220;

        --hero-bg: linear-gradient(135deg, #0A1220 0%, #0E3A46 60%, #0E7490 100%);
        --hero-glow: radial-gradient(620px 420px at 8% 0%, rgba(255, 255, 255, 0.08), transparent 62%);
        --hero-stripe: repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.03) 0 1px, transparent 1px 16px);
        --hero-arc: conic-gradient(from 205deg, rgba(52, 211, 153, 0.26) 0 61%, rgba(52, 211, 153, 0.05) 61% 100%);
        --hero-ink: #E6EEF5;
        --hero-lead: #B7CDD8;
        --hero-desc: #A9C0CC;
        --hero-key-heading: #D7E7EC;
        --hero-panel-bg: #0F1929;
        --hero-panel-line: #22314A;

        --brand-bg: #34D399;
        --brand-ink: #0A1220;

        --title-ink: #E6EEF5;
        --judul-ink: #E6EEF5;

        --tabs-bg: #0F1929;
        --tab-hover: #16243A;
        --tab-active: #121C2E;
        --tab-active-line: #2B3F5C;
        --tab-active-shadow: 0 8px 18px -14px rgba(0, 0, 0, 0.9);

        --input-line: #2A3B55;
        --input-bg: #0F1929;
        --input-focus: #101B2E;
        --focus-ring: rgba(34, 211, 238, 0.18);
        --focus-outline: #E6EEF5;

        --btn-bg: #FFB547;
        --btn-hover: #FFC46B;
        --btn-ink: #0A1220;
        --btn-line: rgba(255, 255, 255, 0.12);
        --btn-shadow: 0 14px 26px -18px rgba(0, 0, 0, 0.9);

        --soft-bg: #0F1929;
        --result-bg: #121C2E;
        --donut-track: #22314A;
        --donut-hole: #121C2E;
        --donut-hole-shadow: inset 0 1px 5px rgba(0, 0, 0, 0.5);
        --stat-bg: #121C2E;
        --stat-line: #22314A;

        --error-bg: #2A1214;
        --error-line: #7F2B2F;
        --error-ink: #FCA5A5;
        --error-heading: #FECACA;
        --error-row: #2A1214;
        --table-line: #22314A;

        --footer-bg: linear-gradient(90deg, rgba(10, 18, 32, 0) 0 45%, #0A1220 45% 100%);
        --foot-ink: rgba(230, 238, 245, 0.82);
        --foot-strong: #FFFFFF;
        --mobile-footer-bg: #0A1220;
    }

    /* Aurora: latar malam dengan tiga gumpalan cahaya dan kartu kaca. */
    :root[data-tema="aurora"] {
        color-scheme: dark;

        --ink: #E6EEF5;
        --muted: #94A7B8;
        --page: #070B1A;
        --teal: #22D3EE;
        --mint: #34D399;
        --accent: #34D399;
        --line: rgba(148, 163, 184, 0.3);
        --card: rgba(15, 23, 42, 0.55);

        --aman-ink: #6EE7B7;
        --waspada-ink: #FCD34D;
        --kritis-ink: #FDBA74;
        --tidak-layak-ink: #FCA5A5;
        --aman-tint: rgba(15, 42, 31, 0.86);
        --waspada-tint: rgba(42, 33, 13, 0.86);
        --kritis-tint: rgba(43, 26, 13, 0.86);
        --tidak-layak-tint: rgba(44, 18, 20, 0.86);

        --body-bg: #070B1A;
        --panel-bg: rgba(7, 11, 26, 0.55);

        --hero-bg: linear-gradient(135deg, rgba(10, 16, 38, 0.82), rgba(7, 11, 26, 0.58));
        --hero-glow: radial-gradient(620px 420px at 8% 0%, rgba(52, 211, 153, 0.1), transparent 62%);
        --hero-stripe: none;
        --hero-arc: none;
        --hero-arc-mask: none;
        --hero-blur: blur(18px);
        --hero-ink: #E6EEF5;
        --hero-lead: #B7CDD8;
        --hero-desc: #A9C0CC;
        --hero-key-heading: #D7E7EC;
        --hero-panel-bg: rgba(5, 9, 22, 0.74);
        --hero-panel-line: rgba(148, 163, 184, 0.3);

        --brand-bg: #34D399;
        --brand-ink: #07101F;
        --brand-shadow: 0 0 28px -6px rgba(52, 211, 153, 0.65);

        --title-ink: transparent;
        --title-grad: linear-gradient(120deg, #34D399 0%, #22D3EE 48%, #8B5CF6 100%);
        --judul-ink: transparent;
        --judul-grad: linear-gradient(120deg, #34D399 0%, #22D3EE 55%, #8B5CF6 100%);

        --tabs-bg: rgba(10, 18, 38, 0.6);
        --tab-hover: rgba(52, 211, 153, 0.12);
        --tab-active: rgba(19, 32, 56, 0.92);
        --tab-active-line: rgba(52, 211, 153, 0.45);
        --tab-active-shadow: 0 0 20px -6px rgba(52, 211, 153, 0.45);

        --input-line: rgba(148, 163, 184, 0.35);
        --input-bg: rgba(9, 16, 32, 0.78);
        --input-focus: rgba(11, 20, 40, 0.95);
        --focus-ring: rgba(34, 211, 238, 0.22);
        --focus-outline: #6EE7B7;

        --btn-bg: #34D399;
        --btn-hover: #6EE7B7;
        --btn-ink: #041018;
        --btn-line: rgba(52, 211, 153, 0.5);
        --btn-shadow: 0 14px 30px -16px rgba(52, 211, 153, 0.5);

        --soft-bg: rgba(10, 18, 38, 0.6);
        --result-bg: rgba(13, 22, 43, 0.55);
        --donut-track: rgba(148, 163, 184, 0.2);
        --donut-hole: rgba(8, 14, 30, 0.9);
        --donut-hole-shadow: inset 0 1px 5px rgba(0, 0, 0, 0.5);
        --stat-bg: rgba(15, 23, 42, 0.55);
        --stat-line: rgba(148, 163, 184, 0.28);

        --error-bg: rgba(42, 18, 20, 0.7);
        --error-line: rgba(248, 113, 113, 0.5);
        --error-ink: #FCA5A5;
        --error-heading: #FECACA;
        --error-row: rgba(42, 18, 20, 0.7);
        --table-line: rgba(148, 163, 184, 0.18);

        --footer-bg: linear-gradient(90deg, rgba(7, 11, 26, 0) 0 45%, rgba(7, 11, 26, 0.75) 45% 100%);
        --foot-ink: rgba(230, 238, 245, 0.82);
        --foot-strong: #FFFFFF;
        --mobile-footer-bg: #070B1A;

        --card-blur: blur(16px);
        --card-glow: 0 0 0 1px rgba(52, 211, 153, 0.14), 0 24px 60px -40px rgba(52, 211, 153, 0.55);
    }

    /* Senja: hero ungu-magenta-oranye dengan kartu hangat. */
    :root[data-tema="senja"] {
        color-scheme: light;

        --ink: #2B1B45;
        --muted: #6D5C72;
        --page: #FDF6EC;
        --teal: #C026D3;
        --mint: #FB923C;
        --accent: #FB923C;
        --line: #E9DCCF;
        --card: #FFF7ED;

        --aman: #16A34A;
        --waspada: #D97706;
        --kritis: #EA580C;
        --tidak-layak: #DC2626;
        --aman-ink: #166534;
        --waspada-ink: #92400E;
        --kritis-ink: #9A3412;
        --tidak-layak-ink: #991B1B;
        --aman-tint: #E7F6EC;
        --waspada-tint: #FCEFD8;
        --kritis-tint: #FDE7D3;
        --tidak-layak-tint: #FBE3E4;

        --body-bg: #FFFBF5;
        --panel-bg: #FFFBF5;

        --hero-bg: linear-gradient(135deg, #1E1B4B 0%, #C026D3 55%, #FB923C 100%);
        --hero-glow: radial-gradient(620px 420px at 8% 0%, rgba(255, 255, 255, 0.14), transparent 62%);
        --hero-stripe: repeating-linear-gradient(135deg, rgba(255, 255, 255, 0.04) 0 1px, transparent 1px 16px);
        --hero-arc: conic-gradient(from 205deg, rgba(255, 255, 255, 0.26) 0 61%, rgba(255, 255, 255, 0.05) 61% 100%);
        --hero-ink: #FFFFFF;
        --hero-lead: #FCE7F3;
        --hero-desc: #FDE7D8;
        --hero-line: rgba(255, 255, 255, 0.22);
        --hero-line-strong: rgba(255, 255, 255, 0.26);
        --hero-key-line: rgba(255, 255, 255, 0.2);
        --hero-num-line: rgba(255, 255, 255, 0.4);
        --hero-key-heading: #FFF1E6;
        --hero-dot-ring: rgba(255, 255, 255, 0.35);
        --hero-panel-bg: #241A4F;
        --hero-panel-line: rgba(255, 255, 255, 0.22);

        --brand-bg: #FB923C;
        --brand-ink: #1E1B4B;
        --brand-shadow: 0 10px 22px -12px rgba(30, 27, 75, 0.55);

        --title-ink: #FFFFFF;
        --judul-ink: #1E1B4B;

        --tabs-bg: #F7EDE3;
        --tab-hover: #F2E3D3;
        --tab-active: #FFF7ED;
        --tab-active-line: #E9DCCF;
        --tab-active-shadow: 0 8px 18px -14px rgba(30, 27, 75, 0.35);

        --input-line: #E3D3C3;
        --input-bg: #FFF7ED;
        --input-focus: #FFFFFF;
        --focus-ring: rgba(192, 38, 211, 0.16);
        --focus-outline: #1E1B4B;

        --btn-bg: #1E1B4B;
        --btn-hover: #2E2A66;
        --btn-ink: #FFFFFF;
        --btn-line: rgba(30, 27, 75, 0.2);
        --btn-shadow: 0 14px 26px -18px rgba(30, 27, 75, 0.55);

        --soft-bg: #FFF7ED;
        --result-bg: #FFF7ED;
        --donut-track: #F0E2D2;
        --donut-hole: #FFF7ED;
        --donut-hole-shadow: inset 0 1px 5px rgba(30, 27, 75, 0.08);
        --stat-bg: #FFFBF5;
        --stat-line: #F0E2D2;

        --error-bg: #FDECEC;
        --error-line: #F3C4C4;
        --error-ink: #8F1D1D;
        --error-heading: #991B1B;
        --error-row: #FDECEC;
        --table-line: #F2E6DA;

        --footer-bg: linear-gradient(90deg, rgba(30, 27, 75, 0) 0 45%, #FFFBF5 45% 100%);
        --foot-ink: rgba(255, 255, 255, 0.82);
        --foot-strong: #FFFFFF;
        --mobile-footer-bg: #1E1B4B;
    }

    /* Kontras: hitam-putih dengan aksen kuning, border tebal, tanpa animasi. */
    :root[data-tema="kontras"] {
        color-scheme: dark;

        --ink: #FFFFFF;
        --muted: #E8E8E8;
        --page: #000000;
        --teal: #FFE600;
        --mint: #FFE600;
        --accent: #FFE600;
        --line: #FFFFFF;
        --card: #000000;
        --border-w: 2px;

        --aman: #4ADE80;
        --waspada: #FDE047;
        --kritis: #FB923C;
        --tidak-layak: #F87171;
        --aman-ink: #86EFAC;
        --waspada-ink: #FDE047;
        --kritis-ink: #FDBA74;
        --tidak-layak-ink: #FCA5A5;
        --aman-tint: #000000;
        --waspada-tint: #000000;
        --kritis-tint: #000000;
        --tidak-layak-tint: #000000;

        --body-bg: #000000;
        --panel-bg: #000000;

        --hero-bg: #000000;
        --hero-glow: none;
        --hero-stripe: none;
        --hero-arc: none;
        --hero-arc-mask: none;
        --hero-ink: #FFFFFF;
        --hero-lead: #FFFFFF;
        --hero-desc: #FFFFFF;
        --hero-line: #FFFFFF;
        --hero-line-strong: #FFFFFF;
        --hero-key-line: #FFFFFF;
        --hero-num-line: #FFFFFF;
        --hero-key-heading: #FFFFFF;
        --hero-dot-ring: #FFFFFF;
        --hero-panel-bg: #000000;
        --hero-panel-line: #FFFFFF;

        --brand-bg: #FFE600;
        --brand-ink: #000000;
        --brand-shadow: none;

        --title-ink: #FFFFFF;
        --title-grad: none;
        --judul-ink: #FFFFFF;
        --judul-grad: none;

        --tabs-bg: #000000;
        --tab-hover: #111111;
        --tab-active: #000000;
        --tab-active-line: #FFE600;
        --tab-active-shadow: none;

        --input-line: #FFFFFF;
        --input-bg: #000000;
        --input-focus: #000000;
        --focus-ring: rgba(255, 230, 0, 0.35);
        --focus-outline: #FFE600;

        --btn-bg: #FFE600;
        --btn-hover: #FFF25C;
        --btn-ink: #000000;
        --btn-line: #FFFFFF;
        --btn-shadow: none;

        --soft-bg: #000000;
        --result-bg: #000000;
        --donut-track: #333333;
        --donut-hole: #000000;
        --donut-hole-shadow: none;
        --stat-bg: #000000;
        --stat-line: #FFFFFF;

        --error-bg: #000000;
        --error-line: #FFFFFF;
        --error-ink: #FFE600;
        --error-heading: #FFE600;
        --error-row: #000000;
        --table-line: #FFFFFF;

        --footer-bg: #000000;
        --foot-ink: #FFFFFF;
        --foot-strong: #FFFFFF;
        --mobile-footer-bg: #000000;

        --card-blur: none;
        --card-glow: none;
    }

    * { box-sizing: border-box; }

    html, body {
        margin: 0;
        min-height: 100vh;
    }

    body {
        background: var(--body-bg);
        color: var(--ink);
        font-family: var(--font);
        line-height: 1.55;
    }

    h1, h2, p { margin-top: 0; }

    .layout {
        position: relative;
        z-index: 1;
        display: grid;
        grid-template-columns: 45% 55%;
        grid-template-rows: minmax(0, 1fr) auto;
        min-height: 100vh;
        width: 100%;
    }

    /* ---------- Kolom kiri: hero ---------- */

    .hero {
        grid-column: 1;
        grid-row: 1 / -1;
        position: relative;
        isolation: isolate;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        padding:
            clamp(26px, 3vw, 56px)
            clamp(24px, 3.4vw, 64px)
            calc(clamp(26px, 3vw, 56px) + 54px);
        color: var(--hero-ink);
        background: var(--hero-bg);
        -webkit-backdrop-filter: var(--hero-blur);
        backdrop-filter: var(--hero-blur);
    }

    .hero::before {
        content: "";
        position: absolute;
        inset: 0;
        z-index: -1;
        background: var(--hero-glow), var(--hero-stripe);
    }

    .hero::after {
        content: "";
        position: absolute;
        right: -150px;
        bottom: 4%;
        z-index: -1;
        width: 380px;
        height: 380px;
        border-radius: 50%;
        background: var(--hero-arc);
        -webkit-mask: var(--hero-arc-mask);
        mask: var(--hero-arc-mask);
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .brand-mark {
        display: grid;
        place-items: center;
        width: 38px;
        height: 38px;
        border-radius: 12px;
        background: var(--brand-bg);
        color: var(--brand-ink);
        font-size: 1.05rem;
        font-weight: 800;
        box-shadow: var(--brand-shadow);
    }

    .brand-word {
        font-size: 1.2rem;
        font-weight: 700;
        letter-spacing: -0.02em;
    }

    .hero-title {
        margin: clamp(30px, 4.5vh, 54px) 0 14px;
        font-size: clamp(2.2rem, 3.05vw, 3.2rem);
        font-weight: 800;
        line-height: 1.02;
        letter-spacing: -0.045em;
        color: var(--title-ink);
        background-image: var(--title-grad);
        -webkit-background-clip: text;
        background-clip: text;
    }

    .hero-lead {
        max-width: 46ch;
        margin: 0;
        color: var(--hero-lead);
        font-size: 0.96rem;
    }

    .rules {
        margin: clamp(24px, 3.6vh, 38px) 0 0;
        padding: 0;
        list-style: none;
        display: grid;
        gap: 12px;
        max-width: 54ch;
    }

    .rules li {
        display: grid;
        grid-template-columns: 30px minmax(0, 1fr);
        gap: 12px;
        padding-top: 12px;
        border-top: var(--border-w) solid var(--hero-line);
    }

    .rules .num {
        display: grid;
        place-items: center;
        width: 28px;
        height: 28px;
        border: var(--border-w) solid var(--hero-num-line);
        border-radius: 9px;
        color: var(--accent);
        font-size: 0.73rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
    }

    .rules strong {
        display: block;
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .rules .desc {
        display: block;
        margin-top: 2px;
        color: var(--hero-desc);
        font-size: 0.8rem;
        line-height: 1.45;
    }

    /* Daftar arti status di dalam hero */

    .status-key {
        margin-top: auto;
        padding: clamp(16px, 2.2vh, 22px);
        border: var(--border-w) solid var(--hero-panel-line);
        border-radius: 16px;
        background: var(--hero-panel-bg);
    }

    .status-key h2 {
        margin: 0 0 10px;
        color: var(--hero-key-heading);
        font-size: 0.92rem;
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .status-key ul {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px 18px;
        max-width: 54ch;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .status-key li {
        padding: 8px 0 0;
        border-top: var(--border-w) solid var(--hero-key-line);
    }

    .key-name {
        display: flex;
        align-items: center;
        gap: 7px;
        color: var(--hero-ink);
        font-size: 0.8rem;
        font-weight: 700;
    }

    .key-arti {
        display: block;
        margin-top: 1px;
        padding-left: 17px;
        color: var(--hero-desc);
        font-size: 0.75rem;
        line-height: 1.4;
    }

    .dot {
        flex: none;
        width: 9px;
        height: 9px;
        border-radius: 50%;
        background: var(--c);
        box-shadow: 0 0 0 2px var(--hero-dot-ring);
    }

    /* ---------- Kolom kanan: formulir & hasil ---------- */

    .workspace {
        grid-column: 2;
        grid-row: 1;
        display: flex;
        flex-direction: column;
        min-width: 0;
        padding: clamp(24px, 3.4vw, 64px);
        background: var(--panel-bg);
        -webkit-backdrop-filter: var(--card-blur);
        backdrop-filter: var(--card-blur);
    }

    /* Navigasi tab */

    .tabs {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
        margin-bottom: 24px;
        padding: 5px;
        border: var(--border-w) solid var(--line);
        border-radius: 14px;
        background: var(--tabs-bg);
        box-shadow: var(--card-glow);
        -webkit-backdrop-filter: var(--card-blur);
        backdrop-filter: var(--card-blur);
    }

    .tab {
        flex: 1 1 140px;
        padding: 10px 12px;
        border: 1px solid transparent;
        border-radius: 10px;
        color: var(--muted);
        font-size: 0.84rem;
        font-weight: 700;
        letter-spacing: -0.01em;
        text-align: center;
        text-decoration: none;
        transition: background-color 0.15s ease, color 0.15s ease;
    }

    .tab:hover {
        color: var(--ink);
        background: var(--tab-hover);
    }

    .tab.is-active {
        border-color: var(--tab-active-line);
        background: var(--tab-active);
        color: var(--teal);
        box-shadow: var(--tab-active-shadow);
    }

    .form-head h2 {
        margin: 0 0 6px;
        font-size: clamp(1.5rem, 2.1vw, 1.95rem);
        font-weight: 800;
        letter-spacing: -0.03em;
        line-height: 1.15;
        color: var(--judul-ink);
        background-image: var(--judul-grad);
        -webkit-background-clip: text;
        background-clip: text;
    }

    .form-head p {
        max-width: 62ch;
        margin: 0;
        color: var(--muted);
        font-size: 0.9rem;
    }

    .fields {
        display: grid;
        grid-template-columns: 1fr;
        gap: 14px;
        margin-top: 22px;
    }

    .field label {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 6px;
        font-size: 0.89rem;
        font-weight: 650;
    }

    .field .range {
        color: var(--muted);
        font-size: 0.73rem;
        font-weight: 500;
        font-variant-numeric: tabular-nums;
    }

    input[type="number"],
    input[type="text"] {
        width: 100%;
        padding: 12px 14px;
        border: var(--border-w) solid var(--input-line);
        border-radius: 10px;
        background: var(--input-bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 1rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease, background-color 0.15s ease;
    }

    input[type="number"]:focus,
    input[type="text"]:focus {
        outline: none;
        border-color: var(--teal);
        background: var(--input-focus);
        box-shadow: 0 0 0 4px var(--focus-ring);
    }

    .hint {
        margin: 6px 0 0;
        color: var(--muted);
        font-size: 0.76rem;
        line-height: 1.4;
    }

    .btn-primary {
        width: 100%;
        margin-top: 18px;
        padding: 13px 20px;
        border: var(--border-w) solid var(--btn-line);
        border-radius: 11px;
        background: var(--btn-bg);
        color: var(--btn-ink);
        font-family: inherit;
        font-size: 0.98rem;
        font-weight: 750;
        letter-spacing: -0.01em;
        cursor: pointer;
        box-shadow: var(--btn-shadow);
        transition: background-color 0.15s ease, transform 0.12s ease;
    }

    .btn-primary:hover { background: var(--btn-hover); }
    .btn-primary:active { transform: translateY(1px); }

    .contoh {
        margin-top: 24px;
        padding-top: 18px;
        border-top: var(--border-w) solid var(--line);
    }

    .contoh-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 10px;
        margin-bottom: 10px;
    }

    .contoh-title {
        margin: 0;
        font-size: 0.87rem;
        font-weight: 700;
    }

    .contoh-note {
        margin: 0;
        color: var(--muted);
        font-size: 0.73rem;
    }

    .contoh-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(155px, 1fr));
        gap: 8px;
    }

    .btn-contoh {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 1px;
        padding: 9px 11px;
        border: var(--border-w) solid var(--line);
        border-radius: 9px;
        background: var(--soft-bg);
        color: var(--ink);
        font-family: inherit;
        text-align: left;
        cursor: pointer;
        transition: border-color 0.15s ease, background-color 0.15s ease;
    }

    .btn-contoh:hover {
        border-color: var(--c);
        background: var(--tint);
    }

    .btn-contoh .nama {
        display: flex;
        align-items: center;
        gap: 7px;
        font-size: 0.81rem;
        font-weight: 650;
        line-height: 1.3;
    }

    .btn-contoh .angka {
        padding-left: 15px;
        color: var(--muted);
        font-size: 0.72rem;
        font-variant-numeric: tabular-nums;
    }

    .btn-contoh .dot { box-shadow: none; }

    /* Varian warna status */

    .is-aman { --c: var(--aman); --c-ink: var(--aman-ink); --tint: var(--aman-tint); }
    .is-waspada { --c: var(--waspada); --c-ink: var(--waspada-ink); --tint: var(--waspada-tint); }
    .is-kritis { --c: var(--kritis); --c-ink: var(--kritis-ink); --tint: var(--kritis-tint); }
    .is-tidak_layak { --c: var(--tidak-layak); --c-ink: var(--tidak-layak-ink); --tint: var(--tidak-layak-tint); }

    /* ---------- Hasil ---------- */

    .result {
        margin-top: 26px;
        padding: clamp(20px, 2.4vw, 28px);
        border: var(--border-w) solid var(--line);
        border-radius: 20px;
        background: var(--result-bg);
        box-shadow: var(--card-glow);
        -webkit-backdrop-filter: var(--card-blur);
        backdrop-filter: var(--card-blur);
    }

    .result-head {
        display: flex;
        justify-content: space-between;
        align-items: baseline;
        gap: 14px;
        flex-wrap: wrap;
        margin-bottom: 20px;
    }

    .result-head h2 {
        margin: 0;
        font-size: clamp(1.15rem, 1.6vw, 1.35rem);
        font-weight: 750;
        letter-spacing: -0.025em;
        color: var(--judul-ink);
        background-image: var(--judul-grad);
        -webkit-background-clip: text;
        background-clip: text;
    }

    .result-meta {
        margin: 0;
        color: var(--muted);
        font-size: 0.77rem;
        font-variant-numeric: tabular-nums;
    }

    .result-body {
        display: grid;
        grid-template-columns: 1fr;
        justify-items: center;
        gap: 22px;
    }

    .donut {
        --p: 0;
        --ring: var(--c, var(--aman));
        display: grid;
        place-items: center;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: conic-gradient(from -90deg, var(--ring) calc(var(--p) * 1%), var(--donut-track) 0);
    }

    .donut.is-animated {
        transition: --p 1.1s cubic-bezier(0.2, 0.75, 0.25, 1);
    }

    .donut-hole {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        width: 144px;
        height: 144px;
        border-radius: 50%;
        background: var(--donut-hole);
        box-shadow: var(--donut-hole-shadow);
    }

    .donut-num {
        color: var(--ink);
        font-size: 1.95rem;
        font-weight: 800;
        line-height: 1;
        letter-spacing: -0.04em;
        font-variant-numeric: tabular-nums;
    }

    .donut-num span {
        margin-left: 1px;
        color: var(--muted);
        font-size: 0.95rem;
        font-weight: 700;
    }

    .donut-cap {
        margin-top: 5px;
        color: var(--muted);
        font-size: 0.7rem;
        font-weight: 600;
    }

    .stats {
        width: 100%;
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
    }

    .stat {
        padding: 14px 16px;
        border: var(--border-w) solid var(--stat-line);
        border-radius: 14px;
        background: var(--stat-bg);
        box-shadow: var(--card-glow);
        -webkit-backdrop-filter: var(--card-blur);
        backdrop-filter: var(--card-blur);
    }

    .stat-label {
        margin: 0 0 4px;
        color: var(--muted);
        font-size: 0.73rem;
        font-weight: 650;
    }

    .stat-value {
        margin: 0;
        color: var(--ink);
        font-size: clamp(1.15rem, 1.5vw, 1.3rem);
        font-weight: 750;
        line-height: 1.2;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
    }

    .stat-value small {
        margin-left: 2px;
        color: var(--muted);
        font-size: 0.76rem;
        font-weight: 600;
        letter-spacing: 0;
    }

    .stat.status-box {
        border-color: var(--tint);
        background: var(--tint);
        box-shadow: inset 3px 0 0 var(--c);
    }

    .stat.status-box .stat-value { color: var(--c-ink); }

    .advice {
        margin: 20px 0 0;
        padding: 13px 16px;
        border-left: var(--border-w) solid var(--c);
        border-radius: 6px 12px 12px 6px;
        background: var(--tint);
        color: var(--ink);
        font-size: 0.89rem;
        line-height: 1.5;
    }

    .advice strong {
        color: var(--c-ink);
        font-weight: 750;
    }

    /* ---------- Galat ---------- */

    .error-box {
        margin-top: 18px;
        padding: 14px 16px;
        border: var(--border-w) solid var(--error-line);
        border-left: var(--border-w) solid var(--tidak-layak);
        border-radius: 12px;
        background: var(--error-bg);
        color: var(--error-ink);
    }

    .error-box h2 {
        margin: 0 0 3px;
        color: var(--error-heading);
        font-size: 0.95rem;
        font-weight: 750;
        letter-spacing: -0.01em;
    }

    .error-box p {
        margin: 0;
        font-size: 0.88rem;
    }

    /* ---------- Rekap mata kuliah ---------- */

    .rekap-rows {
        display: grid;
        gap: 9px;
        margin-top: 20px;
    }

    .rekap-head,
    .rekap-row {
        display: grid;
        grid-template-columns: 28px minmax(0, 2.2fr) repeat(3, minmax(0, 1fr));
        gap: 8px;
        align-items: center;
    }

    .rekap-head {
        color: var(--muted);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.02em;
        text-transform: uppercase;
    }

    .rekap-row {
        padding: 8px;
        border: var(--border-w) solid var(--line);
        border-radius: 12px;
        background: var(--soft-bg);
        box-shadow: var(--card-glow);
        -webkit-backdrop-filter: var(--card-blur);
        backdrop-filter: var(--card-blur);
    }

    .rekap-idx {
        color: var(--muted);
        font-size: 0.76rem;
        font-weight: 700;
        font-variant-numeric: tabular-nums;
        text-align: center;
    }

    .rekap-row input {
        padding: 9px 11px;
        font-size: 0.9rem;
    }

    .ringkasan {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
    }

    .chip {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 6px 11px;
        border: var(--border-w) solid var(--line);
        border-radius: 999px;
        background: var(--tint);
        color: var(--c-ink);
        font-size: 0.78rem;
        font-weight: 700;
    }

    .chip b {
        font-size: 0.86rem;
        font-variant-numeric: tabular-nums;
    }

    .tabel-wrap {
        margin-top: 16px;
        overflow-x: auto;
    }

    .tabel {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.86rem;
    }

    .tabel th {
        padding: 9px 10px;
        border-bottom: var(--border-w) solid var(--line);
        color: var(--muted);
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.03em;
        text-align: left;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .tabel td {
        padding: 11px 10px;
        border-bottom: var(--border-w) solid var(--table-line);
        vertical-align: middle;
        font-variant-numeric: tabular-nums;
    }

    .tabel tbody tr:last-child td { border-bottom: 0; }

    .tabel .nama-mk {
        font-weight: 700;
        letter-spacing: -0.01em;
    }

    .tabel tr.is-error td {
        background: var(--error-row);
        color: var(--error-ink);
    }

    .badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 3px 9px;
        border: var(--border-w) solid var(--line);
        border-radius: 999px;
        background: var(--tint);
        color: var(--c-ink);
        font-size: 0.74rem;
        font-weight: 700;
        white-space: nowrap;
    }

    .badge .dot { box-shadow: none; }

    /* ---------- Pemilih mode tema ---------- */

    .tema-bar {
        display: flex;
        flex-wrap: wrap;
        align-items: center;
        justify-content: flex-end;
        gap: 8px 12px;
        margin-bottom: 16px;
    }

    .tema-label {
        color: var(--muted);
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .tema-opsi {
        display: flex;
        flex-wrap: wrap;
        gap: 6px;
    }

    .tema-btn {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 10px;
        border: var(--border-w) solid var(--line);
        border-radius: 999px;
        background: var(--soft-bg);
        color: var(--ink);
        font-family: inherit;
        font-size: 0.75rem;
        font-weight: 650;
        cursor: pointer;
    }

    .tema-btn:hover { border-color: var(--teal); }

    .tema-btn[aria-pressed="true"] {
        border-color: var(--teal);
        background: var(--tab-active);
        color: var(--teal);
        box-shadow: inset 0 0 0 1px var(--teal);
    }

    .tema-contoh {
        flex: none;
        width: 11px;
        height: 11px;
        border: 1px solid var(--line);
        border-radius: 50%;
    }

    .tema-contoh-terang { background: var(--warna-terang); }
    .tema-contoh-gelap { background: var(--warna-gelap); }
    .tema-contoh-aurora { background: var(--warna-aurora); }
    .tema-contoh-senja { background: var(--warna-senja); }
    .tema-contoh-kontras { background: var(--warna-kontras); }

    /* ---------- Lapisan cahaya aurora ---------- */

    .aurora { display: none; }

    :root[data-tema="aurora"] .aurora {
        display: block;
        position: fixed;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .aurora-blob {
        position: absolute;
        width: 46vmax;
        height: 46vmax;
        border-radius: 50%;
        opacity: 0.5;
        filter: blur(90px);
        animation: aurora-gerak-a 44s ease-in-out infinite alternate;
    }

    .aurora-blob-1 {
        top: -14%;
        left: -10%;
        background: var(--aurora-1);
    }

    .aurora-blob-2 {
        top: 24%;
        right: -16%;
        background: var(--aurora-2);
        animation-name: aurora-gerak-b;
        animation-duration: 58s;
    }

    .aurora-blob-3 {
        bottom: -18%;
        left: 22%;
        background: var(--aurora-3);
        animation-name: aurora-gerak-c;
        animation-duration: 72s;
    }

    @keyframes aurora-gerak-a {
        from { transform: translate3d(-8%, -6%, 0) scale(1); }
        to { transform: translate3d(14%, 10%, 0) scale(1.18); }
    }

    @keyframes aurora-gerak-b {
        from { transform: translate3d(10%, -10%, 0) scale(1.08); }
        to { transform: translate3d(-12%, 14%, 0) scale(0.92); }
    }

    @keyframes aurora-gerak-c {
        from { transform: translate3d(-14%, 8%, 0) scale(0.94); }
        to { transform: translate3d(12%, -12%, 0) scale(1.16); }
    }

    /* ---------- Footer selebar layar ---------- */

    .site-footer {
        grid-column: 1 / -1;
        grid-row: 2;
        position: relative;
        z-index: 2;
        display: flex;
        align-items: center;
        min-height: 54px;
        background: var(--footer-bg);
        font-size: 0.76rem;
    }

    .foot-brand {
        width: 45%;
        display: flex;
        flex-wrap: wrap;
        align-items: baseline;
        gap: 6px;
        padding: 13px clamp(24px, 3.4vw, 64px);
        border-top: var(--border-w) solid var(--hero-line-strong);
        color: var(--foot-ink);
    }

    .foot-brand strong {
        color: var(--foot-strong);
        font-weight: 750;
    }

    .foot-task {
        flex: 1;
        padding: 13px clamp(24px, 3.4vw, 64px);
        border-top: var(--border-w) solid var(--line);
        color: var(--muted);
    }

    /* ---------- Fokus & gerak ---------- */

    a:focus-visible,
    button:focus-visible,
    input:focus-visible {
        outline: 3px solid var(--focus-outline);
        outline-offset: 2px;
    }

    @media (prefers-reduced-motion: reduce) {
        *,
        *::before,
        *::after {
            animation: none !important;
            transition: none !important;
        }
    }

    :root[data-tema="kontras"] *,
    :root[data-tema="kontras"] *::before,
    :root[data-tema="kontras"] *::after {
        animation: none !important;
        transition: none !important;
    }

    /* Perpindahan tema yang halus. */
    body,
    .hero,
    .workspace,
    .tabs,
    .tab,
    .result,
    .stat,
    .rekap-row,
    .btn-primary,
    .btn-contoh,
    .tema-btn,
    .chip,
    .badge,
    .error-box,
    .site-footer,
    .foot-brand,
    .foot-task,
    .advice,
    .donut,
    .donut-hole,
    .tabel th,
    .tabel td,
    input[type="number"],
    input[type="text"] {
        transition:
            background-color 250ms ease,
            background 250ms ease,
            color 250ms ease,
            border-color 250ms ease,
            box-shadow 250ms ease,
            transform 120ms ease;
    }

    /* ---------- Layar lebar ---------- */

    @media (min-width: 900px) and (max-height: 820px) {
        .hero-title { margin-top: 24px; }
        .rules { margin-top: 18px; gap: 10px; }
        .rules li { padding-top: 10px; }
        .status-key { padding-top: 18px; }
    }

    @media (min-width: 1100px) {
        .fields { grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px; }
        .fields.is-empat { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .field .range { white-space: nowrap; }
        .result-body {
            grid-template-columns: 190px minmax(0, 1fr);
            justify-items: stretch;
            align-items: center;
            gap: clamp(22px, 2.2vw, 34px);
        }
    }

    @media (min-width: 640px) and (max-width: 1099px) {
        .fields.is-empat { grid-template-columns: repeat(2, minmax(0, 1fr)); }
    }

    /* ---------- Satu kolom ---------- */

    @media (max-width: 899px) {
        .layout {
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        .hero {
            padding: 28px 22px 30px;
        }

        .hero-title {
            margin: 26px 0 12px;
            font-size: clamp(2rem, 7vw, 2.6rem);
        }

        .hero::after {
            width: 280px;
            height: 280px;
            right: -110px;
        }

        .rules { margin-top: 28px; }

        .status-key {
            padding-top: 28px;
        }

        .status-key ul {
            grid-template-columns: 1fr;
            gap: 4px;
        }

        .status-key li {
            padding: 7px 0;
            border-top: 0;
            border-bottom: var(--border-w) solid var(--hero-key-line);
        }

        .workspace {
            flex: 1 1 auto;
            padding: 28px 22px 34px;
        }

        .site-footer {
            flex-direction: column;
            align-items: stretch;
            gap: 0;
            background: var(--mobile-footer-bg);
        }

        .foot-brand {
            width: 100%;
            padding: 14px 22px 2px;
            border-top: 0;
            color: var(--foot-ink);
        }

        .foot-task {
            padding: 2px 22px 14px;
            border-top: 0;
            color: var(--foot-ink);
        }
    }

    @media (max-width: 720px) {
        .rekap-head { display: none; }

        .rekap-row {
            grid-template-columns: 26px minmax(0, 1fr) minmax(0, 1fr);
            align-items: end;
        }

        .rekap-row .rekap-nama { grid-column: 2 / -1; }
        .rekap-idx { align-self: center; }
    }

    @media (max-width: 560px) {
        .contoh-grid { grid-template-columns: 1fr 1fr; }
        .stats { grid-template-columns: 1fr; }
        .contoh-note { display: none; }
        .tab { flex-basis: 100%; }
    }

    @media (max-width: 400px) {
        .contoh-grid { grid-template-columns: 1fr; }
        .rekap-row { grid-template-columns: 24px minmax(0, 1fr); }
        .rekap-row .rekap-nama { grid-column: 2; }
    }
</style>
</head>
<body>
<div class="aurora" aria-hidden="true">
    <span class="aurora-blob aurora-blob-1"></span>
    <span class="aurora-blob aurora-blob-2"></span>
    <span class="aurora-blob aurora-blob-3"></span>
</div>
<div class="layout">
    <aside class="hero" aria-labelledby="judul-hero">
        <header class="brand">
            <span class="brand-mark" aria-hidden="true">H</span>
            <span class="brand-word">HadirKu</span>
        </header>

        <h1 class="hero-title" id="judul-hero">Pantau kehadiran, aman sampai UAS</h1>

        <p class="hero-lead">Hitung sisa jatah absenmu dari total pertemuan satu semester, lalu ketahui apakah kamu masih layak mengikuti UAS.</p>

        <ol class="rules">
            <li>
                <span class="num" aria-hidden="true">01</span>
                <div class="rule-body">
                    <strong>Syarat minimal 75%</strong>
                    <span class="desc">Kehadiran dihitung dari total pertemuan satu semester, bukan hanya yang sudah berjalan.</span>
                </div>
            </li>
            <li>
                <span class="num" aria-hidden="true">02</span>
                <div class="rule-body">
                    <strong>Rumus sisa absen</strong>
                    <span class="desc">Batas absen dikurangi absen yang sudah dipakai. Semua angka dihitung bulat.</span>
                </div>
            </li>
            <li>
                <span class="num" aria-hidden="true">03</span>
                <div class="rule-body">
                    <strong>Cara memakai</strong>
                    <span class="desc">Pilih menu di kanan: cek kelayakan, simulasi bolos, atau rekap banyak mata kuliah.</span>
                </div>
            </li>
        </ol>

        <section class="status-key" aria-labelledby="judul-arti">
            <h2 id="judul-arti">Arti setiap status</h2>
            <ul>
                <?php foreach ($arti_status as $kunci => $item): ?>
                    <li class="is-<?php echo e($kunci); ?>">
                        <span class="key-name"><span class="dot" aria-hidden="true"></span><?php echo e($item['nama']); ?></span>
                        <span class="key-arti"><?php echo e($item['arti']); ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        </section>
    </aside>

    <main class="workspace">
        <div class="tema-bar">
            <span class="tema-label" id="label-tema">Mode Tema</span>
            <div class="tema-opsi" role="group" aria-labelledby="label-tema">
                <button type="button" class="tema-btn" data-tema-pilih="terang" aria-pressed="false">
                    <span class="tema-contoh tema-contoh-terang" aria-hidden="true"></span>Terang
                </button>
                <button type="button" class="tema-btn" data-tema-pilih="gelap" aria-pressed="false">
                    <span class="tema-contoh tema-contoh-gelap" aria-hidden="true"></span>Gelap
                </button>
                <button type="button" class="tema-btn" data-tema-pilih="aurora" aria-pressed="false">
                    <span class="tema-contoh tema-contoh-aurora" aria-hidden="true"></span>Aurora
                </button>
                <button type="button" class="tema-btn" data-tema-pilih="senja" aria-pressed="false">
                    <span class="tema-contoh tema-contoh-senja" aria-hidden="true"></span>Senja
                </button>
                <button type="button" class="tema-btn" data-tema-pilih="kontras" aria-pressed="false">
                    <span class="tema-contoh tema-contoh-kontras" aria-hidden="true"></span>Kontras
                </button>
            </div>
        </div>

        <nav class="tabs" aria-label="Menu fitur">
            <a class="tab<?php echo $menu === 'cek' ? ' is-active' : ''; ?>"
               href="?menu=cek"<?php echo $menu === 'cek' ? ' aria-current="page"' : ''; ?>>Cek Kelayakan</a>
            <a class="tab<?php echo $menu === 'simulasi' ? ' is-active' : ''; ?>"
               href="?menu=simulasi"<?php echo $menu === 'simulasi' ? ' aria-current="page"' : ''; ?>>Simulasi Bolos</a>
            <a class="tab<?php echo $menu === 'rekap' ? ' is-active' : ''; ?>"
               href="?menu=rekap"<?php echo $menu === 'rekap' ? ' aria-current="page"' : ''; ?>>Rekap Mata Kuliah</a>
        </nav>

        <header class="form-head">
            <h2><?php echo e($menu_judul[$menu]); ?></h2>
            <p><?php echo e($menu_deskripsi[$menu]); ?></p>
        </header>

        <?php if ($menu === 'cek'): ?>
            <?php if ($error !== ''): ?>
                <div class="error-box" role="alert">
                    <h2>Isian belum bisa dihitung</h2>
                    <p><?php echo e($error); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="" id="form-cek">
                <input type="hidden" name="menu" value="cek">
                <div class="fields">
                    <div class="field">
                        <label for="total">
                            Total pertemuan
                            <span class="range">1&ndash;32</span>
                        </label>
                        <input type="number" id="total" name="total" min="1" max="32" step="1"
                               inputmode="numeric" value="<?php echo e($nilai['total']); ?>" required>
                        <p class="hint">Jumlah pertemuan terjadwal satu semester.</p>
                    </div>

                    <div class="field">
                        <label for="berjalan">
                            Sudah berlangsung
                            <span class="range">0&ndash;total</span>
                        </label>
                        <input type="number" id="berjalan" name="berjalan" min="0" step="1"
                               inputmode="numeric" value="<?php echo e($nilai['berjalan']); ?>" required>
                        <p class="hint">Pertemuan yang sudah digelar, termasuk hari ini.</p>
                    </div>

                    <div class="field">
                        <label for="hadir">
                            Sudah dihadiri
                            <span class="range">0&ndash;berlangsung</span>
                        </label>
                        <input type="number" id="hadir" name="hadir" min="0" step="1"
                               inputmode="numeric" value="<?php echo e($nilai['hadir']); ?>" required>
                        <p class="hint">Pertemuan yang benar-benar kamu hadiri.</p>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Cek kelayakan UAS</button>
            </form>

            <div class="contoh">
                <div class="contoh-head">
                    <p class="contoh-title">Coba contoh</p>
                    <p class="contoh-note">Sekali klik langsung diperiksa</p>
                </div>
                <div class="contoh-grid">
                    <?php foreach ($tombol_contoh as $tombol): ?>
                        <button type="button"
                                class="btn-contoh is-<?php echo e($tombol['status']); ?>"
                                data-total="<?php echo e($tombol['total']); ?>"
                                data-berjalan="<?php echo e($tombol['berjalan']); ?>"
                                data-hadir="<?php echo e($tombol['hadir']); ?>"
                                aria-label="Isi contoh <?php echo e($tombol['nama']); ?>: total <?php echo e($tombol['total']); ?>, berjalan <?php echo e($tombol['berjalan']); ?>, hadir <?php echo e($tombol['hadir']); ?>">
                            <span class="nama"><span class="dot" aria-hidden="true"></span><?php echo e($tombol['nama']); ?></span>
                            <span class="angka"><?php echo e($tombol['total']); ?>, <?php echo e($tombol['berjalan']); ?>, <?php echo e($tombol['hadir']); ?></span>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <?php if ($hasil !== null && $hasil['ok']): ?>
                <section class="result is-<?php echo e($hasil['status']); ?>" aria-labelledby="judul-hasil">
                    <div class="result-head">
                        <h2 id="judul-hasil">Hasil pengecekan</h2>
                        <p class="result-meta">
                            Total <?php echo e($nilai['total']); ?> &middot;
                            Berlangsung <?php echo e($nilai['berjalan']); ?> &middot;
                            Hadir <?php echo e($nilai['hadir']); ?>
                        </p>
                    </div>

                    <div class="result-body">
                        <div class="donut" id="donut"
                             data-value="<?php echo e(number_format($hasil['persen'], 1, '.', '')); ?>"
                             style="--p: <?php echo e(number_format($hasil['persen'], 1, '.', '')); ?>"
                             role="img"
                             aria-label="Persentase kehadiran <?php echo e(number_format($hasil['persen'], 1, '.', '')); ?> persen">
                            <div class="donut-hole">
                                <span class="donut-num"><?php echo e(number_format($hasil['persen'], 1, '.', '')); ?><span>%</span></span>
                                <span class="donut-cap">kehadiran</span>
                            </div>
                        </div>

                        <div class="stats">
                            <div class="stat">
                                <p class="stat-label">Persentase</p>
                                <p class="stat-value"><?php echo e(number_format($hasil['persen'], 1, '.', '')); ?> <small>%</small></p>
                            </div>

                            <div class="stat">
                                <p class="stat-label">Minimal hadir</p>
                                <p class="stat-value"><?php echo e($hasil['min_hadir']); ?> <small>pertemuan</small></p>
                            </div>

                            <div class="stat">
                                <p class="stat-label">Sisa jatah absen</p>
                                <p class="stat-value"><?php echo e($hasil['sisa_absen']); ?> <small>kali</small></p>
                            </div>

                            <div class="stat status-box">
                                <p class="stat-label">Status</p>
                                <p class="stat-value"><?php echo e($label_status[$hasil['status']]); ?></p>
                            </div>
                        </div>
                    </div>

                    <p class="advice"><strong>Saran:</strong> <?php echo e($saran_status[$hasil['status']]); ?></p>
                </section>
            <?php endif; ?>
        <?php elseif ($menu === 'simulasi'): ?>
            <?php if ($sim_error !== ''): ?>
                <div class="error-box" role="alert">
                    <h2>Isian belum bisa disimulasikan</h2>
                    <p><?php echo e($sim_error); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="" id="form-simulasi">
                <input type="hidden" name="menu" value="simulasi">
                <div class="fields is-empat">
                    <div class="field">
                        <label for="sim-total">
                            Total pertemuan
                            <span class="range">1&ndash;32</span>
                        </label>
                        <input type="number" id="sim-total" name="total" min="1" max="32" step="1"
                               inputmode="numeric" value="<?php echo e($sim_nilai['total']); ?>" required>
                        <p class="hint">Jumlah pertemuan terjadwal satu semester.</p>
                    </div>

                    <div class="field">
                        <label for="sim-berjalan">
                            Sudah berlangsung
                            <span class="range">0&ndash;total</span>
                        </label>
                        <input type="number" id="sim-berjalan" name="berjalan" min="0" step="1"
                               inputmode="numeric" value="<?php echo e($sim_nilai['berjalan']); ?>" required>
                        <p class="hint">Pertemuan yang sudah digelar.</p>
                    </div>

                    <div class="field">
                        <label for="sim-hadir">
                            Sudah dihadiri
                            <span class="range">0&ndash;berlangsung</span>
                        </label>
                        <input type="number" id="sim-hadir" name="hadir" min="0" step="1"
                               inputmode="numeric" value="<?php echo e($sim_nilai['hadir']); ?>" required>
                        <p class="hint">Pertemuan yang kamu hadiri.</p>
                    </div>

                    <div class="field">
                        <label for="sim-n">
                            Rencana absen lagi
                            <span class="range">0&ndash;total - berlangsung</span>
                        </label>
                        <input type="number" id="sim-n" name="n" min="0" step="1"
                               inputmode="numeric" value="<?php echo e($sim_nilai['n']); ?>" required>
                        <p class="hint">Berapa kali kamu berencana tidak hadir.</p>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Simulasikan absen</button>
            </form>

            <div class="contoh">
                <div class="contoh-head">
                    <p class="contoh-title">Coba contoh</p>
                    <p class="contoh-note">Sekali klik langsung diperiksa</p>
                </div>
                <div class="contoh-grid">
                    <button type="button" class="btn-contoh is-waspada" id="contoh-simulasi"
                            data-total="16" data-berjalan="8" data-hadir="7" data-n="2"
                            aria-label="Isi contoh simulasi: total 16, berjalan 8, hadir 7, absen 2 kali lagi">
                        <span class="nama"><span class="dot" aria-hidden="true"></span>Absen 2 kali lagi</span>
                        <span class="angka">16, 8, 7, N=2</span>
                    </button>
                </div>
            </div>

            <?php if ($sim_hasil !== null && $sim_hasil['ok']): ?>
                <section class="result is-<?php echo e($sim_hasil['status']); ?>" aria-labelledby="judul-simulasi">
                    <div class="result-head">
                        <h2 id="judul-simulasi">Hasil simulasi</h2>
                        <p class="result-meta">
                            Berlangsung menjadi <?php echo e($sim_hasil['berjalan_baru']); ?> &middot;
                            Hadir <?php echo e($sim_nilai['hadir']); ?> &middot;
                            Absen tambahan <?php echo e($sim_hasil['n']); ?>
                        </p>
                    </div>

                    <div class="result-body">
                        <div class="donut" data-value="<?php echo e(number_format($sim_hasil['persen'], 1, '.', '')); ?>"
                             style="--p: <?php echo e(number_format($sim_hasil['persen'], 1, '.', '')); ?>"
                             role="img"
                             aria-label="Persentase kehadiran setelah simulasi <?php echo e(number_format($sim_hasil['persen'], 1, '.', '')); ?> persen">
                            <div class="donut-hole">
                                <span class="donut-num"><?php echo e(number_format($sim_hasil['persen'], 1, '.', '')); ?><span>%</span></span>
                                <span class="donut-cap">kehadiran</span>
                            </div>
                        </div>

                        <div class="stats">
                            <div class="stat">
                                <p class="stat-label">Persentase setelah simulasi</p>
                                <p class="stat-value"><?php echo e(number_format($sim_hasil['persen'], 1, '.', '')); ?> <small>%</small></p>
                            </div>

                            <div class="stat">
                                <p class="stat-label">Minimal hadir</p>
                                <p class="stat-value"><?php echo e($sim_hasil['min_hadir']); ?> <small>pertemuan</small></p>
                            </div>

                            <div class="stat">
                                <p class="stat-label">Sisa absen setelah simulasi</p>
                                <p class="stat-value"><?php echo e($sim_hasil['sisa_absen']); ?> <small>kali</small></p>
                            </div>

                            <div class="stat status-box">
                                <p class="stat-label">Status</p>
                                <p class="stat-value"><?php echo e($label_status[$sim_hasil['status']]); ?></p>
                            </div>
                        </div>
                    </div>

                    <p class="advice"><strong>Hasil:</strong> <?php echo e($sim_hasil['kalimat']); ?></p>
                </section>
            <?php endif; ?>
        <?php else: ?>
            <?php if ($rekap_error !== ''): ?>
                <div class="error-box" role="alert">
                    <h2>Rekap belum bisa dihitung</h2>
                    <p><?php echo e($rekap_error); ?></p>
                </div>
            <?php endif; ?>

            <form method="post" action="" id="form-rekap">
                <input type="hidden" name="menu" value="rekap">
                <div class="rekap-head" aria-hidden="true">
                    <span>#</span>
                    <span>Mata kuliah (maks 40)</span>
                    <span>Total</span>
                    <span>Berlangsung</span>
                    <span>Hadir</span>
                </div>
                <div class="rekap-rows">
                    <?php foreach ($rekap_nilai as $i => $baris): ?>
                        <div class="rekap-row">
                            <span class="rekap-idx" aria-hidden="true"><?php echo e($i + 1); ?></span>
                            <div class="rekap-nama">
                                <input type="text" name="nama[]" maxlength="40"
                                       aria-label="Nama mata kuliah baris <?php echo e($i + 1); ?>"
                                       placeholder="Nama mata kuliah"
                                       value="<?php echo e($baris['nama']); ?>">
                            </div>
                            <div>
                                <input type="number" name="total[]" min="1" max="32" step="1"
                                       inputmode="numeric"
                                       aria-label="Total pertemuan baris <?php echo e($i + 1); ?>"
                                       placeholder="Total"
                                       value="<?php echo e($baris['total']); ?>">
                            </div>
                            <div>
                                <input type="number" name="berjalan[]" min="0" step="1"
                                       inputmode="numeric"
                                       aria-label="Pertemuan berlangsung baris <?php echo e($i + 1); ?>"
                                       placeholder="Berlangsung"
                                       value="<?php echo e($baris['berjalan']); ?>">
                            </div>
                            <div>
                                <input type="number" name="hadir[]" min="0" step="1"
                                       inputmode="numeric"
                                       aria-label="Pertemuan dihadiri baris <?php echo e($i + 1); ?>"
                                       placeholder="Hadir"
                                       value="<?php echo e($baris['hadir']); ?>">
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <button type="submit" class="btn-primary">Hitung rekap</button>
            </form>

            <?php if ($rekap_hasil !== null && $rekap_hasil['ok']): ?>
                <section class="result" aria-labelledby="judul-rekap">
                    <div class="result-head">
                        <h2 id="judul-rekap">Rekap mata kuliah</h2>
                        <p class="result-meta"><?php echo e($rekap_hasil['jumlah']); ?> mata kuliah dihitung</p>
                    </div>

                    <div class="ringkasan">
                        <span class="chip is-aman"><span class="dot" aria-hidden="true"></span>Aman <b><?php echo e($rekap_hasil['ringkasan']['aman']); ?></b></span>
                        <span class="chip is-waspada"><span class="dot" aria-hidden="true"></span>Waspada <b><?php echo e($rekap_hasil['ringkasan']['waspada']); ?></b></span>
                        <span class="chip is-kritis"><span class="dot" aria-hidden="true"></span>Kritis <b><?php echo e($rekap_hasil['ringkasan']['kritis']); ?></b></span>
                        <span class="chip is-tidak_layak"><span class="dot" aria-hidden="true"></span>Tidak layak <b><?php echo e($rekap_hasil['ringkasan']['tidak_layak']); ?></b></span>
                        <span class="chip is-tidak_layak"><span class="dot" aria-hidden="true"></span>Error <b><?php echo e($rekap_hasil['ringkasan']['error']); ?></b></span>
                    </div>

                    <div class="tabel-wrap">
                        <table class="tabel">
                            <thead>
                                <tr>
                                    <th scope="col">Mata kuliah</th>
                                    <th scope="col">Persentase</th>
                                    <th scope="col">Minimal hadir</th>
                                    <th scope="col">Sisa absen</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($rekap_hasil['baris'] as $baris): ?>
                                    <?php if ($baris['error'] !== null): ?>
                                        <tr class="is-error">
                                            <td class="nama-mk"><?php echo e($baris['nama'] !== '' ? $baris['nama'] : '(tanpa nama)'); ?></td>
                                            <td colspan="4"><?php echo e($baris['error']); ?></td>
                                        </tr>
                                    <?php else: ?>
                                        <tr class="is-<?php echo e($baris['status']); ?>">
                                            <td class="nama-mk"><?php echo e($baris['nama']); ?></td>
                                            <td><?php echo e(number_format($baris['persen'], 1, '.', '')); ?>%</td>
                                            <td><?php echo e($baris['min_hadir']); ?> pertemuan</td>
                                            <td><?php echo e($baris['sisa_absen']); ?> kali</td>
                                            <td><span class="badge"><span class="dot" aria-hidden="true"></span><?php echo e($label_status[$baris['status']]); ?></span></td>
                                        </tr>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </section>
            <?php endif; ?>
        <?php endif; ?>
    </main>

    <footer class="site-footer">
        <div class="foot-brand"><strong>HadirKu</strong> <span>Pantau kehadiran, aman sampai UAS.</span></div>
        <div class="foot-task">Tugas Implementasi dan Pengujian Perangkat Lunak</div>
    </footer>
</div>

<script>
(function () {
    function submitForm(form) {
        if (typeof form.requestSubmit === 'function') {
            form.requestSubmit();
        } else {
            form.submit();
        }
    }

    var formCek = document.getElementById('form-cek');
    if (formCek) {
        var total = document.getElementById('total');
        var berjalan = document.getElementById('berjalan');
        var hadir = document.getElementById('hadir');
        var tombolContoh = document.querySelectorAll('.btn-contoh[data-total][data-berjalan][data-hadir]');

        Array.prototype.forEach.call(tombolContoh, function (tombol) {
            if (!tombol.hasAttribute('data-n')) {
                tombol.addEventListener('click', function () {
                    total.value = tombol.getAttribute('data-total');
                    berjalan.value = tombol.getAttribute('data-berjalan');
                    hadir.value = tombol.getAttribute('data-hadir');
                    submitForm(formCek);
                });
            }
        });
    }

    var formSim = document.getElementById('form-simulasi');
    if (formSim) {
        var simTotal = document.getElementById('sim-total');
        var simBerjalan = document.getElementById('sim-berjalan');
        var simHadir = document.getElementById('sim-hadir');
        var simN = document.getElementById('sim-n');
        var contohSim = document.getElementById('contoh-simulasi');

        if (contohSim) {
            contohSim.addEventListener('click', function () {
                simTotal.value = contohSim.getAttribute('data-total');
                simBerjalan.value = contohSim.getAttribute('data-berjalan');
                simHadir.value = contohSim.getAttribute('data-hadir');
                simN.value = contohSim.getAttribute('data-n');
                submitForm(formSim);
            });
        }
    }

    var donuts = document.querySelectorAll('.donut[data-value]');
    Array.prototype.forEach.call(donuts, function (donut) {
        var target = donut.getAttribute('data-value');
        donut.style.setProperty('--p', '0');
        void donut.offsetWidth;
        donut.classList.add('is-animated');
        requestAnimationFrame(function () {
            donut.style.setProperty('--p', target);
        });
    });
})();
</script>
<script>
(function () {
    var akar = document.documentElement;
    var tombol = document.querySelectorAll('[data-tema-pilih]');
    var sah = ['terang', 'gelap', 'aurora', 'senja', 'kontras'];

    function tandai(tema) {
        Array.prototype.forEach.call(tombol, function (b) {
            b.setAttribute('aria-pressed', b.getAttribute('data-tema-pilih') === tema ? 'true' : 'false');
        });
    }

    tandai(akar.getAttribute('data-tema'));

    Array.prototype.forEach.call(tombol, function (b) {
        b.addEventListener('click', function () {
            var tema = b.getAttribute('data-tema-pilih');

            if (sah.indexOf(tema) === -1) {
                return;
            }

            akar.setAttribute('data-tema', tema);
            tandai(tema);

            try {
                window.localStorage.setItem('hadirku-tema', tema);
            } catch (e) {
                /* Penyimpanan tidak tersedia: tema tetap berlaku untuk sesi ini. */
            }
        });
    });
})();
</script>
</body>
</html>
