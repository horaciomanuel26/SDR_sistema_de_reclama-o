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
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('categoria_id')
                ->nullable()
                ->constrained('categorias')
                ->nullOnDelete();

            // Inteligência artificial utilizada
            $table->foreignId('inteligencia_id')
                ->nullable()
                ->constrained('inteligencias')
                ->nullOnDelete();

            // Conteúdo original da dúvida
            $table->text('texto');

            // Classificação da IA
            $table->enum('prioridade', ['alta', 'media', 'baixa'])
                ->nullable();

            $table->text('resumo')->nullable();

            $table->text('justificativa')->nullable();

            $table->decimal('confianca', 5, 2)->nullable();

            // Informações do modelo utilizado
            $table->string('modelo_ia', 100)->nullable();

            // Estado da análise
            $table->string('estado_analise', 30)->default('pendente');

            // Resposta gerada pela IA
            $table->text('resposta_ia')->nullable();

            // Resposta original recebida da API
            $table->json('resposta_bruta')->nullable();

            // Estado geral da dúvida
            $table->string('estado', 30)->default('recebida');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('duvidas');
    }
};