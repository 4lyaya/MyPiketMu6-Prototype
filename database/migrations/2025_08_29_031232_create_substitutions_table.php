<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('substitutions', function (Blueprint $table) {
            $table->id();

            $table->foreignId('absent_teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('substitute_teacher_id')->constrained('teachers')->cascadeOnDelete();
            $table->foreignId('class_id')->constrained('classes')->cascadeOnDelete();

            $table->date('date');

            $table->unsignedSmallInteger('periods_mask')->default(0);

            $table->timestamps();

            $table->index(['date', 'class_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('substitutions');
    }
};
