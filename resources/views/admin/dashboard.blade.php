@extends('template.app')
@section('title', 'Dashboard Admin')
@section('breadcrumb', 'Dashboard')

@section('content')
<h1 class="font-bold mb-4">Dashboard Admin</h1>

<div class="grid md:grid-cols-3 gap-4 mb-4">
    @foreach([['Total Produk', \App\Models\Product::count()], ['Total Transaksi', \App\Models\Pembelian::count()], ['Total User', \App\Models\User::count()]] as [$label, $val])
    <div class="bg-white rounded p-4 border">
        <p class="text-sm text-gray-500">{{ $label }}</p>
        <p class="text-2xl font-bold mt-1">{{ $val }}</p>
    </div>
    @endforeach
</div>

<div class="bg-white rounded p-4 border">
    <p class="font-bold mb-3">Quick Actions</p>
    <div class="grid md:grid-cols-3 gap-3">
        @foreach([['admin.products.create','bi-plus-circle','Tambah Produk'],['admin.users.create','bi-person-plus','Tambah User'],['admin.pembelian.index','bi-file-earmark-text','Lihat Laporan']] as [$route,$icon,$label])
        <a href="{{ route($route) }}" class="flex items-center gap-2 p-3 bg-blue-50 hover:bg-blue-100 rounded">
            <i class="bi {{ $icon }} text-blue-600"></i>
            <span class="text-sm text-blue-700">{{ $label }}</span>
        </a>
        @endforeach
    </div>
</div>
@endsection