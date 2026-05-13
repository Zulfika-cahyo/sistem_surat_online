@extends('layouts.admin')

@section('title', 'Edit Akun')

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-bold">Edit Akun</h1>
        <p class="text-gray-500">Perbarui data akun {{ $user->name }}.</p>
    </div>

    <div class="bg-white rounded-lg border p-5">
        <form method="POST" action="{{ route('admin.manajemen-akun.update', $user) }}">
            @csrf
            @method('PUT')

            @include('admin.manajemen-akun.partials.form', ['user' => $user])

            <div class="mt-6 flex gap-2">
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    Simpan Perubahan
                </button>

                <a href="{{ route('admin.manajemen-akun.index') }}"
                    class="px-4 py-2 bg-gray-100 text-gray-700 rounded hover:bg-gray-200">
                    Batal
                </a>
            </div>
        </form>
    </div>
@endsection
