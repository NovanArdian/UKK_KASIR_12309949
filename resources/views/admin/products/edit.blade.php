@extends('template.app')
@section('title', 'Edit Produk')
@section('breadcrumb', 'Edit Produk')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-xl">
        <div class="bg-white border rounded p-4">
            <div class="flex justify-between mb-3">
                <h1 class="text-lg font-bold">Edit Produk</h1>
                <a href="{{ route('admin.products.index') }}" class="px-3 py-1 bg-gray-200 rounded text-sm">Kembali</a>
            </div>

            <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block text-sm mb-1">Nama Produk</label>
                    <input type="text" name="nama_produk" value="{{ old('nama_produk', $product->nama_produk) }}" class="w-full px-3 py-2 border rounded" required>
                    @error('nama_produk')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Harga</label>
                    <input type="text" name="harga" id="harga" value="{{ old('harga', number_format($product->harga, 0, ',', '.')) }}" class="w-full px-3 py-2 border rounded" required>
                    @error('harga')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Stok</label>
                    <input type="text" value="{{ $product->stok }}" class="w-full px-3 py-2 border rounded bg-gray-100" readonly>
                </div>
                @if($product->gambar)
                    <div class="mb-3">
                        <img src="{{ asset('storage/' . $product->gambar) }}" class="w-20 h-20 object-cover rounded">
                    </div>
                @endif
                <div class="mb-3">
                    <label class="block text-sm mb-1">Gambar Baru</label>
                    <input type="file" name="gambar" accept="image/*" class="w-full px-3 py-2 border rounded">
                    @error('gambar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.products.index') }}" class="flex-1 px-3 py-2 bg-gray-200 rounded text-center text-sm">Batal</a>
                    <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded text-sm">Update</button>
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