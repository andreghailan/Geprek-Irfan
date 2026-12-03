@extends('layouts.app')
@section('title', 'Pesanan')
@section('head')<meta http-equiv="refresh" content="60">@endsection
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3 mb-4">
    <h1 class="text-2xl font-bold">Daftar & Status Pesanan</h1>
    <a href="{{ route('orders.create') }}" class="bg-red-700 text-white px-4 py-2 rounded">+ Catat Pesanan</a>
</div>

<form method="GET" class="flex flex-wrap gap-2 mb-4">
    <input name="nomor" value="{{ request('nomor') }}" placeholder="Cari nomor pesanan" class="border rounded px-3 py-2">
    <select name="status" class="border rounded px-3 py-2">
        <option value="">Semua status</option>
        <option value="belum_disiapkan" @selected(request('status') === 'belum_disiapkan')>Belum disiapkan</option>
        <option value="selesai_disiapkan" @selected(request('status') === 'selesai_disiapkan')>Selesai disiapkan</option>
    </select>
    <button class="bg-gray-800 text-white px-4 py-2 rounded">Cari</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left">
        <tr><th class="p-3">No. Pesanan</th><th class="p-3">Jenis</th><th class="p-3">Pelanggan</th><th class="p-3">Status</th><th class="p-3">Pemeriksaan</th><th class="p-3">Dicatat</th><th></th></tr>
    </thead>
    <tbody>
    @forelse ($orders as $o)
        <tr class="border-t">
            <td class="p-3 font-mono">{{ $o->nomor_pesanan }}</td>
            <td class="p-3">{{ $o->jenis_label }}</td>
            <td class="p-3">{{ $o->nama_pelanggan ?: '-' }}</td>
            <td class="p-3">
                <span class="px-2 py-1 rounded text-xs {{ $o->isSelesai() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ $o->status_label }}</span>
            </td>
            <td class="p-3">
                @if ($o->kesesuaian === 'sesuai') <span class="text-green-700">Sesuai</span>
                @elseif ($o->kesesuaian === 'tidak_sesuai') <span class="text-red-700">Tidak sesuai</span>
                @else <span class="text-gray-400">Belum</span> @endif
            </td>
            <td class="p-3">{{ $o->created_at->format('d/m H:i') }}</td>
            <td class="p-3"><a class="text-red-700 hover:underline" href="{{ route('orders.show', $o) }}">Detail</a></td>
        </tr>
    @empty
        <tr><td colspan="7" class="p-6 text-center text-gray-500">Pesanan tidak ditemukan.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $orders->links() }}</div>
@endsection
