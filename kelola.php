<?php
include 'koneksi.php';

if (isset($_GET['hapus'])) {
    $idHapus = (int) $_GET['hapus'];
    mysqli_query($conn, "DELETE FROM titik_mitigasi_sungai WHERE id = $idHapus");
    header("Location: tabel.php");
    exit;
}

$editMode = false;
$dataEdit = [
    'id' => '',
    'kode_titik' => '',
    'nama_lokasi' => '',
    'kategori' => 'Titik Rawan Luapan',
    'segmen_sungai' => 'Hulu (Kali Boyong)',
    'kapasitas_atau_tma' => '',
    'status_siaga' => 'Normal',
    'latitude' => '-7.7450000',
    'longitude' => '110.3820000',
    'keterangan' => ''
];

if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $qEdit  = mysqli_query($conn, "SELECT * FROM titik_mitigasi_sungai WHERE id = $idEdit");
    if ($row = mysqli_fetch_assoc($qEdit)) {
        $editMode = true;
        $dataEdit = $row;
    }
}

$pesanError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id          = (int) $_POST['id'];
    $kode        = mysqli_real_escape_string($conn, trim($_POST['kode_titik']));
    $nama        = mysqli_real_escape_string($conn, trim($_POST['nama_lokasi']));
    $kategori    = mysqli_real_escape_string($conn, $_POST['kategori']);
    $segmen      = mysqli_real_escape_string($conn, $_POST['segmen_sungai']);
    $kapasitas   = mysqli_real_escape_string($conn, trim($_POST['kapasitas_atau_tma']));
    $status      = mysqli_real_escape_string($conn, $_POST['status_siaga']);
    $lat         = (float) $_POST['latitude'];
    $lng         = (float) $_POST['longitude'];
    $keterangan  = mysqli_real_escape_string($conn, trim($_POST['keterangan']));

    if ($id > 0) {
        $querySimpan = "UPDATE titik_mitigasi_sungai SET 
            kode_titik='$kode', nama_lokasi='$nama', kategori='$kategori', 
            segmen_sungai='$segmen', kapasitas_atau_tma='$kapasitas', 
            status_siaga='$status', latitude=$lat, longitude=$lng, keterangan='$keterangan' 
            WHERE id=$id";
    } else {
        $querySimpan = "INSERT INTO titik_mitigasi_sungai 
            (kode_titik, nama_lokasi, kategori, segmen_sungai, kapasitas_atau_tma, status_siaga, latitude, longitude, keterangan) 
            VALUES ('$kode', '$nama', '$kategori', '$segmen', '$kapasitas', '$status', $lat, $lng, '$keterangan')";
    }

    if (mysqli_query($conn, $querySimpan)) {
        header("Location: tabel.php");
        exit;
    } else {
        $pesanError = "Gagal menyimpan data: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-BANSUNGAI Yogyakarta | Kelola Data</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <style>
        :root {
            --bg-dark: #0B1120;
            --card-dark: #131C2E;
            --border-dark: rgba(148, 163, 184, 0.16);
            --orange: #F97316;
            --cyan: #06B6D4;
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
            padding: 1.35rem 1.5rem;
        }

        /* Form Dark */
        .form-label {
            color: #CBD5E1;
            font-size: 0.8rem;
            font-weight: 600;
            margin-bottom: 0.35rem;
        }
        .form-control-dark, .form-select-dark {
            background-color: var(--bg-dark);
            color: #F8FAFC;
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            font-size: 0.86rem;
            padding: 0.5rem 0.75rem;
        }
        .form-control-dark::placeholder { color: #64748B; }
        .form-control-dark:focus, .form-select-dark:focus {
            background-color: var(--bg-dark);
            color: #FFFFFF;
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
            padding: 0.5rem 1.25rem;
            font-size: 0.86rem;
        }
        .btn-orange:hover { background: #FB923C; color: #0B1120; }

        .btn-ghost {
            background: rgba(255,255,255,0.05);
            color: #E2E8F0;
            font-weight: 600;
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            padding: 0.5rem 1.1rem;
            font-size: 0.86rem;
        }
        .btn-ghost:hover { background: rgba(255,255,255,0.1); color: #fff; }

        /* Map Picker Frame */
        #mapPicker {
            height: 410px;
            border-radius: 14px;
            border: 1px solid var(--border-dark);
            overflow: hidden;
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
            <a href="tabel.php" class="nav-pill-link">Data Mitigasi</a>
            <a href="kelola.php" class="nav-pill-link active">Kelola Data</a>
        </div>
    </nav>

    <!-- Header -->
    <div class="mb-3">
        <h3 class="fw-bold mb-1 text-white" style="letter-spacing: -0.3px;">
            <?= $editMode ? 'Edit Titik Mitigasi Sungai' : 'Tambah Titik Mitigasi Sungai' ?>
        </h3>
        <p class="small mb-0" style="color: #94A3B8;">
            Klik pada peta di sebelah kanan atau geser pin marker untuk mengambil koordinat Latitude dan Longitude secara otomatis.
        </p>
    </div>

    <?php if ($pesanError): ?>
        <div class="alert alert-danger border-0 rounded-3" style="background: rgba(239,68,68,0.18); color: #FCA5A5;">
            <?= htmlspecialchars($pesanError) ?>
        </div>
    <?php endif; ?>

    <div class="row g-3 mb-4">
        <div class="col-lg-6">
            <form method="POST" class="card-dark h-100">
                <input type="hidden" name="id" value="<?= $dataEdit['id'] ?>">

                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Kode Titik</label>
                        <input type="text" name="kode_titik" class="form-control form-control-sm form-control-dark" placeholder="Contoh: RL-04" value="<?= htmlspecialchars($dataEdit['kode_titik']) ?>" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Nama Lokasi</label>
                        <input type="text" name="nama_lokasi" class="form-control form-control-sm form-control-dark" placeholder="Nama lokasi atau jembatan" value="<?= htmlspecialchars($dataEdit['nama_lokasi']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kategori</label>
                        <select name="kategori" class="form-select form-select-sm form-select-dark" required>
                            <option value="Titik Rawan Luapan" <?= $dataEdit['kategori'] == 'Titik Rawan Luapan' ? 'selected' : '' ?>>Titik Rawan Luapan</option>
                            <option value="Pos Pantau Tinggi Air" <?= $dataEdit['kategori'] == 'Pos Pantau Tinggi Air' ? 'selected' : '' ?>>Pos Pantau Tinggi Air</option>
                            <option value="Titik Kumpul Evakuasi" <?= $dataEdit['kategori'] == 'Titik Kumpul Evakuasi' ? 'selected' : '' ?>>Titik Kumpul Evakuasi</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Segmen Sungai</label>
                        <select name="segmen_sungai" class="form-select form-select-sm form-select-dark" required>
                            <option value="Hulu (Kali Boyong)" <?= $dataEdit['segmen_sungai'] == 'Hulu (Kali Boyong)' ? 'selected' : '' ?>>Hulu (Kali Boyong)</option>
                            <option value="Tengah (Transisi)" <?= $dataEdit['segmen_sungai'] == 'Tengah (Transisi)' ? 'selected' : '' ?>>Tengah (Transisi)</option>
                            <option value="Hilir (Kali Code)" <?= $dataEdit['segmen_sungai'] == 'Hilir (Kali Code)' ? 'selected' : '' ?>>Hilir (Kali Code)</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Kapasitas / Tinggi Muka Air</label>
                        <input type="text" name="kapasitas_atau_tma" class="form-control form-control-sm form-control-dark" placeholder="Misal: TMA 120 cm / 300 Jiwa" value="<?= htmlspecialchars($dataEdit['kapasitas_atau_tma']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Status Siaga</label>
                        <select name="status_siaga" class="form-select form-select-sm form-select-dark" required>
                            <option value="Normal" <?= $dataEdit['status_siaga'] == 'Normal' ? 'selected' : '' ?>>Normal</option>
                            <option value="Waspada" <?= $dataEdit['status_siaga'] == 'Waspada' ? 'selected' : '' ?>>Waspada</option>
                            <option value="Siaga" <?= $dataEdit['status_siaga'] == 'Siaga' ? 'selected' : '' ?>>Siaga</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Latitude</label>
                        <input type="text" id="inputLat" name="latitude" class="form-control form-control-sm form-control-dark" value="<?= htmlspecialchars($dataEdit['latitude']) ?>" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Longitude</label>
                        <input type="text" id="inputLng" name="longitude" class="form-control form-control-sm form-control-dark" value="<?= htmlspecialchars($dataEdit['longitude']) ?>" required>
                    </div>

                    <div class="col-12">
                        <label class="form-label">Keterangan Tambahan</label>
                        <textarea name="keterangan" class="form-control form-control-sm form-control-dark" rows="2" placeholder="Catatan kondisi lapangan..."><?= htmlspecialchars($dataEdit['keterangan']) ?></textarea>
                    </div>

                    <div class="col-12 pt-2 d-flex gap-2">
                        <button type="submit" class="btn btn-orange">
                            <i class="bi bi-check2-circle me-1"></i> <?= $editMode ? 'Simpan Perubahan' : 'Simpan Titik Baru' ?>
                        </button>
                        <a href="tabel.php" class="btn btn-ghost">Batal</a>
                    </div>
                </div>
            </form>
        </div>

        <div class="col-lg-6">
            <div class="card-dark h-100 d-flex flex-column">
                <div class="small fw-semibold mb-2 d-flex align-items-center gap-1" style="color: var(--cyan);">
                    <i class="bi bi-pin-map"></i> Pilih Koordinat via Peta (Klik Lokasi)
                </div>
                <div id="mapPicker" class="flex-grow-1"></div>
            </div>
        </div>
    </div>

    <footer class="py-2 mb-3 d-flex flex-wrap justify-content-between small" style="color: #64748B; border-top: 1px solid var(--border-dark);">
        <span>SIM-BANSUNGAI Yogyakarta &bull; Pemrograman Geospasial Web (PGWEB)</span>
        <span>D4 Sistem Informasi Geografis SV UGM</span>
    </footer>
</div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    var initLat = parseFloat(document.getElementById('inputLat').value) || -7.7450;
    var initLng = parseFloat(document.getElementById('inputLng').value) || 110.3820;

    var mapPicker = L.map('mapPicker').setView([initLat, initLng], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap'
    }).addTo(mapPicker);

    var marker = L.marker([initLat, initLng], { draggable: true }).addTo(mapPicker);

    function updateInputs(lat, lng) {
        document.getElementById('inputLat').value = lat.toFixed(7);
        document.getElementById('inputLng').value = lng.toFixed(7);
    }

    mapPicker.on('click', function(e) {
        marker.setLatLng(e.latlng);
        updateInputs(e.latlng.lat, e.latlng.lng);
    });

    marker.on('dragend', function(e) {
        var pos = marker.getLatLng();
        updateInputs(pos.lat, pos.lng);
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>