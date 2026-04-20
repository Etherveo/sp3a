<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
        $table->unsignedBigInteger('user_id');
        $table->foreign('user_id')->references('uid')->on('users')->onDelete('cascade');
            $table->foreignId('alsintan_id')->constrained()->onDelete('cascade');
            $table->integer('qty');
            $table->string('proposal_file'); // Path file PDF surat permohonan
            $table->date('pickup_date');
            $table->date('return_date');
            $table->enum('status', ['pending', 'approved', 'active', 'completed', 'rejected'])->default('pending');
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
