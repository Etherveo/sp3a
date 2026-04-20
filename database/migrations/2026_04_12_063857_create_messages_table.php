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
        Schema::create('messages', function (Blueprint $table) {
            $table->id('mid'); // PK 
            $table->unsignedBigInteger('chat_id'); // FK ke conversations [cite: 5196]
            $table->unsignedBigInteger('sender_id'); // FK ke users [cite: 5197]
            $table->text('message'); // [cite: 5198]
            $table->boolean('is_read')->default(false); // centang hijau [cite: 5199]
            $table->boolean('is_delete')->default(false); // soft delete [cite: 5200]
            $table->timestamps(); // otomatis create_at & update_at [cite: 5201]

            // Relasi
            $table->foreign('chat_id')->references('chat_id')->on('conversations')->onDelete('cascade');
            // $table->foreign('sender_id')->references('uid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
