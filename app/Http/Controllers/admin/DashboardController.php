<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Duvida;
use Illuminate\View\View;

class DashboardController extends Controller
{
    private const ESTADO_NOVA = 'recebida';

    public function index(): View
    {
        // Total de dúvidas registadas
        $total = Duvida::count();

        // Dúvidas novas
        $novas = Duvida::where('estado', self::ESTADO_NOVA)->count();

        // Dúvidas resolvidas
        $resolvidas = Duvida::whereIn('estado', [
            'respondida',
            'encerrada',
        ])->count();

        // Dúvidas com prioridade alta
        $prioridadeAlta = Duvida::where('prioridade', 'alta')->count();

        // Dúvidas recebidas nesta semana
        $estaSemana = Duvida::where(
            'created_at',
            '>=',
            now()->startOfWeek()
        )->count();

        // Taxa de resolução
        $taxaResolucao = $total > 0
            ? round(($resolvidas / $total) * 100)
            : 0;

        // Últimos 6 meses (inclui o atual)
        $meses = collect(range(5, 0))->map(function ($atras) {

            $data = now()->subMonths($atras);

            return [
                $data->locale('pt')->translatedFormat('M'),

                Duvida::whereYear('created_at', $data->year)
                    ->whereMonth('created_at', $data->month)
                    ->count(),
            ];

        })->values();

        // Últimas 5 dúvidas com os dados do utilizador e categoria
        $recentes = Duvida::with([
            'usuario',
            'categoria',
            'inteligencia',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('_admin.index', compact(
            'total',
            'novas',
            'resolvidas',
            'prioridadeAlta',
            'estaSemana',
            'taxaResolucao',
            'meses',
            'recentes'
        ));
    }
}
