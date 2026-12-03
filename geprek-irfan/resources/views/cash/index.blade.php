@extends('layouts.app')
@section('title', 'Kas Outlet')
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Riwayat Kas Outlet</h1>
    <a href="{{ route('cash.create') }}" class="bg-red-700 text-white px-4 py-2 rounded">+ Catat Kas</a>
</div>
<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Tanggal</th><th class="p-3">Shift</th><th class="p-3">Jenis</th><th class="p-3 text-right">Jumlah</th><th class="p-3">Keterangan</th><th class="p-3">Pencatat</th></tr></thead>
    <tbody>
    @forelse ($entries as $e)
        <tr class="border-t">
            <td class="p-3">{{ $e->tanggal->format('d/m/Y') }}</td>
            <td class="p-3">{{ \App\Models\DailyStock::SHIFTS[$e->shift] ?? $e->shift }}</td>
            <td class="p-3"><span class="{{ $e->jenis === 'masuk' ? 'text-green-700' : 'text-red-700' }}">{{ ucfirst($e->jenis) }}</span></td>
            <td class="p-3 text-right">Rp {{ number_format($e->jumlah, 0, ',', '.') }}</td>
            <td class="p-3">{{ $e->keterangan }}</td>
            <td class="p-3">{{ $e->user->name }}</td>
        </tr>
    @empty
        <tr><td colspan="6" class="p-6 text-center text-gray-500">Belum ada catatan kas.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
<div class="mt-4">{{ $entries->links() }}</div>
@endsection
