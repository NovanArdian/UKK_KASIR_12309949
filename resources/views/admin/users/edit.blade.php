@extends('template.app')
@section('title', 'Edit User')
@section('breadcrumb', 'Edit User')

@section('content')
<div class="flex justify-center">
    <div class="w-full max-w-xl">
        <div class="bg-white border rounded p-4">
            <div class="flex justify-between mb-3">
                <h1 class="text-lg font-bold">Edit User</h1>
                <a href="{{ route('admin.users.index') }}" class="px-3 py-1 bg-gray-200 rounded text-sm">Kembali</a>
            </div>

            <form action="{{ route('admin.users.update', $user) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label class="block text-sm mb-1">Username</label>
                    <input type="text" name="username" value="{{ old('username', $user->username) }}" class="w-full px-3 py-2 border rounded" required>
                    @error('username')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Nama</label>
                    <input type="text" name="nama" value="{{ old('nama', $user->nama) }}" class="w-full px-3 py-2 border rounded" required>
                    @error('nama')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email', $user->email) }}" class="w-full px-3 py-2 border rounded" required>
                    @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Password</label>
                    <input type="password" name="password" class="w-full px-3 py-2 border rounded">
                    @error('password')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="mb-3">
                    <label class="block text-sm mb-1">Role</label>
                    <select name="role" class="w-full px-3 py-2 border rounded" required>
                        <option value="">Pilih Role</option>
                        <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="petugas" {{ old('role', $user->role) === 'petugas' ? 'selected' : '' }}>Petugas</option>
                    </select>
                    @error('role')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('admin.users.index') }}" class="flex-1 px-3 py-2 bg-gray-200 rounded text-center text-sm">Batal</a>
                    <button type="submit" class="flex-1 px-3 py-2 bg-blue-600 text-white rounded text-sm">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection