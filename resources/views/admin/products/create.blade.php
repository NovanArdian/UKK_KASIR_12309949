@extends('template.app')
@section('title', 'Tambah Produk')
@section('breadcrumb', 'Tambah Produk')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-xl">
        <div class="bg-white border rounded p-4">
            <div class="flex justify-between mb-3">
                <h1 class="text-lg font-bold">Tambah Produk</h1>
                <a href="{{ route('admin.products.index') }}" class="px-3 py-1 bg-gray-200 rounded text-sm">Kembali</a>
            </div>

            <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm mb-1">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" class="w-full px-3 py-2 border rounded" required>
                    @error('nama_produk')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Harga</label>
                    <input type="text" name="harga" id="harga" value="{{ old('harga') }}" class="w-full px-3 py-2 border rounded" required>
                    @error('harga')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Stok</label>
                    <input type="number" name="stok" value="{{ old('stok') }}" class="w-full px-3 py-2 border rounded" required min="0">
                    @error('stok')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Gambar</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full px-3 py-2 border rounded">
                    @error('gambar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-2">
                    <button type="reset" class="flex-1 px-3 py-2 bg-gray-200 rounded text-sm">Reset</button>
                    <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded text-sm">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
const harga = document.getElementById('harga');
harga.addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '');
    e.target.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
});
</script>
@endsection