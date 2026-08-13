<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Halaman statis: profil, sejarah, visi-misi, geografis, demografi
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique(); // profil / sejarah / visi-misi / geografis / demografi
            $table->string('title');
            $table->longText('content')->nullable();
            $table->string('featured_image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
