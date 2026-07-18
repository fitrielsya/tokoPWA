<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE");

// TODO: Koneksikan ke database MySQL/MariaDB Anda di XAMPP
// $conn = new mysqli("localhost", "root", "", "toko_pwa");
// if ($conn->connect_error) die("Koneksi gagal");

// Contoh Dummy Response jika database belum siap:
$dummyData = [
    ['id' => 1, 'nama_barang' => 'Kemeja Flannel', 'kategori' => 'Pakaian', 'harga' => 150000, 'stok' => 10, 'kode_qr' => '8999908883506'],
    ['id' => 2, 'nama_barang' => 'Minyak Angin', 'kategori' => 'Umum', 'harga' => 12500, 'stok' => 35, 'kode_qr' => '8994472000038'],
    ['id' => 3, 'nama_barang' => 'Asus ROG Strix', 'kategori' => 'Elektronik', 'harga' => 25000000, 'stok' => 3, 'kode_qr' => '8994212132531'],
    ['id' => 4, 'nama_barang' => 'Printer Laser', 'kategori' => 'Elektronik', 'harga' => 3200000, 'stok' => 7, 'kode_qr' => '8993301122334'],
    ['id' => 5, 'nama_barang' => 'Speaker Bluetooth', 'kategori' => 'Elektronik', 'harga' => 450000, 'stok' => 22, 'kode_qr' => '8992201122445'],
    ['id' => 6, 'nama_barang' => 'Tas Ransel', 'kategori' => 'Pakaian', 'harga' => 185000, 'stok' => 16, 'kode_qr' => '8991109988776'],
    ['id' => 7, 'nama_barang' => 'Sepatu Olahraga', 'kategori' => 'Pakaian', 'harga' => 290000, 'stok' => 12, 'kode_qr' => '8990077665543'],
    ['id' => 8, 'nama_barang' => 'Kamera DSLR', 'kategori' => 'Elektronik', 'harga' => 7200000, 'stok' => 4, 'kode_qr' => '8996655443322'],
    ['id' => 9, 'nama_barang' => 'Kulkas Mini', 'kategori' => 'Elektronik', 'harga' => 1350000, 'stok' => 8, 'kode_qr' => '8995544332211'],
    ['id' => 10, 'nama_barang' => 'Bedak Wajah', 'kategori' => 'Umum', 'harga' => 42000, 'stok' => 50, 'kode_qr' => '8994433221100'],
    ['id' => 11, 'nama_barang' => 'Handuk Mandi', 'kategori' => 'Umum', 'harga' => 75000, 'stok' => 28, 'kode_qr' => '8993322110099'],
    ['id' => 12, 'nama_barang' => 'Kamera Action', 'kategori' => 'Elektronik', 'harga' => 1550000, 'stok' => 6, 'kode_qr' => '8992211009988'],
    ['id' => 13, 'nama_barang' => 'Kemeja Polos', 'kategori' => 'Pakaian', 'harga' => 120000, 'stok' => 22, 'kode_qr' => '8991100998877'],
    ['id' => 14, 'nama_barang' => 'Celana Jeans', 'kategori' => 'Pakaian', 'harga' => 220000, 'stok' => 18, 'kode_qr' => '8990099887766'],
    ['id' => 15, 'nama_barang' => 'Mesin Cuci', 'kategori' => 'Elektronik', 'harga' => 4200000, 'stok' => 5, 'kode_qr' => '8999988776655'],
    ['id' => 16, 'nama_barang' => 'Oven Listrik', 'kategori' => 'Elektronik', 'harga' => 2100000, 'stok' => 9, 'kode_qr' => '8998877665544'],
    ['id' => 17, 'nama_barang' => 'Setrika Uap', 'kategori' => 'Elektronik', 'harga' => 265000, 'stok' => 19, 'kode_qr' => '8997766554433'],
    ['id' => 18, 'nama_barang' => 'Mug Kaca', 'kategori' => 'Umum', 'harga' => 18000, 'stok' => 40, 'kode_qr' => '8996655443321'],
    ['id' => 19, 'nama_barang' => 'Botol Minum', 'kategori' => 'Umum', 'harga' => 45000, 'stok' => 30, 'kode_qr' => '8995544332210'],
    ['id' => 20, 'nama_barang' => 'Lampu Meja', 'kategori' => 'Elektronik', 'harga' => 95000, 'stok' => 25, 'kode_qr' => '8994433221109'],
    ['id' => 21, 'nama_barang' => 'Kipas Angin', 'kategori' => 'Elektronik', 'harga' => 185000, 'stok' => 14, 'kode_qr' => '8993322110098'],
    ['id' => 22, 'nama_barang' => 'Baju Renang', 'kategori' => 'Pakaian', 'harga' => 185000, 'stok' => 13, 'kode_qr' => '8992211009987'],
    ['id' => 23, 'nama_barang' => 'Sandal Rumah', 'kategori' => 'Pakaian', 'harga' => 65000, 'stok' => 36, 'kode_qr' => '8991100998876'],
    ['id' => 24, 'nama_barang' => 'Panci Stainless', 'kategori' => 'Umum', 'harga' => 95000, 'stok' => 20, 'kode_qr' => '8990099887765'],
    ['id' => 25, 'nama_barang' => 'Kipas Pendingin Laptop', 'kategori' => 'Elektronik', 'harga' => 80000, 'stok' => 15, 'kode_qr' => '8999988776654'],
    ['id' => 26, 'nama_barang' => 'Kursi Lipat', 'kategori' => 'Umum', 'harga' => 175000, 'stok' => 12, 'kode_qr' => '8998877665543'],
    ['id' => 27, 'nama_barang' => 'Meja Belajar', 'kategori' => 'Umum', 'harga' => 520000, 'stok' => 7, 'kode_qr' => '8997766554432'],
    ['id' => 28, 'nama_barang' => 'Kotak Pensil', 'kategori' => 'Umum', 'harga' => 23000, 'stok' => 48, 'kode_qr' => '8996655443320'],
    ['id' => 29, 'nama_barang' => 'Flashdisk 64GB', 'kategori' => 'Elektronik', 'harga' => 90000, 'stok' => 28, 'kode_qr' => '8995544332209'],
    ['id' => 30, 'nama_barang' => 'Charger HP', 'kategori' => 'Elektronik', 'harga' => 75000, 'stok' => 32, 'kode_qr' => '8994433221108'],
];

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    // Return semua data
    echo json_encode(["status" => "success", "data" => $dummyData]);
} 
elseif ($method === 'POST') {
    // Ambil data JSON yang dikirimkan via fetch
    $input = json_decode(file_get_contents('php://input'), true);
    // Masukkan input ke database SQL (INSERT INTO barang ...)
    echo json_encode(["status" => "success", "message" => "Data berhasil disimpan"]);
}
?>