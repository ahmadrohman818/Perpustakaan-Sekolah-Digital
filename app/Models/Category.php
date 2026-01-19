<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    /**
     * Kolom yang boleh diisi (Mass Assignment)
     */
    protected $fillable = [
        'name',
    ];

    /**
     * ==========================
     * RELATIONSHIPS
     * ==========================
     */

    /**
     * Category memiliki banyak Buku
     */
    public function bukus(): HasMany
    {
        return $this->hasMany(Buku::class);
    }
}
