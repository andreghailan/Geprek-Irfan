<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class MenuController extends Controller
{
    public function index()
    {
        return view('menus.index', ['menus' => Menu::orderBy('kategori')->orderBy('nama')->get()]);
    }

    public function store(Request $request)
    {
        Menu::create($this->validated($request) + ['aktif' => true]);

        return back()->with('success', 'Menu ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $menu->update($this->validated($request) + ['aktif' => $request->boolean('aktif')]);

        return back()->with('success', "Menu {$menu->nama} diperbarui.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'nama' => ['required', 'string', 'max:100'],
            'kategori' => ['required', 'string', 'max:50'],
            'harga' => ['required', 'integer', 'min:0', 'max:10000000'],
        ]);
    }
}
