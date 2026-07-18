/**
 * Smart QR Gateway - Frontend Logic (app.js)
 */

// -- STATE GLOBAL ---------------------------------------------
let _mainQrScanner = null;   // Instance scanner di modal utama
let _qrLastResult  = null;   // Simpan hasil lookup: { kodeQr, barang }

// -- 1. BUKA MODAL SCANNER ------------------------------------
function bukaModalQrScan(mode) {
    _qrLastResult = null;

    // Update judul & hint sesuai mode
    document.getElementById('qr-modal-title').textContent =
        mode === 'tambah' ? 'Scan QR -> Tambah Barang' : 'Scan QR -> Cari Barang';
    document.getElementById('qr-modal-hint').textContent =
        mode === 'tambah'
            ? 'Jika belum ada, form tambah akan terbuka otomatis.'
            : 'Jika ada di database, barang langsung ditampilkan di tabel.';

    document.getElementById('modal-qr-scan').classList.add('active');
    initMainQrScanner(); // Nyalakan kamera
}

// -- 2. INIT SCANNER KAMERA -----------------------------------
function initMainQrScanner() {
    if (_mainQrScanner) return; // Jangan dobel
    if (typeof Html5QrcodeScanner === 'undefined') {
        alert('Library Html5QrcodeScanner belum termuat!');
        return;
    }
    
    _mainQrScanner = new Html5QrcodeScanner(
        'qr-reader-main',
        { fps: 10, qrbox: { width: 250, height: 250 } },
        false
    );
    
    _mainQrScanner.render(
        async function(decodedText) {      // <- CALLBACK SUKSES
            _mainQrScanner.pause(true);    // Jeda scanning
            tampilQrStatus(decodedText, 'loading');

            // CEK KE API: apakah kode ini sudah ada di database?
            try {
                // Di sistem live, URL ini menunjuk ke /api/barang.php
                // Karena kita menggunakan mock function, panggil apiRequest langsung
                const hasil = await apiRequest(`/barang.php?kode_qr=${encodeURIComponent(decodedText)}`, 'GET');
                
                if (hasil.status === 'success' && hasil.data) {
                    _qrLastResult = { kodeQr: decodedText, barang: hasil.data };
                    tampilQrStatus(decodedText, 'found', hasil.data);
                } else {
                    _qrLastResult = { kodeQr: decodedText, barang: null };
                    tampilQrStatus(decodedText, 'notfound');
                }
            } catch (err) {
                console.error(err);
                _qrLastResult = { kodeQr: decodedText, barang: null };
                tampilQrStatus(decodedText, 'notfound');
            }
        },
        function(error) { 
            // Callback error (terjadi setiap frame jika tidak ada QR) diabaikan
        }
    );
}

// -- 3. TAMPILKAN STATUS HASIL SCAN --------------------------
function tampilQrStatus(kode, state, barang = null) {
    document.getElementById('qr-status-box').style.display = 'block';
    document.getElementById('qr-scanned-text').textContent = kode;

    // Reset semua state
    ['qr-state-loading', 'qr-state-found', 'qr-state-notfound'].forEach(id => {
        document.getElementById(id).style.display = 'none';
    });

    if (state === 'loading') {
        document.getElementById('qr-state-loading').style.display = 'flex';
    } else if (state === 'found' && barang) {
        document.getElementById('qr-found-nama').textContent  = barang.nama_barang;
        document.getElementById('qr-found-harga').textContent = 'Rp ' + parseInt(barang.harga).toLocaleString('id-ID');
        document.getElementById('qr-state-found').style.display = 'block';
    } else { // notfound
        document.getElementById('qr-state-notfound').style.display = 'block';
    }
}

// -- 4. AKSI: Barang DITEMUKAN -> tampilkan di tabel ----------
function eksekusiQrFound() {
    const kode = _qrLastResult && _qrLastResult.kodeQr;
    const searchInput = document.getElementById('input-search');
    if (searchInput && kode) {
        searchInput.value = kode;
        console.log("Pencarian dijalankan untuk: " + kode);
    }

    tutupModalQrScan();
    alert('🔍 Menampilkan barang dengan QR: ' + kode);

    // Optional: highlight or focus the matching row after a short delay
    setTimeout(() => {
        if (!_qrLastResult || !_qrLastResult.barang) return;
        const row = document.getElementById('row-' + _qrLastResult.barang.id);
        if (row) {
            row.classList.add('bg-yellow-50');
            setTimeout(() => row.classList.remove('bg-yellow-50'), 2000);
        }
    }, 300);
}

