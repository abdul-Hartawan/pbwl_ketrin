<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inventori extends Model
{
    protected $table = 'inventoris';

    protected $fillable = [
        'kode_barang',
        'nama_barang',
        'kategori',
        'stok',
        'harga',
    ];

    /**
     * Membangkitkan kode otomatis berformat KDB-0001 berdasarkan nilai maksimum.
     */
    public static function buatKodeInventori(): string
    {
        $kodeAkhir = self::max('kode_barang');
        $urutan = $kodeAkhir ? ((int) substr($kodeAkhir, 4)) + 1 : 1;

        return 'KDB-' . str_pad((string) $urutan, 4, '0', STR_PAD_LEFT);
    }
}
