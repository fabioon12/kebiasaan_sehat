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
        Schema::table('daily_habit_entries', function (Blueprint $table) {
            $table->timestamp('recorded_at')
                ->nullable()
                ->after('activity_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('daily_habit_entries', function (Blueprint $table) {
            $table->dropColumn('recorded_at');
        });
    }
};
