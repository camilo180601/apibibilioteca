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
        Schema::create('loans', function (Blueprint $t) {
            $t->id();
            $t->foreignId('book_id')->constrained()->cascadeOnDelete();
            $t->foreignId('member_id')->constrained()->cascadeOnDelete();
            $t->timestamp('loaned_at');
            $t->timestamp('due_at');
            $t->timestamp('returned_at')->nullable();
            $t->enum('status', ['active','returned','overdue'])->default('active');
            $t->timestamps();
            $t->unique(['book_id','member_id','loaned_at']); // evita duplicados exactos
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
