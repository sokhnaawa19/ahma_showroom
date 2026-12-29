<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('voice_notes', function (Blueprint $table) {
            $table->id();
            $table->string('placement');          // emplacement sur le site (config/ahma.php → voix)
            $table->string('lang', 5);            // fr ou wo
            $table->string('path');
            $table->text('transcript')->nullable();
            $table->timestamps();
            $table->unique(['placement', 'lang']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('voice_notes');
    }
};
