@extends('template.app')
@section('title', 'Dashboard Petugas')
@section('breadcrumb', 'Dashboard')

@section('content')
<div class="space-y-4">
    <h1 class="text-xl font-bold">Dashboard Petugas</h1>

    <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-white rounded p-4 border">
            <p class="text-sm text-gray-600">Transaksi Hari Ini</p>
            <h3 class="text-2xl font-bold mt-1">{{ \App\Models\Pembelian::whereDate('created_at', today())->count() }}</h3>
        </div>
        <div class="bg-white rounded p-4 border">
            <p class="text-sm text-gray-600">Produk Tersedia</p>
            <h3 class="text-2xl font-bold mt-1">{{ \App\Models\Product::where('stok', '>', 0)->count() }}</h3>
        </div>
    </div>

    <div class="bg-white rounded p-4 border">
        <h2 class="font-bold mb-3">Quick Actions</h2>
        <div class="grid md:grid-cols-2 gap-3">
            <a href="{{ route('petugas.pembelian.create') }}" class="flex items-center gap-2 p-3 bg-blue-50 hover:bg-blue-100 rounded">
                <i class="bi bi-plus-circle text-blue-600"></i>
                <span class="text-sm text-blue-700">Transaksi Baru</span>
            </a>
            <a href="{{ route('petugas.pembelian.index') }}" class="flex items-center gap-2 p-3 bg-blue-50 hover:bg-blue-100 rounded">
                <i class="bi bi-file-earmark-text text-blue-600"></i>
                <span class="text-sm text-blue-700">Riwayat Transaksi</span>
            </a>
        </div>
    </div>
</div>
@endsection