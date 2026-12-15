<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Attributes\Table;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Table('peserta')]
#[Fillable([
    'email',
    'nama_peserta',
    'instansi',
    'no_wa'
])]
class Peserta extends Model
{
    public function badge(): HasOne
    {
        return $this->hasOne(BadgePeserta::class);
    }

    public function registrasi(): HasMany
    {
        return $this->hasMany(Registrasi::class);
    }

    public function workshops(): BelongsToMany
    {
        return $this->belongsToMany(
            Workshop::class,
            'registrasi'
        )->withPivot([
            'id',
            'tanggal_daftar',
            'status_hadir'
        ])->withTimestamps();
    }
}
