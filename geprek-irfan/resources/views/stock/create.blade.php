@extends('layouts.app')
@section('title', 'Catat Stok Harian')
@section('content')
<h1 class="text-2xl font-bold mb-4">Catat Stok Harian</h1>
<form method="POST" action="{{ route('stock.store') }}" class="bg-white rounded shadow p-5 space-y-4" onsubmit="return confirm('Simpan catatan stok? Catatan tidak dapat diubah setelah disimpan.')">
    @csrf
    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm mb-1">Tanggal *</label>
            <input type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm mb-1">Shift *</label>
            <select name="shift" required class="w-full border rounded px-3 py-2">
                @foreach (\App\Models\DailyStock::SHIFTS as $k => $v)
                    <option value="{{ $k }}" @selected(old('shift') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
    <table class="w-full text-sm">
        <thead class="text-left bg-gray-50"><tr><th class="p-2">Bahan</th><th class="p-2">Stok awal</th><th class="p-2">Tambahan</th><th class="p-2">Terjual</th><th class="p-2">Sisa</th></tr></thead>
        <tbody>
        @foreach ($items as $n => $item)
            <tr class="border-t">
                <td class="p-2">
                    {{ $item->nama }} <span class="text-gray-400">({{ $item->satuan }})</span>
                    <input type="hidden" name="items[{{ $n }}][stock_item_id]" value="{{ $item->id }}">
                </td>
                @foreach (['stok_awal', 'tambahan', 'terjual', 'sisa'] as $f)
                    <td class="p-2"><input type="number" step="0.01" min="0" required name="items[{{ $n }}][{{ $f }}]" value="{{ old("items.$n.$f", 0) }}" class="w-28 border rounded px-2 py-1"></td>
                @endforeach
            </tr>
        @endforeach
        </tbody>
    </table>
    </div>

    <div class="flex gap-2">
        <button class="bg-red-700 hover:bg-red-800 text-white px-5 py-2 rounded">Simpan</button>
        <a href="{{ route('stock.index') }}" class="px-5 py-2 rounded border">Batal</a>
    </div>
</form>
@endsection
