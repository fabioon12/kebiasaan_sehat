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
        Schema::create('users', function (Blueprint $table) {
            $table->id();

            // Data akun
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('STUDENT');

            // Data profil
            $table->string('image')->nullable();
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan'])->nullable();
            $table->string('no_telepon', 20)->nullable();

            // Data siswa
            $table->string('nisn', 20)->nullable()->unique();
            $table->string('jurusan')->nullable();
            $table->string('offering')->nullable();
            $table->enum('kelas', ['X', 'XI', 'XII'])->nullable();

            // Data guru
            $table->string('nidn', 30)->nullable()->unique();
            $table->string('nuptk', 30)->nullable()->unique();
            $table->string('mapel')->nullable();

            // Verifikasi dan session
            $table->timestamp('email_verified_at')->nullable();
            $table->enum('status_verifikasi', [
                'PENDING',
                'APPROVED',
                'REJECTED'
            ])->default('PENDING');

            $table->foreignId('guru_pembimbing_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->rememberToken();
            $table->timestamps();
            });

            Schema::create('sessions', function (Blueprint $table) {
                $table->string('id')->primary();
                $table->foreignId('user_id')->nullable()->index();
                $table->string('ip_address', 45)->nullable();
                $table->text('user_agent')->nullable();
                $table->longText('payload');
                $table->integer('last_activity')->index();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
