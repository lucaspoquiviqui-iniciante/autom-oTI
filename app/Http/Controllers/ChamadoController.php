<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChamadoController extends Controller
{
    public function index(): View
    {
        return view('dashboard', $this->dashboardData());
    }

    public function estatisticas(Request $request): View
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

    public function listar(Request $request, ?string $status = null): View
    {
        $query = Chamado::query()->latest();

        if ($status) {
            $query->where('status', $status);
        }

        if ($request->filled('departamento')) {
            $query->where('departamento', $request->string('departamento'));
        }

        $chamados = $query->paginate(12)->withQueryString();

        return view('chamados.index', [
            'chamados' => $chamados,
            'statusAtual' => $status,
            'departamentoAtual' => $request->input('departamento'),
            'departamentos' => Chamado::DEPARTAMENTOS,
        ]);
    }

    public function porDepartamento(string $departamento): View
    {
        abort_unless(in_array($departamento, Chamado::DEPARTAMENTOS, true), 404);

        $chamados = Chamado::where('departamento', $departamento)->latest()->paginate(12);

        return view('chamados.index', [
            'chamados' => $chamados,
            'statusAtual' => null,
            'departamentoAtual' => $departamento,
            'departamentos' => Chamado::DEPARTAMENTOS,
        ]);
    }

    public function show(Chamado $chamado): View
    {
        $chamado->load(['historicos' => fn ($query) => $query->latest(), 'mensagens']);

        return view('chamados.show', [
            'chamado' => $chamado,
            'departamentos' => Chamado::DEPARTAMENTOS,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'telefone' => ['nullable', 'string', 'max:30'],
            'setor_usuario' => ['required', 'string', 'max:120'],
            'departamento' => ['required', 'in:'.implode(',', Chamado::DEPARTAMENTOS)],
            'descricao' => ['nullable', 'string', 'max:3000'],
        ]);

        $chamado = Chamado::create($data + ['status' => Chamado::STATUS_AGUARDANDO]);

        $chamado->historicos()->create([
            'acao' => 'criado',
            'descricao' => 'Chamado criado manualmente no painel. Futuramente esta entrada vira webhook do WhatsApp.',
            'status_destino' => Chamado::STATUS_AGUARDANDO,
        ]);

        $chamado->mensagens()->create([
            'autor_tipo' => 'sistema',
            'autor_nome' => 'Bot WhatsApp',
            'mensagem' => 'Aguarde, um tecnico entrara em contato.',
        ]);

        return redirect()->route('chamados.show', $chamado)->with('success', 'Chamado criado com sucesso.');
    }

    public function assumir(Request $request, Chamado $chamado): RedirectResponse
    {
        $data = $request->validate([
            'tecnico' => ['required', 'string', 'max:120'],
        ]);

        $statusAnterior = $chamado->status;

        $chamado->update([
            'tecnico' => $data['tecnico'],
            'status' => Chamado::STATUS_EM_ATENDIMENTO,
            'arquivado_em' => null,
        ]);

        $chamado->historicos()->create([
            'acao' => 'assumido',
            'descricao' => "Chamado assumido por {$data['tecnico']}.",
            'tecnico' => $data['tecnico'],
            'status_origem' => $statusAnterior,
            'status_destino' => Chamado::STATUS_EM_ATENDIMENTO,
        ]);

        return back()->with('success', 'Chamado assumido.');
    }

    public function transferir(Request $request, Chamado $chamado): RedirectResponse
    {
        $data = $request->validate([
            'departamento' => ['required', 'in:'.implode(',', Chamado::DEPARTAMENTOS)],
            'tecnico' => ['nullable', 'string', 'max:120'],
            'motivo' => ['nullable', 'string', 'max:1000'],
        ]);

        $departamentoAnterior = $chamado->departamento;
        $tecnicoAnterior = $chamado->tecnico;
        $statusAnterior = $chamado->status;

        $chamado->update([
            'departamento' => $data['departamento'],
            'tecnico' => $data['tecnico'] ?: null,
            'status' => $data['tecnico'] ? Chamado::STATUS_EM_ATENDIMENTO : Chamado::STATUS_AGUARDANDO,
        ]);

        $chamado->historicos()->create([
            'acao' => 'transferido',
            'descricao' => $data['motivo'] ?: 'Chamado transferido para outro departamento.',
            'tecnico' => $data['tecnico'] ?: $tecnicoAnterior,
            'departamento_origem' => $departamentoAnterior,
            'departamento_destino' => $data['departamento'],
            'status_origem' => $statusAnterior,
            'status_destino' => $chamado->status,
        ]);

        return back()->with('success', 'Chamado transferido.');
    }

    public function finalizar(Request $request, Chamado $chamado): RedirectResponse
    {
        $data = $request->validate([
            'tecnico' => ['nullable', 'string', 'max:120'],
            'solucao' => ['required', 'string', 'max:3000'],
        ]);

        $statusAnterior = $chamado->status;
        $tecnico = $data['tecnico'] ?: $chamado->tecnico;

        $chamado->update([
            'status' => Chamado::STATUS_FINALIZADO,
            'tecnico' => $tecnico,
            'finalizado_em' => now(),
        ]);

        $chamado->historicos()->create([
            'acao' => 'finalizado',
            'descricao' => $data['solucao'],
            'tecnico' => $tecnico,
            'status_origem' => $statusAnterior,
            'status_destino' => Chamado::STATUS_FINALIZADO,
        ]);

        $chamado->mensagens()->create([
            'autor_tipo' => 'tecnico',
            'autor_nome' => $tecnico ?: 'Equipe TI',
            'mensagem' => $data['solucao'],
        ]);

        return back()->with('success', 'Chamado finalizado.');
    }

    public function arquivar(Chamado $chamado): RedirectResponse
    {
        $statusAnterior = $chamado->status;

        $chamado->update([
            'status' => Chamado::STATUS_ARQUIVADO,
            'arquivado_em' => now(),
        ]);

        $chamado->historicos()->create([
            'acao' => 'arquivado',
            'descricao' => 'Chamado arquivado no painel.',
            'tecnico' => $chamado->tecnico,
            'status_origem' => $statusAnterior,
            'status_destino' => Chamado::STATUS_ARQUIVADO,
        ]);

        return redirect()->route('chamados.index')->with('success', 'Chamado arquivado.');
    }

    public function mensagem(Request $request, Chamado $chamado): RedirectResponse
    {
        $data = $request->validate([
            'autor_nome' => ['required', 'string', 'max:120'],
            'mensagem' => ['required', 'string', 'max:3000'],
        ]);

        $chamado->mensagens()->create([
            'autor_tipo' => 'tecnico',
            'autor_nome' => $data['autor_nome'],
            'mensagem' => $data['mensagem'],
        ]);

        $chamado->historicos()->create([
            'acao' => 'mensagem',
            'descricao' => 'Mensagem registrada no chat interno.',
            'tecnico' => $data['autor_nome'],
        ]);

        return back()->with('success', 'Mensagem registrada.');
    }

    private function dashboardData(): array
    {
        $chamados = Chamado::latest()->limit(10)->get();

        $finalizados = Chamado::whereNotNull('finalizado_em')->get(['created_at', 'finalizado_em']);
        $tempoMedio = $finalizados->count()
            ? (int) $finalizados->avg(fn (Chamado $chamado) => $chamado->created_at->diffInMinutes($chamado->finalizado_em))
            : 0;

        return [
            'chamados' => $chamados,
            'aguardando' => Chamado::where('status', Chamado::STATUS_AGUARDANDO)->count(),
            'emAtendimento' => Chamado::where('status', Chamado::STATUS_EM_ATENDIMENTO)->count(),
            'finalizadosHoje' => Chamado::where('status', Chamado::STATUS_FINALIZADO)->whereDate('finalizado_em', today())->count(),
            'chamadosMensais' => Chamado::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
            'tempoMedioMinutos' => $tempoMedio,
            'porDepartamento' => Chamado::selectRaw('departamento, COUNT(*) as total')
                ->groupBy('departamento')
                ->orderBy('departamento')
                ->get(),
        ];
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
