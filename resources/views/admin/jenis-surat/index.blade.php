@extends('layouts.admin')

@section('title', 'Jenis Surat')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Jenis Surat</h1>
            <p class="text-gray-500">
                Kelola jenis surat, estimasi pengerjaan, dan persyaratan.
            </p>
        </div>

        <a href="{{ route('admin.jenis-surat.create') }}"
            class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
            Tambah Jenis Surat
        </a>
    </div>

    <div class="bg-white rounded-lg border p-4 mb-4">
        <form method="GET"
            action="{{ route('admin.jenis-surat.index') }}"
            class="grid grid-cols-1 md:grid-cols-4 gap-3">
            <input type="text"
                name="search"
                value="{{ $search }}"
                placeholder="Cari kode, nama, slug..."
                class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">

            <select name="status"
                class="border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                <option value="">Semua Status</option>
                <option value="aktif" @selected($status === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
            </select>

            <div class="flex gap-2 md:col-span-2">
                <button type="submit"
                    class="px-4 py-2 bg-gray-800 text-white rounded hover:bg-gray-900">
                    Filter
                </button>

                <a href="{{ route('admin.jenis-surat.index') }}"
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
                        <th class="px-4 py-3 text-left">Kode</th>
                        <th class="px-4 py-3 text-left">Nama Surat</th>
                        <th class="px-4 py-3 text-left">Slug</th>
                        <th class="px-4 py-3 text-left">Estimasi</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jenisSurat as $item)
                        <tr class="border-t">
                            <td class="px-4 py-3">
                                {{ $jenisSurat->firstItem() + $loop->index }}
                            </td>
                            <td class="px-4 py-3 font-medium">
                                {{ $item->kode_surat }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium">{{ $item->nama_surat }}</div>
                                <div class="text-xs text-gray-500 line-clamp-1">
                                    {{ $item->deskripsi ?? '-' }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->slug }}
                            </td>
                            <td class="px-4 py-3">
                                {{ $item->estimasi_menit }} menit
                            </td>
                            <td class="px-4 py-3">
                                @if ($item->status === 'aktif')
                                    <span class="px-2 py-1 rounded bg-green-100 text-green-700 text-xs">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-2">
                                    <a href="{{ route('admin.jenis-surat.show', $item) }}"
                                        class="px-3 py-1.5 bg-blue-600 text-white rounded text-xs hover:bg-blue-700">
                                        Detail
                                    </a>

                                    <a href="{{ route('admin.jenis-surat.edit', $item) }}"
                                        class="px-3 py-1.5 bg-yellow-500 text-white rounded text-xs hover:bg-yellow-600">
                                        Edit
                                    </a>

                                    <form method="POST"
                                        action="{{ route('admin.jenis-surat.destroy', $item) }}"
                                        onsubmit="return confirm('Hapus jenis surat ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                            class="px-3 py-1.5 bg-red-600 text-white rounded text-xs hover:bg-red-700">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-6 text-center text-gray-500">
                                Data jenis surat tidak ditemukan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t">
            {{ $jenisSurat->links() }}
        </div>
    </div>
@endsection
