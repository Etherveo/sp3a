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
        Schema::create('conversations', function (Blueprint $table) {
            $table->id('chat_id'); // PK 
            // created_by nge-referensi ke tabel users punya temen lu (pakai uid) [cite: 5192]
            $table->unsignedBigInteger('created_by'); 
            $table->boolean('archived')->default(false); // [cite: 5193]
            $table->timestamps(); // Udah otomatis bikin created_at dan updated_at [cite: 5191]

            // Asumsi tabel user temen lu namanya 'users' dan PK-nya 'uid'
            // $table->foreign('created_by')->references('uid')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
