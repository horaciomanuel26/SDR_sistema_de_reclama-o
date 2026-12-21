<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function index()
    {
    
    return view('_admin.paginas.categorias.index');
    
    }
}
