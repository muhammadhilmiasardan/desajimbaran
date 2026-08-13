<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('contact'); // phone or email
            $table->string('subject');
            $table->longText('message');
            $table->string('status')->default('new'); // new / in_progress / resolved / spam
            $table->text('internal_note')->nullable();
            $table->boolean('consent')->default(false);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
