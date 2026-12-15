<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['user', 'detail.menu'])
            ->latest()
            ->get();

        return view('admin.reservasi.index', compact('reservasi'));
    }

    public function updateStatus(Request $request, Reservasi $reservasi)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi,Dikonfirmasi,Selesai,Dibatalkan',
        ]);

        $statusLama = $reservasi->status;
        $statusBaru = $request->status;

        DB::transaction(function () use ($reservasi, $statusLama, $statusBaru) {
            // Kembalikan stok jika admin mengubah status menjadi Dibatalkan
            if ($statusLama !== 'Dibatalkan' && $statusBaru === 'Dibatalkan') {
                foreach ($reservasi->detail as $item) {
                    Menu::where('id', $item->menu_id)->increment('stok', $item->jumlah);
                }
            }

            // Kurangi kembali stok jika pesanan yang sempat Dibatalkan diaktifkan lagi
            if ($statusLama === 'Dibatalkan' && $statusBaru !== 'Dibatalkan') {
                foreach ($reservasi->detail as $item) {
                    Menu::where('id', $item->menu_id)->decrement('stok', $item->jumlah);
                }
            }

            $reservasi->update(['status' => $statusBaru]);
        });

        return back()->with('success', 'Status reservasi ' . $reservasi->kode_reservasi . ' diperbarui menjadi ' . $statusBaru . '.');
    }
}