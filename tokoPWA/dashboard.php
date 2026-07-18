<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Barang - Toko PWA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.292.0/lucide.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .modal-backdrop { display: none; }
        .modal-backdrop.active { display: flex; }
    </style>
</head>
<body class="min-h-screen bg-slate-50 font-sans text-slate-800">
    
    <!-- Top Navbar -->
    <div class="bg-white border-b border-slate-200 px-6 py-3 flex justify-between items-center sticky top-0 z-10">
        <div class="flex items-center gap-3">
            <div class="bg-indigo-600 p-2 rounded-lg text-white">
                <i data-lucide="layout-grid" style="width: 20px; height: 20px;"></i>
            </div>
            <h1 class="font-bold text-xl text-indigo-900">Toko PWA</h1>
        </div>
        <div class="flex items-center gap-4">
            <div class="flex items-center gap-2 bg-slate-100 px-3 py-1.5 rounded-md text-sm font-medium">
                <i data-lucide="user" style="width: 16px; height: 16px;"></i> <?= htmlspecialchars($_SESSION['username'] ?? 'admin') ?>
            </div>
            <a href="logout.php" class="flex items-center gap-2 text-sm text-slate-600 hover:text-slate-900 font-medium px-2">
                <i data-lucide="log-out" style="width: 16px; height: 16px;"></i> Logout
            </a>
        </div>
    </div>

    <div class="max-w-6xl mx-auto p-6 space-y-6">
        
        <!-- Header Title -->
        <div class="flex items-center gap-3 mb-2">
            <i data-lucide="package" class="text-slate-700" style="width: 24px; height: 24px;"></i>
            <h2 class="text-2xl font-bold text-slate-800">Manajemen Barang</h2>
        </div>
        
        <div class="flex flex-wrap gap-2 text-[10px] font-bold text-slate-600 mb-6 uppercase tracking-wide">
            <span class="bg-green-100 text-green-700 px-2 py-1 rounded border border-green-200">P3 - GET API</span>
            <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded border border-purple-200">P4 - PWA+SW</span>
            <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded border border-yellow-200">P5 - POST</span>
            <span class="bg-red-100 text-red-700 px-2 py-1 rounded border border-red-200">P6 - DELETE</span>
            <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded border border-blue-200">P7 - PUT</span>
            <span class="bg-teal-100 text-teal-700 px-2 py-1 rounded border border-teal-200">P8 - Deploy</span>
            <span class="bg-fuchsia-100 text-fuchsia-700 px-2 py-1 rounded border border-fuchsia-200">P9 - Auth</span>
            <span class="bg-emerald-100 text-emerald-700 px-2 py-1 rounded border border-emerald-200">P11 - Search & Pagination</span>
            <span class="bg-orange-100 text-orange-800 px-2 py-1 rounded border border-orange-200">P12 - Dashboard Chart</span>
            <span class="bg-emerald-100 text-emerald-800 px-2 py-1 rounded border border-emerald-300">P14 - GPS & QR Scan</span>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="bg-indigo-50 w-10 h-10 rounded-lg flex items-center justify-center text-indigo-600 mb-3">
                    <i data-lucide="package" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold" id="stat-jenis">0</div>
                    <div class="text-sm text-slate-500">Total Jenis Barang</div>
                </div>
                <div class="mt-3"><span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded font-bold border border-green-200">P3 - GET</span></div>
            </div>
            
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="bg-emerald-50 w-10 h-10 rounded-lg flex items-center justify-center text-emerald-600 mb-3">
                    <i data-lucide="layout-grid" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold" id="stat-stok">0</div>
                    <div class="text-sm text-slate-500">Total Stok</div>
                </div>
                <div class="mt-3"><span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded font-bold border border-green-200">P3 - GET</span></div>
            </div>
            
            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="bg-amber-50 w-10 h-10 rounded-lg flex items-center justify-center text-amber-600 mb-3">
                    <i data-lucide="dollar-sign" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <div class="text-2xl font-bold" id="stat-nilai">Rp 0</div>
                    <div class="text-sm text-slate-500">Total Nilai Stok</div>
                </div>
                <div class="mt-3"><span class="text-[10px] bg-green-100 text-green-700 px-2 py-0.5 rounded font-bold border border-green-200">P3 - GET</span></div>
            </div>

            <div class="bg-white p-5 rounded-xl border border-slate-200 shadow-sm flex flex-col justify-between">
                <div class="bg-blue-50 w-10 h-10 rounded-lg flex items-center justify-center text-blue-600 mb-3">
                    <i data-lucide="wifi" style="width: 20px; height: 20px;"></i>
                </div>
                <div>
                    <div class="flex items-center gap-2">
                        <div class="w-2.5 h-2.5 bg-green-500 rounded-full animate-pulse"></div>
                        <div class="font-bold text-slate-800">Online</div>
                    </div>
                    <div class="text-sm text-slate-500 mt-1">Status Koneksi</div>
                </div>
                <div class="mt-3"><span class="text-[10px] bg-purple-100 text-purple-700 px-2 py-0.5 rounded font-bold border border-purple-200">P4 - PWA Offline</span></div>
            </div>
        </div>

        <!-- Info Deployment -->
        <div class="bg-slate-50 border border-slate-200 rounded-lg p-3 flex justify-between items-center text-sm font-medium text-slate-600 cursor-pointer hover:bg-slate-100">
            <div class="flex items-center gap-2">
                <i data-lucide="download" style="width: 16px; height: 16px;"></i> Info Deployment 
                <span class="text-[10px] bg-teal-100 text-teal-700 px-1.5 py-0.5 rounded border border-teal-200">P8 - Hosting</span>
            </div>
            <i data-lucide="chevron-down" style="width: 16px; height: 16px;"></i>
        </div>

        <!-- Actions Bar -->
        <div class="flex flex-col sm:flex-row gap-3 justify-between items-center">
            <div class="relative w-full sm:w-96">
                <i data-lucide="search" class="absolute left-3 top-2.5 text-slate-400" style="width: 18px; height: 18px;"></i>
                <input 
                    type="text" 
                    id="input-search"
                    placeholder="Cari nama/kode barang..." 
                    class="w-full pl-10 pr-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm"
                />
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
                <button class="bg-white border border-slate-200 px-3 py-2 rounded-lg text-slate-600 hover:bg-slate-50 flex items-center gap-2 text-sm font-medium" onclick="fetchBarang()">
                    <i data-lucide="refresh-cw" style="width: 16px; height: 16px;"></i> Ref
                </button>
                <button onclick="cetakLaporan()" class="bg-red-500 text-white px-3 py-2 rounded-lg hover:bg-red-600 flex items-center justify-center">
                    <i data-lucide="printer" style="width: 16px; height: 16px;"></i>
                </button>
                <button onclick="bukaModalQrScan('search')" class="bg-teal-600 text-white px-3 py-2 rounded-lg hover:bg-teal-700 flex items-center gap-2 text-sm font-medium">
                    <i data-lucide="qr-code" style="width: 16px; height: 16px;"></i> QR <span class="bg-teal-800 text-[10px] px-1 rounded">PM</span>
                </button>
                <button onclick="bukaModal('tambah')" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 flex items-center gap-2 text-sm font-medium">
                    <i data-lucide="plus" style="width: 16px; height: 16px;"></i> ADD <span class="bg-indigo-800 text-[10px] px-1 rounded text-indigo-200">P5</span>
                </button>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="bg-slate-50 rounded-xl border border-slate-200 p-6">
            <div class="flex items-center gap-2 mb-6">
                <i data-lucide="bar-chart" class="text-orange-500" style="width: 20px; height: 20px;"></i>
                <h3 class="text-lg font-bold">Top 5 Barang Termahal</h3>
            </div>
            <div class="h-64 w-full">
                <canvas id="myChart"></canvas>
            </div>
            <div class="flex justify-center mt-2">
                <div class="flex items-center gap-2 text-xs text-slate-500 font-medium">
                    <div class="w-4 h-2 bg-orange-400 rounded-sm"></div> Harga Barang (Rp)
                </div>
            </div>
        </div>

        <!-- Table Section -->
        <div class="bg-white rounded-xl border border-slate-200 overflow-hidden">
            <div class="p-5 border-b border-slate-200">
                <h3 class="font-bold text-lg text-slate-800">Daftar Barang</h3>
                <div class="flex items-center gap-2 text-xs text-slate-500 mt-1">
                    Data diambil via <code class="bg-slate-100 px-1 py-0.5 rounded text-indigo-600">fetch()</code> → <code class="bg-slate-100 px-1 py-0.5 rounded text-indigo-600">innerHTML</code>
                    <span class="bg-green-100 text-green-700 px-1.5 py-0.5 rounded font-bold border border-green-200">P3 & P11 - Konsumsi API</span>
                </div>
            </div>
            
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead class="bg-slate-50 text-xs text-slate-500 font-bold uppercase border-b border-slate-200">
                        <tr>
                            <th class="px-5 py-3">ID</th>
                            <th class="px-5 py-3">FOTO</th>
                            <th class="px-5 py-3">NAMA BARANG</th>
                            <th class="px-5 py-3">KATEGORI</th>
                            <th class="px-5 py-3">HARGA</th>
                            <th class="px-5 py-3">STOK</th>
                            <th class="px-5 py-3 text-center">
                                LOKASI <span class="bg-teal-100 text-teal-700 px-1 rounded border border-teal-200 text-[9px] ml-1">P14</span>
                            </th>
                            <th class="px-5 py-3">AKSI</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="tabel-body">
                        <!-- Baris dirender JS -->
                    </tbody>
                </table>
            </div>

            <div class="p-4 border-t border-slate-200 flex justify-between items-center text-sm">
                <div class="text-slate-500" id="pagination-info">
                    Halaman 1 dari 1 (Total: 0 Data)
                </div>
                <div class="flex gap-2">
                    <button class="px-3 py-1.5 border border-slate-200 rounded text-slate-400 font-medium bg-slate-50" disabled>Mundur</button>
                    <button class="px-3 py-1.5 bg-indigo-600 text-white rounded font-medium hover:bg-indigo-700">Lanjut</button>
                </div>
            </div>
        </div>

    </div>

    <!-- ADD/EDIT MODAL -->
    <div id="modal-form" class="modal-backdrop fixed inset-0 bg-slate-900/50 items-center justify-center p-4 z-50">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-lg overflow-hidden flex flex-col max-h-[90vh]">
            <div class="px-6 py-4 border-b border-slate-200 flex justify-between items-center">
                <div class="flex items-center gap-2">
                    <i data-lucide="package" class="text-indigo-600" style="width: 20px; height: 20px;"></i>
                    <h3 class="font-bold text-slate-800" id="form-title">Tambah Barang Baru</h3>
                </div>
                <button onclick="tutupModal()" class="text-slate-400 hover:text-slate-600 border border-slate-200 rounded p-1">
                    <i data-lucide="x" style="width: 16px; height: 16px;"></i>
                </button>
            </div>
            
            <div class="p-6 overflow-y-auto space-y-4">
                <form id="form-barang" onsubmit="event.preventDefault(); simpanBarangBaru();">
                    <input type="hidden" id="form-id">
                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Barang <span class="text-red-500">*</span></label>
                        <input 
                            type="text" id="form-nama" required
                            placeholder="cth: Laptop ASUS VivoBook"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm"
                        />
                    </div>

                    <div class="flex gap-4 mb-4">
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Harga (Rp)</label>
                            <input 
                                type="number" id="form-harga" required value="0"
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm"
                            />
                        </div>
                        <div class="flex-1">
                            <label class="block text-sm font-semibold text-slate-700 mb-1">Stok</label>
                            <input 
                                type="number" id="form-stok" required value="0"
                                class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm"
                            />
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori</label>
                        <select id="form-kategori" class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm bg-white">
                            <option value="Umum">Umum</option>
                            <option value="Elektronik">Elektronik</option>
                            <option value="Pakaian">Pakaian</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto Barang</label>
                        <div class="flex items-center gap-2">
                            <button type="button" class="bg-slate-100 border border-slate-300 px-3 py-1.5 rounded text-sm text-slate-700 hover:bg-slate-200">Choose File</button>
                            <span class="text-sm text-slate-500">No file chosen</span>
                        </div>
                    </div>

                    <div class="border border-slate-200 rounded-lg p-4 bg-slate-50/50 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                                Kode QR / Barcode 
                                <span class="bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded text-[10px] border border-emerald-200">P14 - Kamera</span>
                            </label>
                            <button type="button" onclick="bukaModalQrScan('tambah')" class="bg-white border border-slate-300 px-2 py-1 rounded text-xs font-semibold text-slate-700 hover:bg-slate-50 flex items-center gap-1 shadow-sm">
                                <i data-lucide="camera" style="width: 12px; height: 12px;"></i> Scan QR
                            </button>
                        </div>
                        <input 
                            type="text" id="form-kode-qr"
                            placeholder="Arahkan kamera atau ketik kode QR manual"
                            class="w-full px-3 py-2 border border-slate-300 rounded-lg focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 outline-none text-sm font-mono text-center"
                        />
                    </div>

                    <div class="border border-slate-200 rounded-lg p-4 bg-slate-50/50 mb-4">
                        <div class="flex justify-between items-center mb-2">
                            <label class="text-sm font-semibold text-slate-700 flex items-center gap-2">
                                Titik Lokasi Gudang 
                                <span class="bg-emerald-100 text-emerald-700 px-1.5 py-0.5 rounded text-[10px] border border-emerald-200">P14 - GPS</span>
                            </label>
                            <button type="button" id="btn-lacak-gps" onclick="dapatkanLokasi()" class="bg-indigo-50 text-indigo-700 hover:bg-indigo-100 px-2 py-1 rounded text-xs font-semibold border border-indigo-200">
                                + Lacak GPS Saya
                            </button>
                        </div>
                        <div class="flex gap-2">
                            <input 
                                type="text" id="form-latitude" readonly
                                placeholder="Latitude (Terisi Otomatis)"
                                class="w-full px-3 py-2 border border-slate-200 bg-white rounded-lg outline-none text-sm font-mono text-center text-slate-500"
                            />
                            <input 
                                type="text" id="form-longitude" readonly
                                placeholder="Longitude (Terisi Otomatis)"
                                class="w-full px-3 py-2 border border-slate-200 bg-white rounded-lg outline-none text-sm font-mono text-center text-slate-500"
                            />
                        </div>
                    </div>

                    <div class="bg-slate-50 border border-slate-200 rounded p-2 text-xs text-slate-500 flex flex-wrap gap-2 items-center">
                        <div class="font-semibold text-indigo-600 border border-indigo-200 bg-indigo-50 w-4 h-4 flex justify-center items-center rounded-full">i</div>
                        Tambah → <span class="bg-yellow-100 text-yellow-700 px-1 rounded border border-yellow-200">P5 - POST</span>
                        Edit → <span class="bg-blue-100 text-blue-700 px-1 rounded border border-blue-200">P7 - PUT</span>
                        GPS & QR → <span class="bg-emerald-100 text-emerald-700 px-1 rounded border border-emerald-200">P14 - Hardware</span>
                    </div>

                    <!-- Button Area -->
                    <div class="mt-6 pt-4 border-t border-slate-200 flex justify-end gap-2">
                        <button type="button" onclick="tutupModal()" class="px-4 py-2 border border-slate-300 bg-white text-slate-700 rounded-lg hover:bg-slate-50 font-medium text-sm">
                            Batal
                        </button>
                        <button type="submit" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 font-medium text-sm">
                            Simpan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- QR SCANNER MODAL -->
    <div id="modal-qr-scan" class="modal-backdrop fixed inset-0 bg-slate-900/80 items-center justify-center p-4 z-[60]">
        <div class="bg-white rounded-xl shadow-xl w-full max-w-md overflow-hidden">
            <div class="px-4 py-3 border-b border-slate-200 flex justify-between items-center bg-slate-50">
                <div>
                    <h3 class="font-bold text-slate-800" id="qr-modal-title">Scan Barcode / QR</h3>
                    <p id="qr-modal-hint" class="text-sm text-slate-500 mt-1">Arahkan kamera ke QR atau barcode.</p>
                </div>
                <button onclick="tutupModalQrScan()" class="text-slate-500 hover:text-slate-800">
                    <i data-lucide="x" style="width: 20px; height: 20px;"></i>
                </button>
            </div>
            <div class="p-4">
                <div id="qr-reader-main" class="w-full bg-black rounded-lg overflow-hidden"></div>
                
                <div id="qr-status-box" style="display:none;" class="mt-4 border rounded-lg p-4">
                    <div class="text-center font-mono font-bold text-lg bg-slate-100 p-2 rounded mb-3" id="qr-scanned-text">...</div>

                    <div id="qr-state-loading" style="display:none;" class="text-center text-indigo-600 font-medium py-2">
                        ⏳ Memeriksa database...
                    </div>

                    <div id="qr-state-found" style="display:none;" class="bg-emerald-50 border border-emerald-200 rounded-lg p-3">
                        <div class="text-emerald-700 font-bold mb-1 flex items-center gap-1">
                            <div class="w-2 h-2 rounded-full bg-emerald-500"></div> Barang Ditemukan
                        </div>
                        <div class="font-bold text-lg" id="qr-found-nama"></div>
                        <div class="text-emerald-600" id="qr-found-harga"></div>
                        <button onclick="eksekusiQrFound()" class="w-full mt-3 bg-emerald-600 text-white py-2 rounded-lg font-medium hover:bg-emerald-700">
                            Tampilkan di Tabel
                        </button>
                    </div>

                    <div id="qr-state-notfound" style="display:none;" class="bg-amber-50 border border-amber-200 rounded-lg p-3">
                        <div class="text-amber-800 font-medium">
                            📦 Belum terdaftar. Apakah Anda ingin menambahkan barang ini?
                        </div>
                        <button onclick="eksekusiQrTambah()" class="w-full mt-3 bg-indigo-600 text-white py-2 rounded-lg font-medium hover:bg-indigo-700 flex justify-center items-center gap-2">
                            <i data-lucide="plus" style="width: 16px; height: 16px;"></i> Tambah Barang Baru
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Script for UI -->
    <script src="app.js"></script>
    <script>
        // Init Lucide icons
        lucide.createIcons();
    </script>
</body>
</html>
