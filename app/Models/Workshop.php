<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Table('workshop')]
#[Fillable([
    'kode_sesi',
    'judul_workshop',
    'pembicara',
    'kuota',
    'poster'
])]
class Workshop extends Model
{
    public function registrasi(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }

    public function peserta(): BelongsToMany
    {
        return $this->belongsToMany(
            Peserta::class,
            'registrasi'
        )->withPivot([
            'id',
            'tanggal_daftar',
            'status_hadir'
        ])->withTimestamps();
    }
}

