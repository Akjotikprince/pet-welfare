<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adoptions', function (Blueprint $table) {
            $table->id();
            $table->string('pet_name', 100);
            $table->string('breed', 100);
            $table->string('age', 50);
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['available', 'adopted'])->default('available');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adoptions');
    }
};
