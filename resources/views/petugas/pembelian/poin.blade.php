@extends('template.app')
@section('title', 'Poin Member')
@section('breadcrumb', 'Poin Member')

@section('content')
<div class="max-w-md mx-auto">
    <h1 class="font-bold mb-3">{{ $pembeli['status_member'] === 'member' ? 'Poin Member' : 'Konfirmasi Pembayaran' }}</h1>

    <div class="bg-white border rounded p-4">
        @if($pembeli['status_member'] === 'member')
            <div class="text-center mb-4">
                <div class="w-14 h-14 bg-gradient-to-br from-yellow-400 to-orange-400 rounded-full flex items-center justify-center mx-auto mb-2">
                    <i class="bi bi-star-fill text-white text-xl"></i>
                </div>
                <p class="font-bold">{{ $isNewMember ? 'Member Baru' : $member->nama }}</p>
                <p class="text-xs text-gray-500">{{ $pembeli['no_telepon'] }}</p>
            </div>

            @php $canUsePoin = !$isNewMember && $member && $member->pembelians()->count() > 0; @endphp

            @if(!$canUsePoin)
                <div class="bg-yellow-50 border border-yellow-200 rounded p-2 mb-3 text-xs text-yellow-800 text-center">
                    Poin belum dapat digunakan pada pembelian pertama.
                </div>
            @else
                <div class="bg-blue-50 rounded p-3 mb-3 flex justify-between items-center">
                    <div><p class="text-xs text-gray-500">Poin Tersedia</p><p class="text-2xl font-bold text-blue-600">{{ $member->poin }}</p></div>
                    <i class="bi bi-coin text-4xl text-blue-300"></i>
                </div>
            @endif
        @endif

        <form action="{{ route('petugas.pembelian.store') }}" method="POST">
            @csrf
            @if($pembeli['status_member'] === 'member' && $isNewMember)
                <div class="mb-3">
                    <label class="block text-sm mb-1">Nama Member</label>
                    <input type="text" name="nama_member_baru" class="w-full px-3 py-2 border rounded text-sm" placeholder="Masukkan nama member" required>
                </div>
            @endif

            @if(isset($canUsePoin) && $canUsePoin)
                <div class="mb-3">
                    <label class="block text-sm mb-1">Gunakan Poin</label>
                    <input type="number" name="poin_digunakan" id="poinInput" value="0" min="0" max="{{ min($member->poin, $pembeli['total']) }}" class="w-full px-3 py-2 border rounded text-sm">
                    <p class="text-xs text-gray-400 mt-1">Maks: {{ min($member->poin, $pembeli['total']) }} poin</p>
                </div>
            @else
                <input type="hidden" name="poin_digunakan" value="0">
            @endif

            <div class="bg-gray-50 rounded p-3 mb-3 text-sm space-y-1">
                @if(isset($canUsePoin) && $canUsePoin)
                <div class="flex justify-between"><span>Total:</span><span class="font-semibold">Rp {{ number_format($pembeli['total'], 0, ',', '.') }}</span></div>
                <div class="flex justify-between text-red-500"><span>Poin:</span><span id="poinUsed">- Rp 0</span></div>
                <div class="flex justify-between font-bold border-t pt-1"><span>Bayar:</span><span id="totalFinal">Rp {{ number_format($pembeli['total'], 0, ',', '.') }}</span></div>
                @else
                <div class="flex justify-between font-bold"><span>Bayar:</span><span>Rp {{ number_format($pembeli['total'], 0, ',', '.') }}</span></div>
                @endif
                @if($pembeli['status_member'] === 'member')
                <div class="flex justify-between text-green-600"><span>Poin Dapat:</span><span>+ {{ $poinDidapat }}</span></div>
                @endif
            </div>

            <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded text-sm">Selanjutnya</button>
        </form>
    </div>
</div>

@if(isset($canUsePoin) && $canUsePoin)
<script>
const poinInput = document.getElementById('poinInput');
const total = {{ $pembeli['total'] }};
const maxPoin = {{ min($member->poin, $pembeli['total']) }};

poinInput.addEventListener('input', function() {
    let poin = Math.min(parseInt(this.value) || 0, maxPoin);
    this.value = poin;
    document.getElementById('poinUsed').textContent = '- Rp ' + poin.toLocaleString('id-ID');
    document.getElementById('totalFinal').textContent = 'Rp ' + (total - poin).toLocaleString('id-ID');
});
</script>
@endif
@endsection