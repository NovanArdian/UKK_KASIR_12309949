<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TokoPan</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>

<body class="bg-gradient-to-br from-blue-50 via-white to-blue-100 min-h-screen">

    <!-- Navbar -->
    <nav class="flex justify-between items-center max-w-6xl mx-auto p-4">
        <div class="flex items-center gap-2">
            <img src="https://spmb.smkwikrama.sch.id/assets/landing%20page/images/logo.png" class="w-10 h-10">
            <span class="font-bold text-gray-800 text-lg">TokoPan</span>
        </div>
    </nav>

    <!-- Hero -->
    <section class="text-center max-w-3xl mx-auto mt-12 px-4">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-800 leading-tight">
            Dengan TokoPan <span class="text-blue-600">Insyaallah Amanah</span>
        </h1>

        <p class="text-gray-500 mt-4 text-lg">
            Aplikasi kasir untuk transaksi, stok, dan laporan 
        </p>

        <div class="mt-6 flex justify-center gap-4 flex-wrap">
            <a href="/login"
               class="px-6 py-3 bg-blue-600 text-white rounded-xl shadow hover:bg-blue-700 transition">
               Yuk Ah !
            </a>
        </div>
    </section>

    <section id="fitur" class="max-w-6xl mx-auto mt-16 px-4">
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition">
                <div class="w-12 h-12 flex items-center justify-center bg-blue-100 rounded-lg mb-4">
                   <i class="bi bi-file-earmark-arrow-up text-blue-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">Export Data</h3>
                <p class="text-gray-500 text-sm">
                    Tersedia Export Data by Excel 
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition">
                <div class="w-12 h-12 flex items-center justify-center bg-blue-100 rounded-lg mb-4">
                    <i class="bi bi-box-seam text-blue-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">Manajemen Stok</h3>
                <p class="text-gray-500 text-sm">
                    Update stok barang
                </p>
            </div>

            <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-lg transition">
                <div class="w-12 h-12 flex items-center justify-center bg-blue-100 rounded-lg mb-4">
                    <i class="bi bi-graph-up text-blue-600 text-xl"></i>
                </div>
                <h3 class="font-semibold text-gray-800 mb-2">Laporan Penjualan</h3>
                <p class="text-gray-500 text-sm">
                    Tersedia Laporan Penjualan 
                </p>
            </div>

        </div>
    </section>

    <footer class="text-center text-gray-400 text-sm mt-16 mb-6">
        © 2026 Novan Ardian. All rights reserved.
    </footer>
</body>
</html>