function bukaModal(mode, barang = null) {
    const modal = document.getElementById('modal-form');
    const form = document.getElementById('form-barang');
    const title = document.getElementById('form-title');
    const inputId = document.getElementById('form-id');

    if (!modal || !form || !title || !inputId) return;

    if (mode === 'edit' && barang) {
        title.textContent = 'Edit Barang';
        inputId.value = barang.id;
        document.getElementById('form-nama').value = barang.nama_barang || '';
        document.getElementById('form-harga').value = barang.harga || 0;
        document.getElementById('form-stok').value = barang.stok || 0;
        document.getElementById('form-kategori').value = barang.kategori || 'Umum';
        document.getElementById('form-kode-qr').value = barang.kode_qr || '';
        document.getElementById('form-latitude').value = barang.latitude || '';
        document.getElementById('form-longitude').value = barang.longitude || '';
    } else {
        title.textContent = 'Tambah Barang Baru';
        inputId.value = '';
        form.reset();
    }

    modal.classList.add('active');
}

function tutupModal() {
    const modal = document.getElementById('modal-form');
    const form = document.getElementById('form-barang');
    if (!modal) return;
    modal.classList.remove('active');
    if (form) form.reset();
}

function clearQrScanner() {
    if (_mainQrScanner) {
        _mainQrScanner.clear().catch(e => console.error(e));
        _mainQrScanner = null;
    }
    const reader = document.getElementById('qr-reader-main');
    if (reader) reader.innerHTML = '';
}

function tutupModalQrScan() {
    clearQrScanner();
    const statusBox = document.getElementById('qr-status-box');
    if (statusBox) statusBox.style.display = 'none';
    const modal = document.getElementById('modal-qr-scan');
    if (modal) modal.classList.remove('active');
    _qrLastResult = null;
}

function editBarang(id) {
    const barang = dummyData.find(item => item.id === id);
    if (!barang) return;
    bukaModal('edit', barang);
}

function hapusBarang(id) {
    const index = dummyData.findIndex(item => item.id === id);
    if (index === -1) return;
    if (!confirm('Yakin ingin menghapus barang ini?')) return;
    dummyData.splice(index, 1);
    renderTabel(dummyData);
}

// GPS helper: dipisah agar tidak mencampur dengan eksekusi QR
function dapatkanLokasi() {
    const btnGps = document.getElementById('btn-lacak-gps');
    const inputLat = document.getElementById('form-latitude');
    const inputLng = document.getElementById('form-longitude');
    if (!btnGps || !inputLat || !inputLng) return;

    btnGps.disabled = true;
    btnGps.innerHTML = '⏳ Melacak...';

    navigator.geolocation.getCurrentPosition(
        function(position) {
            inputLat.value = position.coords.latitude.toFixed(7);
            inputLng.value = position.coords.longitude.toFixed(7);
            btnGps.disabled = false;
            btnGps.innerHTML = '✅ Lokasi Terkunci';
            btnGps.style.background = '#10b981';
            btnGps.style.color = 'white';
        },
        function(error) {
            alert('Gagal melacak lokasi. Pastikan GPS aktif dan izin diberikan pada browser.');
            btnGps.disabled = false;
            btnGps.innerHTML = '+ Lacak GPS Saya';
            console.error(error);
        },
        { enableHighAccuracy: true, timeout: 10000 }
    );
}

// Pasang listener tombol GPS bila ada pada DOM
document.addEventListener('DOMContentLoaded', () => {
    const btn = document.getElementById('btn-lacak-gps');
    if (btn) btn.addEventListener('click', dapatkanLokasi);
});

