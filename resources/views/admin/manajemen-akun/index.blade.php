@extends('layouts.admin')

@section('title', 'Manajemen Akun')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Manajemen Akun</h1>
            <p class="text-gray-500">Kelola akun admin dan user.</p>
        </div>

        <a href="{{ route('admin.manajemen-akun.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Tambah Akun
        </a>
    </div>

    <div class="bg-white rounded-lg border p-4 mb-4">
        <form method="GET" action="{{ route('admin.manajemen-akun.index') }}"
            class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari nama, email, NIK, NIP..."
                class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

            <select name="role" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Role</option>
                <option value="admin" @selected($role === 'admin')>Admin</option>
                <option value="user" @selected($role === 'user')>User</option>
            </select>

            <select name="status" class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="pending" @selected($status === 'pending')>Pending</option>
                <option value="active" @selected($status === 'active')>Active</option>
                <option value="rejected" @selected($status === 'rejected')>Rejected</option>
                <option value="inactive" @selected($status === 'inactive')>Inactive</option>
            </select>

            <div class="flex gap-2">
                <button type="submit" class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900">
                    Filter
                </button>

                <a href="{{ route('admin.manajemen-akun.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                    Reset
                </a>
            </div>
        </form>
    </div>

    <div class="bg-white rounded-lg border">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Identitas</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">Role</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $users->firstItem() + $loop->index }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $user->name }}</div>
                                <div class="text-xs text-gray-500">{{ $user->no_telp }}</div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($user->role === 'admin')
                                    <div>NIP: {{ $user->nip ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->jabatan ?? '-' }}</div>
                                @else
                                    <div>NIK: {{ $user->nik ?? '-' }}</div>
                                    <div class="text-xs text-gray-500">{{ $user->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-blue-100 text-blue-700' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded text-xs bg-gray-100 text-gray-700">
                                    {{ ucfirst($user->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2">
                                    <a href="{{ route('admin.manajemen-akun.edit', $user) }}"
                                        class="px-3 py-1.5 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    @if ($user->id !== auth()->id())
                                        <form method="POST"
                                            action="{{ route('admin.manajemen-akun.destroy', $user) }}"
                                            onsubmit="return confirm('Hapus akun ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="px-3 py-1.5 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Data akun tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t">
            {{ $users->links() }}
        </div>
    </div>
@endsection
