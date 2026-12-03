@extends('layouts.app')
@section('title', 'Catat Kas')
@section('content')
<h1 class="text-2xl font-bold mb-4">Catat Kas Outlet</h1>
<form method="POST" action="{{ route('cash.store') }}" class="bg-white rounded shadow p-5 space-y-4 max-w-xl" onsubmit="return confirm('Simpan catatan kas? Catatan tidak dapat diubah setelah disimpan.')">
    @csrf
    <div class="grid grid-cols-2 gap-4">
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
    <div>
        <label class="block text-sm mb-1">Jenis kas *</label>
        <select name="jenis" required class="w-full border rounded px-3 py-2">
            <option value="masuk" @selected(old('jenis') === 'masuk')>Kas masuk</option>
            <option value="keluar" @selected(old('jenis') === 'keluar')>Kas keluar</option>
        </select>
    </div>
    <div>
        <label class="block text-sm mb-1">Jumlah (Rp) *</label>
        <input type="number" name="jumlah" min="1" step="1" value="{{ old('jumlah') }}" required class="w-full border rounded px-3 py-2">
    </div>
    <div>
        <label class="block text-sm mb-1">Keterangan *</label>
        <input name="keterangan" value="{{ old('keterangan') }}" required maxlength="255" class="w-full border rounded px-3 py-2" placeholder="Contoh: Penjualan shift pagi / Beli es batu">
    </div>
    <div class="flex gap-2">
        <button class="bg-red-700 hover:bg-red-800 text-white px-5 py-2 rounded">Simpan</button>
        <a href="{{ route('cash.index') }}" class="px-5 py-2 rounded border">Batal</a>
    </div>
</form>
@endsection
