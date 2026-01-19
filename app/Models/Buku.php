<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Buku extends Model
{
    /**
     * Kolom yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'name',
        'category_id',
        'author',
        'location',
        'photo',
        'unique_code',
        'condition',
        'release_year',
        'status',
        'stock',
    ];

    /**
     * ==========================
     * RELATIONSHIPS
     * ==========================
     */

    /**
     * Buku belongsTo Category
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Peminjaman Terakhir Buku
     * Mengambil 1 data loan terbaru berdasarkan created_at
     */
    public function peminjamanTerakhir(): HasOne
    {
        return $this->hasOne(Loan::class, 'buku_id')->latestOfMany();
    }
}
