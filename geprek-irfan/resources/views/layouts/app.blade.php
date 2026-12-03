<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') - Geprek Irfan Sambalado</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @yield('head')
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen">
@auth
    @php $role = auth()->user()->role; @endphp
    <nav class="bg-red-700 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 py-3 flex flex-wrap items-center gap-x-5 gap-y-2">
            <span class="font-bold">Geprek Irfan</span>
            @if ($role === 'kasir')
                <a class="hover:underline" href="{{ route('orders.index') }}">Pesanan</a>
                <a class="hover:underline" href="{{ route('orders.create') }}">+ Catat Pesanan</a>
                <a class="hover:underline" href="{{ route('stock.index') }}">Stok Harian</a>
                <a class="hover:underline" href="{{ route('cash.index') }}">Kas</a>
            @elseif ($role === 'dapur')
                <a class="hover:underline" href="{{ route('kitchen.index') }}">Pesanan Dapur</a>
            @elseif ($role === 'pemilik')
                <a class="hover:underline" href="{{ route('reports.rekap') }}">Rekap Outlet</a>
                <a class="hover:underline" href="{{ route('reports.selisih') }}">Telusuri Selisih</a>
                <a class="hover:underline" href="{{ route('menus.index') }}">Kelola Menu</a>
            @endif
            <div class="ml-auto flex items-center gap-3 text-sm">
                <span>{{ auth()->user()->name }}
                    <span class="opacity-75">({{ auth()->user()->role_label }}@if(auth()->user()->outlet) – {{ auth()->user()->outlet->nama }}@endif)</span>
                </span>
                <form method="POST" action="{{ route('logout') }}">@csrf
                    <button class="bg-red-900 hover:bg-red-800 px-3 py-1 rounded">Keluar</button>
                </form>
            </div>
        </div>
    </nav>
@endauth

<main class="max-w-6xl mx-auto px-4 py-6">
    @foreach (['success' => 'green', 'error' => 'red', 'info' => 'blue'] as $key => $color)
        @if (session($key))
            <div class="mb-4 rounded border border-{{ $color }}-300 bg-{{ $color }}-50 text-{{ $color }}-800 px-4 py-3">{{ session($key) }}</div>
        @endif
    @endforeach
    @if ($errors->any())
        <div class="mb-4 rounded border border-red-300 bg-red-50 text-red-800 px-4 py-3">
            <p class="font-semibold">Data belum lengkap / tidak valid:</p>
            <ul class="list-disc ml-5">
                @foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach
            </ul>
        </div>
    @endif

    @yield('content')
</main>
</body>
</html>
