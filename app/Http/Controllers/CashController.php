<?php

namespace App\Http\Controllers;

use App\Models\CashEntry;
use App\Models\DailyStock;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CashController extends Controller
{
    public function index(Request $request)
    {
        $entries = CashEntry::with('user')
            ->where('outlet_id', $request->user()->outlet_id)
            ->orderByDesc('tanggal')->orderByDesc('id')
            ->paginate(30);

        return view('cash.index', compact('entries'));
    }

    /** UC-07 Catat Kas Outlet — form */
    public function create()
    {
        return view('cash.create');
    }

    /** UC-07 Catat Kas Outlet — simpan */
    public function store(Request $request)
    {
        $data = $request->validate([
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'shift' => ['required', Rule::in(array_keys(DailyStock::SHIFTS))],
            'jenis' => ['required', Rule::in(['masuk', 'keluar'])],
            'jumlah' => ['required', 'integer', 'min:1', 'max:1000000000'],
            'keterangan' => ['required', 'string', 'max:255'],
        ]);

        CashEntry::create($data + [
            'outlet_id' => $request->user()->outlet_id,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('cash.index')->with('success', 'Catatan kas tersimpan.');
    }
}
