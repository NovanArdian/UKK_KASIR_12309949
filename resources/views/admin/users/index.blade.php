@extends('template.app')
@section('title', 'User')
@section('breadcrumb', 'User')

@section('content')
<div class="flex justify-between mb-3">
    <h1 class="text-lg font-bold">User</h1>
    <a href="{{ route('admin.users.create') }}" class="px-3 py-1 bg-blue-600 text-white rounded text-sm">+ Tambah</a>
</div>

@if(session('success'))
    <div class="bg-green-50 border border-green-200 text-green-700 px-3 py-2 rounded text-sm mb-3">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="bg-red-50 border border-red-200 text-red-700 px-3 py-2 rounded text-sm mb-3">{{ session('error') }}</div>
@endif

<div class="bg-white border rounded">
    <table class="w-full text-sm">
        <thead class="bg-gray-50 border-b">
            <tr>
                <th class="px-3 py-2 text-left">No</th>
                <th class="px-3 py-2 text-left">Username</th>
                <th class="px-3 py-2 text-left">Nama</th>
                <th class="px-3 py-2 text-left">Email</th>
                <th class="px-3 py-2 text-left">Role</th>
                <th class="px-3 py-2 text-center">Aksi</th>
            </tr>
        </thead>
        <tbody class="divide-y">
            @forelse($users as $u)
                <tr>
                    <td class="px-3 py-2">{{ $loop->iteration }}</td>
                    <td class="px-3 py-2">{{ $u->username }}</td>
                    <td class="px-3 py-2">{{ $u->nama }}</td>
                    <td class="px-3 py-2">{{ $u->email }}</td>
                    <td class="px-3 py-2">{{ ucfirst($u->role) }}</td>
                    <td class="px-3 py-2">
                        <div class="flex justify-center gap-1">
                            <a href="{{ route('admin.users.edit', $u) }}" class="px-2 py-1 bg-yellow-600 text-white text-xs rounded">Edit</a>
                            @if($u->id !== auth()->id())
                                <button onclick="openDelete({{ $u->id }}, '{{ $u->nama }}')" class="px-2 py-1 bg-red-600 text-white text-xs rounded">Hapus</button>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="px-3 py-4 text-center text-gray-500">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div id="deleteModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center">
    <div class="bg-white rounded p-4 w-96">
        <h3 class="font-bold mb-3">Hapus User</h3>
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
function openDelete(id, name) {
    document.getElementById('deleteModal').classList.remove('hidden');
    document.getElementById('deleteName').textContent = name;
    document.getElementById('deleteForm').action = `/admin/users/${id}`;
}
function closeDelete() { document.getElementById('deleteModal').classList.add('hidden'); }
</script>
@endsection