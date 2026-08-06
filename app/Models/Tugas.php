<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Tugas extends Model
{
    use HasFactory;

    protected $table = 'tugas';

    protected $fillable = [
        'judul',
        'deskripsi',
        'user_id',
        'tgl_mulai',
        'deadline',
        'prioritas',
        'status',
        'lampiran',
        'catatan_karyawan',
        'catatan_admin',
    ];

    protected $casts = [
        'tgl_mulai' => 'datetime',
        'deadline'  => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function komentar()
    {
        return $this->hasMany(TugasKomentar::class, 'tugas_id')->latest();
    }

    public function getDeadlineAlertAttribute()
    {
        if ($this->status === 'Selesai') {
            return [
                'badge' => 'badge-success',
                'label' => 'Selesai',
                'icon'  => 'fas fa-check-circle'
            ];
        }

        $now = Carbon::now();
        $deadline = Carbon::parse($this->deadline);

        if ($now->greaterThan($deadline)) {
            return [
                'badge' => 'badge-danger',
                'label' => 'Terlewat / Overdue',
                'icon'  => 'fas fa-exclamation-circle'
            ];
        }

        $hoursLeft = $now->diffInHours($deadline, false);
        if ($hoursLeft >= 0 && $hoursLeft <= 24) {
            return [
                'badge' => 'badge-warning',
                'label' => 'Mendekati Deadline (< 24 Jam)',
                'icon'  => 'fas fa-clock'
            ];
        }

        return [
            'badge' => 'badge-info',
            'label' => 'Tepat Waktu',
            'icon'  => 'fas fa-calendar-alt'
        ];
    }
}
