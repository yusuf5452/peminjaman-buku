<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_transaksi';

    protected $fillable = [
        'user_id',
        'admin_id',
        'id_buku',
        'tgl_pinjam',
        'tgl_kembali_rencana',
        'tgl_kembali_aktual',
        'status',
        'keterangan',
    ];

    protected $casts = [
        'tgl_pinjam' => 'date',
        'tgl_kembali_rencana' => 'date',
        'tgl_kembali_aktual' => 'date',
    ];

    // Relasi ke Siswa yang minjam
    public function siswa()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    // Relasi ke Admin yang acc
    public function admin()
    {
        return $this->belongsTo(User::class, 'admin_id', 'id');
    }

    // Relasi ke Buku yang dipinjam
    public function buku()
    {
        return $this->belongsTo(Buku::class, 'id_buku', 'id_buku');
    }

    // Relasi: 1 Transaksi maksimal punya 1 Denda
    public function denda()
    {
        return $this->hasOne(Denda::class, 'id_transaksi', 'id_transaksi');
    }
}
