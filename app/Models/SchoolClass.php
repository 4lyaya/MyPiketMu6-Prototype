<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SchoolClass extends Model
{
    use HasFactory;

    /**
     * Nama tabel.
     */
    protected $table = 'classes';

    /**
     * Kolom yang bisa diisi (fillable).
     */
    protected $fillable = [
        'name',
    ];

    /**
     * Relasi ke substitutions (satu kelas bisa punya banyak guru pengganti).
     */
    public function substitutions()
    {
        return $this->hasMany(Substitution::class, 'class_id');
    }
}
