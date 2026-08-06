<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama',
        'email',
        'jabatan',
        'password',
        'is_tugas',
    ];

    /**
     * Relasi ke model Tugas
     */
    public function tugas()
    {
        return $this->hasMany(Tugas::class, 'user_id');
    }

    /**
     * Memperbarui kolom is_tugas secara otomatis berdasarkan tugas aktif
     */
    public function updateStatusIsTugas()
    {
        $hasActiveTasks = $this->tugas()
            ->whereIn('status', ['Belum Dikerjakan', 'Sedang Dikerjakan', 'Revisi'])
            ->exists();

        $this->update(['is_tugas' => $hasActiveTasks]);
    }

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
            'is_tugas' => 'boolean',
        ];
    }
}