// -- SIMPAN BARANG --------------------------------------------
async function simpanBarangBaru() {
    const inputId = document.getElementById('form-id').value;
    const payload = {
        nama_barang: document.getElementById('form-nama').value,
        harga: document.getElementById('form-harga').value,
        stok: document.getElementById('form-stok').value,
        kategori: document.getElementById('form-kategori').value,
        kode_qr: document.getElementById('form-kode-qr').value,
        latitude: document.getElementById('form-latitude').value,
        longitude: document.getElementById('form-longitude').value
    };

    if (inputId) {
        const id = parseInt(inputId, 10);
        const index = dummyData.findIndex(item => item.id === id);
        if (index !== -1) {
            dummyData[index] = { id, ...payload };
            tutupModal();
            renderTabel(dummyData);
            alert('✅ Barang berhasil diperbarui!');
            return;
        }
    }

    console.log("Menyimpan data:", payload);
    const idBaru = dummyData.length ? Math.max(...dummyData.map(d => d.id)) + 1 : 1;
    dummyData.unshift({
        id: idBaru,
        ...payload
    });
    
    tutupModal();
    renderTabel(dummyData);
    alert('✅ Barang berhasil ditambahkan!');
}


// =====================================================================
// MOCK DATA & RENDERING (Simulasi API PHP)
// =====================================================================

let dummyData = [
    { id: 1, nama_barang: 'Kemeja Flannel', kategori: 'Pakaian', harga: 150000, stok: 10, kode_qr: '8999908883506', latitude: '-6.2088', longitude: '106.8456' },
    { id: 2, nama_barang: 'Minyak Angin Cap Kapak', kategori: 'Umum', harga: 12500, stok: 35, kode_qr: '8994472000038', latitude: null, longitude: null },
    { id: 3, nama_barang: 'Asus ROG Strix', kategori: 'Elektronik', harga: 25000000, stok: 3, kode_qr: '8994212132531', latitude: '-0.0539310', longitude: '109.3163450' },
    { id: 4, nama_barang: 'Printer Laser', kategori: 'Elektronik', harga: 3200000, stok: 7, kode_qr: '8993301122334', latitude: '-6.1751', longitude: '106.8650' },
    { id: 5, nama_barang: 'Speaker Bluetooth', kategori: 'Elektronik', harga: 450000, stok: 22, kode_qr: '8992201122445', latitude: null, longitude: null },
    { id: 6, nama_barang: 'Tas Ransel', kategori: 'Pakaian', harga: 185000, stok: 16, kode_qr: '8991109988776', latitude: '-6.1214', longitude: '106.7741' },
    { id: 7, nama_barang: 'Sepatu Olahraga', kategori: 'Pakaian', harga: 290000, stok: 12, kode_qr: '8990077665543', latitude: null, longitude: null },
    { id: 8, nama_barang: 'Kamera DSLR', kategori: 'Elektronik', harga: 7200000, stok: 4, kode_qr: '8996655443322', latitude: '-6.2000', longitude: '106.8167' },
    { id: 9, nama_barang: 'Kulkas Mini', kategori: 'Elektronik', harga: 1350000, stok: 8, kode_qr: '8995544332211', latitude: null, longitude: null },
    { id: 10, nama_barang: 'Bedak Wajah', kategori: 'Umum', harga: 42000, stok: 50, kode_qr: '8994433221100', latitude: null, longitude: null },
    { id: 11, nama_barang: 'Handuk Mandi', kategori: 'Umum', harga: 75000, stok: 28, kode_qr: '8993322110099', latitude: null, longitude: null },
    { id: 12, nama_barang: 'Kamera Action', kategori: 'Elektronik', harga: 1550000, stok: 6, kode_qr: '8992211009988', latitude: '-6.9147', longitude: '107.6098' },
    { id: 13, nama_barang: 'Kemeja Polos', kategori: 'Pakaian', harga: 120000, stok: 22, kode_qr: '8991100998877', latitude: null, longitude: null },
    { id: 14, nama_barang: 'Celana Jeans', kategori: 'Pakaian', harga: 220000, stok: 18, kode_qr: '8990099887766', latitude: '-6.1214', longitude: '106.7741' },
    { id: 15, nama_barang: 'Mesin Cuci', kategori: 'Elektronik', harga: 4200000, stok: 5, kode_qr: '8999988776655', latitude: null, longitude: null },
    { id: 16, nama_barang: 'Oven Listrik', kategori: 'Elektronik', harga: 2100000, stok: 9, kode_qr: '8998877665544', latitude: null, longitude: null },
    { id: 17, nama_barang: 'Setrika Uap', kategori: 'Elektronik', harga: 265000, stok: 19, kode_qr: '8997766554433', latitude: null, longitude: null },
    { id: 18, nama_barang: 'Mug Kaca', kategori: 'Umum', harga: 18000, stok: 40, kode_qr: '8996655443321', latitude: null, longitude: null },
    { id: 19, nama_barang: 'Botol Minum', kategori: 'Umum', harga: 45000, stok: 30, kode_qr: '8995544332210', latitude: null, longitude: null },
    { id: 20, nama_barang: 'Lampu Meja', kategori: 'Elektronik', harga: 95000, stok: 25, kode_qr: '8994433221109', latitude: null, longitude: null },
    { id: 21, nama_barang: 'Kipas Angin', kategori: 'Elektronik', harga: 185000, stok: 14, kode_qr: '8993322110098', latitude: null, longitude: null },
    { id: 22, nama_barang: 'Baju Renang', kategori: 'Pakaian', harga: 185000, stok: 13, kode_qr: '8992211009987', latitude: null, longitude: null },
    { id: 23, nama_barang: 'Sandal Rumah', kategori: 'Pakaian', harga: 65000, stok: 36, kode_qr: '8991100998876', latitude: null, longitude: null },
    { id: 24, nama_barang: 'Panci Stainless', kategori: 'Umum', harga: 95000, stok: 20, kode_qr: '8990099887765', latitude: null, longitude: null },
    { id: 25, nama_barang: 'Kipas Pendingin Laptop', kategori: 'Elektronik', harga: 80000, stok: 15, kode_qr: '8999988776654', latitude: null, longitude: null },
    { id: 26, nama_barang: 'Kursi Lipat', kategori: 'Umum', harga: 175000, stok: 12, kode_qr: '8998877665543', latitude: null, longitude: null },
    { id: 27, nama_barang: 'Meja Belajar', kategori: 'Umum', harga: 520000, stok: 7, kode_qr: '8997766554432', latitude: null, longitude: null },
    { id: 28, nama_barang: 'Kotak Pensil', kategori: 'Umum', harga: 23000, stok: 48, kode_qr: '8996655443320', latitude: null, longitude: null },
    { id: 29, nama_barang: 'Flashdisk 64GB', kategori: 'Elektronik', harga: 90000, stok: 28, kode_qr: '8995544332209', latitude: null, longitude: null },
    { id: 30, nama_barang: 'Charger HP', kategori: 'Elektronik', harga: 75000, stok: 32, kode_qr: '8994433221108', latitude: null, longitude: null },
];

