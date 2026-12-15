<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';

    protected $fillable = [
        'kode_reservasi',
        'user_id',
        'tanggal_reservasi',
        'jam_reservasi',
        'jumlah_orang',
        'area_meja',
        'catatan',
        'total_harga',
        'status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function detail()
    {
        return $this->hasMany(DetailReservasi::class, 'reservasi_id');
    }
}