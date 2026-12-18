<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('duvidas', function (Blueprint $table) {
            $table->id();

            $table->foreignId('usuario_id')
                  ->constrained('users');

            $table->text('texto');

            $table->string('estado', 30)->default('recebida');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duvidas');
    }
};