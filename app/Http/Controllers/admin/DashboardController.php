<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\AnaliseIa;
use App\Models\Duvida;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    // Ajusta estes valores aos estados que usas na tabela `duvidas`.
    private const ESTADO_NOVA = 'recebida';
    private const ESTADO_RESOLVIDA = 'resolvida';

    public function index(): View
    {
        $total = Duvida::count();
        $novas = Duvida::where('estado', self::ESTADO_NOVA)->count();
        $resolvidas = Duvida::where('estado', self::ESTADO_RESOLVIDA)->count();
        $prioridadeAlta = AnaliseIa::where('prioridade', 'alta')->count();
        $estaSemana = Duvida::where('created_at', '>=', now()->startOfWeek())->count();

        $taxaResolucao = $total > 0 ? round($resolvidas / $total * 100) : 0;

        // Últimos 6 meses (inclui o atual).
        $meses = collect(range(5, 0))->map(function ($atras) {
            $data = now()->subMonths($atras);

            return [
                $data->locale('pt')->translatedFormat('M'),
                Duvida::whereYear('created_at', $data->year)
                    ->whereMonth('created_at', $data->month)
                    ->count(),
            ];
        })->values();

        $recentes = Duvida::with(['usuario', 'analisesIa.categoria'])
            ->latest()
            ->take(5)
            ->get();

        return view('_admin.index', compact(
            'total', 'novas', 'resolvidas', 'prioridadeAlta',
            'estaSemana', 'taxaResolucao', 'meses', 'recentes'
        ));
    }
}