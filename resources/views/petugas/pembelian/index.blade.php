@extends('template.app')
@section('title', 'Pembelian')
@section('breadcrumb', 'Pembelian')

@section('content')
<div class="flex justify-between mb-3">
    <h1 class="text-lg font-bold">Pembelian</h1>
    <div class="flex gap-2">
        <a href="{{ route('petugas.pembelian.export') }}" class="px-3 py-1 bg-green-600 text-white rounded text-sm">Export</a>
        <a href="{{ route('petugas.pembelian.create') }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">+ Transaksi</a>
    </div>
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
                <tr><td colspan="5" class="px-3 py-4 text-center text-gray-500">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="modal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center p-4">
    <div class="bg-white rounded w-full max-w-lg max-h-[90vh] overflow-y-auto p-5">
        <div class="flex justify-between mb-4">
            <h3 class="font-bold text-base">Detail Pembelian</h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">✕</button>
        </div>
        <div id="content"></div>
    </div>
</div>

<script>
const data = @json($pembelians);
function openModal(id) {
    const d = data.find(p => p.id === id);
    const memberLeft = d.member
        ? `<p class="text-sm">Member Status : <span class="font-medium">Member</span></p>
           <p class="text-sm">No. HP : ${d.member.no_telepon}</p>
           <p class="text-sm">Poin Digunakan : ${d.poin_digunakan}</p>`
        : `<p class="text-sm">Member Status : <span class="font-medium">Bukan Member</span></p>`;
    const memberRight = d.member
        ? `<p class="text-sm">Bergabung Sejak : ${new Date(d.member.created_at).toLocaleDateString('id-ID', {day:'numeric',month:'long',year:'numeric'})}</p>`
        : '';
    const rows = d.detail_pembelians.map(dt => `
        <tr class="border-b">
            <td class="py-2 pr-3">${dt.product.nama_produk}</td>
            <td class="py-2 text-center">${dt.jumlah}</td>
            <td class="py-2 text-right">Rp. ${Number(dt.harga_satuan).toLocaleString('id-ID')}</td>
            <td class="py-2 text-right">Rp. ${Number(dt.subtotal).toLocaleString('id-ID')}</td>
        </tr>`).join('');
    let html = `
        <div class="text-sm space-y-4">
            <div class="flex justify-between">
                <div class="space-y-1">${memberLeft}</div>
                <div class="space-y-1 text-right">${memberRight}</div>
            </div>
            <table class="w-full text-sm border-t pt-2">
                <thead><tr class="border-b">
                    <th class="py-2 text-left">Nama Produk</th>
                    <th class="py-2 text-center">Qty</th>
                    <th class="py-2 text-right">Harga</th>
                    <th class="py-2 text-right">Sub Total</th>
                </tr></thead>
                <tbody>${rows}</tbody>
                <tfoot><tr>
                    <td colspan="3" class="py-2 text-right font-semibold">Total</td>
                    <td class="py-2 text-right font-bold">Rp. ${Number(d.total_harga).toLocaleString('id-ID')}</td>
                </tr></tfoot>
            </table>
            <div class="text-center text-gray-500 border-t pt-3">
                <p>Dibuat pada : ${new Date(d.created_at).toLocaleString('id-ID')}</p>
                <p>Oleh : ${d.user.nama}</p>
            </div>
            <div class="text-right">
                <button onclick="closeModal()" class="px-4 py-2 bg-gray-700 text-white rounded text-sm">Tutup</button>
            </div>
        </div>`;
    document.getElementById('content').innerHTML = html;
    document.getElementById('modal').classList.remove('hidden');
}
function closeModal() { document.getElementById('modal').classList.add('hidden'); }
</script>
@endsection