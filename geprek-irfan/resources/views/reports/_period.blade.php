<form method="GET" class="flex flex-wrap items-end gap-3 mb-4 bg-white rounded shadow p-4">
    @isset($outlets)
        <div>
            <label class="block text-xs mb-1">Outlet</label>
            <select name="outlet_id" class="border rounded px-3 py-2">
                @foreach ($outlets as $o)<option value="{{ $o->id }}" @selected($o->id == $outletId)>{{ $o->nama }}</option>@endforeach
            </select>
        </div>
    @endisset
    <div><label class="block text-xs mb-1">Dari</label><input type="date" name="dari" value="{{ $from->toDateString() }}" class="border rounded px-3 py-2"></div>
    <div><label class="block text-xs mb-1">Sampai</label><input type="date" name="sampai" value="{{ $to->toDateString() }}" class="border rounded px-3 py-2"></div>
    <button class="bg-red-700 text-white px-4 py-2 rounded">Tampilkan</button>
</form>
