<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        // Dados que serão apresentados na página inicial
        $titulo = 'Central de Dúvidas';

        $descricao = 'Sistema inteligente de atendimento';

        // Futuramente estes dados virão da base de dados
        $estatisticas = [
            'total_duvidas' => 0,
            'total_usuarios' => 0,
            'total_categorias' => 0,
        ];

        return view('_publico.index', compact(
            'titulo',
            'descricao',
            'estatisticas'
        ));
    }
}