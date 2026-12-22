<?php

namespace App\Http\Controllers\admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Atendimento;

class AtendimentoController extends Controller
{
    public function index()
    {
        $atendimentos = Atendimento::with(['duvida', 'admin'])
            ->latest()
            ->paginate(10);

        return view('_admin.paginas.atendimentos.index', compact('atendimentos'));
    }

        public function destroy(Atendimento $atendimento)
    {
        $atendimento->delete();

        return redirect()
            ->route('dashboard.atendimentos.index')
            ->with('success', 'Atendimento eliminado com sucesso!');
    }
}
