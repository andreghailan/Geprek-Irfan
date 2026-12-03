@extends('layouts.app')
@section('title', 'Pesanan Dapur')
@section('head')<meta http-equiv="refresh" content="20">@endsection
@section('content')
<div class="flex items-center justify-between mb-4">
    <h1 class="text-2xl font-bold">Pesanan yang Harus Disiapkan</h1>
    <span class="text-sm text-gray-500">Halaman diperbarui otomatis tiap 20 detik · urut dari yang paling lama</span>
</div>

@forelse ($orders as $o)
    <div class="bg-white rounded shadow p-4 mb-3 flex flex-wrap gap-4 justify-between">
        <div>
            <div class="flex items-center gap-2">
                <span class="text-lg font-bold font-mono">{{ $o->nomor_pesanan }}</span>
                <span class="text-xs px-2 py-1 rounded {{ $o->jenis === 'online' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100' }}">{{ $o->jenis_label }}</span>
                <span class="text-xs text-gray-500">{{ $o->created_at->format('H:i') }} ({{ $o->created_at->diffForHumans() }})</span>
            </div>
            <ul class="mt-2 text-sm list-disc ml-5">
                @foreach ($o->items as $i)<li>{{ $i->jumlah }}× {{ $i->menu->nama }}</li>@endforeach
            </ul>
            @if ($o->catatan)<p class="mt-2 text-sm bg-yellow-50 border border-yellow-200 rounded px-2 py-1">Catatan: {{ $o->catatan }}</p>@endif
        </div>
        <form method="POST" action="{{ route('kitchen.complete', $o) }}" onsubmit="return confirm('Tandai pesanan {{ $o->nomor_pesanan }} selesai disiapkan?')">
            @csrf
            <button class="bg-green-600 hover:bg-green-700 text-white px-5 py-3 rounded">✓ Selesai disiapkan</button>
        </form>
    </div>
@empty
    <div class="bg-white rounded shadow p-8 text-center text-gray-500">Tidak ada pesanan yang perlu disiapkan.</div>
@endforelse
@endsection
