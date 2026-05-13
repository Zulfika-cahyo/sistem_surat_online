@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Dashboard Admin</h1>
        <p class="text-gray-500">Ringkasan data sistem pengajuan surat desa.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">User Aktif</p>
            <h3 class="text-2xl font-bold">{{ $totalUserAktif }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Pengajuan Akun</p>
            <h3 class="text-2xl font-bold">{{ $pengajuanAkunPending }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Jenis Surat Aktif</p>
            <h3 class="text-2xl font-bold">{{ $totalJenisSurat }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Pengajuan Masuk</p>
            <h3 class="text-2xl font-bold">{{ $pengajuanMasuk }}</h3>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Rekomendasi SJF</p>
            <h3 class="text-2xl font-bold">{{ $rekomendasiAntrian }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Diproses</p>
            <h3 class="text-2xl font-bold">{{ $suratDiproses }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Selesai</p>
            <h3 class="text-2xl font-bold">{{ $suratSelesai }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Ditolak</p>
            <h3 class="text-2xl font-bold">{{ $suratDitolak }}</h3>
        </div>
    </div>

    <div class="bg-white rounded-lg border">
        <div class="p-5 border-b">
            <h2 class="font-semibold">Rekomendasi Antrian SJF Teratas</h2>
            <p class="text-sm text-gray-500">Diurutkan berdasarkan estimasi pengerjaan tercepat.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nomor</th>
                        <th class="px-4 py-3 text-left">User</th>
                        <th class="px-4 py-3 text-left">Jenis Surat</th>
                        <th class="px-4 py-3 text-left">Estimasi</th>
                        <th class="px-4 py-3 text-left">Waktu Validasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($antrianTerbaru as $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">{{ $item->nomor_pengajuan }}</td>
                            <td class="px-4 py-3">{{ $item->user->name }}</td>
                            <td class="px-4 py-3">{{ $item->jenisSurat->nama_surat }}</td>
                            <td class="px-4 py-3">{{ $item->estimated_duration }} menit</td>
                            <td class="px-4 py-3">{{ $item->validated_at?->format('d/m/Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-6 text-center text-gray-500">
                                Belum ada data rekomendasi antrian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
