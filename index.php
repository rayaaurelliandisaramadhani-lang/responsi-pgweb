<?php
include 'koneksi.php';

// Helper aman supaya query tidak pernah memotong render halaman
function getCount($conn, $sql) {
    $res = @mysqli_query($conn, $sql);
    if (!$res) return 0;
    $row = mysqli_fetch_assoc($res);
    return isset($row['jml']) ? (int)$row['jml'] : 0;
}

$total = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai");
$rawan = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai WHERE kategori = 'Titik Rawan Luapan'");
$pos   = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai WHERE kategori = 'Pos Pantau Tinggi Air'");
$evak  = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai WHERE kategori = 'Titik Kumpul Evakuasi'");

$siaga   = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai WHERE status_siaga = 'Siaga'");
$waspada = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai WHERE status_siaga = 'Waspada'");
$normal  = getCount($conn, "SELECT COUNT(*) AS jml FROM titik_mitigasi_sungai WHERE status_siaga = 'Normal'");

$qTerbaru = @mysqli_query($conn, "SELECT * FROM titik_mitigasi_sungai WHERE status_siaga IN ('Siaga', 'Waspada') ORDER BY FIELD(status_siaga, 'Siaga', 'Waspada'), id DESC LIMIT 4");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-BANSUNGAI | Early Warning & Zonasi Sungai</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --bg-dark: #0B1120;
            --card-dark: #131C2E;
            --border-dark: rgba(148, 163, 184, 0.14);
            --orange: #F97316;
            --cyan: #06B6D4;
            --amber: #F59E0B;
            --red: #EF4444;
            --green: #10B981;
        }
        body {
            background-color: var(--bg-dark);
            color: #F8FAFC;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            background-image:
                radial-gradient(circle at 12% 8%, rgba(249, 115, 22, 0.10), transparent 32%),
                radial-gradient(circle at 88% 15%, rgba(6, 182, 212, 0.08), transparent 30%);
        }
        /* Navbar Pill */
        .top-pill-nav {
            background: rgba(19, 28, 46, 0.9);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-dark);
            border-radius: 999px;
            padding: 0.45rem 0.65rem 0.45rem 1.2rem;
            margin: 1rem auto 1.15rem;
        }
        .nav-pill-link {
            color: #94A3B8;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: 600;
            padding: 0.4rem 0.95rem;
            border-radius: 999px;
            transition: all 0.2s;
        }
        .nav-pill-link:hover { color: #fff; background: rgba(255,255,255,0.06); }
        .nav-pill-link.active { background: var(--orange); color: #0B1120; }

        /* Bento Card */
        .bento {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 18px;
            padding: 1.25rem 1.4rem;
            height: 100%;
        }
        .bento-hero {
            background: linear-gradient(135deg, #131C2E 0%, #17233B 100%);
            border: 1px solid rgba(249, 115, 22, 0.22);
        }
        .tag-live {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: rgba(249, 115, 22, 0.14);
            color: #FDBA74;
            border: 1px solid rgba(249, 115, 22, 0.3);
            padding: 0.22rem 0.7rem;
            border-radius: 999px;
            font-size: 0.7rem;
            font-weight: 700;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .pulse-dot {
            width: 7px;
            height: 7px;
            border-radius: 50%;
            background: var(--orange);
            animation: pulse 1.8s infinite;
        }
        @keyframes pulse {
            0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.7); }
            70% { box-shadow: 0 0 0 7px rgba(249, 115, 22, 0); }
            100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); }
        }
        .btn-orange {
            background: var(--orange);
            color: #0B1120;
            font-weight: 700;
            font-size: 0.88rem;
            border: none;
            border-radius: 10px;
            padding: 0.55rem 1.15rem;
        }
        .btn-orange:hover { background: #FB923C; color: #0B1120; }
        .btn-ghost {
            background: rgba(255,255,255,0.05);
            color: #E2E8F0;
            font-weight: 600;
            font-size: 0.88rem;
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            padding: 0.55rem 1.15rem;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* Mini Status Row */
        .status-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.65rem 0.9rem;
            background: rgba(11, 17, 32, 0.7);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            font-size: 0.88rem;
        }
        .kpi-mini {
            background: rgba(11, 17, 32, 0.7);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            padding: 0.65rem 0.9rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .zone-bar {
            background: rgba(11, 17, 32, 0.65);
            border: 1px solid var(--border-dark);
            border-radius: 12px;
            padding: 0.75rem 0.95rem;
        }
        .meter-track {
            height: 5px;
            background: rgba(255,255,255,0.08);
            border-radius: 999px;
            overflow: hidden;
            margin-top: 6px;
        }
        .priority-row {
            background: rgba(11, 17, 32, 0.6);
            border: 1px solid var(--border-dark);
            border-radius: 11px;
            padding: 0.65rem 0.85rem;
        }
    </style>
</head>
<body>

<div class="container px-3" style="max-width: 1180px;">
    <!-- Floating Pill Navbar -->
    <nav class="top-pill-nav d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="index.php" class="text-decoration-none d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle" style="width: 32px; height: 32px; background: var(--orange); color: #0B1120;">
                <i class="bi bi-tsunami"></i>
            </span>
            <div>
                <div class="fw-bold text-white lh-1" style="font-size: 0.92rem;">SIM-BANSUNGAI</div>
                <div style="font-size: 0.66rem; color: #94A3B8;">Yogyakarta Flood Watch</div>
            </div>
        </a>
        <div class="d-flex flex-wrap align-items-center gap-1">
            <a href="index.php" class="nav-pill-link active">Beranda</a>
            <a href="peta.php" class="nav-pill-link">Peta Interaktif</a>
            <a href="tabel.php" class="nav-pill-link">Data Mitigasi</a>
            <a href="kelola.php" class="nav-pill-link">Kelola Data</a>
        </div>
    </nav>

    <!-- BARIS 1: Hero Padat + Status Pemantauan -->
    <div class="row g-3 mb-3">
        <div class="col-lg-8">
            <div class="bento bento-hero d-flex flex-column justify-content-between">
                <div>
                    <span class="tag-live mb-2">
                        <span class="pulse-dot"></span> Koridor Kali Boyong &ndash; Kali Code
                    </span>
                    <h1 class="fw-bold h2 mb-2" style="letter-spacing: -0.4px;">
                        Pusat Informasi &amp; Zonasi Sempadan Sungai
                    </h1>
                    <p class="small mb-3" style="color: #94A3B8; max-width: 580px; line-height: 1.55;">
                        Pemetaan geospasial titik rawan luapan, tinggi muka air pos pantau, serta jalur evakuasi warga dari segmen hulu Sleman hingga hilir Kota Yogyakarta.
                    </p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <a href="peta.php" class="btn btn-orange"><i class="bi bi-crosshair me-1"></i> Eksplor Peta WMS</a>
                    <a href="tabel.php" class="btn btn-ghost"><i class="bi bi-database me-1"></i> Buka Tabel Data</a>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="bento d-flex flex-column justify-content-center">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase" style="color: #94A3B8; font-size: 0.72rem; letter-spacing: 0.6px;">Status Pemantauan</span>
                    <i class="bi bi-broadcast" style="color: var(--cyan);"></i>
                </div>
                <div class="d-flex flex-column gap-2">
                    <div class="status-row" style="border-left: 3px solid var(--red);">
                        <span class="fw-semibold">Siaga</span>
                        <span class="badge rounded-pill" style="background: rgba(239,68,68,0.2); color: #FCA5A5;"><?= $siaga ?> Lokasi</span>
                    </div>
                    <div class="status-row" style="border-left: 3px solid var(--amber);">
                        <span class="fw-semibold">Waspada</span>
                        <span class="badge rounded-pill" style="background: rgba(245,158,11,0.2); color: #FCD34D;"><?= $waspada ?> Lokasi</span>
                    </div>
                    <div class="status-row" style="border-left: 3px solid var(--green);">
                        <span class="fw-semibold">Normal</span>
                        <span class="badge rounded-pill" style="background: rgba(16,185,129,0.2); color: #6EE7B7;"><?= $normal ?> Lokasi</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BARIS 2: 3 Kolom Asimetris -->
    <div class="row g-3 mb-3">
        <!-- Ringkasan Database -->
        <div class="col-lg-3 col-md-6">
            <div class="bento">
                <div class="small fw-bold text-uppercase mb-2" style="color: #94A3B8; font-size: 0.72rem;">Ringkasan Basis Data</div>
                <div class="d-flex flex-column gap-2">
                    <div class="kpi-mini">
                        <span class="small" style="color: #94A3B8;">Total Titik</span>
                        <span class="h5 fw-bold mb-0 text-white"><?= $total ?></span>
                    </div>
                    <div class="kpi-mini">
                        <span class="small" style="color: #94A3B8;">Rawan Luapan</span>
                        <span class="h5 fw-bold mb-0" style="color: var(--red);"><?= $rawan ?></span>
                    </div>
                    <div class="kpi-mini">
                        <span class="small" style="color: #94A3B8;">Pos Pantau Air</span>
                        <span class="h5 fw-bold mb-0" style="color: var(--cyan);"><?= $pos ?></span>
                    </div>
                    <div class="kpi-mini">
                        <span class="small" style="color: #94A3B8;">Titik Evakuasi</span>
                        <span class="h5 fw-bold mb-0" style="color: var(--green);"><?= $evak ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Prioritas Pantauan -->
        <div class="col-lg-4 col-md-6">
            <div class="bento d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase" style="color: #94A3B8; font-size: 0.72rem;">Prioritas Pantauan</span>
                    <a href="peta.php" class="small text-decoration-none fw-semibold" style="color: var(--cyan); font-size: 0.76rem;">Lihat peta &rarr;</a>
                </div>
                <?php if ($qTerbaru && mysqli_num_rows($qTerbaru) > 0): ?>
                    <div class="d-flex flex-column gap-2">
                        <?php while ($item = mysqli_fetch_assoc($qTerbaru)): ?>
                            <?php
                                $isSiaga = $item['status_siaga'] === 'Siaga';
                                $badgeStyle = $isSiaga
                                    ? 'background: rgba(239,68,68,0.2); color: #FCA5A5;'
                                    : 'background: rgba(245,158,11,0.2); color: #FCD34D;';
                            ?>
                            <div class="priority-row d-flex justify-content-between align-items-start gap-2">
                                <div>
                                    <div class="fw-semibold text-white" style="font-size: 0.84rem;"><?= htmlspecialchars($item['nama_lokasi']) ?></div>
                                    <div style="font-size: 0.72rem; color: #94A3B8;">
                                        <?= htmlspecialchars($item['segmen_sungai']) ?> &bull; <?= htmlspecialchars($item['kapasitas_atau_tma']) ?>
                                    </div>
                                </div>
                                <span class="badge rounded-pill" style="<?= $badgeStyle ?> font-size: 0.68rem;"><?= htmlspecialchars($item['status_siaga']) ?></span>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <div class="p-3 rounded-3 small" style="background: rgba(16,185,129,0.12); color: #6EE7B7;">
                        Seluruh titik pantau berada dalam status Normal.
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Klasifikasi Zona Buffer -->
        <div class="col-lg-5">
            <div class="bento">
                <div class="small fw-bold text-uppercase mb-2" style="color: #94A3B8; font-size: 0.72rem;">
                    Klasifikasi Zona Buffer (WMS: <code>responsi_pgweb</code>)
                </div>
                <div class="d-flex flex-column gap-2">
                    <div class="zone-bar">
                        <div class="d-flex justify-content-between small fw-bold">
                            <span style="color: #FCA5A5;">25 Meter &mdash; Zona Inti</span>
                            <span style="color: var(--red);">Tinggi</span>
                        </div>
                        <div class="meter-track"><div style="width: 95%; height: 100%; background: var(--red);"></div></div>
                        <div class="mt-1" style="font-size: 0.73rem; color: #94A3B8;">Tepi alur sungai; risiko tertinggi luapan debit puncak dan gerusan tebing.</div>
                    </div>
                    <div class="zone-bar">
                        <div class="d-flex justify-content-between small fw-bold">
                            <span style="color: #FCD34D;">75 Meter &mdash; Siaga Bantaran</span>
                            <span style="color: var(--amber);">Sedang</span>
                        </div>
                        <div class="meter-track"><div style="width: 65%; height: 100%; background: var(--amber);"></div></div>
                        <div class="mt-1" style="font-size: 0.73rem; color: #94A3B8;">Permukiman padat bantaran kali yang berpotensi tergenang saat muka air naik.</div>
                    </div>
                    <div class="zone-bar">
                        <div class="d-flex justify-content-between small fw-bold">
                            <span style="color: #67E8F9;">150 Meter &mdash; Waspada &amp; Evakuasi</span>
                            <span style="color: var(--cyan);">Rendah</span>
                        </div>
                        <div class="meter-track"><div style="width: 35%; height: 100%; background: var(--cyan);"></div></div>
                        <div class="mt-1" style="font-size: 0.73rem; color: #94A3B8;">Batas penyangga pengawasan tata ruang dan acuan titik kumpul evakuasi.</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer class="py-2 mb-3 d-flex flex-wrap justify-content-between small" style="color: #64748B; border-top: 1px solid var(--border-dark);">
        <span>SIM-BANSUNGAI Yogyakarta &bull; PHP, MySQL, GeoServer WMS &amp; Leaflet JS</span>
        <span>PGWEB &mdash; D4 Sistem Informasi Geografis SV UGM</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>