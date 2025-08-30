<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Teacher extends Model
{
    use HasFactory;

    /**
     * Nama tabel (opsional, kalau default plural sudah benar tidak perlu).
     */
    protected $table = 'teachers';

    /**
     * Kolom yang bisa diisi (fillable).
     */
    protected $fillable = [
        'nip',
        'name',
        'email',
        'phone',
    ];

    /**
     * Contoh relasi ke absences (guru bisa punya banyak ketidakhadiran).
     */
    public function absences()
    {
        return $this->hasMany(Absence::class);
    }

    /**
     * Relasi ke substitutions sebagai guru yang absen.
     */
    public function substitutionsAsAbsent()
    {
        return $this->hasMany(Substitution::class, 'absent_teacher_id');
    }

    /**
     * Relasi ke substitutions sebagai guru pengganti.
     */
    public function substitutionsAsSubstitute()
    {
        return $this->hasMany(Substitution::class, 'substitute_teacher_id');
    }
}
