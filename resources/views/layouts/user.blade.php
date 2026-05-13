<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Sistem Surat Online') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 text-gray-900">
    <div class="min-h-screen">
        <nav class="bg-white border-b">
            <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">
                <div>
                    <h1 class="text-lg font-bold">Sistem Surat Online</h1>
                    <p class="text-sm text-gray-500">Layanan Pengajuan Surat Desa</p>
                </div>

                <div class="flex items-center gap-4 text-sm">
                    <a href="{{ route('user.dashboard') }}" class="hover:text-blue-600">Dashboard</a>
                    <a href="#" class="hover:text-blue-600">Pengajuan Surat</a>
                    <a href="#" class="hover:text-blue-600">Riwayat Pengajuan Surat</a>
                    <a href="{{ route('profile.edit') }}" class="hover:text-blue-600">Profil</a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-700">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        <main class="max-w-7xl mx-auto px-4 py-6">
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
        </main>
    </div>
</body>
</html>
