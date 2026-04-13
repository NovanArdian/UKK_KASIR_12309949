@extends('template.app')
@section('title', 'Pembelian')
@section('breadcrumb', 'Pembelian')

@section('content')
<div class="flex justify-between mb-3">
    <h1 class="font-bold">Pembelian</h1>
    <a href="{{ route('admin.pembelian.export') }}" class="px-3 py-1 bg-green-600 text-white rounded text-sm">Export</a>
</div>

<div class="bg-white border rounded">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-3 py-2 text-left">No</th>
                <th class="px-3 py-2 text-left">Tanggal</th>
                <th class="px-3 py-2 text-left">Pembeli</th>
                <th class="px-3 py-2 text-left">Total</th>
                <th class="px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($pembelians as $p)
            <tr>
                <td class="px-3 py-2">{{ $loop->iteration }}</td>
                <td class="px-3 py-2">{{ $p->created_at->format('d/m/Y H:i') }}</td>
                <td class="px-3 py-2">{{ $p->nama_pembeli }}</td>
                <td class="px-3 py-2">Rp {{ number_format($p->total_harga, 0, ',', '.') }}</td>
                <td class="px-3 py-2 text-center">
                    <button onclick="openModal({{ $p->id }})" class="px-2 py-1 bg-blue-600 text-white text-xs rounded">Lihat</button>
                </td>
            </tr>
            @empty
            <tr><td colspan="5" class="px-3 py-4 text-center text-gray-400">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded w-full max-w-lg max-h-[90vh] overflow-y-auto p-5">
        <div class="flex justify-between mb-4">
            <h3 class="font-bold">Detail Pembelian</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">✕</button>
        </div>
        <div id="modalContent"></div>
    </div>
</div>

<script>
const data = @json($pembelians);
const fmt = n => Number(n).toLocaleString('id-ID');
const fmtDate = d => new Date(d).toLocaleString('id-ID');

function openModal(id) {
    const d = data.find(p => p.id === id);
    const rows = d.detail_pembelians.map(dt => `
        <tr class="border-b">
            <td class="py-1">${dt.product.nama_produk}</td>
            <td class="py-1 text-center">${dt.jumlah}</td>
            <td class="py-1 text-right">Rp ${fmt(dt.harga_satuan)}</td>
            <td class="py-1 text-right">Rp ${fmt(dt.subtotal)}</td>
        </tr>`).join('');

    document.getElementById('modalContent').innerHTML = `
        <div class="text-sm space-y-3">
            <div class="space-y-1">
                <p>Status: <b>${d.member ? 'Member' : 'Bukan Member'}</b></p>
                ${d.member ? `<p>No. HP: ${d.member.no_telepon}</p><p>Poin Digunakan: ${d.poin_digunakan}</p>` : ''}
            </div>
            <table class="w-full text-xs border-t pt-2">
                <thead><tr class="border-b">
                    <th class="py-1 text-left">Produk</th><th class="py-1 text-center">Qty</th>
                    <th class="py-1 text-right">Harga</th><th class="py-1 text-right">Subtotal</th>
                </tr></thead>
                <tbody>${rows}</tbody>
                <tfoot><tr>
                    <td colspan="3" class="py-2 text-right font-semibold">Total</td>
                    <td class="py-2 text-right font-bold">Rp ${fmt(d.total_harga)}</td>
                </tr></tfoot>
            </table>
            <p class="text-xs text-gray-400 text-center border-t pt-2">${fmtDate(d.created_at)} · ${d.user.nama}</p>
            <div class="text-right"><button onclick="closeModal()" class="px-4 py-2 bg-gray-700 text-white rounded text-sm">Tutup</button></div>
        </div>`;
    document.getElementById('modal').classList.remove('hidden');
}

function closeModal() { document.getElementById('modal').classList.add('hidden'); }
</script>
@endsection