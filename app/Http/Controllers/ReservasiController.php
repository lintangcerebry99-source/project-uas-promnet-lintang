<?php

namespace App\Http\Controllers;

use App\Models\DetailReservasi;
use App\Models\Menu;
use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    // 1. Halaman keranjang & form checkout
    public function index(): View
    {
        $keranjang = session('keranjang', []);

        return view('user.keranjang.index', compact('keranjang'));
    }

    // 2. Tambah menu ke dalam session keranjang
    public function tambah(Menu $menu): RedirectResponse
    {
        if ($menu->stok <= 0) {
            return back()->with('error', 'Maaf, stok ' . $menu->nama_menu . ' sedang habis.');
        }

        $keranjang = session('keranjang', []);

        if (isset($keranjang[$menu->id])) {
            if ($keranjang[$menu->id]['jumlah'] + 1 > $menu->stok) {
                return back()->with('error', 'Jumlah pesanan melebihi stok tersedia (' . $menu->stok . ').');
            }
            $keranjang[$menu->id]['jumlah']++;
        } else {
            $keranjang[$menu->id] = [
                'menu_id'   => $menu->id,
                'nama_menu' => $menu->nama_menu,
                'harga'     => $menu->harga,
                'gambar'    => $menu->gambar_url,
                'jumlah'    => 1,
            ];
        }

        session(['keranjang' => $keranjang]);

        return back()->with('success', $menu->nama_menu . ' berhasil ditambahkan ke keranjang.');
    }

    // 3. Ubah jumlah porsi item di keranjang
    public function update(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'jumlah' => ['required', 'integer', 'min:1'],
        ]);

        $keranjang = session('keranjang', []);
        $menu = Menu::findOrFail($id);

        if ($request->jumlah > $menu->stok) {
            return back()->with('error', 'Stok ' . $menu->nama_menu . ' hanya tersisa ' . $menu->stok . '.');
        }

        if (isset($keranjang[$id])) {
            $keranjang[$id]['jumlah'] = (int) $request->jumlah;
            session(['keranjang' => $keranjang]);
        }

        return back()->with('success', 'Jumlah pesanan berhasil diperbarui.');
    }

    // 4. Hapus satu item dari keranjang
    public function hapus($id): RedirectResponse
    {
        $keranjang = session('keranjang', []);

        if (isset($keranjang[$id])) {
            unset($keranjang[$id]);
            session(['keranjang' => $keranjang]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    // 5. Checkout keranjang, simpan reservasi, & kurangi stok otomatis
    public function checkout(Request $request): RedirectResponse
    {
        $keranjang = session('keranjang', []);

        if (empty($keranjang)) {
            return redirect()->route('user.katalog-menu')
                ->with('error', 'Keranjang masih kosong, silakan pilih menu terlebih dahulu.');
        }

        $validated = $request->validate([
            'tanggal_reservasi' => ['required', 'date', 'after_or_equal:today'],
            'jam_reservasi'     => ['required', 'string', 'max:20'],
            'jumlah_orang'      => ['required', 'integer', 'min:1', 'max:20'],
            'area_meja'         => ['required', 'string', 'max:50'],
            'catatan'           => ['nullable', 'string', 'max:500'],
        ], [
            'required'       => ':attribute wajib diisi.',
            'after_or_equal' => 'Tanggal reservasi minimal hari ini.',
            'integer'        => ':attribute harus berupa angka.',
            'min'            => ':attribute minimal :min.',
            'max'            => ':attribute maksimal :max.',
        ], [
            'tanggal_reservasi' => 'Tanggal kunjungan',
            'jam_reservasi'     => 'Jam kedatangan',
            'jumlah_orang'      => 'Jumlah orang',
            'area_meja'         => 'Area meja',
        ]);

        foreach ($keranjang as $id => $item) {
            $menuDb = Menu::find($id);
            if (! $menuDb || $menuDb->stok < $item['jumlah']) {
                return back()->with('error', 'Stok ' . $item['nama_menu'] . ' tidak mencukupi. Silakan sesuaikan jumlah pesanan.');
            }
        }

        DB::transaction(function () use ($validated, $keranjang) {
            $totalHarga = 0;
            foreach ($keranjang as $item) {
                $totalHarga += $item['harga'] * $item['jumlah'];
            }

            $reservasi = Reservasi::create([
                'kode_reservasi'    => 'RSV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
                'user_id'           => Auth::id(),
                'tanggal_reservasi' => $validated['tanggal_reservasi'],
                'jam_reservasi'     => $validated['jam_reservasi'],
                'jumlah_orang'      => $validated['jumlah_orang'],
                'area_meja'         => $validated['area_meja'],
                'catatan'           => $validated['catatan'] ?? null,
                'total_harga'       => $totalHarga,
                'status'            => 'Menunggu Konfirmasi',
            ]);

            foreach ($keranjang as $id => $item) {
                DetailReservasi::create([
                    'reservasi_id' => $reservasi->id,
                    'menu_id'      => $id,
                    'jumlah'       => $item['jumlah'],
                    'harga_satuan' => $item['harga'],
                    'subtotal'     => $item['harga'] * $item['jumlah'],
                ]);

                Menu::where('id', $id)->decrement('stok', $item['jumlah']);
            }
        });

        session()->forget('keranjang');

        return redirect()->route('user.reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat! Stok menu telah otomatis diperbarui.');
    }

    // 6. Batalkan reservasi milik user & kembalikan stok menu
    public function destroy(Reservasi $reservasi): RedirectResponse
    {
        abort_unless($reservasi->user_id === Auth::id(), 403);

        if ($reservasi->status === 'Menunggu Konfirmasi') {
            DB::transaction(function () use ($reservasi) {
                foreach ($reservasi->detail as $item) {
                    Menu::where('id', $item->menu_id)->increment('stok', $item->jumlah);
                }
                $reservasi->delete();
            });
        }

        return redirect()->route('user.reservasi.index')
            ->with('success', 'Reservasi berhasil dibatalkan dan stok menu dikembalikan.');
    }

    // 7. Halaman riwayat reservasi milik user yang sedang login
    public function reservasiSaya(): View
    {
        $user = Auth::user();
        $reservasi = Reservasi::with('detail.menu')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('user.reservasi.index', compact('user', 'reservasi'));
    }
}