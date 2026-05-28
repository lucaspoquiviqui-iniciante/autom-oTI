<?php

namespace App\Http\Controllers;

use App\Models\Chamado;
use App\Models\User;
use Illuminate\View\View;

class ChamadoListagemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        return view('dashboard', $this->dashboardData());
    }

    public function listar(\Illuminate\Http\Request $request, ?string $status = null): View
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

    public function show(Chamado $chamado): View
    {
        $this->authorize('view', $chamado);

        $chamado->load(['historicos' => fn ($query) => $query->latest(), 'mensagens']);

        $tecnicos = User::all()->filter(function ($user) {
            $email = strtolower($user->email);
            $name = strtolower($user->name);

            return str_contains($email, 'admin') 
                || str_contains($name, 'admin') 
                || str_contains($email, 'tech') 
                || str_contains($email, 'suporte');
        });

        $tecnicosPorDepartamento = collect(Chamado::DEPARTAMENTOS)
            ->mapWithKeys(fn (string $departamento) => [
                $departamento => $tecnicos
                    ->filter(fn (User $tecnico) => $this->tecnicoAtendeDepartamento($tecnico, $departamento))
                    ->map(fn (User $tecnico) => [
                        'name' => $tecnico->name,
                        'email' => $tecnico->email,
                    ])
                    ->values(),
            ]);

        return view('chamados.show', [
            'chamado' => $chamado,
            'departamentos' => Chamado::DEPARTAMENTOS,
            'tecnicos' => $tecnicos,
            'tecnicosPorDepartamento' => $tecnicosPorDepartamento,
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

    private function tecnicoAtendeDepartamento(User $tecnico, string $departamento): bool
    {
        $email = strtolower($tecnico->email);
        $name = strtolower($tecnico->name);
        $departamentoNormalizado = str($departamento)
            ->ascii()
            ->lower()
            ->replace(' ', '')
            ->toString();

        return str_contains($email, 'admin')
            || str_contains($name, 'admin')
            || str_contains($email, $departamentoNormalizado)
            || str_contains($name, $departamentoNormalizado);
    }
}
