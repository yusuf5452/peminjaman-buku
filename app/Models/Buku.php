<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'id_kategori',
        'judul',
        'pengarang',
        'penerbit',
        'isbn',
        'tahun_terbit',
        'stok_total',
        'stok_tersedia',
        'cover',
    ];

    // Relasi: Buku ini masuk ke Kategori apa?
    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'id_kategori', 'id_kategori');
    }

    // Relasi: Buku ini ada di Transaksi mana aja?
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'id_buku', 'id_buku');
    }
}
