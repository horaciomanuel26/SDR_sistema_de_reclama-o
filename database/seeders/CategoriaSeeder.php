<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            'Problemas técnicos',
            'Financeiro',
            'Reclamações',
            'Informações',
            'Sugestões',
            'Outros'
        ];

        foreach ($categorias as $nome) {
            DB::table('categorias')->updateOrInsert(
                ['nome' => $nome],
                [
                    'descricao' => 'Categoria de '.$nome,
                    'estado' => true,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        }
    }
}