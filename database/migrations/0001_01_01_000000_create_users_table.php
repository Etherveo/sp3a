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
            $table->id('uid'); // Custom Primary Key
            $table->string('email')->unique();
            $table->string('password');
            $table->enum('role', ['admin', 'user', 'operator'])->default('user');
            $table->string('full_name', 255);
            $table->string('nama_kelompok_tani', 512)->nullable(); // Nullable karena admin/operator mungkin gak punya
            $table->string('phone_number')->nullable();
            $table->string('address', 1024)->nullable();
            $table->timestamps();
        });

        // Biarkan tabel password_reset_tokens dan sessions bawaan Laravel tetap ada di bawahnya
        // (Jangan dihapus kalau lu mau fitur reset password atau session database jalan)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index(); // Ini biarin aja user_id bawaan session laravel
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
