<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('absences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->date('date');

            $table->unsignedSmallInteger('periods_mask')->default(0);

            $table->enum('reason', ['alpha', 'sakit', 'izin', 'tugas_sekolah', 'terlambat']);

            $table->timestamps();

            $table->unique(['teacher_id', 'date'], 'uniq_absence_teacher_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('absences');
    }
};
