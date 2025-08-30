<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Substitution extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional karena Laravel otomatis plural).
     */
    protected $table = 'substitutions';

    /**
     * Kolom yang bisa diisi.
     */
    protected $fillable = [
        'absent_teacher_id',
        'substitute_teacher_id',
        'class_id',
        'date',
        'periods_mask',
    ];

    /**
     * Relasi ke guru yang absen.
     */
    public function absentTeacher()
    {
        return $this->belongsTo(Teacher::class, 'absent_teacher_id');
    }

    /**
     * Relasi ke guru pengganti.
     */
    public function substituteTeacher()
    {
        return $this->belongsTo(Teacher::class, 'substitute_teacher_id');
    }

    /**
     * Relasi ke kelas.
     */
    public function class()
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    /**
     * Helper: cek apakah guru menggantikan pada jam tertentu.
     */
    public function isOnPeriod(int $period): bool
    {
        return ($this->periods_mask & (1 << ($period - 1))) !== 0;
    }

    /**
     * Helper: ubah array jam jadi bitmask.
     */
    public static function periodsToMask(array $periods): int
    {
        return array_reduce($periods, fn($mask, $p) => $mask | (1 << ($p - 1)), 0);
    }

    /**
     * Helper: ubah bitmask jadi array jam.
     */
    public function maskToPeriods(): array
    {
        $periods = [];
        for ($i = 1; $i <= 10; $i++) {
            if ($this->isOnPeriod($i)) {
                $periods[] = $i;
            }
        }
        return $periods;
    }
}
