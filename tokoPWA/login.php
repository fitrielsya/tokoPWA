<?php
session_start();

// Cek apakah sudah login
if (isset($_SESSION['login']) && $_SESSION['login'] === true) {
    header("Location: dashboard.php");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (($username === 'admin' || $username === 'kasir') && $password === 'password') {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Toko PWA</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/lucide/0.292.0/lucide.min.css" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="min-h-screen bg-slate-50 font-sans flex items-center justify-center p-4">
    
    <div class="w-full max-w-md bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="p-8 text-center flex flex-col items-center">
            <div class="bg-indigo-600 p-3 rounded-xl text-white mb-4">
                <i data-lucide="package" style="width: 28px; height: 28px;"></i>
            </div>
            <h1 class="text-2xl font-bold text-slate-800 mb-1">Toko PWA</h1>
            <p class="text-slate-500 text-sm mb-6">Aplikasi Terintegrasi — Pertemuan 3 s/d 9</p>

            <div class="flex flex-wrap justify-center gap-2 text-[10px] font-bold uppercase mb-8">
                <span class="bg-green-100 text-green-700 px-2 py-1 rounded border border-green-200">P3 - Fetch API</span>
                <span class="bg-purple-100 text-purple-700 px-2 py-1 rounded border border-purple-200">P4 - PWA</span>
                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded border border-yellow-200">P5 - POST</span>
                <span class="bg-red-100 text-red-700 px-2 py-1 rounded border border-red-200">P6 - DELETE</span>
                <span class="bg-blue-100 text-blue-700 px-2 py-1 rounded border border-blue-200">P7 - PUT</span>
                <span class="bg-teal-100 text-teal-700 px-2 py-1 rounded border border-teal-200">P8 - Deploy</span>
                <span class="bg-fuchsia-100 text-fuchsia-700 px-2 py-1 rounded border border-fuchsia-200">P9 - Auth</span>
            </div>

            <?php if ($error): ?>
                <div class="w-full bg-red-100 text-red-700 p-3 rounded-lg text-sm mb-4 border border-red-200 font-medium">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" class="w-full text-left space-y-4">
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Username</label>
                    <input 
                        type="text" 
                        name="username"
                        placeholder="Masukkan username..."
                        class="w-full px-4 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm"
                        required
                    />
                </div>
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Password</label>
                    <div class="relative">
                        <input 
                            type="password" 
                            name="password"
                            id="password-input"
                            placeholder="Masukkan password..."
                            class="w-full pl-4 pr-10 py-2 border border-slate-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent text-sm"
                            required
                        />
                        <button 
                            type="button" 
                            onclick="togglePassword()"
                            class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600"
                        >
                            <i data-lucide="eye" style="width: 18px; height: 18px;"></i>
                        </button>
                    </div>
                </div>
                
                <button type="submit" class="w-full bg-indigo-600 text-white font-medium py-2.5 rounded-lg hover:bg-indigo-700 flex items-center justify-center gap-2 mt-2">
                    <i data-lucide="log-in" style="width: 18px; height: 18px;"></i> Masuk ke Dashboard
                </button>
            </form>

            <div class="w-full mt-6 bg-green-50 border border-green-200 rounded-lg p-4 text-left">
                <div class="text-sm text-green-800 flex items-center gap-2 mb-2 font-medium">
                    🔑 Akun Demo (Password: <span class="bg-purple-100 text-purple-700 px-1.5 py-0.5 rounded text-[10px]">password</span> )
                </div>
                <div class="text-sm text-green-700">
                    Username: <span class="font-bold">admin</span> atau <span class="font-bold">kasir</span>
                </div>
            </div>

            <div class="mt-6 flex flex-wrap items-center justify-center gap-2 text-xs text-slate-500">
                <span class="bg-purple-100 text-purple-700 px-2 py-0.5 rounded font-bold border border-purple-200 text-[10px]">P9 - Token-Based Authentication</span>
                — Session PHP aktif
            </div>
        </div>
        <div class="bg-slate-50 border-t border-slate-200 py-3 text-center text-xs text-slate-400 font-medium">
            Sucipto, M.Kom • Platform Belajar PWA
        </div>
    </div>

    <script>
        lucide.createIcons();
        function togglePassword() {
            const input = document.getElementById('password-input');
            if (input.type === 'password') {
                input.type = 'text';
            } else {
                input.type = 'password';
            }
        }
    </script>
</body>
</html>
