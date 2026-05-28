<?php

namespace App\Http\Controllers;

use App\Http\Requests\AssuirChamadoRequest;
use App\Http\Requests\FinalizarChamadoRequest;
use App\Http\Requests\TransferirChamadoRequest;
use App\Models\Chamado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class ChamadoAtendimentoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('throttle:30,1'); // Máximo 30 operações por minuto
    }

    public function assumir(AssuirChamadoRequest $request, Chamado $chamado): RedirectResponse
    {
        $this->authorize('assume', $chamado);

        $data = $request->validated();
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

        Log::channel('auditoria')->info('Chamado assumido', [
            'chamado_id' => $chamado->id,
            'usuario' => auth()->user()->email,
            'tecnico' => $data['tecnico'],
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Chamado assumido.');
    }

    public function transferir(TransferirChamadoRequest $request, Chamado $chamado): RedirectResponse
    {
        $this->authorize('transfer', $chamado);

        $data = $request->validated();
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

        Log::channel('auditoria')->info('Chamado transferido', [
            'chamado_id' => $chamado->id,
            'usuario' => auth()->user()->email,
            'de_departamento' => $departamentoAnterior,
            'para_departamento' => $data['departamento'],
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Chamado transferido.');
    }

    public function finalizar(FinalizarChamadoRequest $request, Chamado $chamado): RedirectResponse
    {
        $this->authorize('finalize', $chamado);

        $data = $request->validated();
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

        Log::channel('auditoria')->info('Chamado finalizado', [
            'chamado_id' => $chamado->id,
            'usuario' => auth()->user()->email,
            'tecnico' => $tecnico,
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Chamado finalizado.');
    }

    public function arquivar(Chamado $chamado): RedirectResponse
    {
        $this->authorize('archive', $chamado);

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

        Log::channel('auditoria')->info('Chamado arquivado', [
            'chamado_id' => $chamado->id,
            'usuario' => auth()->user()->email,
            'ip' => request()->ip(),
        ]);

        return redirect()->route('chamados.index')->with('success', 'Chamado arquivado.');
    }
}
