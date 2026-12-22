<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AnaliseIaController extends Controller
{
    public function index()
    {

        return view('_admin.paginas.analise.index');
    }
}
