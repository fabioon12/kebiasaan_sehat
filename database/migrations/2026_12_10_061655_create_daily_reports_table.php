<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('daily_reports', function (Blueprint $table) {
            $table->id();

            $table->foreignId('student_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->date('report_date');

            $table->enum('status', [
                'DRAFT',
                'SUBMITTED',
                'REVIEWED'
            ])->default('DRAFT');

            $table->text('general_notes')->nullable();

            $table->timestamp('submitted_at')->nullable();

            $table->timestamps();

            // Satu siswa hanya boleh memiliki
            // satu laporan dalam satu hari.
            $table->unique(['student_id', 'report_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_reports');
    }
};
