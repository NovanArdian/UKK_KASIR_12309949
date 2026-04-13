<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Akses Ditolak</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-gray-50">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="max-w-md w-full text-center">
            <div class="bg-white rounded-2xl shadow-xl p-8">
                <div class="w-24 h-24 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
                    <i class="bi bi-shield-x text-red-600 text-5xl"></i>
                </div>
                
                <h1 class="text-6xl font-bold text-gray-800 mb-4">403</h1>
                <h2 class="text-2xl font-bold text-gray-800 mb-4">Akses Ditolak</h2>
                <p class="text-gray-600 mb-8">{{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}</p>
                
                <div class="space-y-3">
                    <a href="{{ url()->previous() }}" class="block w-full px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition font-semibold">
                        <i class="bi bi-arrow-left mr-2"></i>Kembali
                    </a>
                    <a href="/dashboard" class="block w-full px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition font-semibold">
                        <i class="bi bi-house mr-2"></i>Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>