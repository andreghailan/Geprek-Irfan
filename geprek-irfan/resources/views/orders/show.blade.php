@extends('layouts.app')
@section('title', 'Pesanan ' . $order->nomor_pesanan)
@section('content')
<a href="{{ route('orders.index') }}" class="text-sm text-red-700 hover:underline">&larr; Kembali ke daftar</a>
<div class="grid md:grid-cols-3 gap-4 mt-3">
    <div class="md:col-span-2 bg-white rounded shadow p-5">
        <div class="flex items-start justify-between">
            <div>
                <h1 class="text-2xl font-bold font-mono">{{ $order->nomor_pesanan }}</h1>
                <p class="text-sm text-gray-500">{{ $order->jenis_label }} · dicatat {{ $order->created_at->format('d/m/Y H:i') }} oleh {{ $order->pencatat->name }}</p>
                @if ($order->nama_pelanggan)<p class="text-sm">Pelanggan: {{ $order->nama_pelanggan }}</p>@endif
            </div>
            <span class="px-3 py-1 rounded text-sm {{ $order->isSelesai() ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">{{ $order->status_label }}</span>
        </div>
        @if ($order->status_diperbarui_at)
            <p class="text-sm text-gray-500 mt-1">Status diperbarui {{ $order->status_diperbarui_at->format('d/m/Y H:i') }}</p>
        @endif

        <table class="w-full text-sm mt-4">
            <thead class="text-left bg-gray-50"><tr><th class="p-2">Menu</th><th class="p-2">Jumlah</th><th class="p-2 text-right">Subtotal</th></tr></thead>
            <tbody>
            @foreach ($order->items as $i)
                <tr class="border-t"><td class="p-2">{{ $i->menu->nama }}</td><td class="p-2">{{ $i->jumlah }}</td><td class="p-2 text-right">Rp {{ number_format($i->subtotal, 0, ',', '.') }}</td></tr>
            @endforeach
            <tr class="border-t font-semibold"><td class="p-2" colspan="2">Total</td><td class="p-2 text-right">Rp {{ number_format($order->total, 0, ',', '.') }}</td></tr>
            </tbody>
        </table>
        @if ($order->catatan)
            <p class="mt-3 text-sm"><span class="font-semibold">Catatan khusus:</span> {{ $order->catatan }}</p>
        @endif
    </div>

    <div class="bg-white rounded shadow p-5">
        <h2 class="font-semibold mb-2">Periksa Kesesuaian</h2>
        @if ($order->kesesuaian)
            <p class="text-sm mb-2">
                Hasil terakhir:
                <span class="{{ $order->kesesuaian === 'sesuai' ? 'text-green-700' : 'text-red-700' }} font-semibold">{{ $order->kesesuaian === 'sesuai' ? 'Sesuai' : 'Tidak sesuai' }}</span><br>
                <span class="text-gray-500">oleh {{ $order->pemeriksa?->name }}, {{ $order->diperiksa_at?->format('d/m H:i') }}</span>
                @if ($order->catatan_pemeriksaan)<br>Catatan: {{ $order->catatan_pemeriksaan }}@endif
            </p>
        @endif

        @if (! $order->isSelesai())
            <p class="text-sm text-gray-500">Pesanan belum selesai disiapkan, belum dapat diperiksa.</p>
        @elseif ($order->kesesuaian !== 'sesuai')
            <p class="text-xs text-gray-500 mb-2">Bandingkan daftar menu di samping dengan pesanan yang disiapkan sebelum disajikan/dikirim.</p>
            <form method="POST" action="{{ route('orders.check', $order) }}" class="space-y-2">
                @csrf
                <label class="flex items-center gap-2 text-sm"><input type="radio" name="kesesuaian" value="sesuai" required> Sesuai</label>
                <label class="flex items-center gap-2 text-sm"><input type="radio" name="kesesuaian" value="tidak_sesuai"> Tidak sesuai</label>
                <textarea name="catatan_pemeriksaan" rows="2" placeholder="Catatan (wajib jika tidak sesuai)" class="w-full border rounded px-3 py-2 text-sm">{{ old('catatan_pemeriksaan') }}</textarea>
                <button class="bg-red-700 text-white px-4 py-2 rounded text-sm">Simpan Pemeriksaan</button>
            </form>
        @endif
    </div>
</div>
@endsection
