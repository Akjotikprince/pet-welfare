<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lost_pets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('pet_name', 100);
            $table->string('species', 50);
            $table->string('breed', 100)->nullable();
            $table->string('color', 100)->nullable();
            $table->string('age', 50)->nullable();
            $table->string('location');
            $table->text('description')->nullable();
            $table->string('image')->nullable();
            $table->enum('status', ['lost', 'found'])->default('lost');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lost_pets');
    }
};
