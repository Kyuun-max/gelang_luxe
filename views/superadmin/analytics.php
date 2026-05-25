<?php
// File: views/superadmin/analytics.php
include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'header.php';
?>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.css"/>
<script src="https://cdn.jsdelivr.net/npm/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
/* ── Layouting Dashboard ── */
.analytics-wrap { padding: 1.5rem 0 3rem; background-color: #f8f9fa; }
.section-title  { font-size: 1rem; font-weight: 700; color: #d63384; margin-bottom: 1.25rem; border-bottom: 2px solid #f1f1f1; padding-bottom: 0.5rem; }

/* ── Modern Summary Cards ── */
.stat-card {
    border: none; border-radius: 14px;
    box-shadow: 0 4px 18px rgba(214,51,132,.06);
    transition: transform .25s, box-shadow .25s;
    background: #fff;
}
.stat-card:hover { transform: translateY(-4px); box-shadow: 0 8px 24px rgba(214,51,132,.12); }
.stat-icon {
    width: 48px; height: 48px; border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.3rem;
}
.bg-pink-soft   { background:#fff0f5; color:#d63384; }
.bg-purple-soft { background:#f3e5f5; color:#9c27b0; }
.bg-green-soft  { background:#e8f5e9; color:#2e7d32; }
.bg-blue-soft   { background:#e3f2fd; color:#1565c0; }

/* ── Chart Container Panels ── */
.chart-card {
    border: none; border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,.04);
    padding: 1.5rem;
    background: #fff;
    margin-bottom: 1.5rem;
}
.chart-box { position: relative; height: 290px; width: 100%; }

/* ── Map Component ── */
#sales-map { height: 380px; border-radius: 12px; border: 1px solid #e3e6f0; z-index: 1; }

/* ── Pipeline ETL Management Panel ── */
.etl-panel {
    background: #fff; border-radius: 14px;
    box-shadow: 0 4px 18px rgba(0,0,0,.04);
    padding: 1.5rem;
}
.etl-log {
    background:#1e1e2e; color:#a6adc8; font-family:'Courier New', Courier, monospace;
    font-size:.85rem; border-radius:8px; padding:1rem;
    min-height:100px; max-height:200px; overflow-y:auto;
    white-space: pre-wrap; border-left: 4px solid #d63384;
}
#etl-btn { background:#d63384; border:none; color:#fff; border-radius:8px; padding:.55rem 1.4rem; font-weight:600; transition: background 0.2s; }
#etl-btn:hover { background: #c2185b; }
#etl-btn:disabled { opacity:.6; cursor: not-allowed; }
</style>

<div class="container-fluid px-4 analytics-wrap">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1 text-dark">Analytics & Executive BI</h2>
            <p class="text-muted small mb-0">Infrastruktur Data Warehouse Terintegrasi · Skema Bintang (`gelangluxe_dwh`)</p>
        </div>
        <a href="<?= BASE_URL ?>/superadmin/dashboard" class="btn btn-outline-secondary btn-sm px-3 shadow-sm" style="border-radius: 8px;">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>

    <div class="row g-3 mb-4" id="summary-cards">
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-pink-soft me-3"><i class="bi bi-wallet2"></i></div>
                    <div>
                        <div class="text-muted small fw-medium">Total Revenue</div>
                        <div class="fw-bold text-dark" id="stat-revenue">Rp 0</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-purple-soft me-3"><i class="bi bi-cart-check"></i></div>
                    <div>
                        <div class="text-muted small fw-medium">Volume Transaksi</div>
                        <div class="fw-bold text-dark" id="stat-orders">0 Order</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-green-soft me-3"><i class="bi bi-gem"></i></div>
                    <div>
                        <div class="text-muted small fw-medium">Produk Terjual</div>
                        <div class="fw-bold text-dark" id="stat-items">0 Pcs</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card p-3">
                <div class="d-flex align-items-center">
                    <div class="stat-icon bg-blue-soft me-3"><i class="bi bi-person-heart"></i></div>
                    <div>
                        <div class="text-muted small fw-medium">Basis Pelanggan</div>
                        <div class="fw-bold text-dark" id="stat-customers">0 User</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-2">
        <div class="col-lg-7">
            <div class="chart-card">
                <div class="section-title"><i class="bi bi-graph-up-arrow me-2"></i>Analisis Tren Finansial Bulanan</div>
                <div class="chart-box">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-5">
            <div class="chart-card">
                <div class="section-title"><i class="bi bi-pie-chart me-2"></i>Pangsa Pasar per Kategori Produk</div>
                <div class="chart-box d-flex align-items-center justify-content-center">
                    <canvas id="categoryPieChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-2">
        <div class="col-lg-5">
            <div class="chart-card">
                <div class="section-title"><i class="bi bi-credit-card-2-front me-2"></i>Komposisi Aliran Dana Masuk (Gateway)</div>
                <div class="chart-box d-flex align-items-center justify-content-center">
                    <canvas id="paymentDonutChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="chart-card">
                <div class="section-title"><i class="bi bi-trophy me-2"></i>Performa Operasional Top 5 Produk Terlaris</div>
                <div class="chart-box">
                    <canvas id="horizontalBarChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-lg-12">
            <div class="chart-card">
                <div class="section-title"><i class="bi bi-map me-2"></i>Kerapatan Penjualan Pasar Geografis (Indonesia)</div>
                <div class="row g-3">
                    <div class="col-md-7">
                        <div id="sales-map"></div>
                    </div>
                    <div class="col-md-5">
                        <div class="table-responsive" style="max-height: 380px; overflow-y: auto;">
                            <table class="table table-sm table-hover align-middle border text-nowrap mb-0" id="region-table">
                                <thead class="table-light sticky-top">
                                    <tr>
                                        <th class="p-2 small">Kota/Kabupaten</th>
                                        <th class="p-2 small text-center">Order</th>
                                        <th class="p-2 small text-end">Total Omset</th>
                                    </tr>
                                </thead>
                                <tbody class="small" id="region-table-body">
                                    <tr>
                                        <td colspan="3" class="text-center text-muted py-4">Memuat data wilayah...</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-12">
            <div class="etl-panel">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div>
                        <div class="section-title mb-1 border-0 pb-0"><i class="bi bi-cpu me-2"></i>Orkestrasi Manajemen Data (Data Pipeline)</div>
                        <small class="text-muted">Proses otomatisasi penarikan log transaksi operasional menuju skema pergudangan data.</small>
                    </div>
                    <div class="d-flex gap-2">
                        <button id="btnResetDWH" class="btn btn-outline-danger fw-semibold px-3 shadow-sm" style="border-radius: 8px;">
                            <i class="bi bi-trash3-fill me-1"></i> Reset Data Warehouse
                        </button>
                        <button id="etl-btn" onclick="runETL()">
                            <i class="bi bi-lightning-charge-fill me-1"></i> Jalankan Sinkronisasi ETL
                        </button>
                    </div>
                </div>
                <div class="etl-log" id="etl-log">Sistem Siap. Jalankan instruksi ETL untuk memperbarui basis data warehouse secara berkala.</div>
            </div>
        </div>
    </div>

</div>

<script>
// ── Konfigurasi Palet Warna Visualisasi UI ──
const CORE_PALETTE = ['#d63384', '#9c27b0', '#1565c0', '#009688', '#ff9800', '#e91e63', '#4caf50', '#00bcd4'];
const formatRupiah = val => 'Rp ' + Number(val).toLocaleString('id-ID');

// Dictionary Geocoding Internal Kota Besar Indonesia (Mencegah kegagalan pembacaan koordinat spasial murni)
const INDONESIA_GEOCODING = {
    'MAKASSAR': { lat: -5.1477, lng: 119.4327 },
    'SURABAYA': { lat: -7.2575, lng: 112.7521 },
    'BANDUNG': { lat: -6.9175, lng: 107.6191 },
    'JAKARTA': { lat: -6.2088, lng: 106.8456 },
    'DENPASAR': { lat: -8.6705, lng: 115.2126 },
    'MEDAN': { lat: 3.5952, lng: 98.6722 },
    'YOGYAKARTA': { lat: -7.7956, lng: 110.3695 },
    'SEMARANG': { lat: -6.9667, lng: 110.4167 }
};

async function apiFetch(url) {
    const res = await fetch(url);
    if (!res.ok) throw new Error(`HTTP Error: ${res.status}`);
    return res.json();
}

// ── 1. Summary Cards ──
async function renderSummary() {
    try {
        const data = await apiFetch('<?= BASE_URL ?>/analytics/apiSummary');
        document.getElementById('stat-revenue').textContent   = formatRupiah(data.revenue);
        document.getElementById('stat-orders').textContent    = data.orders.toLocaleString('id-ID') + ' Order';
        document.getElementById('stat-items').textContent     = data.items_sold.toLocaleString('id-ID') + ' Pcs';
        document.getElementById('stat-customers').textContent = data.customers.toLocaleString('id-ID') + ' User';
    } catch(e) { console.error("Summary load error:", e); }
}

// ── 2. Line Chart: Tren Finansial ──
// ── 2. Line Chart: Tren Finansial (SINKRON DENGAN REVENUE BACKEND DWH) ──
let instanceLineChart;
async function renderLineChart() {
    try {
        const data = await apiFetch('<?= BASE_URL ?>/analytics/apiRevenueMonthly');
        const ctx = document.getElementById('lineChart').getContext('2d');
        
        if (instanceLineChart) instanceLineChart.destroy();
        instanceLineChart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: data.labels, // Mengambil array labels (misal: ["November 2025", "December 2025"])
                datasets: [
                    {
                        label: 'Gross Revenue (Rp)',
                        data: data.data, // PERBAIKAN UTAMA: Disamakan dengan key 'data' dari Controller
                        borderColor: '#d63384',
                        backgroundColor: 'rgba(214,51,132,0.08)',
                        tension: 0.35,
                        fill: true,
                        yAxisID: 'yAxisRevenue',
                        pointRadius: 4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    yAxisRevenue: {
                        type: 'linear', 
                        position: 'left',
                        ticks: { callback: v => 'Rp ' + (v >= 1000000 ? (v/1000000).toFixed(1) + 'M' : (v/1000).toLocaleString('id-ID') + 'K') },
                        grid: { color: 'rgba(0,0,0,0.03)' }
                    }
                }
            }
        });
    } catch(e) { console.error("Line chart load error:", e); }
}

// ── 3. Pie Chart: Kategori Produk ──
let instancePieChart;
async function renderPieChart() {
    try {
        const data = await apiFetch('<?= BASE_URL ?>/analytics/apiCategoryShare');
        const ctx = document.getElementById('categoryPieChart').getContext('2d');
        
        if (instancePieChart) instancePieChart.destroy();
        instancePieChart = new Chart(ctx, {
            type: 'pie',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.data,
                    backgroundColor: CORE_PALETTE.slice(0, data.labels.length),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'right' } }
            }
        });
    } catch(e) { console.error("Pie chart load error:", e); }
}

