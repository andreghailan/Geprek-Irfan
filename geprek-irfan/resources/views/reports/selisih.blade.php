@extends('layouts.app')
@section('title', 'Telusuri Selisih')
@section('content')
<h1 class="text-2xl font-bold mb-4">Telusuri Selisih Stok dan Kas</h1>
@include('reports._period')

<h2 class="font-semibold text-lg mb-2">Selisih kas per hari</h2>
<div class="bg-white rounded shadow overflow-x-auto mb-6">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Tanggal</th><th class="p-3 text-right">Penjualan (sistem)</th><th class="p-3 text-right">Kas masuk dicatat</th><th class="p-3 text-right">Kas keluar</th><th class="p-3 text-right">Selisih</th></tr></thead>
    <tbody>
    @forelse ($hari as $h)
        <tr class="border-t {{ $h->selisih != 0 ? 'bg-red-50' : '' }}">
            <td class="p-3">{{ \Carbon\Carbon::parse($h->tanggal)->format('d/m/Y') }}</td>
            <td class="p-3 text-right">Rp {{ number_format($h->penjualan, 0, ',', '.') }}</td>
            <td class="p-3 text-right">Rp {{ number_format($h->kas_masuk, 0, ',', '.') }}</td>
            <td class="p-3 text-right">Rp {{ number_format($h->kas_keluar, 0, ',', '.') }}</td>
            <td class="p-3 text-right font-semibold {{ $h->selisih != 0 ? 'text-red-700' : 'text-green-700' }}">Rp {{ number_format($h->selisih, 0, ',', '.') }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="p-6 text-center text-gray-500">Tidak ada data pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<h2 class="font-semibold text-lg mb-2">Riwayat stok (selisih ≠ 0 ditandai merah)</h2>
<div class="bg-white rounded shadow overflow-x-auto mb-6">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Tanggal</th><th class="p-3">Shift</th><th class="p-3">Bahan</th>
        <th class="p-3 text-right">Awal</th><th class="p-3 text-right">Tambahan</th><th class="p-3 text-right">Terjual</th><th class="p-3 text-right">Sisa</th><th class="p-3 text-right">Selisih</th>
        <th class="p-3">Pencatat</th><th class="p-3">Waktu catat</th>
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
            <td class="p-3">{{ $s->created_at->format('d/m H:i') }}</td>
        </tr>
    @empty
        <tr><td colspan="10" class="p-6 text-center text-gray-500">Tidak ada catatan stok pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>

<h2 class="font-semibold text-lg mb-2">Riwayat kas</h2>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Tanggal</th><th class="p-3">Shift</th><th class="p-3">Jenis</th><th class="p-3 text-right">Jumlah</th><th class="p-3">Keterangan</th><th class="p-3">Pencatat</th><th class="p-3">Waktu catat</th></tr></thead>
    <tbody>
    @forelse ($entries as $e)
        <tr class="border-t">
            <td class="p-3">{{ $e->tanggal->format('d/m/Y') }}</td>
            <td class="p-3">{{ \App\Models\DailyStock::SHIFTS[$e->shift] ?? $e->shift }}</td>
            <td class="p-3"><span class="{{ $e->jenis === 'masuk' ? 'text-green-700' : 'text-red-700' }}">{{ ucfirst($e->jenis) }}</span></td>
            <td class="p-3 text-right">Rp {{ number_format($e->jumlah, 0, ',', '.') }}</td>
            <td class="p-3">{{ $e->keterangan }}</td>
            <td class="p-3">{{ $e->user->name }}</td>
            <td class="p-3">{{ $e->created_at->format('d/m H:i') }}</td>
        </tr>
    @empty
        <tr><td colspan="7" class="p-6 text-center text-gray-500">Tidak ada catatan kas pada periode ini.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
@endsection
