@extends('template.app')
@section('title', 'Transaksi Baru')
@section('breadcrumb', 'Transaksi Baru')

@section('content')
<div class="flex justify-between mb-3">
    <h1 class="font-bold">Pilih Produk</h1>
    <a href="{{ route('petugas.pembelian.index') }}" class="px-3 py-1 bg-gray-200 rounded text-sm">Kembali</a>
</div>

<div class="bg-blue-600 rounded p-3 text-white flex justify-between mb-3">
    <div><p class="text-xs opacity-75">Total</p><p class="font-bold" id="totalBelanja">Rp 0</p></div>
    <div class="text-right"><p class="text-xs opacity-75">Item</p><p class="font-bold" id="totalItem">0</p></div>
</div>

<div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2 mb-3">
    @foreach($products as $p)
    <div class="bg-white border rounded overflow-hidden">
        @if($p->gambar)
            <img src="{{ asset('storage/' . $p->gambar) }}" class="w-full h-24 object-contain bg-gray-100">
        @else
            <div class="w-full h-24 bg-gray-100 flex items-center justify-center text-gray-300"><i class="bi bi-image text-2xl"></i></div>
        @endif
        <div class="p-2">
            <p class="font-semibold text-xs truncate">{{ $p->nama_produk }}</p>
            <p class="text-blue-600 text-xs font-bold">Rp {{ number_format($p->harga, 0, ',', '.') }}</p>
            <p class="text-gray-400 text-xs mb-2">Stok: {{ $p->stok }}</p>
            <div class="flex items-center justify-between">
                <button onclick="postCart('{{ route('petugas.pembelian.remove-from-cart') }}', {{ $p->id }})" class="w-7 h-7 bg-red-100 text-red-600 rounded text-sm">-</button>
                <span class="text-sm font-bold" id="qty-{{ $p->id }}">0</span>
                <button onclick="addCart({{ $p->id }}, {{ $p->stok }})" class="w-7 h-7 bg-green-100 text-green-600 rounded text-sm">+</button>
            </div>
        </div>
    </div>
    @endforeach
</div>

<div class="flex justify-end">
    <button onclick="next()" id="nextBtn" class="px-4 py-2 bg-blue-600 text-white rounded disabled:opacity-40" disabled>Selanjutnya →</button>
</div>

<script>
let cart = @json(session('cart', []));
const CSRF = '{{ csrf_token() }}';

function update() {
    let total = 0, items = 0;
    document.querySelectorAll('[id^="qty-"]').forEach(el => el.textContent = 0);
    Object.values(cart).forEach(i => {
        total += i.subtotal; items += i.jumlah;
        const el = document.getElementById('qty-' + i.product_id);
        if (el) el.textContent = i.jumlah;
    });
    document.getElementById('totalBelanja').textContent = 'Rp ' + total.toLocaleString('id-ID');
    document.getElementById('totalItem').textContent = items;
    document.getElementById('nextBtn').disabled = items === 0;
}

async function postCart(url, id) {
    const res = await fetch(url, { method: 'POST', headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': CSRF }, body: JSON.stringify({ product_id: id }) });
    const data = await res.json();
    if (data.success) { cart = data.cart; update(); }
}

function addCart(id, stok) {
    if ((cart[id]?.jumlah || 0) >= stok) return alert('Stok tidak mencukupi!');
    postCart('{{ route("petugas.pembelian.add-to-cart") }}', id);
}

function next() {
    window.location.href = '{{ route("petugas.pembelian.create") }}?step=pembeli';
}

update();
</script>
@endsection