// ── 4. Donut Chart: Aliran Pembayaran ──
let instanceDonutChart;
async function renderDonutChart() {
    try {
        const data = await apiFetch('<?= BASE_URL ?>/analytics/apiPaymentShare');
        const ctx = document.getElementById('paymentDonutChart').getContext('2d');
        
        if (instanceDonutChart) instanceDonutChart.destroy();
        instanceDonutChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: data.labels,
                datasets: [{
                    data: data.data,
                    backgroundColor: ['#1565c0', '#ff9800', '#009688', '#795548'].slice(0, data.labels.length),
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom' },
                    tooltip: { callbacks: { label: c => ` ${c.label}: ${formatRupiah(c.parsed)}` } }
                }
            }
        });
    } catch(e) { console.error("Donut chart load error:", e); }
}

// ── 5. Horizontal Bar Chart: Performa Produk (FIXED SKALA KOORDINAT AXIS) ──
let instanceBarChart;
async function renderBarChart() {
    try {
        const data = await apiFetch('<?= BASE_URL ?>/analytics/apiTopProducts');
        const ctx = document.getElementById('horizontalBarChart').getContext('2d');
        
        if (instanceBarChart) instanceBarChart.destroy();
        instanceBarChart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: data.labels,
                datasets: [
                    {
                        label: 'Volume Terjual (Pcs)',
                        data: data.qty,
                        backgroundColor: 'rgba(214,51,132,0.85)',
                        xAxisID: 'x' // Diarahkan ke basis sumbu X default
                    },
                    {
                        label: 'Kontribusi Revenue (Rp)',
                        data: data.revenue,
                        backgroundColor: 'rgba(156,39,176,0.65)',
                        xAxisID: 'x' // Diarahkan ke basis sumbu X default
                    }
                ]
            },
            options: {
                indexAxis: 'y', // Orientasi Horizontal Batang Aktif
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    x: { // Sumbu X bertindak sebagai penampung angka linear nilai produk
                        type: 'linear',
                        position: 'bottom',
                        ticks: { callback: v => v >= 1000000 ? (v/1000000).toFixed(1) + 'M' : v.toLocaleString('id-ID') },
                        grid: { color: 'rgba(0,0,0,0.03)' }
                    },
                    y: { // Sumbu Y otomatis memetakan label teks nama produk secara vertikal
                        grid: { drawOnChartArea: false }
                    }
                }
            }
        });
    } catch(e) { console.error("Horizontal bar chart load error:", e); }
}

// ── 6. Peta Spasial Indonesia & Sinkronisasi Tabel Data ──
let leafletMapInstance;
async function renderSpatialMap() {
    try {
        const regionData = await apiFetch('<?= BASE_URL ?>/analytics/apiSalesByRegion');
        
        // 1. Rendering Sisi Tabel Data Terlebih Dahulu
        const tableBody = document.getElementById('region-table-body');
        if (!regionData || regionData.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="3" class="text-center text-muted py-3">Tidak ada rekaman data lokasi penjualan.</td></tr>`;
            return;
        }
        
        let htmlRows = "";
        regionData.forEach(row => {
            htmlRows += `
                <tr>
                    <td class="p-2 fw-medium text-dark">${row.city} <span class="text-muted d-block style="font-size:10px;">${row.province}</span></td>
                    <td class="p-2 text-center text-secondary">${row.orders}</td>
                    <td class="p-2 text-end fw-bold text-success">${formatRupiah(row.revenue)}</td>
                </tr>
            `;
        });
        tableBody.innerHTML = htmlRows;

        // 2. Inisialisasi Peta Spasial Leaflet Map Engine
        if (!leafletMapInstance) {
            leafletMapInstance = L.map('sales-map').setView([-2.5, 118.0], 5); // Default Koordinat Center Indonesia
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 11
            }).addTo(leafletMapInstance);
        } else {
            // Pembersihan layer penanda marker lama jika fungsi ini dipanggil ulang pasca-ETL
            leafletMapInstance.eachLayer(l => { if (l instanceof L.CircleMarker) leafletMapInstance.removeLayer(l); });
        }

        const maxRevenueValue = Math.max(...regionData.map(r => r.revenue), 1);

        regionData.forEach(p => {
            const cityNameClean = p.city.toUpperCase().replace(/(KABUPATEN|KOTA)\s+/g, '').trim();
            // Fallback koordinat center jika nama daerah tidak terdaftar di geocoding lokal
            const coords = INDONESIA_GEOCODING[cityNameClean] || { lat: -2.5 + (Math.random() - 0.5) * 4, lng: 118.0 + (Math.random() - 0.5) * 6 };
            
            // Perhitungan radius penanda berbasis volume perolehan omset wilayah
            const calculatedRadius = 8 + (p.revenue / maxRevenueValue) * 26;

            L.circleMarker([coords.lat, coords.lng], {
                radius: calculatedRadius,
                color: '#d63384',
                fillColor: '#d63384',
                fillOpacity: 0.6,
                weight: 1.5
            })
            .bindPopup(`
                <div class="p-1" style="font-family:'Segoe UI';">
                    <strong style="color:#d63384; font-size:13px;">${p.city}</strong><br>
                    <span class="text-muted small">${p.province}</span><br><hr class="my-1">
                    <b>Volume Transaksi:</b> ${p.orders} Order<br>
                    <b>Total Omset:</b> <span class="text-success fw-bold">${formatRupiah(p.revenue)}</span>
                </div>
            `)
            .addTo(leafletMapInstance);
        });

    } catch(e) { console.error("Spatial mapping loading error:", e); }
}

// ── 7. Pipeline Eksekusi Data ETL Runner ──
async function runETL() {
    const btn = document.getElementById('etl-btn');
    const log = document.getElementById('etl-log');
    btn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses Pipeline...';
    log.textContent = '[ETL INTERFACE] Melakukan pemanggilan Stored Procedure pada basis data OLTP...\n';

    try {
        const response = await fetch('<?= BASE_URL ?>/analytics/runETL', { method: 'POST' });
        const resJson = await response.json();
        
        log.textContent += resJson.log ?? JSON.stringify(resJson, null, 2);
        log.textContent += '\n[ETL SUCCESS] Seluruh tabel dimensi & fakta berhasil dimuat ulang.\n[SYSTEM] Memperbarui antarmuka dashboard...';

        // Rekalkulasi data grafik asinkronus pasca pipeline ETL selesai dikerjakan
        await Promise.all([
            renderSummary(), renderLineChart(), renderPieChart(),
            renderDonutChart(), renderBarChart(), renderSpatialMap()
        ]);
        log.textContent += '\n[FINISHED] Seluruh komponen grafik visualisasi data sinkron 100%.';
    } catch(e) {
        log.textContent += '\n[PIPELINE CRITICAL ERROR] Gagal mengeksekusi pipeline: ' + e.message;
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<i class="bi bi-lightning-charge-fill me-1"></i> Jalankan Sinkronisasi ETL';
        log.scrollTop = log.scrollHeight; // Auto scroll log terminal ke paling bawah
    }
}

// ── Bootstrapping Aplikasi (Inisialisasi Awal Komponen Dashboard) ──
(async function bootstrapAnalyticsDashboard() {
    await Promise.all([
        renderSummary(),
        renderLineChart(),
        renderPieChart(),
        renderDonutChart(),
        renderBarChart(),
        renderSpatialMap()
    ]);
})();
// ── 8. Fitur Tambahan: Reset Total Data Warehouse ──
document.getElementById('btnResetDWH').addEventListener('click', async function() {
    // Konfirmasi keamanan untuk mencegah klik tidak sengaja
    if (!confirm('Apakah Anda yakin ingin mengosongkan total Data Warehouse? Tindakan ini akan menghapus semua data fakta dan dimensi!')) {
        return;
    }

    const btn = document.getElementById('btnResetDWH');
    const etlBtn = document.getElementById('etl-btn');
    const log = document.getElementById('etl-log');

    // Kunci tombol agar user tidak melakukan spam klik selama proses hapus
    btn.disabled = true;
    etlBtn.disabled = true;
    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mereset DWH...';
    log.textContent = '[SYSTEM] Memulai instruksi pembersihan total skema database Data Warehouse...\n';

    try {
        // Mengirimkan sinyal ke routing dan diteruskan ke AnalyticsController->resetDWH()
        const response = await fetch('<?= BASE_URL ?>/analytics/resetDWH', { method: 'POST' });
        const resJson = await response.json();

        if (resJson.success) {
            log.textContent += resJson.log + '\n';
            log.textContent += '[SYSTEM] Mengosongkan data visualisasi komponen...\n';
            
            // Render ulang semua komponen dashboard agar grafiknya langsung kosong (sinkron)
            await Promise.all([
                renderSummary(), renderLineChart(), renderPieChart(),
                renderDonutChart(), renderBarChart(), renderSpatialMap()
            ]);
            
            log.textContent += '[FINISHED] Data Warehouse bersih total. Grafik kembali ke titik awal (kosong).';
        } else {
            log.textContent += '\n' + resJson.log;
        }
    } catch (e) {
        log.textContent += '\n[CRITICAL ERROR] Gagal menghubungi server backend: ' + e.message;
    } finally {
        // Kembalikan status tombol ke semula
        btn.disabled = false;
        etlBtn.disabled = false;
        btn.innerHTML = '<i class="bi bi-trash3-fill me-1"></i> Reset Data Warehouse';
        log.scrollTop = log.scrollHeight;
    }
});
</script>

<?php include PROJECT_ROOT . DS . 'views' . DS . 'layouts' . DS . 'footer.php'; ?>