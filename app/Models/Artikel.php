<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['admin_id', 'judul', 'gambar', 'konten', 'total_download', 'created_at'])]
class Artikel extends Model
{
    protected $table = 'artikel';

    const UPDATED_AT = null;

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    protected function casts(): array
    {
        return [
            'total_download' => 'integer',
            'created_at' => 'datetime',
        ];
    }
}
