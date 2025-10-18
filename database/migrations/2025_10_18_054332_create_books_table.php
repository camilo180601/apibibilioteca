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
        Schema::create('books', function (Blueprint $t) {
            $t->id();
            $t->string('title');
            $t->foreignId('author_id')->constrained()->cascadeOnDelete();
            $t->string('genre')->nullable();
            $t->unsignedInteger('stock')->default(1);   // copias totales
            $t->unsignedInteger('available')->default(1); // copias disponibles
            $t->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
