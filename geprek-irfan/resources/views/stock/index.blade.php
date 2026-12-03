@extends('layouts.app')
@section('title', 'Stok Harian')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Riwayat Stok Harian</h1>
    <a href="{{ route('stock.create') }}" class="bg-red-700 text-white px-4 py-2 rounded">+ Catat Stok</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Tanggal</th><th class="p-3">Shift</th><th class="p-3">Bahan</th>
        <th class="p-3 text-right">Awal</th><th class="p-3 text-right">Tambahan</th><th class="p-3 text-right">Terjual</th><th class="p-3 text-right">Sisa</th>
        <th class="p-3 text-right">Selisih</th><th class="p-3">Pencatat</th>
    </tr></thead>
    <tbody>
    @forelse ($stocks as $s)
        <tr class="border-t {{ $s->selisih != 0 ? 'bg-red-50' : '' }}">
            <td class="p-3">{{ $s->tanggal->format('d/m/Y') }}</td>
            <td class="p-3">{{ \App\Models\DailyStock::SHIFTS[$s->shift] ?? $s->shift }}</td>
            <td class="p-3">{{ $s->item->nama }} <span class="text-gray-400">({{ $s->item->satuan }})</span></td>
            <td class="p-3 text-right">{{ $s->stok_awal + 0 }}</td>
            <td class="p-3 text-right">{{ $s->tambahan + 0 }}</td>
            <td class="p-3 text-right">{{ $s->terjual + 0 }}</td>
            <td class="p-3 text-right">{{ $s->sisa + 0 }}</td>
            <td class="p-3 text-right font-semibold {{ $s->selisih != 0 ? 'text-red-700' : '' }}">{{ $s->selisih + 0 }}</td>
            <td class="p-3">{{ $s->user->name }}</td>
        </tr>
    @empty
        <tr><td colspan="9" class="p-6 text-center text-gray-500">Belum ada catatan stok.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<p class="text-xs text-gray-500 mt-2">Selisih = (stok awal + tambahan) − terjual − sisa. Nilai selain 0 ditandai merah.</p>
<div class="mt-4">{{ $stocks->links() }}</div>
@endsection