async function apiRequest(endpoint, method, data = null) {
    // Fungsi simulasi fetch() ke PHP
    console.log(`[API MOCK] ${method} ${endpoint}`);
    
    return new Promise((resolve) => {
        setTimeout(() => {
            if (endpoint.includes('kode_qr=')) {
                const qr = new URLSearchParams(endpoint.split('?')[1]).get('kode_qr');
                const found = dummyData.find(d => d.kode_qr === qr);
                
                if (found) {
                    resolve({ status: 'success', data: found });
                } else {
                    resolve({ status: 'not_found', data: null });
                }
            } else {
                resolve({ status: 'success', data: dummyData });
            }
        }, 600); // Simulasi delay jaringan
    });
}

function renderTabel(data) {
    let barisHTML = '';
    let totalStok = 0;
    let totalNilai = 0;
    
    data.forEach(barang => {
        totalStok += parseInt(barang.stok);
        totalNilai += (parseInt(barang.harga) * parseInt(barang.stok));

        // Render Link Maps
        let linkMaps = '<span class="text-slate-300">—</span>';
        if (barang.latitude && barang.longitude) {
            const url = `https://maps.google.com/?q=${barang.latitude},${barang.longitude}`;
            linkMaps = `
                <div class="flex flex-col items-center">
                    <div class="text-[10px] font-mono text-slate-500 leading-tight">
                        ${parseFloat(barang.latitude).toFixed(7)},<br/>${parseFloat(barang.longitude).toFixed(7)}
                    </div>
                    <a href="${url}" target="_blank" rel="noreferrer" class="text-xs font-bold text-blue-600 hover:underline flex items-center gap-1 mt-1">
                        <i data-lucide="map-pin" style="width: 10px; height: 10px;"></i> Buka Map
                        <span class="bg-teal-100 text-teal-700 px-1 rounded border border-teal-200 text-[8px] no-underline">P14 - GPS</span>
                    </a>
                </div>
            `;
        }

        // Generate Initials or fetch image
        const imgInitial = barang.nama_barang.charAt(0).toUpperCase();
        
        barisHTML += `
            <tr id="row-${barang.id}" class="hover:bg-slate-50">
                <td class="px-5 py-4 text-slate-400 font-medium">#${barang.id}</td>
                <td class="px-5 py-4">
                    <img src="https://placehold.co/40x40/6366f1/white?text=${imgInitial}" alt="${barang.nama_barang}" class="w-10 h-10 rounded border border-slate-200" />
                </td>
                <td class="px-5 py-4">
                    <div class="font-bold text-slate-800">${barang.nama_barang}</div>
                    <div class="text-[10px] text-slate-500 font-mono mt-0.5">SN: ${barang.kode_qr || '-'}</div>
                </td>
                <td class="px-5 py-4">
                    <span class="bg-slate-100 text-slate-600 px-2.5 py-1 rounded-full text-xs font-medium border border-slate-200">
                        ${barang.kategori}
                    </span>
                </td>
                <td class="px-5 py-4 font-bold text-emerald-600">
                    Rp ${parseInt(barang.harga).toLocaleString('id-ID')}
                </td>
                <td class="px-5 py-4 font-bold text-slate-700">
                    ${barang.stok}
                </td>
                <td class="px-5 py-4 text-center">
                    ${linkMaps}
                </td>
                <td class="px-5 py-4">
                    <div class="flex gap-2">
                        <button onclick="editBarang(${barang.id})" class="border border-amber-400 text-amber-600 hover:bg-amber-50 px-3 py-1 rounded text-xs font-semibold">
                            Edit
                        </button>
                        <button onclick="hapusBarang(${barang.id})" class="border border-red-400 text-red-500 hover:bg-red-50 px-3 py-1 rounded text-xs font-semibold">
                            Hapus
                        </button>
                    </div>
                </td>
            </tr>
        `;
    });
    
    const tbody = document.getElementById('tabel-body');
    if (tbody) {
        tbody.innerHTML = barisHTML;
        lucide.createIcons(); // Re-init icons for newly added HTML
    }
    
    // Update Stats
    document.getElementById('stat-jenis').textContent = data.length;
    document.getElementById('stat-stok').textContent = totalStok;
    document.getElementById('stat-nilai').textContent = formatJuta(totalNilai);
    document.getElementById('pagination-info').textContent = `Halaman 1 dari 1 (Total: ${data.length} Data)`;
    
    renderChart(data);
}

