<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'nis',
        'kelas',
        'status_anggota',
        'tgl_daftar',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'tgl_daftar' => 'date',
        ];
    }

    // Relasi: User (sebagai Siswa) memiliki banyak Transaksi
    public function transaksiSiswa()
    {
        return $this->hasMany(Transaksi::class, 'user_id', 'id');
    }

    // Relasi: User (sebagai Admin) memproses banyak Transaksi
    public function transaksiAdmin()
    {
        return $this->hasMany(Transaksi::class, 'admin_id', 'id');
    }
}