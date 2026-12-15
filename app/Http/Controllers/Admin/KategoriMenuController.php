<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KategoriMenu;
use Illuminate\Http\Request;

class KategoriMenuController extends Controller
{
    public function index()
    {
        // withCount('menu') otomatis menambahkan kolom virtual menu_count pada setiap item
        $kategori = KategoriMenu::withCount('menu')
            ->orderBy('nama_kategori')
            ->get();

        return view('admin.menu.kategori.index', compact('kategori'));
    }

    public function create()
    {
        // Objek kosong agar _form.blade.php bisa membaca $kategori->nama_kategori tanpa error
        $kategori = new KategoriMenu();

        return view('admin.menu.kategori.create', compact('kategori'));
    }

    public function store(Request $request)
    {
        KategoriMenu::create($this->validasi($request));

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(KategoriMenu $kategori)
    {
        return view('admin.menu.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, KategoriMenu $kategori)
    {
        $kategori->update($this->validasi($request));

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(KategoriMenu $kategori)
    {
        // Jika migration memakai cascadeOnDelete(), menu di kategori ini ikut terhapus
        $kategori->delete();

        return redirect()->route('admin.kategori.index')
            ->with('success', 'Kategori "' . $kategori->nama_kategori . '" berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_kategori' => 'required|string|max:100',
            'deskripsi'     => 'nullable|string',
        ], [
            'required' => ':attribute wajib diisi.',
            'string'   => ':attribute harus berupa teks.',
            'max'      => ':attribute terlalu panjang (maksimal 100 karakter).',
        ], [
            'nama_kategori' => 'Nama kategori',
            'deskripsi'     => 'Deskripsi',
        ]);
    }
}