<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class Loan extends Model
{
    /**
     * ==========================
     * MASS ASSIGNMENT
     * ==========================
     */
    protected $fillable = [
        'user_id',
        'buku_id',
        'loan_date',
        'return_date',
        'actual_return_date',
        'notes',
        'status',
        'fine',
    ];

    /**
     * ==========================
     * CASTING
     * ==========================
     */
    protected $casts = [
        'loan_date'           => 'date',
        'return_date'         => 'date',
        'actual_return_date'  => 'date',
    ];

    /**
     * Attribute tambahan otomatis
     */
    protected $appends = [
        'hari_terlambat',
        'hitung_denda',
        'is_overdue',
    ];

    /**
     * ==========================
     * RELATIONSHIPS
     * ==========================
     */

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    /**
     * ==========================
     * ACCESSORS
     * ==========================
     */

    /**
     * Hitung jumlah hari keterlambatan
     */
    public function getHariTerlambatAttribute(): int
    {
        $deadline = Carbon::parse($this->return_date)->startOfDay();

        // Jika sudah dikembalikan
        if ($this->status === 'Dikembalikan' && $this->actual_return_date) {
            $returnDate = Carbon::parse($this->actual_return_date)->startOfDay();
            return $returnDate->gt($deadline)
                ? $returnDate->diffInDays($deadline)
                : 0;
        }

        // Jika masih dipinjam
        $today = now()->startOfDay();
        return $today->gt($deadline)
            ? $today->diffInDays($deadline)
            : 0;
    }

    /**
     * Hitung total denda (dinamis)
     */
    public function getHitungDendaAttribute(): int
    {
        // Jika sudah dikembalikan → pakai nilai final dari DB
        if ($this->status === 'Dikembalikan') {
            return (int) $this->fine;
        }

        // Jika masih dipinjam → hitung real-time
        return $this->hari_terlambat * 1000;
    }

    /**
     * Cek apakah peminjaman terlambat
     */
    public function getIsOverdueAttribute(): bool
    {
        return $this->status === 'Dipinjam'
            && now()->startOfDay()->gt(Carbon::parse($this->return_date));
    }

    /**
     * ==========================
     * QUERY SCOPES
     * ==========================
     */

    /**
     * Scope: sedang dipinjam
     */
    public function scopeSedangDipinjam($query)
    {
        return $query->where('status', 'Dipinjam');
    }
}
