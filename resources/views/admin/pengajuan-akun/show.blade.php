@extends('layouts.admin')

@section('title', 'Detail Pengajuan Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Detail Pengajuan Akun</h1>
        <p class="text-gray-500">Periksa data akun sebelum menyetujui atau menolak.</p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <div class="lg:col-span-2 bg-white rounded-lg border p-5">
            <h2 class="font-semibold mb-4">Data Pemohon</h2>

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
                    <p class="text-gray-500">Tanggal Pengajuan</p>
                    <p class="font-medium">{{ $user->created_at->format('d/m/Y H:i') }}</p>
                </div>

                <div class="md:col-span-2">
                    <p class="text-gray-500">Alamat</p>
                    <p class="font-medium">{{ $user->alamat }}</p>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-lg border p-5">
                <h2 class="font-semibold mb-3">Setujui Akun</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Jika data sesuai dengan data warga desa, setujui akun agar user dapat login.
                </p>

                <form method="POST" action="{{ route('admin.pengajuan-akun.setujui', $user) }}"
                    onsubmit="return confirm('Setujui pengajuan akun ini?')">
                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                        Setujui Akun
                    </button>
                </form>
            </div>

            <div class="bg-white rounded-lg border p-5">
                <h2 class="font-semibold mb-3">Tolak Akun</h2>
                <p class="text-sm text-gray-500 mb-4">
                    Jika data tidak sesuai, isi alasan penolakan. NIK tidak bisa digunakan daftar ulang selama data ini belum dihapus.
                </p>

                <form method="POST" action="{{ route('admin.pengajuan-akun.tolak', $user) }}">
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="alasan_penolakan" class="block text-sm font-medium text-gray-700">
                            Alasan Penolakan
                        </label>
                        <textarea id="alasan_penolakan"
                            name="alasan_penolakan"
                            rows="4"
                            required
                            class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                            placeholder="Contoh: NIK dan data pemohon tidak sesuai dengan data warga desa.">{{ old('alasan_penolakan') }}</textarea>

                        @error('alasan_penolakan')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit"
                        onclick="return confirm('Tolak pengajuan akun ini?')"
                        class="mt-4 w-full px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        Tolak Akun
                    </button>
                </form>
            </div>

            <a href="{{ route('admin.pengajuan-akun.index') }}"
                class="block text-center px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                Kembali
            </a>
        </div>
    </div>
@endsection