function formatJuta(number) {
    if (number >= 1000000) {
        return 'Rp ' + (number / 1000000).toFixed(3).replace('.', ',') + ' jt';
    }
    return 'Rp ' + number.toLocaleString('id-ID');
}

let chartInstance = null;
function renderChart(data) {
    const ctx = document.getElementById('myChart');
    if (!ctx) return;
    
    // Sort data by price desc, take top 5
    const sorted = [...data].sort((a, b) => b.harga - a.harga).slice(0, 5);
    const labels = sorted.map(d => d.nama_barang);
    const prices = sorted.map(d => parseInt(d.harga));
    const colors = ['#f59e0b', '#3b82f6', '#10b981', '#ec4899', '#8b5cf6'];

    if (chartInstance) {
        chartInstance.destroy();
    }
    
    chartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [{
                label: 'Harga Barang (Rp)',
                data: prices,
                backgroundColor: colors,
                borderRadius: 4,
                maxBarThickness: 60
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#e2e8f0', drawBorder: false },
                    ticks: { callback: function(value) { return value.toLocaleString('id-ID'); } }
                },
                x: {
                    grid: { display: false, drawBorder: false }
                }
            }
        }
    });
}

function fetchBarang() {
    renderTabel(dummyData);
}

// Cetak laporan ringkas: daftar produk + total aset
function cetakLaporan() {
        function esc(s){ return String(s == null ? '' : s).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;'); }
        const items = dummyData || [];
        const now = new Date();
        const printedAt = now.toLocaleString('id-ID');
        let rows = '';
        let totalAsset = 0;
        items.forEach((it, i) => {
                const harga = parseInt(it.harga) || 0;
                const stok = parseInt(it.stok) || 0;
                totalAsset += harga * stok;
                rows += `<tr>
                        <td style="padding:6px; border:1px solid #000; text-align:center; vertical-align:middle;">${i+1}</td>
                        <td style="padding:6px; border:1px solid #000; vertical-align:middle;">${esc(it.nama_barang)}</td>
                        <td style="padding:6px; border:1px solid #000; text-align:right; vertical-align:middle;">Rp ${harga.toLocaleString('id-ID')}</td>
                </tr>`;
        });

        const html = `<!doctype html><html><head><meta charset="utf-8"><title>Laporan Stok</title>
        <style>
        body{font-family:Arial,Helvetica,sans-serif; font-size:12px; color:#111; padding:24px;}
        .header{ text-align:center; margin-bottom:12px;}
        table{ width:100%; border-collapse:collapse; margin-top:12px;}
        th, td{ border:1px solid #000; padding:6px; }
        th{ background:#f3f4f6; }
        .right{ text-align:right; }
        .footer{ margin-top:18px; font-size:11px;}
        @media print { @page { margin:20mm } }
        </style>
        </head><body>
        <div class="header">
            <h2 style="margin:0">APLIKASI TOKO PWA</h2>
            <div style="margin-top:6px; font-size:11px;">LAPORAN INVENTARIS BARANG</div>
            <div style="margin-top:6px; font-size:11px;">Dicetak: ${printedAt}</div>
        </div>
        <table>
            <thead>
                <tr><th style="width:40px;">No</th><th>Nama Barang</th><th style="width:140px;">Harga Satuan</th></tr>
            </thead>
            <tbody>
                ${rows}
                <tr>
                    <td colspan="2" style="padding:6px; border:1px solid #000; font-weight:bold; text-align:right;">Total Aset (harga x stok)</td>
                    <td style="padding:6px; border:1px solid #000; text-align:right; font-weight:bold;">Rp ${totalAsset.toLocaleString('id-ID')}</td>
                </tr>
            </tbody>
        </table>
        <div class="footer">Generated by Toko PWA</div>
        <script>window.onload = function(){ window.print(); setTimeout(()=>window.close(),500); }</script>
        </body></html>`;

        // Try opening a new window/tab first
        const w = window.open('', '_blank', 'noopener,noreferrer');
        if (w) {
            try {
                w.document.open();
                w.document.write(html);
                w.document.close();
            } catch (e) {
                console.error('Write to popup failed', e);
                alert('Gagal membuka jendela cetak. Periksa konsol.');
            }
            return;
        }

        // Fallback: use hidden iframe to print when popup is blocked
        try {
            const iframe = document.createElement('iframe');
            iframe.style.position = 'fixed';
            iframe.style.right = '0';
            iframe.style.bottom = '0';
            iframe.style.width = '0';
            iframe.style.height = '0';
            iframe.style.border = '0';
            iframe.srcdoc = html;
            document.body.appendChild(iframe);
            iframe.onload = function() {
                try {
                    iframe.contentWindow.focus();
                    iframe.contentWindow.print();
                } catch (err) {
                    console.error('Print in iframe failed', err);
                    alert('Popup terblokir dan fallback cetak lewat iframe gagal. Periksa konsol.');
                }
                setTimeout(() => { try { document.body.removeChild(iframe); } catch(e){} }, 1000);
            };
        } catch (err) {
            console.error('Fallback print failed', err);
            alert('Popup terblokir dan fallback gagal. Izinkan popup atau coba browser lain.');
        }
}

// Inisialisasi awal saat halaman dimuat
document.addEventListener("DOMContentLoaded", () => {
    fetchBarang();
});
