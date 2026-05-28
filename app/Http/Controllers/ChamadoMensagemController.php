<?php

namespace App\Http\Controllers;

use App\Http\Requests\CriarMensagemRequest;
use App\Models\Chamado;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;

class ChamadoMensagemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('throttle:20,1'); // Máximo 20 mensagens por minuto
    }

    public function store(CriarMensagemRequest $request, Chamado $chamado): RedirectResponse
    {
        $this->authorize('message', $chamado);

        $data = $request->validated();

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

        Log::channel('auditoria')->info('Mensagem criada', [
            'chamado_id' => $chamado->id,
            'usuario' => auth()->user()->email,
            'autor' => $data['autor_nome'],
            'ip' => request()->ip(),
        ]);

        return back()->with('success', 'Mensagem registrada.');
    }
}
