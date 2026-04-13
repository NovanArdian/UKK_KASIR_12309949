@extends('template.app')
@section('title', 'Produk')
@section('breadcrumb', 'Produk')

@section('content')
<h1 class="text-lg font-bold mb-3">Produk</h1>

<div class="bg-white border rounded">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-3 py-2 text-left">No</th>
                <th class="px-3 py-2 text-left">Gambar</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">Harga</th>
                <th class="px-3 py-2 text-left">Stok</th>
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
                </tr>
            @empty
                <tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection