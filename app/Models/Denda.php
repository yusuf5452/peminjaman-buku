<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_denda';

    protected $fillable = [
        'id_transaksi',
        'jumlah_hari_telat',
        'tarif_per_hari',
        'total_denda',
        'status_bayar',
        'tgl_bayar',
    ];

    protected $casts = [
        'tgl_bayar' => 'date',
    ];

    // Relasi: Denda ini dari Transaksi yang mana?
    public function transaksi()
    {
        return $this->belongsTo(Transaksi::class, 'id_transaksi', 'id_transaksi');
    }
}
