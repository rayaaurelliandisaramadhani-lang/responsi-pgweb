<?php
// Menghubungkan halaman ini dengan file koneksi database MySQL (sim_bansungai)
include 'koneksi.php';

// Menangkap nilai filter kategori & segmen dari URL (metode GET) jika pengguna memilih filter
$filterKategori = isset($_GET['kategori']) ? $_GET['kategori'] : '';
$filterSegmen   = isset($_GET['segmen']) ? $_GET['segmen'] : '';

// Query dasar untuk mengambil seluruh data titik mitigasi sungai
$sql = "SELECT * FROM titik_mitigasi_sungai WHERE 1=1";

// Jika filter kategori dipilih, tambahkan kondisi AND ke query (diamankan dengan mysqli_real_escape_string)
if ($filterKategori !== '') {
    $katSafe = mysqli_real_escape_string($conn, $filterKategori);
    $sql .= " AND kategori = '$katSafe'";
}

// Jika filter segmen dipilih, tambahkan kondisi AND ke query
if ($filterSegmen !== '') {
    $segSafe = mysqli_real_escape_string($conn, $filterSegmen);
    $sql .= " AND segmen_sungai = '$segSafe'";
}

// Mengurutkan data berdasarkan kode titik secara menaik (ASC) lalu mengeksekusi query
$sql .= " ORDER BY kode_titik ASC";
$result = mysqli_query($conn, $sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-BANSUNGAI Yogyakarta | Data Mitigasi</title>
    <!-- CSS Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root {
            --bg-dark: #0B1120;
            --card-dark: #131C2E;
            --card-header: #0F172A;
            --border-dark: rgba(148, 163, 184, 0.16);
            --orange: #F97316;
            --cyan: #06B6D4;
            --red: #EF4444;
            --amber: #F59E0B;
            --green: #10B981;
        }
        body {
            background-color: var(--bg-dark);
            color: #F8FAFC;
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            background-image:
                radial-gradient(circle at 12% 8%, rgba(249, 115, 22, 0.08), transparent 32%),
                radial-gradient(circle at 88% 15%, rgba(6, 182, 212, 0.07), transparent 30%);
        }
        /* Floating Pill Navbar */
        .top-pill-nav {
            background: rgba(19, 28, 46, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-dark);
            border-radius: 999px;
            padding: 0.45rem 0.65rem 0.45rem 1.2rem;
            margin: 1rem auto 1.25rem;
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

        /* Card Dark Tactical */
        .card-dark {
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 18px;
            padding: 1.15rem 1.35rem;
        }

        /* Form Filter */
        .form-select-dark {
            background-color: var(--bg-dark);
            color: #F8FAFC;
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            font-size: 0.85rem;
        }
        .form-select-dark:focus {
            background-color: var(--bg-dark);
            color: #fff;
            border-color: var(--orange);
            box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.2);
        }

        /* Buttons */
        .btn-orange {
            background: var(--orange);
            color: #0B1120;
            font-weight: 700;
            border: none;
            border-radius: 10px;
            padding: 0.45rem 1rem;
            font-size: 0.85rem;
        }
        .btn-orange:hover { background: #FB923C; color: #0B1120; }

        .btn-ghost {
            background: rgba(255,255,255,0.05);
            color: #E2E8F0;
            font-weight: 600;
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            padding: 0.45rem 0.95rem;
            font-size: 0.85rem;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* Table Dark Tactical */
        .table-dark-custom {
            --bs-table-bg: transparent;
            --bs-table-color: #E2E8F0;
            --bs-table-border-color: var(--border-dark);
            --bs-table-hover-bg: rgba(249, 115, 22, 0.08);
            --bs-table-hover-color: #FFFFFF;
            margin-bottom: 0;
        }
        .table-dark-custom thead th {
            background-color: var(--card-header);
            color: var(--cyan);
            font-size: 0.74rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            border-bottom: 1px solid var(--border-dark);
            padding: 0.85rem 0.7rem;
        }
        .table-dark-custom tbody td {
            padding: 0.8rem 0.7rem;
            vertical-align: middle;
            border-color: var(--border-dark);
            font-size: 0.84rem;
        }
        .kode-badge {
            background: rgba(6, 182, 212, 0.14);
            color: #67E8F9;
            border: 1px solid rgba(6, 182, 212, 0.3);
            padding: 0.25rem 0.55rem;
            border-radius: 8px;
            font-weight: 700;
            font-size: 0.78rem;
        }
    </style>
</head>
<body>

<div class="container px-3" style="max-width: 1180px;">
    <!-- Floating Pill Navbar -->
    <nav class="top-pill-nav d-flex flex-wrap justify-content-between align-items-center gap-2">
        <a href="index.php" class="text-decoration-none d-flex align-items-center gap-2">
            <span class="d-inline-flex align-items-center justify-content-center rounded-circle"
                  style="width: 32px; height: 32px; background: var(--orange); color: #0B1120;">
                <i class="bi bi-tsunami"></i>
            </span>
            <div>
                <div class="fw-bold text-white lh-1" style="font-size: 0.92rem;">SIM-BANSUNGAI</div>
                <div style="font-size: 0.66rem; color: #94A3B8;">Yogyakarta Flood Watch</div>
            </div>
        </a>
        <div class="d-flex flex-wrap align-items-center gap-1">
            <a href="index.php" class="nav-pill-link">Beranda</a>
            <a href="peta.php" class="nav-pill-link">Peta Interaktif</a>
            <a href="tabel.php" class="nav-pill-link active">Data Mitigasi</a>
            <a href="kelola.php" class="nav-pill-link">Kelola Data</a>
        </div>
    </nav>

    <!-- Header Halaman -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="fw-bold mb-0 text-white" style="letter-spacing: -0.3px;">Data Titik Mitigasi &amp; Pemantauan Sungai</h3>
            <small style="color: #94A3B8;">Koridor Kali Boyong &ndash; Kali Code, Yogyakarta</small>
        </div>
        <a href="kelola.php" class="btn btn-orange">
            <i class="bi bi-plus-lg me-1"></i> Tambah Titik Baru
        </a>
    </div>

    <!-- Form Filter Data -->
    <form method="GET" class="card-dark mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1" style="color: #CBD5E1;">Filter Kategori</label>
                <select name="kategori" class="form-select form-select-sm form-select-dark">
                    <option value="">Semua Kategori</option>
                    <option value="Titik Rawan Luapan" <?= $filterKategori == 'Titik Rawan Luapan' ? 'selected' : '' ?>>Titik Rawan Luapan</option>
                    <option value="Pos Pantau Tinggi Air" <?= $filterKategori == 'Pos Pantau Tinggi Air' ? 'selected' : '' ?>>Pos Pantau Tinggi Air</option>
                    <option value="Titik Kumpul Evakuasi" <?= $filterKategori == 'Titik Kumpul Evakuasi' ? 'selected' : '' ?>>Titik Kumpul Evakuasi</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold mb-1" style="color: #CBD5E1;">Filter Segmen Sungai</label>
                <select name="segmen" class="form-select form-select-sm form-select-dark">
                    <option value="">Semua Segmen</option>
                    <option value="Hulu (Kali Boyong)" <?= $filterSegmen == 'Hulu (Kali Boyong)' ? 'selected' : '' ?>>Hulu (Kali Boyong)</option>
                    <option value="Tengah (Transisi)" <?= $filterSegmen == 'Tengah (Transisi)' ? 'selected' : '' ?>>Tengah (Transisi)</option>
                    <option value="Hilir (Kali Code)" <?= $filterSegmen == 'Hilir (Kali Code)' ? 'selected' : '' ?>>Hilir (Kali Code)</option>
                </select>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-orange btn-sm">Terapkan Filter</button>
                <a href="tabel.php" class="btn btn-ghost btn-sm">Reset</a>
            </div>
        </div>
    </form>

    <!-- Tabel Data Titik Mitigasi -->
    <div class="card-dark p-0 overflow-hidden mb-4">
        <div class="table-responsive">
            <table class="table table-dark-custom table-hover align-middle mb-0">
                <thead>
                    <tr class="text-center text-nowrap">
                        <th>Kode</th>
                        <th class="text-start">Nama Lokasi</th>
                        <th>Kategori</th>
                        <th>Segmen</th>
                        <th>Keterangan / TMA</th>
                        <th>Status</th>
                        <th>Koordinat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result && mysqli_num_rows($result) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($result)): ?>
                            <?php
                                $badgeStyle = 'background: rgba(16,185,129,0.18); color: #6EE7B7; border: 1px solid rgba(16,185,129,0.35);';
                                if ($row['status_siaga'] === 'Waspada') {
                                    $badgeStyle = 'background: rgba(245,158,11,0.18); color: #FCD34D; border: 1px solid rgba(245,158,11,0.35);';
                                } elseif ($row['status_siaga'] === 'Siaga') {
                                    $badgeStyle = 'background: rgba(239,68,68,0.18); color: #FCA5A5; border: 1px solid rgba(239,68,68,0.35);';
                                }
                            ?>
                            <tr>
                                <td class="text-center text-nowrap">
                                    <span class="kode-badge"><?= htmlspecialchars($row['kode_titik']) ?></span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-white"><?= htmlspecialchars($row['nama_lokasi']) ?></div>
                                    <?php if (!empty($row['keterangan'] ?? '')): ?>
                                        <small style="color: #94A3B8; font-size: 0.75rem;"><?= htmlspecialchars($row['keterangan']) ?></small>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center" style="color: #CBD5E1;"><?= htmlspecialchars($row['kategori']) ?></td>
                                <td class="text-center" style="color: #CBD5E1;"><?= htmlspecialchars($row['segmen_sungai']) ?></td>
                                <td class="text-center text-white"><?= htmlspecialchars($row['kapasitas_atau_tma']) ?></td>
                                <td class="text-center text-nowrap">
                                    <span class="badge rounded-pill px-2 py-1" style="<?= $badgeStyle ?>">
                                        <?= htmlspecialchars($row['status_siaga']) ?>
                                    </span>
                                </td>
                                <td class="text-center text-nowrap" style="color: #94A3B8; font-size: 0.78rem;">
                                    <?= $row['latitude'] ?>, <?= $row['longitude'] ?>
                                </td>
                                <td class="text-center text-nowrap">
                                    <a href="kelola.php?edit=<?= $row['id'] ?>" class="btn btn-sm fw-semibold me-1" style="background: rgba(245,158,11,0.18); color: #FCD34D; border: 1px solid rgba(245,158,11,0.35); border-radius: 8px; font-size: 0.76rem;">
                                        <i class="bi bi-pencil-square"></i> Edit
                                    </a>
                                    <a href="kelola.php?hapus=<?= $row['id'] ?>" class="btn btn-sm fw-semibold" style="background: rgba(239,68,68,0.18); color: #FCA5A5; border: 1px solid rgba(239,68,68,0.35); border-radius: 8px; font-size: 0.76rem;" onclick="return confirm('Hapus titik ini?')">
                                        <i class="bi bi-trash"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="text-center py-4" style="color: #94A3B8;">
                                Tidak ada data titik mitigasi yang sesuai filter.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="py-2 mb-3 d-flex flex-wrap justify-content-between small" style="color: #64748B; border-top: 1px solid var(--border-dark);">
        <span>SIM-BANSUNGAI Yogyakarta &bull; Pemrograman Geospasial Web (PGWEB)</span>
        <span>D4 Sistem Informasi Geografis SV UGM</span>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>