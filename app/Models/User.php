<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'image',
        'password',
        'role',
        'image',

        // Data umum
        'jenis_kelamin',
        'no_telepon',

        // Data siswa
        'nisn',
        'jurusan',
        'offering',
        'kelas',

        // Data guru
        'nip',
        'nidn',
        'nuptk',
        'mapel',

        // Verifikasi
        'status_verifikasi',
        'guru_pembimbing_id',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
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
    public function guruPembimbing()
    {
        return $this->belongsTo(
            User::class,
            'guru_pembimbing_id'
        );
    }

    /**
     * Daftar siswa yang dibimbing oleh guru.
     */
    public function siswaBimbingan()
    {
        return $this->hasMany(
            User::class,
            'guru_pembimbing_id'
        )->where('role', 'STUDENT');
    }
}
