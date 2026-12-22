<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // LISTAR UTILIZADORES
    public function index()
    {
        $usuarios = User::latest()->paginate(10);

        return view('_admin.paginas.users.index', compact('usuarios'));
    }

    // CADASTRAR
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return back()->with('success', 'Utilizador cadastrado com sucesso!');
    }

    // ATUALIZAR
    public function update(Request $request, User $usuario)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                Rule::unique('users', 'email')->ignore($usuario->id),
            ],
            'password' => 'nullable|min:8',
        ]);

        $dados = [
            'name' => $request->name,
            'email' => $request->email,
        ];

        if ($request->filled('password')) {
            $dados['password'] = Hash::make($request->password);
        }

        $usuario->update($dados);

        return redirect()->route('usuarios.index')
            ->with('success', 'Utilizador atualizado com sucesso!');
    }

    // ELIMINAR
    public function destroy(User $usuario)
    {
        // Impedir que o utilizador elimine a própria conta
        if (auth()->id() === $usuario->id) {
            return redirect()->route('usuarios.index')
                ->with('error', 'Não podes eliminar a tua própria conta!');
        }

        $usuario->delete();

        return redirect()->route('usuarios.index')
            ->with('success', 'Utilizador eliminado com sucesso!');
    }
}

