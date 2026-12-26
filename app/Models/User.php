<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Atribut yang diizinkan untuk mass assignment.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    /**
     * Atribut yang disembunyikan saat serialisasi.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Konversi tipe atribut otomatis.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Mengambil inisial 2 huruf untuk kartu profil beranda.
     */
    public function getInisialProfilAttribute(): string
    {
        if ($this->username === 'cathryne_si6') {
            return 'CT';
        }

        $kata = preg_split('/\s+/', trim($this->name)) ?: [];
        if (count($kata) >= 2) {
            return strtoupper(mb_substr($kata[0], 0, 1) . mb_substr($kata[1], 0, 1));
        }

        return strtoupper(mb_substr($this->name, 0, 2));
    }

    /**
     * Mengambil label NIM atau username untuk kartu identitas.
     */
    public function getIdentitasSubAttribute(): string
    {
        return $this->username === 'cathryne_si6' ? '0702241051' : $this->username;
    }
}
