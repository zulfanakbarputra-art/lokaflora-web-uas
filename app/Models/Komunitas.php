<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\KomunitasKomentar;

#[Fillable([
    'user_id',
    'judul',
    'deskripsi',
    'gambar',
    'love_admin',
])]
class Komunitas extends Model
{
    protected $table = 'komunitas';

    public $timestamps = false;

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function komentar(): HasMany
    {
        return $this->hasMany(KomunitasKomentar::class, 'komunitas_id')->orderBy('created_at', 'asc');
    }

    protected function casts(): array
    {
        return [
            'love_admin' => 'boolean',
            'created_at' => 'datetime',
        ];
    }
}