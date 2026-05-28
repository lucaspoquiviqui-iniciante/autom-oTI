<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EstatisticasController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request): View
    {
        $periodo = in_array($request->input('periodo'), ['dia', 'mes', 'ano'], true)
            ? $request->input('periodo')
            : 'mes';

        $dataFiltro = $request->input('data');
        $mensalFiltro = $request->input('mes');
        $anualFiltro = $request->input('ano');

        $intervalo = $this->resolveIntervalo($periodo, $dataFiltro, $mensalFiltro, $anualFiltro);

        $chamadosPeriodo = Chamado::query();
        $this->applyPeriodoFilter($chamadosPeriodo, $intervalo, 'created_at');
        $chamadosPeriodo = $chamadosPeriodo->latest()->get();

        $finalizadosPeriodo = Chamado::query()->whereNotNull('finalizado_em');
        $this->applyPeriodoFilter($finalizadosPeriodo, $intervalo, 'finalizado_em');
        $finalizadosPeriodo = $finalizadosPeriodo->get(['created_at', 'finalizado_em']);

        $tempoMedio = $finalizadosPeriodo->count()
            ? (int) $finalizadosPeriodo->avg(fn (Chamado $chamado) => $chamado->created_at->diffInMinutes($chamado->finalizado_em))
            : 0;

        $porSetor = $chamadosPeriodo->groupBy('setor_usuario')
            ->map(function ($itens, $setor) {
                return [
                    'setor' => $setor,
                    'total' => $itens->count(),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $totalChamados = max($chamadosPeriodo->count(), 1);
        $setores = $porSetor->map(function (array $dados) use ($totalChamados) {
            return [
                'setor' => $dados['setor'],
                'total' => $dados['total'],
                'percentual' => round(($dados['total'] / $totalChamados) * 100, 1),
            ];
        })->values();

        $cores = ['#2563eb', '#16a34a', '#7c3aed', '#e11d48', '#f59e0b', '#0f172a'];
        $chartSegments = [];
        $acumulado = 0;

        foreach ($setores as $index => $item) {
            $inicio = $acumulado;
            $fim = $acumulado + $item['percentual'];
            $chartSegments[] = [
                'setor' => $item['setor'],
                'percentual' => $item['percentual'],
                'cor' => $cores[$index % count($cores)],
                'inicio' => $inicio,
                'fim' => $fim,
            ];
            $acumulado = $fim;
        }

        $diario = $this->buildDailyChartData($intervalo);
        $totalFinalizados = $finalizadosPeriodo->count();

        return view('estatisticas', [
            'periodo' => $periodo,
            'dataFiltro' => $dataFiltro,
            'mesFiltro' => $mensalFiltro,
            'anoFiltro' => $anualFiltro,
            'totalChamados' => $totalChamados,
            'totalFinalizados' => $totalFinalizados,
            'tempoMedioMinutos' => $tempoMedio,
            'setores' => $setores,
            'chartSegments' => $chartSegments,
            'dailyData' => $diario['data'],
            'dailyLabels' => $diario['labels'],
            'dailyMax' => $diario['max'],
            'dailyAverage' => $diario['average'],
            'indicador' => $intervalo['label'],
        ]);
    }

    private function applyPeriodoFilter($query, array $intervalo, string $coluna): void
    {
        if ($intervalo['inicio']) {
            $query->where($coluna, '>=', $intervalo['inicio']);
        }

        if ($intervalo['fim']) {
            $query->where($coluna, '<=', $intervalo['fim']);
        }
    }

    private function resolveIntervalo(string $periodo, ?string $dataFiltro, ?string $mesFiltro, ?string $anualFiltro): array
    {
        $normalizarData = function (?string $valor): ?string {
            if (! $valor) {
                return null;
            }

            try {
                return now()->createFromFormat('Y-m-d', $valor)->format('Y-m-d');
            } catch (\Throwable $e) {
                return null;
            }
        };

        $data = $normalizarData($dataFiltro);

        if ($data && $periodo === 'dia') {
            $inicio = now()->createFromFormat('Y-m-d', $data)->startOfDay();
            $fim = $inicio->copy()->endOfDay();

            return [
                'inicio' => $inicio,
                'fim' => $fim,
                'label' => 'dia selecionado',
            ];
        }

        $mes = is_numeric($mesFiltro) ? (int) $mesFiltro : now()->month;
        $ano = is_numeric($anualFiltro) ? (int) $anualFiltro : now()->year;

        if ($periodo === 'mes') {
            $inicio = now()->setYear($ano)->setMonth($mes)->startOfMonth();
            $fim = $inicio->copy()->endOfMonth();

            return [
                'inicio' => $inicio,
                'fim' => $fim,
                'label' => 'mês selecionado',
            ];
        }

        $inicio = now()->setYear($ano)->startOfYear();
        $fim = $inicio->copy()->endOfYear();

        return [
            'inicio' => $inicio,
            'fim' => $fim,
            'label' => 'ano selecionado',
        ];
    }

    private function buildDailyChartData(array $intervalo): array
    {
        $query = Chamado::query()->selectRaw('DATE(created_at) as dia, COUNT(*) as total')
            ->where('created_at', '>=', $intervalo['inicio'])
            ->where('created_at', '<=', $intervalo['fim'])
            ->groupBy('dia')
            ->orderBy('dia')
            ->get();

        $labels = [];
        $data = [];
        $max = 0;
        $total = 0;

        foreach ($query as $item) {
            $labels[] = $item->dia;
            $data[] = (int) $item->total;
            $total += (int) $item->total;
            $max = max($max, (int) $item->total);
        }

        $dias = max(count($data), 1);

        return [
            'labels' => $labels,
            'data' => $data,
            'max' => $max > 0 ? $max : 1,
            'average' => round($total / $dias, 1),
        ];
    }
}
