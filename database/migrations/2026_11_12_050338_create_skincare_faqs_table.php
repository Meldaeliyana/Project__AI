<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skincare_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('topic');       // Judul topik (misal: Urutan Skincare Pagi)
            $table->string('keywords');    // Kata kunci pencarian dipisah koma
            $table->text('answer');        // Jawaban lengkap konsultan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skincare_faqs');
    }
};