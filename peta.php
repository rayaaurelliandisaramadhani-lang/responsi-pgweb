<?php
include 'koneksi.php';

$query = mysqli_query($conn, "SELECT * FROM titik_mitigasi_sungai ORDER BY id ASC");
$titikData = [];
if ($query) {
    while ($row = mysqli_fetch_assoc($query)) {
        $titikData[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM-BANSUNGAI Yogyakarta | Peta Interaktif</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Leaflet CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <!-- Plugin 1: Fullscreen -->
    <link rel="stylesheet" href="https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/leaflet.fullscreen.css" />
    <!-- Plugin 2: MiniMap -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet-minimap/3.6.1/Control.MiniMap.min.css" />
    <!-- Plugin 3: Measure -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-measure/dist/leaflet-measure.css" />
    <!-- Plugin 4: Leaflet Search -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet-search@3.0.9/dist/leaflet-search.min.css" />
    <style>
        :root {
            --bg-dark: #0B1120;
            --card-dark: #131C2E;
            --card-soft: #0F172A;
            --border-dark: rgba(148, 163, 184, 0.16);
            --orange: #F97316;
            --cyan: #06B6D4;
            --text-main: #F8FAFC;
            --text-muted: #94A3B8;
        }
        * { box-sizing: border-box; }
        body {
            background-color: var(--bg-dark);
            color: var(--text-main);
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            margin: 0;
            height: 100vh;
            display: flex;
            flex-direction: column;
            overflow: hidden;
        }
        /* Floating Pill Navbar */
        .nav-wrap {
            padding: 0.65rem 1rem 0.5rem;
            background: var(--bg-dark);
            flex-shrink: 0;
        }
        .top-pill-nav {
            background: rgba(19, 28, 46, 0.92);
            backdrop-filter: blur(12px);
            border: 1px solid var(--border-dark);
            border-radius: 999px;
            padding: 0.4rem 0.6rem 0.4rem 1.1rem;
        }
        .nav-pill-link {
            color: var(--text-muted);
            text-decoration: none;
            font-size: 0.84rem;
            font-weight: 600;
            padding: 0.38rem 0.95rem;
            border-radius: 999px;
            transition: all 0.2s;
        }
        .nav-pill-link:hover { color: #fff; background: rgba(255,255,255,0.06); }
        .nav-pill-link.active { background: var(--orange); color: #0B1120; }

        /* Workspace Split */
        .map-workspace {
            display: flex;
            flex: 1;
            gap: 0.85rem;
            padding: 0 1rem 0.85rem;
            min-height: 0;
        }
        /* Sidebar Kontrol Gelap */
        .map-sidebar {
            width: 315px;
            flex-shrink: 0;
            background: var(--card-dark);
            border: 1px solid var(--border-dark);
            border-radius: 18px;
            padding: 1rem 1.1rem;
            overflow-y: auto;
            color: var(--text-main);
        }
        .map-sidebar::-webkit-scrollbar { width: 5px; }
        .map-sidebar::-webkit-scrollbar-thumb { background: rgba(148,163,184,0.25); border-radius: 10px; }

        .sidebar-section-title {
            font-size: 0.69rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            color: var(--cyan);
            margin-bottom: 0.5rem;
        }
        .btn-orange {
            background: var(--orange);
            color: #0B1120;
            font-weight: 700;
            border: none;
        }
        .btn-orange:hover { background: #FB923C; color: #0B1120; }

        .btn-segmen {
            background: rgba(11, 17, 32, 0.7);
            color: #CBD5E1;
            border: 1px solid var(--border-dark);
            font-size: 0.78rem;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.2s;
        }
        .btn-segmen:hover {
            background: rgba(249, 115, 22, 0.16);
            border-color: var(--orange);
            color: #FDBA74;
        }

        .form-select-dark {
            background-color: var(--bg-dark);
            color: var(--text-main);
            border: 1px solid var(--border-dark);
            border-radius: 10px;
            font-size: 0.82rem;
        }
        .form-select-dark:focus {
            background-color: var(--bg-dark);
            color: #fff;
            border-color: var(--orange);
            box-shadow: 0 0 0 0.2rem rgba(249, 115, 22, 0.2);
        }

        .form-check-input {
            background-color: #1E293B;
            border-color: rgba(148, 163, 184, 0.35);
            cursor: pointer;
        }
        .form-check-input:checked {
            background-color: var(--orange);
            border-color: var(--orange);
        }
        .form-check-label { color: #E2E8F0; cursor: pointer; }

        .legend-box-line {
            display: inline-block;
            width: 18px;
            height: 8px;
            border-radius: 3px;
            margin-right: 6px;
            vertical-align: middle;
        }
        .legend-dot {
            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 6px;
            vertical-align: middle;
        }
        .info-box-dark {
            background: rgba(6, 182, 212, 0.08);
            border: 1px solid rgba(6, 182, 212, 0.22);
            border-radius: 10px;
            padding: 0.65rem 0.75rem;
            color: #BAE6FD;
            font-size: 0.74rem;
            line-height: 1.45;
        }

        /* Kanvas Peta */
        .map-canvas-wrap {
            flex: 1;
            min-width: 0;
            border-radius: 18px;
            overflow: hidden;
            border: 1px solid var(--border-dark);
            box-shadow: 0 12px 32px rgba(0, 0, 0, 0.35);
        }
        #map {
            width: 100%;
            height: 100%;
        }

        /* Responsive Mobile */
        @media (max-width: 900px) {
            body { overflow: auto; height: auto; }
            .map-workspace { flex-direction: column; }
            .map-sidebar { width: 100%; max-height: 420px; }
            .map-canvas-wrap { height: 520px; }
        }
    </style>
</head>
<body>

<!-- Floating Pill Navbar (Senada dengan index.php) -->
<div class="nav-wrap">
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
            <a href="peta.php" class="nav-pill-link active">Peta Interaktif</a>
            <a href="tabel.php" class="nav-pill-link">Data Mitigasi</a>
            <a href="kelola.php" class="nav-pill-link">Kelola Data</a>
        </div>
    </nav>
</div>

<div class="map-workspace">
    <!-- Panel Kontrol Sisi Kiri -->
    <aside class="map-sidebar">
        <div class="d-flex justify-content-between align-items-center mb-3 pb-2" style="border-bottom: 1px solid var(--border-dark);">
            <div>
                <h6 class="fw-bold mb-0 text-white">Kontrol &amp; Legenda Peta</h6>
                <small style="font-size: 0.75rem; color: var(--text-muted);">Koridor Boyong &ndash; Code</small>
            </div>
            <a href="kelola.php" class="btn btn-orange btn-sm rounded-3 px-2 py-1" title="Tambah Titik Baru">
                <i class="bi bi-plus-lg"></i> Titik
            </a>
        </div>

        <!-- Navigasi Cepat Segmen -->
        <div class="mb-3">
            <div class="sidebar-section-title">Fokus Wilayah Segmen</div>
            <div class="row g-1">
                <div class="col-6">
                    <button type="button" class="btn btn-segmen btn-sm w-100" onclick="fokusWilayah('semua')">Semua Koridor</button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-segmen btn-sm w-100" onclick="fokusWilayah('hulu')">Hulu (Boyong)</button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-segmen btn-sm w-100" onclick="fokusWilayah('tengah')">Tengah (Transisi)</button>
                </div>
                <div class="col-6">
                    <button type="button" class="btn btn-segmen btn-sm w-100" onclick="fokusWilayah('hilir')">Hilir (Code)</button>
                </div>
            </div>
        </div>

        <!-- Pilihan Basemap -->
        <div class="mb-3">
            <div class="sidebar-section-title">Peta Dasar (Basemap)</div>
            <select id="selectBasemap" class="form-select form-select-sm form-select-dark" onchange="gantiBasemap(this.value)">
                <option value="osm" selected>OpenStreetMap (Jalan &amp; Bangunan)</option>
                <option value="esri">Citra Satelit (Esri World Imagery)</option>
                <option value="esriLight">Light Gray Canvas (Esri)</option>
                <option value="esriDark">Dark Canvas (Esri)</option>
            </select>
        </div>

        <!-- Layer WMS GeoServer (Klasifikasi Zona) -->
        <div class="mb-3">
            <div class="sidebar-section-title">Klasifikasi Zona Kerawanan (WMS)</div>
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="chkSungai" checked onchange="toggleWms(wmsSungai, this.checked)">
                <label class="form-check-label small" for="chkSungai">
                    <span class="legend-box-line" style="background:#38bdf8; height:4px;"></span>Alur Sungai Boyong &ndash; Code
                </label>
            </div>
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="chkBuf25" checked onchange="toggleWms(wmsBuffer25, this.checked)">
                <label class="form-check-label small" for="chkBuf25">
                    <span class="legend-box-line" style="background:#ef4444;"></span><strong>Zona Inti (0&ndash;25 m)</strong>
                    <span class="d-block" style="font-size: 0.71rem; margin-left: 24px; color: var(--text-muted);">Kerawanan Tinggi / Sempadan</span>
                </label>
            </div>
            <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" id="chkBuf75" checked onchange="toggleWms(wmsBuffer75, this.checked)">
                <label class="form-check-label small" for="chkBuf75">
                    <span class="legend-box-line" style="background:#f97316;"></span><strong>Zona Siaga (25&ndash;75 m)</strong>
                    <span class="d-block" style="font-size: 0.71rem; margin-left: 24px; color: var(--text-muted);">Kerawanan Sedang / Bantaran</span>
                </label>
            </div>
            <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" id="chkBuf150" checked onchange="toggleWms(wmsBuffer150, this.checked)">
                <label class="form-check-label small" for="chkBuf150">
                    <span class="legend-box-line" style="background:#eab308;"></span><strong>Zona Waspada (75&ndash;150 m)</strong>
                    <span class="d-block" style="font-size: 0.71rem; margin-left: 24px; color: var(--text-muted);">Penyangga &amp; Jalur Evakuasi</span>
                </label>
            </div>
        </div>

        <!-- Filter Titik Mitigasi -->
        <div class="mb-3">
            <div class="sidebar-section-title">Titik Mitigasi &amp; Pemantauan</div>
            <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" id="chkRawan" checked onchange="renderTitik()">
                <label class="form-check-label small" for="chkRawan">
                    <span class="legend-dot" style="background:#dc2626;"></span>Titik Rawan Luapan
                </label>
            </div>
            <div class="form-check mb-1">
                <input class="form-check-input" type="checkbox" id="chkPos" checked onchange="renderTitik()">
                <label class="form-check-label small" for="chkPos">
                    <span class="legend-dot" style="background:#38bdf8;"></span>Pos Pantau Tinggi Air
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" id="chkEvak" checked onchange="renderTitik()">
                <label class="form-check-label small" for="chkEvak">
                    <span class="legend-dot" style="background:#22c55e;"></span>Titik Kumpul Evakuasi
                </label>
            </div>
        </div>

        <div class="info-box-dark">
            <i class="bi bi-info-circle me-1"></i> Klik titik pada peta untuk melihat detail status siaga, atau gunakan ikon kaca pembesar &amp; penggaris di sudut kiri atas peta.
        </div>
    </aside>

    <!-- Kanvas Peta Utama -->
    <div class="map-canvas-wrap">
        <div id="map"></div>
    </div>
</div>

<!-- Leaflet & Plugins JS -->
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://api.mapbox.com/mapbox.js/plugins/leaflet-fullscreen/v1.0.1/Leaflet.fullscreen.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-minimap/3.6.1/Control.MiniMap.min.js"></script>
<script src="https://unpkg.com/leaflet-measure/dist/leaflet-measure.js"></script>
<script src="https://unpkg.com/leaflet-search@3.0.9/dist/leaflet-search.min.js"></script>

<script>
    // 1. Inisialisasi Peta
    var map = L.map('map', {
        center: [-7.7350, 110.3850],
        zoom: 12,
        fullscreenControl: true
    });

    // 2. Pilihan Basemap (Semua GRATIS tanpa API Key)
   var basemaps = {
        osm: L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; OpenStreetMap'
        }),
        esri: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 19,
            attribution: 'Tiles &copy; Esri'
        }),
        esriLight: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Light_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 16,
            attribution: 'Tiles &copy; Esri'
        }),
        esriDark: L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/Canvas/World_Dark_Gray_Base/MapServer/tile/{z}/{y}/{x}', {
            maxZoom: 16,
            attribution: 'Tiles &copy; Esri'
        })
    };
    var currentBasemap = basemaps.osm.addTo(map);
    
    // 3. Layer WMS dari GeoServer (Workspace: responsi_pgweb)
    var geoserverUrl = "http://localhost:8080/geoserver/responsi_pgweb/wms";

    var wmsBuffer150 = L.tileLayer.wms(geoserverUrl, {
        layers: 'responsi_pgweb:buffer_150m',
        format: 'image/png',
        transparent: true,
        version: '1.1.0',
        opacity: 0.45
    }).addTo(map);

    var wmsBuffer75 = L.tileLayer.wms(geoserverUrl, {
        layers: 'responsi_pgweb:buffer_75m',
        format: 'image/png',
        transparent: true,
        version: '1.1.0',
        opacity: 0.55
    }).addTo(map);

    var wmsBuffer25 = L.tileLayer.wms(geoserverUrl, {
        layers: 'responsi_pgweb:buffer_25m',
        format: 'image/png',
        transparent: true,
        version: '1.1.0',
        opacity: 0.70
    }).addTo(map);

    var wmsSungai = L.tileLayer.wms(geoserverUrl, {
        layers: 'responsi_pgweb:sungai_boyong_code',
        format: 'image/png',
        transparent: true,
        version: '1.1.0'
    }).addTo(map);

    function toggleWms(layerObj, tampil) {
        if (tampil) {
            if (!map.hasLayer(layerObj)) map.addLayer(layerObj);
        } else {
            if (map.hasLayer(layerObj)) map.removeLayer(layerObj);
        }
    }

    // 4. Data Titik Mitigasi dari MySQL
    var dataTitik = <?= json_encode($titikData, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP); ?>;
    var layerTitik = L.layerGroup().addTo(map);

    function getMarkerColor(kategori) {
        if (kategori === 'Titik Rawan Luapan') return '#dc2626';
        if (kategori === 'Pos Pantau Tinggi Air') return '#38bdf8';
        return '#22c55e';
    }

    function getStatusBadge(status) {
        if (status === 'Siaga') return 'bg-danger';
        if (status === 'Waspada') return 'bg-warning text-dark';
        return 'bg-success';
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function renderTitik() {
        layerTitik.clearLayers();
        var showRawan = document.getElementById('chkRawan').checked;
        var showPos   = document.getElementById('chkPos').checked;
        var showEvak  = document.getElementById('chkEvak').checked;

        dataTitik.forEach(function(item) {
            if (item.kategori === 'Titik Rawan Luapan' && !showRawan) return;
            if (item.kategori === 'Pos Pantau Tinggi Air' && !showPos) return;
            if (item.kategori === 'Titik Kumpul Evakuasi' && !showEvak) return;

            var lat = parseFloat(item.latitude);
            var lng = parseFloat(item.longitude);
            if (isNaN(lat) || isNaN(lng)) return;

            var warna = getMarkerColor(item.kategori);

            var marker = L.circleMarker([lat, lng], {
                radius: 8,
                fillColor: warna,
                color: '#ffffff',
                weight: 2.5,
                opacity: 1,
                fillOpacity: 0.95,
                title: item.nama_lokasi
            });

            var popupHtml = `
                <div style="min-width:230px;">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-dark">${escapeHtml(item.kode_titik)}</span>
                        <span class="badge ${getStatusBadge(item.status_siaga)}">${escapeHtml(item.status_siaga)}</span>
                    </div>
                    <h6 class="fw-bold mb-1">${escapeHtml(item.nama_lokasi)}</h6>
                    <table class="table table-sm table-borderless mb-1" style="font-size:12px;">
                        <tr><td class="text-muted p-0" width="34%">Kategori</td><td class="p-0">: <strong>${escapeHtml(item.kategori)}</strong></td></tr>
                        <tr><td class="text-muted p-0">Segmen</td><td class="p-0">: ${escapeHtml(item.segmen_sungai)}</td></tr>
                        <tr><td class="text-muted p-0">Info Teknis</td><td class="p-0">: ${escapeHtml(item.kapasitas_atau_tma)}</td></tr>
                    </table>
                    <small class="text-muted d-block border-top pt-1">${escapeHtml(item.keterangan)}</small>
                </div>
            `;

            marker.bindPopup(popupHtml);
            layerTitik.addLayer(marker);
        });
    }
    renderTitik();

    // 5. Navigasi Cepat Segmen
    function fokusWilayah(segmen) {
        if (segmen === 'hulu') map.flyTo([-7.6550, 110.4080], 13);
        else if (segmen === 'tengah') map.flyTo([-7.7250, 110.3840], 13);
        else if (segmen === 'hilir') map.flyTo([-7.7920, 110.3690], 14);
        else map.flyTo([-7.7350, 110.3850], 12);
    }

    // 6. Skala & 4 Plugin Leaflet
    L.control.scale({ imperial: false, position: 'bottomleft' }).addTo(map);

   var osmMini = new L.TileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { minZoom: 0, maxZoom: 13 });
    new L.Control.MiniMap(osmMini, { toggleDisplay: true, minimized: true, position: 'bottomright' }).addTo(map);

    var measureControl = new L.Control.Measure({
        position: 'topleft',
        primaryLengthUnit: 'meters',
        secondaryLengthUnit: 'kilometers',
        primaryAreaUnit: 'sqmeters',
        activeColor: '#F97316',
        completedColor: '#06B6D4'
    });
    measureControl.addTo(map);

    var searchControl = new L.Control.Search({
        layer: layerTitik,
        propertyName: 'title',
        marker: false,
        textPlaceholder: 'Cari titik mitigasi...',
        moveToLocation: function(latlng, title, map) {
            map.setView(latlng, 16);
        }
    });
    searchControl.on('search:locationfound', function(e) {
        if (e.layer._popup) e.layer.openPopup();
    });
    map.addControl(searchControl);
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>