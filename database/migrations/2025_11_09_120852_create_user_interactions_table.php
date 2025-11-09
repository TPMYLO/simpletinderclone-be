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
        Schema::create('user_interactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('people')->onDelete('cascade');
            $table->foreignId('target_person_id')->constrained('people')->onDelete('cascade');
            $table->enum('action', ['like', 'dislike']);
            $table->timestamps();

            // Ensure user can only interact once with each person
            $table->unique(['user_id', 'target_person_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_interactions');
    }
};
