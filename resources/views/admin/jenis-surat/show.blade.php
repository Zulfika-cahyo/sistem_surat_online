@extends('layouts.admin')

@section('title', 'Detail Jenis Surat')

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold">Detail Jenis Surat</h1>
            <p class="text-gray-500">
                Informasi lengkap jenis surat.
            </p>
        </div>

        <div class="flex gap-2">
            <a href="{{ route('admin.jenis-surat.edit', $jenisSurat) }}"
                class="px-4 py-2 bg-yellow-500 text-white rounded hover:bg-yellow-600">
                Edit
            </a>

            <a href="{{ route('admin.jenis-surat.index') }}"
                class="px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                Kembali
            </a>
        </div>
    </div>

    <div class="bg-white rounded-lg border p-5">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <div>
                <p class="text-gray-500">Kode Surat</p>
                <p class="font-semibold">{{ $jenisSurat->kode_surat }}</p>
            </div>

            <div>
                <p class="text-gray-500">Nama Surat</p>
                <p class="font-semibold">{{ $jenisSurat->nama_surat }}</p>
            </div>

            <div>
                <p class="text-gray-500">Slug Form</p>
                <p class="font-semibold">{{ $jenisSurat->slug }}</p>
            </div>

            <div>
                <p class="text-gray-500">Estimasi Pengerjaan</p>
                <p class="font-semibold">{{ $jenisSurat->estimasi_menit }} menit</p>
            </div>

            <div>
                <p class="text-gray-500">Status</p>
                @if ($jenisSurat->status === 'aktif')
                    <span class="inline-flex px-2 py-1 rounded bg-green-100 text-green-700 text-xs">
                        Aktif
                    </span>
                @else
                    <span class="inline-flex px-2 py-1 rounded bg-gray-100 text-gray-700 text-xs">
                        Nonaktif
                    </span>
                @endif
            </div>

            <div>
                <p class="text-gray-500">Tanggal Dibuat</p>
                <p class="font-semibold">{{ $jenisSurat->created_at->format('d/m/Y H:i') }}</p>
            </div>

            <div class="md:col-span-2">
                <p class="text-gray-500">Deskripsi</p>
                <div class="mt-1 rounded border bg-gray-50 p-3">
                    {{ $jenisSurat->deskripsi ?? '-' }}
                </div>
            </div>

            <div class="md:col-span-2">
                <p class="text-gray-500">Persyaratan</p>
                <div class="mt-1 rounded border bg-gray-50 p-3 whitespace-pre-line">
                    {{ $jenisSurat->persyaratan ?? '-' }}
                </div>
            </div>
        </div>
    </div>
@endsection
