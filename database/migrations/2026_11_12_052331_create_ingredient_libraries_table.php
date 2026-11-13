<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ingredient_libraries', function (Blueprint $table) {
            $table->id();
            $table->string('name');                 // Nama bahan aktif (misal: Niacinamide)
            $table->text('benefits');               // Fungsi utama
            $table->string('good_with');            // Aman digabung dengan
            $table->string('avoid_with');           // Hindari digabung dengan
            $table->boolean('pregnancy_safe')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ingredient_libraries');
    }
};