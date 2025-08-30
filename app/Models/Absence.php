<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Absence extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional karena Laravel otomatis plural).
     */
    protected $table = 'absences';

    /**
     * Kolom yang bisa diisi (fillable).
     */
    protected $fillable = [
        'teacher_id',
        'date',
        'periods_mask',
        'reason',
    ];

    /**
     * Relasi: satu ketidakhadiran dimiliki oleh satu guru.
     */
    public function teacher()
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Relasi ke substitusi (satu absence bisa punya banyak pengganti).
     */
    public function substitutions()
    {
        return $this->hasMany(Substitution::class, 'absence_id');
    }

    /**
     * Helper: cek apakah guru absen pada jam pelajaran tertentu.
     */
    public function isAbsentOnPeriod(int $period): bool
    {
        return ($this->periods_mask & (1 << ($period - 1))) !== 0;
    }

    /**
     * Helper: set jam pelajaran absen dari array ke bitmask.
     */
    public static function periodsToMask(array $periods): int
    {
        return array_reduce($periods, fn($mask, $p) => $mask | (1 << ($p - 1)), 0);
    }

    /**
     * Helper: konversi mask jadi array jam.
     */
    public function maskToPeriods(): array
    {
        $periods = [];
        for ($i = 1; $i <= 10; $i++) {
            if ($this->isAbsentOnPeriod($i)) {
                $periods[] = $i;
            }
        }
        return $periods;
    }
}
