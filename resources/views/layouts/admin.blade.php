<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Surat Online') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="min-h-screen flex">
        <aside class="w-64 bg-white border-r min-h-screen">
            <div class="p-5 border-b">
                <h1 class="text-lg font-bold">Sistem Surat</h1>
                <p class="text-sm text-gray-500">Panel Admin</p>
            </div>

            <nav class="p-4 space-y-2 text-sm">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
                    Dashboard
                </a>

                <div class="pt-3 text-xs font-semibold text-gray-400 uppercase">Kelola User</div>
                <a href="{{ route('admin.pengajuan-akun.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
                    Pengajuan Akun
                </a>
                <a href="{{ route('admin.manajemen-akun.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
    Manajemen Akun
</a>
                <a href="{{ route('admin.akun-ditolak.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
    Akun Ditolak
</a>

                <div class="pt-3 text-xs font-semibold text-gray-400 uppercase">Master</div>
                <a href="{{ route('admin.jenis-surat.index') }}" class="block px-3 py-2 rounded hover:bg-gray-100">
    Jenis Surat
</a>

                <div class="pt-3 text-xs font-semibold text-gray-400 uppercase">Pengajuan Surat</div>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Pengajuan Masuk</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Rekomendasi Antrian SJF</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Surat Diproses</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Surat Selesai</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Surat Ditolak</a>

                <div class="pt-3 text-xs font-semibold text-gray-400 uppercase">Lainnya</div>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Laporan</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Jam Pelayanan</a>
                <a href="#" class="block px-3 py-2 rounded hover:bg-gray-100">Hari Libur</a>
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 rounded hover:bg-gray-100">Profil</a>

                <form method="POST" action="{{ route('logout') }}" class="pt-3">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded text-red-600 hover:bg-red-50">
                        Logout
                    </button>
                </form>
            </nav>
        </aside>

        <main class="flex-1">
            <header class="bg-white border-b px-6 py-4 flex justify-between items-center">
                <div>
                    <h2 class="font-semibold">@yield('title', 'Dashboard')</h2>
                    <p class="text-sm text-gray-500">Selamat datang, {{ auth()->user()->name }}</p>
                </div>
            </header>

            <section class="p-6">
                @if (session('success'))
                    <div class="mb-4 rounded bg-green-50 border border-green-200 px-4 py-3 text-green-700">
                        {{ session('success') }}
                    </div>
                @endif

                @if (session('error'))
                    <div class="mb-4 rounded bg-red-50 border border-red-200 px-4 py-3 text-red-700">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')
            </section>
        </main>
    </div>
</body>
</html>
