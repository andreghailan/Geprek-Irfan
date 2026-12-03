@extends('layouts.app')
@section('title', 'Catat Pesanan')
@section('content')
<h1 class="text-2xl font-bold mb-4">Catat Pesanan</h1>

<form method="POST" action="{{ route('orders.store') }}" class="bg-white rounded shadow p-5 space-y-4" id="order-form">
    @csrf
    <div class="grid md:grid-cols-2 gap-4">
        <div>
            <label class="block text-sm mb-1">Jenis pesanan *</label>
            <select name="jenis" required class="w-full border rounded px-3 py-2">
                @foreach (\App\Models\Order::JENIS as $k => $v)
                    <option value="{{ $k }}" @selected(old('jenis') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-sm mb-1">Nama pelanggan (opsional)</label>
            <input name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" class="w-full border rounded px-3 py-2">
        </div>
    </div>

    <div>
        <div class="flex items-center justify-between mb-2">
            <label class="text-sm font-semibold">Menu & jumlah *</label>
            <button type="button" id="add-row" class="text-sm text-red-700 hover:underline">+ Tambah baris</button>
        </div>
        <div id="rows" class="space-y-2"></div>
    </div>

    <div>
        <label class="block text-sm mb-1">Catatan khusus pelanggan</label>
        <textarea name="catatan" rows="2" class="w-full border rounded px-3 py-2" placeholder="Contoh: sambal dipisah, tanpa lalapan">{{ old('catatan') }}</textarea>
    </div>

    <div class="flex gap-2">
        <button class="bg-red-700 hover:bg-red-800 text-white px-5 py-2 rounded" onclick="return confirm('Simpan pesanan ini?')">Simpan Pesanan</button>
        <a href="{{ route('orders.index') }}" class="px-5 py-2 rounded border">Batal</a>
    </div>
</form>

<template id="row-tpl">
    <div class="flex gap-2 items-center row">
        <select name="items[__I__][menu_id]" required class="flex-1 border rounded px-3 py-2">
            <option value="">-- pilih menu --</option>
            @foreach ($menus as $m)
                <option value="{{ $m->id }}">{{ $m->nama }} (Rp {{ number_format($m->harga, 0, ',', '.') }})</option>
            @endforeach
        </select>
        <input type="number" name="items[__I__][jumlah]" min="1" max="99" value="1" required class="w-24 border rounded px-3 py-2">
        <button type="button" class="remove text-red-700 px-2">✕</button>
    </div>
</template>

<script>
    let idx = 0;
    const rows = document.getElementById('rows');
    const tpl = document.getElementById('row-tpl').innerHTML;
    function addRow(menuId, jumlah) {
        const wrap = document.createElement('div');
        wrap.innerHTML = tpl.replaceAll('__I__', idx++);
        const row = wrap.firstElementChild;
        if (menuId) row.querySelector('select').value = menuId;
        if (jumlah) row.querySelector('input').value = jumlah;
        row.querySelector('.remove').onclick = () => { if (rows.children.length > 1) row.remove(); };
        rows.appendChild(row);
    }
    document.getElementById('add-row').onclick = () => addRow();
    const old = @json(old('items', []));
    if (old.length) { old.forEach(i => addRow(i.menu_id, i.jumlah)); } else { addRow(); }
</script>
@endsection
