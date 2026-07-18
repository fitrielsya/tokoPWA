<?php
// Konfigurasi Database (Sesuaikan dengan setting XAMPP Anda)
$host = 'localhost';
$db   = 'toko_pwa';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    jsonResponse('error', 'Koneksi Database Gagal: ' . $e->getMessage(), null, 500);
}

$method = $_SERVER['REQUEST_METHOD'];

// -- GET: Mengambil Data & Lookup QR --
if ($method === 'GET') {
    $search = $_GET['search'] ?? '';
    $kodeQr = $_GET['kode_qr'] ?? '';

    if ($kodeQr) {
        // Mode Smart Gateway: Cari berdasarkan QR Code
        $stmt = $pdo->prepare("SELECT * FROM barang WHERE kode_qr = ? LIMIT 1");
        $stmt->execute([trim($kodeQr)]);
        $barang = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($barang) {
            jsonResponse('success', 'Barang ditemukan.', $barang);
        } else {
            jsonResponse('not_found', 'Belum ada di database.', null, 200);
        }
    } else {
        // Mode Standar: Ambil semua barang atau pencarian
        $sql = "SELECT * FROM barang WHERE 1=1";
        $params = [];
        
        if ($search) {
            $cond = " AND (nama_barang LIKE ? OR kode_qr LIKE ?)";
            $sql .= $cond;
            $params[] = "%$search%";
            $params[] = "%$search%";
        }
        
        $sql .= " ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        jsonResponse('success', 'Data barang', $data);
    }
}

// -- POST: Tambah Data (Menangkap Data GPS & QR) --
if ($method === 'POST') {
    $namaBarang = trim($_POST['nama_barang'] ?? '');
    $harga      = trim($_POST['harga'] ?? 0);
    $stok       = trim($_POST['stok'] ?? 0);
    $kategori   = trim($_POST['kategori'] ?? '');
    
    // Tangkap data kolom baru
    $kodeQr     = trim($_POST['kode_qr'] ?? '');
    $latitude   = trim($_POST['latitude'] ?? '');
    $longitude  = trim($_POST['longitude'] ?? '');
    $gambar     = ''; 

    if (empty($namaBarang)) {
        jsonResponse('error', 'Nama barang wajib diisi.', null, 400);
    }

    $stmt = $pdo->prepare("INSERT INTO barang (nama_barang, harga, stok, kategori, gambar, kode_qr, latitude, longitude) VALUES (?,?,?,?,?,?,?,?)");
    
    try {
        $stmt->execute([$namaBarang, $harga, $stok, $kategori, $gambar, $kodeQr, $latitude, $longitude]);
        jsonResponse('success', 'Barang berhasil ditambahkan');
    } catch (Exception $e) {
        jsonResponse('error', 'Gagal menyimpan ke database.', null, 500);
    }
}

// Helper untuk format respon JSON
function jsonResponse($status, $message, $data = null, $code = 200) {
    http_response_code($code);
    header('Content-Type: application/json');
    echo json_encode(['status' => $status, 'message' => $message, 'data' => $data]);
    exit;
}
?>