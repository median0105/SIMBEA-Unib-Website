<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_period_id')->constrained()->cascadeOnDelete();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->decimal('ip_semester_1', 4, 2);
            $table->decimal('ip_semester_2', 4, 2);
            $table->decimal('ipk_two_years', 4, 2);
            $table->boolean('krs_continuity')->default(true);
            $table->boolean('community_report')->default(false);
            $table->text('community_report_notes')->nullable();
            $table->text('review_notes')->nullable();
            $table->foreignId('evaluated_by')->constrained('users')->cascadeOnDelete();
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamps();
            $table->unique(['evaluation_period_id', 'student_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
