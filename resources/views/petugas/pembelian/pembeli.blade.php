@extends('template.app')
@section('title', 'Pembayaran')
@section('breadcrumb', 'Pembayaran')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="flex justify-between mb-3">
        <h1 class="font-bold">Pembayaran</h1>
        <a href="{{ route('petugas.pembelian.create') }}" class="px-3 py-1 bg-gray-200 rounded text-sm">Kembali</a>
    </div>

    <div class="grid md:grid-cols-2 gap-4">
        <div class="bg-white border rounded p-4">
            <h3 class="font-bold text-sm mb-3">Produk Dipilih</h3>
            @foreach($cart as $i)
            <div class="flex justify-between text-sm mb-2">
                <div>
                    <p class="font-semibold">{{ $i['nama'] }}</p>
                    <p class="text-gray-400 text-xs">Rp {{ number_format($i['harga'], 0, ',', '.') }} × {{ $i['jumlah'] }}</p>
                </div>
                <span class="font-semibold">Rp {{ number_format($i['subtotal'], 0, ',', '.') }}</span>
            </div>
            @endforeach
            <div class="border-t pt-2 flex justify-between font-bold text-sm">
                <span>Total</span>
                <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="bg-white border rounded p-4">
            <form action="{{ route('petugas.pembelian.store-pembeli') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="block text-sm mb-1">Status Member</label>
                    <select name="status_member" id="statusMember" class="w-full px-3 py-2 border rounded text-sm" required>
                        <option value="bukan_member" {{ old('status_member','bukan_member')==='bukan_member'?'selected':'' }}>Bukan Member</option>
                        <option value="member" {{ old('status_member')==='member'?'selected':'' }}>Member</option>
                    </select>
                    @error('status_member')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div id="memberField" class="mb-3 hidden">
                    <label class="block text-sm mb-1">No. Telepon Member</label>
                    <input type="text" name="no_telepon" id="noTelepon" value="{{ old('no_telepon') }}" class="w-full px-3 py-2 border rounded text-sm" placeholder="Nomor telepon">
                    <input type="hidden" name="nama_pembeli" id="namaPembeli">
                    <p id="memberInfo" class="text-xs text-gray-500 mt-1 hidden"></p>
                    @error('no_telepon')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <div class="mb-3">
                    <label class="block text-sm mb-1">Jumlah Bayar</label>
                    <input type="text" name="bayar" id="bayar" value="{{ old('bayar') }}" class="w-full px-3 py-2 border rounded text-sm" placeholder="Masukkan jumlah bayar" required>
                    <p id="kurangText" class="text-red-500 text-xs mt-1 hidden">Uang masih kurang!</p>
                    @error('bayar')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="w-full py-2 bg-blue-600 text-white rounded text-sm">Pesan</button>
            </form>
        </div>
    </div>
</div>

<script>
const statusMember = document.getElementById('statusMember');
const memberField = document.getElementById('memberField');
const noTelepon = document.getElementById('noTelepon');
const namaPembeli = document.getElementById('namaPembeli');
const memberInfo = document.getElementById('memberInfo');
const total = {{ $total }};

statusMember.addEventListener('change', () => {
    const isMember = statusMember.value === 'member';
    memberField.classList.toggle('hidden', !isMember);
    if (!isMember) namaPembeli.value = 'Bukan Member';
});

noTelepon.addEventListener('blur', async () => {
    const telepon = noTelepon.value.trim();
    if (!telepon) return;
    const data = await fetch(`/petugas/pembelian/check-member?no_telepon=${telepon}`).then(r => r.json());
    memberInfo.textContent = data.exists ? `Member: ${data.nama} (Poin: ${data.poin})` : 'Member baru akan dibuat';
    memberInfo.classList.remove('hidden');
    namaPembeli.value = data.exists ? data.nama : 'Member Baru';
});

document.getElementById('bayar').addEventListener('input', e => {
    let v = e.target.value.replace(/\D/g, '');
    e.target.value = v.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
    document.getElementById('kurangText').classList.toggle('hidden', (parseInt(v) || 0) >= total);
});

if (statusMember.value !== 'member') namaPembeli.value = 'Bukan Member';
else memberField.classList.remove('hidden');
</script>
@endsection