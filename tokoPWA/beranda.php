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
    <title>Beranda - Toko PWA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.292.0/lucide.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="max-w-5xl mx-auto p-6">
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-3xl font-bold">Beranda Toko PWA</h1>
                <p class="text-slate-600">Halaman utama untuk akses cepat.</p>
            </div>
            <nav class="flex gap-2 flex-wrap">
                <a href="beranda.php" class="px-3 py-2 rounded-lg bg-indigo-600 text-white">Beranda</a>
                <a href="barang.php" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Barang</a>
                <a href="laporan.php" class="px-3 py-2 rounded-lg bg-slate-100 text-slate-700">Laporan</a>
                <a href="logout.php" class="px-3 py-2 rounded-lg bg-red-600 text-white">Logout</a>
            </nav>
        </header>

        <section class="grid gap-4 sm:grid-cols-3">
            <a href="barang.php" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md">
                <h2 class="font-semibold mb-2">Data Barang</h2>
                <p class="text-sm text-slate-600">Lihat daftar produk.</p>
            </a>
            <a href="laporan.php" class="block rounded-2xl border border-slate-200 bg-white p-5 shadow-sm hover:shadow-md">
                <h2 class="font-semibold mb-2">Laporan</h2>
                <p class="text-sm text-slate-600">Ringkasan stok dan nilai.</p>
            </a>
            <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h2 class="font-semibold mb-2">Info Singkat</h2>
                <p class="text-sm text-slate-600">Akses halaman utama sistem manajemen toko.</p>
            </div>
        </section>
    </div>
</body>
</html>
