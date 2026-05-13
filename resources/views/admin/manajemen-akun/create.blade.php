@extends('layouts.admin')

@section('title', 'Tambah Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Tambah Akun</h1>
        <p class="text-gray-500">Tambah akun admin atau user.</p>
    </div>

    <div class="bg-white rounded-lg border p-5">
        <form method="POST" action="{{ route('admin.manajemen-akun.store') }}">
            @csrf

            @include('admin.manajemen-akun.partials.form')

            <div class="mt-6 flex gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Simpan
                </button>

                <a href="{{ route('admin.manajemen-akun.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
