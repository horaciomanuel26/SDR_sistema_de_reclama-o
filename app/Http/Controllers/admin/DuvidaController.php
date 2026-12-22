<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Duvida;

class DuvidaController extends Controller
{
    public function index()
    {
        $duvidas = Duvida::with('usuario')
            ->latest()
            ->paginate(10);

        return view('_admin.paginas.duvidas.index', compact('duvidas'));
    }
}
