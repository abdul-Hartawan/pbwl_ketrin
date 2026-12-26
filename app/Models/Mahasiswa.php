<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Mahasiswa extends Model
{
    protected $table = 'mahasiswas';

    protected $fillable = [
        'nim',
        'nama',
        'kelas',
        'prodi',
    ];

    /**
     * Local scope pencarian multi-kolom berbasis prepared statements PDO.
     */
    public function scopeFilterMahasiswa(Builder $query, ?string $cari): Builder
    {
        if (blank($cari)) {
            return $query;
        }

        return $query->where(function (Builder $q) use ($cari) {
            $q->where('nim', 'like', '%' . $cari . '%')
                ->orWhere('nama', 'like', '%' . $cari . '%')
                ->orWhere('kelas', 'like', '%' . $cari . '%')
                ->orWhere('prodi', 'like', '%' . $cari . '%');
        });
    }
}
