<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * ==========================
     * MASS ASSIGNMENT
     * ==========================
     * Kolom 'nip' sudah resmi menggantikan 'nisn'
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'kelas',
        'nip',
    ];

    /**
     * ==========================
     * HIDDEN ATTRIBUTES
     * ==========================
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * ==========================
     * CASTING
     * ==========================
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /**
     * ==========================
     * RELATIONSHIPS
     * ==========================
     */

    /**
     * User memiliki banyak peminjaman
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * ==========================
     * HELPERS (OPSIONAL)
     * ==========================
     */

    /**
     * Cek apakah user adalah Admin
     */
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }

    /**
     * Cek apakah user adalah Siswa
     */
    public function isSiswa(): bool
    {
        return $this->role === 'Siswa';
    }
}
