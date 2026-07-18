<?php
session_start();
if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Barang - Toko PWA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.292.0/lucide.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="max-w-5xl mx-auto p-6">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold">Data Barang</h1>
                <p class="text-slate-600">Daftar produk yang tersedia.</p>
            </div>
            <nav class="flex gap-2 flex-wrap">
                <a href="beranda.php" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Beranda</a>
                <a href="barang.php" class="px-3 py-2 rounded-lg bg-indigo-600 text-white">Barang</a>
                <a href="laporan.php" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Laporan</a>
                <a href="logout.php" class="px-3 py-2 rounded-lg bg-red-600 text-white">Logout</a>
            </nav>
        </header>

        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm">
            <p class="text-slate-600">Data barang akan dimuat dari API.</p>
        </div>
    </div>
</body>
</html>
