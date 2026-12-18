<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;

class GestaoController extends Controller
{

    public function index()
    {
        return "Página de gestão";
    }


    public function guardar(Request $request)
    {
        return "Dados recebidos com sucesso!";
    }
}