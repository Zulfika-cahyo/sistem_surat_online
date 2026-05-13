@extends('layouts.user')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Dashboard</h1>
        <p class="text-gray-500">Selamat datang, {{ auth()->user()->name }}.</p>
    </div>

    <div class="mb-6 rounded-lg border p-5 {{ $statusPelayanan['buka'] ? 'bg-green-50 border-green-200 text-green-800' : 'bg-yellow-50 border-yellow-200 text-yellow-800' }}">
        <h2 class="font-semibold">{{ $statusPelayanan['judul'] }}</h2>
        <p class="text-sm mt-1">{{ $statusPelayanan['pesan'] }}</p>
        <p class="text-xs mt-2">Tanggal: {{ $statusPelayanan['tanggal'] }}</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Total</p>
            <h3 class="text-2xl font-bold">{{ $totalPengajuan }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Menunggu</p>
            <h3 class="text-2xl font-bold">{{ $menungguValidasi }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Diproses</p>
            <h3 class="text-2xl font-bold">{{ $diproses }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Selesai</p>
            <h3 class="text-2xl font-bold">{{ $selesai }}</h3>
        </div>

        <div class="bg-white rounded-lg border p-5">
            <p class="text-sm text-gray-500">Ditolak</p>
            <h3 class="text-2xl font-bold">{{ $ditolak }}</h3>
        </div>
    </div>

    <div class="bg-white rounded-lg border">
        <div class="p-5 border-b flex justify-between items-center">
            <div>
                <h2 class="font-semibold">Pengajuan Terbaru</h2>
                <p class="text-sm text-gray-500">Daftar pengajuan surat terakhir Anda.</p>
            </div>

            <a href="#" class="text-sm text-blue-600 hover:text-blue-700">
                Lihat Semua
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-left">No</th>
                        <th class="px-4 py-3 text-left">Nomor</th>
                        <th class="px-4 py-3 text-left">Jenis Surat</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengajuanTerbaru as $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">{{ $item->nomor_pengajuan }}</td>
                            <td class="px-4 py-3">{{ $item->jenisSurat->nama_surat }}</td>
                            <td class="px-4 py-3">
                                <span class="px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">
                                    {{ str_replace('_', ' ', $item->status) }}
                                </span>
                            </td>
                            <td class="px-4 py-3">{{ $item->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-500">
                                Belum ada pengajuan surat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
