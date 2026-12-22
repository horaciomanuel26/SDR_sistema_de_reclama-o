<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class GestaoController extends Controller
{

    public function index()
    {

        return view('_admin.index');
    }


    public function guardar(Request $request)
    {
        return "Dados recebidos com sucesso!";
    }
}