@extends('layouts.admin')

@section('title', 'Akun Ditolak')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Akun Ditolak</h1>
        <p class="text-gray-500">
            Daftar akun warga yang pengajuannya ditolak oleh admin.
        </p>
    </div>

    <div class="bg-white rounded-lg border">
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">NIK</th>
                        <th class="px-4 py-3 text-left">Nama</th>
                        <th class="px-4 py-3 text-left">Email</th>
                        <th class="px-4 py-3 text-left">No Telepon</th>
                        <th class="px-4 py-3 text-left">Ditolak Pada</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $user)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $users->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3">{{ $user->nik }}</td>
                            <td class="px-4 py-3">{{ $user->name }}</td>
                            <td class="px-4 py-3">{{ $user->email }}</td>
                            <td class="px-4 py-3">{{ $user->no_telp }}</td>
                            <td class="px-4 py-3">
                                {{ $user->verified_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <a href="{{ route('admin.akun-ditolak.show', $user) }}"
                                    class="inline-flex items-center px-3 py-1.5 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                                    Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Belum ada akun ditolak.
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
