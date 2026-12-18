<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('analises_ia', function (Blueprint $table) {
            $table->id();

            $table->foreignId('duvida_id')
                  ->constrained('duvidas');

            $table->foreignId('categoria_id')
                  ->nullable()
                  ->constrained('categorias');

            $table->enum('prioridade', ['alta', 'media', 'baixa'])
                  ->nullable();

            $table->text('resumo')->nullable();
            $table->text('justificativa')->nullable();

            $table->decimal('confianca', 5, 2)->nullable();

            $table->string('modelo_ia', 100)->nullable();

            $table->string('estado_analise', 30)->default('sucesso');

            $table->json('resposta_bruta')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('analises_ia');
    }
};