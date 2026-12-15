<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $menu = Menu::with('kategori')
            ->when($request->q, function ($query, $q) {
                $query->where('nama_menu', 'like', "%{$q}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.data-menu', compact('menu'));
    }

    public function create()
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();
        $menu     = new Menu();

        return view('admin.menu.create', compact('kategori', 'menu'));
    }

    public function store(Request $request)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        Menu::create($data);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu baru berhasil ditambahkan.');
    }

    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'kategori_menu_id' => 'required|exists:kategori_menu,id',
            'nama_menu'        => 'required|string|max:150',
            'harga'            => 'required|integer|min:0',
            'stok'             => 'required|integer|min:0',
            'deskripsi'        => 'nullable|string',
            'gambar'           => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'integer'  => ':attribute harus berupa angka bulat.',
            'max'      => ':attribute melebihi batas yang diizinkan.',
            'min'      => ':attribute kurang dari batas yang diizinkan.',
            'exists'   => 'Kategori menu yang dipilih tidak valid.',
            'image'    => ':attribute harus berupa gambar.',
            'mimes'    => ':attribute harus berformat JPG atau PNG.',
        ], [
            'kategori_menu_id' => 'Kategori menu',
            'nama_menu'        => 'Nama menu',
            'harga'            => 'Harga',
            'stok'             => 'Stok',
            'deskripsi'        => 'Deskripsi',
            'gambar'           => 'Gambar menu',
        ]);

        unset($data['gambar']);

        return $data;
    }

    private function hapusGambar(Menu $menu): void
    {
        if ($menu->gambar) {
            Storage::disk('public')->delete($menu->gambar);
        }
    }

    public function show(Menu $menu)
    {
        $menu->load('kategori');

        return view('admin.menu.show', compact('menu'));
    }

    public function edit(Menu $menu)
    {
        $kategori = KategoriMenu::orderBy('nama_kategori')->get();

        return view('admin.menu.edit', compact('menu', 'kategori'));
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $this->validasi($request);

        if ($request->hasFile('gambar')) {
            $this->hapusGambar($menu);
            $data['gambar'] = $request->file('gambar')->store('menu', 'public');
        }

        $menu->update($data);

        return redirect()->route('admin.menu.index')
            ->with('success', 'Data menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        $this->hapusGambar($menu);
        $menu->delete();

        return redirect()->route('admin.menu.index')
            ->with('success', 'Menu "' . $menu->nama_menu . '" berhasil dihapus.');
    }
}