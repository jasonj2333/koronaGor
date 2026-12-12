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
        Schema::create('zdobycia', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('szczyt_id')->constrained('szczyty')->cascadeOnDelete();
            $table->date('data_zdobycia');
            $table->string('notatka', 200)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'szczyt_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('zdobycia');
    }
};
