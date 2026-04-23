<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluation_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evaluation_id')->constrained()->cascadeOnDelete();
            $table->decimal('score_ip', 8, 2)->default(0);
            $table->decimal('score_ipk', 8, 2)->default(0);
            $table->decimal('score_krs', 8, 2)->default(0);
            $table->decimal('score_community_report', 8, 2)->default(0);
            $table->decimal('final_score', 8, 2)->default(0);
            $table->enum('initial_status', ['layak', 'layak_dengan_catatan', 'tidak_layak']);
            $table->enum('final_status', ['layak', 'layak_dengan_catatan', 'tidak_layak'])->nullable();
            $table->text('system_notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluation_results');
    }
};
