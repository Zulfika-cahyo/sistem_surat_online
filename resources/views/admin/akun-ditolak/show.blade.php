@extends('layouts.admin')

@section('title', 'Detail Akun Ditolak')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Detail Akun Ditolak</h1>
        <p class="text-gray-500">
            Admin dapat mengaktifkan kembali akun atau menghapus data agar NIK bisa daftar ulang.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg border p-5">
            <h2 class="font-semibold mb-4">Data Akun</h2>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                <div>
                    <p class="text-gray-500">NIK</p>
                    <p class="font-medium">{{ $user->nik }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Nama Lengkap</p>
                    <p class="font-medium">{{ $user->name }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Jenis Kelamin</p>
                    <p class="font-medium">
                        {{ $user->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">No Telepon</p>
                    <p class="font-medium">{{ $user->no_telp }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Email</p>
                    <p class="font-medium">{{ $user->email }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Status</p>
                    <span class="inline-flex px-2 py-1 rounded bg-red-100 text-red-700 text-xs">
                        Ditolak
                    </span>
                </div>

                <div>
                    <p class="text-gray-500">Tanggal Daftar</p>
                    <p class="font-medium">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <div>
                    <p class="text-gray-500">Tanggal Ditolak</p>
                    <p class="font-medium">{{ $user->verified_at?->format('d/m/Y H:i') ?? '-' }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Alamat</p>
                    <p class="font-medium">{{ $user->alamat }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Alasan Penolakan</p>
                    <div class="mt-1 rounded bg-red-50 border border-red-200 p-3 text-red-700">
                        {{ $user->alasan_penolakan ?? '-' }}
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg border p-5">
                <h2 class="font-semibold mb-3">Aktifkan Akun</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Gunakan aksi ini jika admin ingin mengubah status akun yang ditolak menjadi aktif.
                </p>

                <form method="POST" action="{{ route('admin.akun-ditolak.aktifkan', $user) }}"
                    onsubmit="return confirm('Aktifkan akun ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Aktifkan Akun
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-lg border p-5">
                <h2 class="font-semibold mb-3">Hapus Data Akun</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Jika data dihapus, NIK dapat digunakan kembali untuk pengajuan akun baru.
                </p>

                <form method="POST" action="{{ route('admin.akun-ditolak.hapus', $user) }}"
                    onsubmit="return confirm('Hapus permanen akun ini? NIK akan bisa digunakan daftar ulang.')">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Hapus Akun Ditolak
                    </button>
                </form>
            </div>

            <a href="{{ route('admin.akun-ditolak.index') }}"
                class="block text-center px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                Kembali
            </a>
        </div>
    </div>
@endsection
