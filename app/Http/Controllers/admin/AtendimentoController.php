<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class AtendimentoController extends Controller
{
    public function index()
    {

        return view('_admin.paginas.atendimentos.index');
    }
}
