<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atendimentos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('duvida_id')
                  ->constrained('duvidas');

            $table->foreignId('admin_id')
                  ->constrained('users');

            $table->text('resposta')->nullable();
            $table->text('observacao')->nullable();

            $table->string('estado', 30)->default('pendente');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atendimentos');
    }
};