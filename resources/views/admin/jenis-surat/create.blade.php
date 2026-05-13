@extends('layouts.admin')

@section('title', 'Tambah Jenis Surat')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Tambah Jenis Surat</h1>
        <p class="text-gray-500">
            Tambahkan jenis surat baru beserta estimasi pengerjaan.
        </p>
    </div>

    <div class="bg-white rounded-lg border p-5">
        <form method="POST" action="{{ route('admin.jenis-surat.store') }}">
            @csrf

            @include('admin.jenis-surat.partials.form')

            <div class="mt-6 flex gap-2">
                <button type="submit"
                    class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Simpan
                </button>

                <a href="{{ route('admin.jenis-surat.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
