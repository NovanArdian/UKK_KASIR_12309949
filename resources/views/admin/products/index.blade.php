@extends('template.app')
@section('title', 'Produk')
@section('breadcrumb', 'Produk')

@section('content')
<div class="flex justify-between mb-3">
    <h1 class="text-lg font-bold">Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">+ Tambah</a>
</div>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-3 py-2 rounded text-sm mb-3">{{ session('success') }}</div>
@endif

<div class="bg-white border rounded">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-3 py-2 text-left">No</th>
                <th class="px-3 py-2 text-left">Gambar</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">Harga</th>
                <th class="px-3 py-2 text-left">Stok</th>
                <th class="px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($products as $p)
                <tr>
                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                    <td class="px-3 py-2">
                        @if($p->gambar)
                            <img src="{{ asset('storage/' . $p->gambar) }}" class="w-10 h-10 object-cover rounded">
                        @else
                            <div class="w-10 h-10 bg-gray-200 rounded"></div>
                        @endif
                    </td>
                    <td class="px-3 py-2">{{ $p->nama_produk }}</td>
                    <td class="px-3 py-2">Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td class="px-3 py-2">{{ $p->stok }}</td>
                    <td class="px-3 py-2">
                        <div class="flex justify-center gap-1">
                            <button onclick="openStok({{ $p->id }}, '{{ $p->nama_produk }}', {{ $p->stok }})" class="px-2 py-1 bg-green-600 text-white text-xs rounded">Stok</button>
                            <a href="{{ route('admin.products.edit', $p) }}" class="px-2 py-1 bg-yellow-600 text-white text-xs rounded">Edit</a>
                            <button onclick="openDelete({{ $p->id }}, '{{ $p->nama_produk }}')" class="px-2 py-1 bg-red-600 text-white text-xs rounded">Hapus</button>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-4 text-center text-gray-500">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="stokModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-white rounded p-4 w-96">
        <h3 class="font-bold mb-3">Update Stok</h3>
        <form id="stokForm" method="POST">
            @csrf
            @method('PATCH')
            <div class="mb-3">
                <label class="block text-sm mb-1">Produk</label>
                <input type="text" id="productName" class="w-full px-3 py-2 border rounded bg-gray-50" readonly>
            </div>
            <div class="mb-3">
                <label class="block text-sm mb-1">Stok Baru</label>
                <input type="number" name="stok" id="stokInput" class="w-full px-3 py-2 border rounded" required min="0">
            </div>
            <div class="flex gap-2">
                <button type="button" onclick="closeStok()" class="flex-1 px-3 py-2 bg-gray-200 rounded text-sm">Batal</button>
                <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded text-sm">Update</button>
            </div>
        </form>
    </div>
</div>

<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-white rounded p-4 w-96">
        <h3 class="font-bold mb-3">Hapus Produk</h3>
        <p class="text-sm mb-4">Hapus <span id="deleteName" class="font-semibold"></span>?</p>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <div class="flex gap-2">
                <button type="button" onclick="closeDelete()" class="flex-1 px-3 py-2 bg-gray-200 rounded text-sm">Batal</button>
                <button type="submit" class="flex-1 px-3 py-2 bg-red-600 text-white rounded text-sm">Hapus</button>
            </div>
        </form>
    </div>
</div>

<script>
function openStok(id, name, stok) {
    document.getElementById('stokModal').classList.remove('hidden');
    document.getElementById('productName').value = name;
    document.getElementById('stokInput').value = stok;
    document.getElementById('stokForm').action = `/admin/products/${id}/stok`;
}
function closeStok() { document.getElementById('stokModal').classList.add('hidden'); }
function openDelete(id, name) {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteForm').action = `/admin/products/${id}`;
}
function closeDelete() { document.getElementById('deleteModal').classList.add('hidden'); }
</script>
@endsection