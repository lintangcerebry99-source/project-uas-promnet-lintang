<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReservasiController extends Controller
{
    public function index(): View
    {
        $reservasi = Reservasi::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('user.reservasi.index', compact('reservasi'));
    }

    public function create(): View
    {
        return view('user.reservasi.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pemesan' => ['required', 'string', 'max:255'],
            'tanggal' => ['required', 'date', 'after_or_equal:today'],
            'waktu' => ['required', 'date_format:H:i'],
            'jumlah_orang' => ['required', 'integer', 'min:1', 'max:20'],
            'lokasi_meja' => ['required', 'in:Indoor,Outdoor'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $validated['user_id'] = auth()->id();
        $validated['status'] = 'pending';

        Reservasi::create($validated);

        return redirect()->route('user.reservasi.index')
            ->with('success', 'Reservasi berhasil dibuat.');
    }

    public function destroy(Reservasi $reservasi): RedirectResponse
    {
        abort_unless($reservasi->user_id === auth()->id(), 403);

        $reservasi->delete();

        return redirect()->route('user.reservasi.index')
            ->with('success', 'Reservasi berhasil dibatalkan.');
    }
}
