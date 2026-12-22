<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    // LISTAR CATEGORIAS
    public function index()
    {
        $categorias = Categoria::withCount('analisesIa')
            ->latest()
            ->paginate(10);

        return view('_admin.paginas.categorias.index', compact('categorias'));
    }

    // CADASTRAR CATEGORIA
    public function store(Request $request)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:1000',
            'estado' => 'required|boolean',
        ]);

        Categoria::create($dados);

        return back()->with('success', 'Categoria cadastrada com sucesso!');
    }

    // ATUALIZAR CATEGORIA
    public function update(Request $request, Categoria $categoria)
    {
        $dados = $request->validate([
            'nome' => 'required|string|max:255',
            'descricao' => 'nullable|string|max:1000',
            'estado' => 'required|boolean',
        ]);

        $categoria->update($dados);

        return back()->with('success', 'Categoria atualizada com sucesso!');
    }

    // ELIMINAR CATEGORIA
    public function destroy(Categoria $categoria)
    {
        // Verificar se existem análises IA associadas
        if ($categoria->analisesIa()->exists()) {

            return back() ->with('error', 'Não é possível eliminar esta categoria porque existem análises IA associadas.');

        }

        $categoria->delete();

        return back()->with('success', 'Categoria eliminada com sucesso!');
    }
}
