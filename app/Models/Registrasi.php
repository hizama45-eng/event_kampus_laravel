<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Table('registrasi')]
#[Fillable([
    'peserta_id',
    'workshop_id',
    'tanggal_daftar',
    'status_hadir'
])]
class Registrasi extends Model
{
    public function peserta(): BelongsTo
    {
        return $this->belongsTo(Peserta::class);
    }

    public function workshop(): BelongsTo
    {
        return $this->belongsTo(Workshop::class);
    }
}
