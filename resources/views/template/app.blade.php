<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-gray-50">
    <!-- Navbar -->
    <nav class="fixed top-0 w-full bg-white border-b border-gray-200 z-50">
        <div class="flex items-center justify-between px-4 h-14">
            <div class="flex items-center space-x-3">
                <img src="https://spmb.smkwikrama.sch.id/assets/landing%20page/images/logo.png" alt="Logo" class="w-8 h-8">
                <span class="font-bold text-gray-800">Template UI</span>
            </div>
            <div class="flex items-center space-x-3">
                <span class="text-sm text-gray-600">{{ auth()->user()->nama }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-sm text-red-600 hover:text-red-700">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Sidebar -->
    <aside class="fixed left-0 top-14 w-56 h-[calc(100vh-3.5rem)] bg-white border-r border-gray-200 overflow-y-auto">
        <nav class="p-3 space-y-1">
            <a href="/dashboard" class="flex items-center space-x-2 px-3 py-2 rounded {{ request()->is('dashboard') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                <i class="bi bi-speedometer2"></i>
                <span class="text-sm">Dashboard</span>
            </a>
            
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('admin.products.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded {{ request()->is('admin/products*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-box-seam"></i>
                    <span class="text-sm">Produk</span>
                </a>
                <a href="{{ route('admin.pembelian.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded {{ request()->is('admin/pembelian*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-cart"></i>
                    <span class="text-sm">Pembelian</span>
                </a>
                <a href="{{ route('admin.users.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded {{ request()->is('admin/users*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-people"></i>
                    <span class="text-sm">User</span>
                </a>
            @else
                <a href="{{ route('petugas.products.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded {{ request()->is('petugas/products*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-box-seam"></i>
                    <span class="text-sm">Produk</span>
                </a>
                <a href="{{ route('petugas.pembelian.index') }}" class="flex items-center space-x-2 px-3 py-2 rounded {{ request()->is('petugas/pembelian*') ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' }}">
                    <i class="bi bi-cart"></i>
                    <span class="text-sm">Pembelian</span>
                </a>
            @endif
        </nav>
    </aside>

    <!-- Content -->
    <main class="ml-56 mt-14 p-4 min-h-[calc(100vh-3.5rem)]">
        @yield('content')
    </main>
</body>
</html>