<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChamadoRequest;
use App\Models\Chamado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class ChamadoCriacaoController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('throttle:10,1'); // Máximo 10 chamados por minuto
    }

    public function store(StoreChamadoRequest $request): RedirectResponse
    {
        $data = $request->validated();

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

        // Log de auditoria
        Log::channel('auditoria')->info('Chamado criado', [
            'chamado_id' => $chamado->id,
            'usuario' => auth()->user()->email,
            'ip' => request()->ip(),
            'dados' => $data,
        ]);

        return redirect()->route('chamados.show', $chamado)->with('success', 'Chamado criado com sucesso.');
    }
}
