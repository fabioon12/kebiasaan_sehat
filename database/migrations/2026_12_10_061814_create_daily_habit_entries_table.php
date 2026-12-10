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
        Schema::create('daily_habit_entries', function (Blueprint $table) {
            $table->id();

            $table->foreignId('daily_report_id')
                ->constrained('daily_reports')
                ->cascadeOnDelete();

            $table->foreignId('habit_id')
                ->constrained('habits')
                ->cascadeOnDelete();

            $table->boolean('is_completed')->default(false);

            $table->time('activity_time')->nullable();

            $table->text('notes')->nullable();

            $table->string('evidence')->nullable();

            $table->timestamps();

            $table->unique(['daily_report_id', 'habit_id']);

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('daily_habit_entries');
    }
};
