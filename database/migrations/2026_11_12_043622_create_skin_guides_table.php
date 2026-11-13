<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('skin_guides', function (Blueprint $table) {
            $table->id();
            $table->string('skin_type');      // Contoh: Kering, Berminyak, Normal, Kombinasi, Sensitif
            $table->string('keywords');       // Kata kunci pencocokan
            $table->text('characteristics');  // Ciri-ciri kondisi kulit
            $table->text('care_tips');        // Saran perawatan dasar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('skin_guides');
    }
};