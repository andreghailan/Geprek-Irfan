@extends('layouts.app')
@section('title', 'Rekap Outlet')
@section('content')
<h1 class="text-2xl font-bold mb-4">Rekap Penjualan, Stok, dan Kas per Outlet</h1>
@include('reports._period')

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr>
        <th class="p-3">Outlet</th><th class="p-3 text-right">Pesanan</th><th class="p-3 text-right">Penjualan</th><th class="p-3 text-right">dari Online</th>
        <th class="p-3 text-right">Kas masuk</th><th class="p-3 text-right">Kas keluar</th><th class="p-3 text-right">Selisih kas</th><th class="p-3 text-right">Stok bermasalah</th><th></th>
    </tr></thead>
    <tbody>
    @foreach ($rows as $r)
        <tr class="border-t">
            <td class="p-3">{{ $r->outlet->nama }}</td>
            <td class="p-3 text-right">{{ $r->jml_pesanan }}</td>
            <td class="p-3 text-right">Rp {{ number_format($r->penjualan, 0, ',', '.') }}</td>
            <td class="p-3 text-right">Rp {{ number_format($r->penjualan_online, 0, ',', '.') }}</td>
            <td class="p-3 text-right">Rp {{ number_format($r->kas_masuk, 0, ',', '.') }}</td>
            <td class="p-3 text-right">Rp {{ number_format($r->kas_keluar, 0, ',', '.') }}</td>
            <td class="p-3 text-right font-semibold {{ $r->selisih_kas != 0 ? 'text-red-700' : 'text-green-700' }}">Rp {{ number_format($r->selisih_kas, 0, ',', '.') }}</td>
            <td class="p-3 text-right {{ $r->jml_selisih_stok > 0 ? 'text-red-700 font-semibold' : '' }}">{{ $r->jml_selisih_stok }} / {{ $r->jml_catatan_stok }}</td>
            <td class="p-3"><a class="text-red-700 hover:underline" href="{{ route('reports.selisih', ['outlet_id' => $r->outlet->id, 'dari' => $from->toDateString(), 'sampai' => $to->toDateString()]) }}">Telusuri</a></td>
        </tr>
    @endforeach
    <tr class="border-t bg-gray-50 font-semibold">
        <td class="p-3">Total semua outlet</td>
        <td class="p-3 text-right">{{ $rows->sum('jml_pesanan') }}</td>
        <td class="p-3 text-right">Rp {{ number_format($rows->sum('penjualan'), 0, ',', '.') }}</td>
        <td class="p-3 text-right">Rp {{ number_format($rows->sum('penjualan_online'), 0, ',', '.') }}</td>
        <td class="p-3 text-right">Rp {{ number_format($rows->sum('kas_masuk'), 0, ',', '.') }}</td>
        <td class="p-3 text-right">Rp {{ number_format($rows->sum('kas_keluar'), 0, ',', '.') }}</td>
        <td class="p-3 text-right">Rp {{ number_format($rows->sum('selisih_kas'), 0, ',', '.') }}</td>
        <td class="p-3 text-right">{{ $rows->sum('jml_selisih_stok') }} / {{ $rows->sum('jml_catatan_stok') }}</td>
        <td></td>
    </tr>
    </tbody>
</table>
</div>
<p class="text-xs text-gray-500 mt-2">Selisih kas = penjualan pada sistem − kas masuk yang dicatat kasir. "Stok bermasalah" = jumlah catatan stok yang selisihnya ≠ 0 / total catatan.</p>
@endsection
