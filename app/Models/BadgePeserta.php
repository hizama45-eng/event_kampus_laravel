<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Table('badge_peserta')]
#[Fillable([
    'peserta_id',
    'kode_badge',
    'kategori_tiket',
    'foto_id'
])]
class BadgePeserta extends Model
{
    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }
}
