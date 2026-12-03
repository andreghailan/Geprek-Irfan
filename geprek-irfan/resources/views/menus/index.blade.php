@extends('layouts.app')
@section('title', 'Kelola Menu')
@section('content')
<h1 class="text-2xl font-bold mb-4">Kelola Menu</h1>

<form method="POST" action="{{ route('menus.store') }}" class="bg-white rounded shadow p-4 mb-5 flex flex-wrap gap-3 items-end">
    @csrf
    <div><label class="block text-xs mb-1">Nama</label><input name="nama" required class="border rounded px-3 py-2"></div>
    <div><label class="block text-xs mb-1">Kategori</label><input name="kategori" value="Makanan" required class="border rounded px-3 py-2"></div>
    <div><label class="block text-xs mb-1">Harga (Rp)</label><input type="number" name="harga" min="0" required class="border rounded px-3 py-2 w-32"></div>
    <button class="bg-red-700 text-white px-4 py-2 rounded">+ Tambah menu</button>
</form>

<div class="bg-white rounded shadow overflow-x-auto">
<table class="w-full text-sm">
    <thead class="bg-gray-50 text-left"><tr><th class="p-3">Nama</th><th class="p-3">Kategori</th><th class="p-3">Harga</th><th class="p-3">Aktif</th><th></th></tr></thead>
    <tbody>
    @foreach ($menus as $m)
        <tr class="border-t">
            <td class="p-2"><input form="menu-{{ $m->id }}" name="nama" value="{{ $m->nama }}" required class="border rounded px-2 py-1 w-full"></td>
            <td class="p-2"><input form="menu-{{ $m->id }}" name="kategori" value="{{ $m->kategori }}" required class="border rounded px-2 py-1 w-full"></td>
            <td class="p-2"><input form="menu-{{ $m->id }}" type="number" name="harga" value="{{ $m->harga }}" min="0" required class="border rounded px-2 py-1 w-28"></td>
            <td class="p-2"><input form="menu-{{ $m->id }}" type="checkbox" name="aktif" value="1" @checked($m->aktif)></td>
            <td class="p-2">
                <form id="menu-{{ $m->id }}" method="POST" action="{{ route('menus.update', $m) }}">@csrf @method('PUT')
                    <button class="text-red-700 hover:underline">Simpan</button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
