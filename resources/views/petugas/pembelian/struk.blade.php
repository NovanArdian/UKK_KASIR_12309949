@extends('template.app')
@section('title', 'Struk Pembayaran')
@section('breadcrumb', 'Struk Pembayaran')

@section('content')
<div class="max-w-md mx-auto">
    <div class="text-center mb-3">
        <div class="w-14 h-14 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-2">
            <i class="bi bi-check-circle-fill text-green-600 text-3xl"></i>
        </div>
        <h1 class="font-bold">Pembayaran Berhasil!</h1>
        <p class="text-xs text-gray-500">Transaksi berhasil diproses</p>
    </div>

    <div class="bg-white border rounded p-4 mb-3" id="struk">
        <div class="text-center border-b pb-3 mb-3">
            <h2 class="font-bold">STRUK PEMBAYARAN</h2>
            <p class="text-xs text-gray-500">{{ $pembelian->created_at->format('d/m/Y H:i:s') }} · #{{ str_pad($pembelian->id, 6, '0', STR_PAD_LEFT) }}</p>
        </div>

        <div class="text-sm mb-3 space-y-1">
            <div class="flex justify-between"><span class="text-gray-500">Kasir</span><span class="font-semibold">{{ $pembelian->user->nama }}</span></div>
            <div class="flex justify-between"><span class="text-gray-500">Pembeli</span><span class="font-semibold">{{ $pembelian->nama_pembeli }}</span></div>
            @if($pembelian->member)
            <div class="flex justify-between"><span class="text-gray-500">Member</span><span class="font-semibold">{{ $pembelian->member->no_telepon }}</span></div>
            @endif
        </div>

        <table class="w-full text-xs border-t border-b py-2 mb-3">
            <thead><tr class="border-b"><th class="text-left py-1">Item</th><th class="text-center py-1">Qty</th><th class="text-right py-1">Harga</th><th class="text-right py-1">Sub</th></tr></thead>
            <tbody>
                @foreach($pembelian->detailPembelians as $d)
                <tr class="border-b">
                    <td class="py-1">{{ $d->product->nama_produk }}</td>
                    <td class="text-center py-1">{{ $d->jumlah }}</td>
                    <td class="text-right py-1">{{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                    <td class="text-right py-1">{{ number_format($d->subtotal, 0, ',', '.') }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="text-sm space-y-1 mb-3">
            @if($pembelian->poin_digunakan > 0)
            <div class="flex justify-between"><span>Subtotal</span><span>Rp {{ number_format($pembelian->total_harga + $pembelian->poin_digunakan, 0, ',', '.') }}</span></div>
            <div class="flex justify-between text-red-500"><span>Poin</span><span>- Rp {{ number_format($pembelian->poin_digunakan, 0, ',', '.') }}</span></div>
            @endif
            <div class="flex justify-between font-bold border-t pt-1"><span>Total</span><span>Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span>Bayar</span><span>Rp {{ number_format($pembelian->bayar, 0, ',', '.') }}</span></div>
            <div class="flex justify-between"><span>Kembalian</span><span>Rp {{ number_format($pembelian->kembalian, 0, ',', '.') }}</span></div>
            @if($pembelian->poin_didapat > 0)
            <div class="flex justify-between text-green-600 border-t pt-1"><span>Poin Dapat</span><span>+ {{ $pembelian->poin_didapat }}</span></div>
            @endif
        </div>

        <p class="text-center text-xs text-gray-400 border-t pt-2">Terima kasih atas kunjungan Anda!</p>
    </div>

    <div class="flex gap-2">
        <a href="{{ route('petugas.pembelian.create') }}" class="flex-1 py-2 bg-blue-600 text-white rounded text-center text-sm">Transaksi Baru</a>
        <a href="{{ route('petugas.pembelian.index') }}" class="flex-1 py-2 bg-gray-200 rounded text-center text-sm">Riwayat</a>
        <button onclick="window.print()" class="px-4 py-2 bg-green-600 text-white rounded text-sm">Print</button>
    </div>
</div>

<style>
@media print {
    body * { visibility: hidden; }
    #struk, #struk * { visibility: visible; }
    #struk { position: absolute; left: 0; top: 0; width: 100%; }
}
</style>
@endsection