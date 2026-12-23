<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inteligencias', function (Blueprint $table) {
            $table->id();

            $table->string('nome', 100);
            $table->string('provedor', 50);

            $table->text('api_key');
            $table->string('senha_seguranca');

            $table->string('modelo', 100);
            $table->text('prompt_inicial')->nullable();

            $table->boolean('principal')->default(false);
            $table->boolean('estado')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inteligencias');
    }
};