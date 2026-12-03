@extends('layouts.app')
@section('title', 'Catat Kas')
@section('content')
<div class="mb-6">
    <p class="mb-1 text-xs font-bold uppercase tracking-[.18em] text-ink-600">Kasir · Keuangan</p>
    <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">Catat Kas Outlet</h1>
    <p class="mt-1 text-sm text-ink-600">Masukkan transaksi kas untuk shift yang berjalan.</p>
</div>
<form method="POST" action="{{ route('cash.store') }}" class="app-card max-w-3xl space-y-5 p-5 pb-24 sm:p-7 sm:pb-7" onsubmit="return confirm('Simpan catatan kas? Catatan tidak dapat diubah setelah disimpan.')">
    @csrf
    <div class="grid gap-4 sm:grid-cols-2">
        <div>
            <label for="tanggal" class="mb-1.5 block text-sm font-bold text-ink-900">Tanggal *</label>
            <input id="tanggal" type="date" name="tanggal" value="{{ old('tanggal', now()->toDateString()) }}" max="{{ now()->toDateString() }}" required class="app-input">
            @error('tanggal')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
        </div>
        <div>
            <label for="shift" class="mb-1.5 block text-sm font-bold text-ink-900">Shift *</label>
            <select id="shift" name="shift" required class="app-input">
                @foreach (\App\Models\DailyStock::SHIFTS as $k => $v)
                    <option value="{{ $k }}" @selected(old('shift') === $k)>{{ $v }}</option>
                @endforeach
            </select>
            @error('shift')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
        </div>
    </div>
    <div>
        <label for="jenis" class="mb-1.5 block text-sm font-bold text-ink-900">Jenis kas *</label>
        <select id="jenis" name="jenis" required class="app-input">
            <option value="masuk" @selected(old('jenis') === 'masuk')>Kas masuk</option>
            <option value="keluar" @selected(old('jenis') === 'keluar')>Kas keluar</option>
        </select>
        @error('jenis')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="jumlah" class="mb-1.5 block text-sm font-bold text-ink-900">Jumlah (Rp) *</label>
        <div class="relative">
            <span class="absolute inset-y-0 left-3 flex items-center text-sm font-bold text-ink-600">Rp</span>
            <input id="jumlah" type="number" name="jumlah" min="1" step="1" value="{{ old('jumlah') }}" required class="app-input pl-11 tabular-nums">
        </div>
        @error('jumlah')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
    </div>
    <div>
        <label for="keterangan" class="mb-1.5 block text-sm font-bold text-ink-900">Keterangan *</label>
        <input id="keterangan" name="keterangan" value="{{ old('keterangan') }}" required maxlength="255" class="app-input" placeholder="Contoh: Penjualan shift pagi / Beli es batu">
        @error('keterangan')<p class="mt-1 text-sm text-danger">{{ $message }}</p>@enderror
    </div>
    <div class="sticky bottom-2 z-10 flex flex-col-reverse gap-2 rounded-2xl border border-cream-200 bg-white/95 p-3 shadow-lg backdrop-blur sm:static sm:flex-row sm:justify-end sm:border-0 sm:bg-transparent sm:p-0 sm:shadow-none">
        <a href="{{ route('cash.index') }}" class="app-button app-button-secondary">Batal</a>
        <button class="app-button app-button-primary" type="submit">Simpan</button>
    </div>
</form>
@endsection
