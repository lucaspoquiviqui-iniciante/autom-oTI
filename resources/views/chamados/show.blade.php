@extends('layouts.app', ['title' => "Chamado #{$chamado->id}", 'header' => "Chamado #{$chamado->id}"])

@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card card-dark-panel">
            <div class="card-header border-secondary">
                <h3 class="card-title">Dados do chamado</h3>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <span class="badge bg-{{ $chamado->status_badge }}">{{ $chamado->status_label }}</span>
                </div>
                <dl class="row mb-0">
                    <dt class="col-sm-5">Nome</dt><dd class="col-sm-7">{{ $chamado->nome }}</dd>
                    <dt class="col-sm-5">WhatsApp</dt><dd class="col-sm-7">{{ $chamado->telefone ?? '-' }}</dd>
                    <dt class="col-sm-5">Setor</dt><dd class="col-sm-7">{{ $chamado->setor_usuario }}</dd>
                    <dt class="col-sm-5">Departamento</dt><dd class="col-sm-7">{{ $chamado->departamento }}</dd>
                    <dt class="col-sm-5">Tecnico</dt><dd class="col-sm-7">{{ $chamado->tecnico ?? '-' }}</dd>
                    <dt class="col-sm-5">Abertura</dt><dd class="col-sm-7">{{ $chamado->created_at->format('d/m/Y H:i') }}</dd>
                </dl>
                @if($chamado->descricao)
                    <hr class="border-secondary">
                    <p class="mb-0">{{ $chamado->descricao }}</p>
                @endif
            </div>
        </div>

        <div class="card card-dark-panel">
            <div class="card-header border-secondary">
                <h3 class="card-title">Operações do chamado</h3>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('chamados.assumir', $chamado) }}" class="mb-3">
                    @csrf
                    <label class="form-label">Assumir chamado</label>
                    <div class="input-group">
                        <input name="tecnico" class="form-control" placeholder="Nome do tecnico" value="{{ $chamado->tecnico ?? auth()->user()?->name ?? '' }}" required>
                        <button class="btn btn-primary" type="submit"><i class="fas fa-headset"></i> Assumir</button>
                    </div>
                </form>

                <div class="mb-3">
                    <label class="form-label">Transferir</label>
                    <button type="button" class="btn btn-outline-info w-100" data-bs-toggle="modal" data-bs-target="#transferirModal">
                        <i class="fas fa-exchange-alt"></i> Transferir chamado
                    </button>
                </div>

                <form method="POST" action="{{ route('chamados.finalizar', $chamado) }}">
                    @csrf
                    <label class="form-label">Finalizar</label>
                    <input name="tecnico" class="form-control mb-2" placeholder="Tecnico" value="{{ $chamado->tecnico ?? auth()->user()?->name ?? '' }}">
                    <textarea name="solucao" class="form-control mb-2" rows="3" placeholder="Descreva a solução aplicada" required></textarea>
                    <button class="btn btn-success w-100" type="submit"><i class="fas fa-check"></i> Finalizar chamado</button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card card-primary card-outline direct-chat direct-chat-primary">
            <div class="card-header">
                <h3 class="card-title">Chat interno / WhatsApp</h3>
            </div>
            <div class="card-body">
                <div class="direct-chat-messages">
                    @forelse($chamado->mensagens as $mensagem)
                        <div class="direct-chat-msg {{ $mensagem->autor_tipo === 'tecnico' ? 'right' : '' }}">
                            <div class="direct-chat-infos clearfix">
                                <span class="direct-chat-name {{ $mensagem->autor_tipo === 'tecnico' ? 'float-right' : 'float-left' }}">{{ $mensagem->autor_nome }}</span>
                                <span class="direct-chat-timestamp {{ $mensagem->autor_tipo === 'tecnico' ? 'float-left' : 'float-right' }}">{{ $mensagem->created_at->format('d/m/Y H:i') }}</span>
                            </div>
                            <div class="direct-chat-text">{{ $mensagem->mensagem }}</div>
                        </div>
                    @empty
                        <div class="p-4 text-center text-secondary">Nenhuma mensagem registrada.</div>
                    @endforelse
                </div>
            </div>
            <div class="card-footer">
                <form method="POST" action="{{ route('chamados.mensagem', $chamado) }}">
                    @csrf
                    <div class="input-group mb-2">
                        <input name="autor_nome" class="form-control" placeholder="Tecnico" value="{{ $chamado->tecnico }}">
                    </div>
                    <div class="input-group">
                        <input name="mensagem" class="form-control" placeholder="Digite a resposta ao usuario" required>
                        <button class="btn btn-primary" type="submit"><i class="fas fa-paper-plane"></i></button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card card-dark-panel">
            <div class="card-header border-secondary">
                <h3 class="card-title">Historico</h3>
            </div>
            <div class="card-body">
                <div class="timeline timeline-inverse mb-0">
                    @forelse($chamado->historicos as $historico)
                        <div>
                            <i class="fas fa-history bg-primary"></i>
                            <div class="timeline-item">
                                <span class="time"><i class="far fa-clock"></i> {{ $historico->created_at->format('d/m/Y H:i') }}</span>
                                <h3 class="timeline-header text-light">{{ ucfirst($historico->acao) }}</h3>
                                <div class="timeline-body">
                                    {{ $historico->descricao ?? 'Registro operacional.' }}
                                    @if($historico->departamento_origem || $historico->departamento_destino)
                                        <div class="text-secondary small mt-2">
                                            {{ $historico->departamento_origem ?? '-' }} -> {{ $historico->departamento_destino ?? '-' }}
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @empty
                        <p class="text-secondary mb-0">Sem historico.</p>
                    @endforelse
                    <div><i class="far fa-clock bg-secondary"></i></div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .transfer-modal-dialog {
        max-width: 460px;
    }
</style>

<div class="modal fade" id="transferirModal" tabindex="-1" aria-labelledby="transferirModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered transfer-modal-dialog">
        <form class="modal-content" method="POST" action="{{ route('chamados.transferir', $chamado) }}">
            @csrf
            <div class="modal-header border-secondary">
                <h5 class="modal-title" id="transferirModalLabel">Transferir Chamado</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label text-light">Selecionar Setor / Departamento</label>
                    <select name="departamento" id="modal-departamento-transferencia" class="form-select" required>
                        <option value="" disabled selected>Selecione o setor...</option>
                        @foreach($departamentos as $departamento)
                            <option value="{{ $departamento }}" @selected($chamado->departamento === $departamento)>{{ $departamento }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-light">Selecionar Técnico</label>
                    <select name="tecnico" id="modal-tecnico-transferencia" class="form-select" disabled>
                        <option value="" selected>Selecione o técnico (opcional)...</option>
                    </select>
                </div>
                <div class="mb-3">
                    <div class="d-flex justify-content-between">
                        <label class="form-label text-light">Motivo da Transferência</label>
                        <span id="char-count" class="text-secondary small">0 / 180</span>
                    </div>
                    <textarea name="motivo" id="modal-motivo-transferencia" class="form-control" rows="3" maxlength="180" placeholder="Descreva o motivo (máximo 180 caracteres)"></textarea>
                </div>
            </div>
            <div class="modal-footer border-secondary">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" id="modal-btn-transferir" class="btn btn-info text-white" disabled>
                    <i class="fas fa-exchange-alt"></i> Confirmar Transferência
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    (function () {
        const tecnicosPorDepartamento = @json($tecnicosPorDepartamento);
        const tecnicoAtual = @json($chamado->tecnico);
        const departamentoSelect = document.getElementById('modal-departamento-transferencia');
        const tecnicoSelect = document.getElementById('modal-tecnico-transferencia');
        const motivoTextarea = document.getElementById('modal-motivo-transferencia');
        const btnTransferir = document.getElementById('modal-btn-transferir');
        const charCount = document.getElementById('char-count');

        if (!departamentoSelect || !tecnicoSelect || !btnTransferir) {
            return;
        }

        const criarOpcao = (value, text, selected = false) => {
            const option = document.createElement('option');
            option.value = value;
            option.textContent = text;
            option.selected = selected;

            return option;
        };

        const preencherTecnicos = (departamento) => {
            const tecnicos = tecnicosPorDepartamento[departamento] || [];

            tecnicoSelect.innerHTML = '';

            if (!departamento) {
                tecnicoSelect.appendChild(criarOpcao('', 'Escolha um setor primeiro...', true));
                return tecnicos;
            }

            if (tecnicos.length === 0) {
                tecnicoSelect.appendChild(criarOpcao('', 'Nenhum tecnico cadastrado neste setor', true));
                return tecnicos;
            }

            tecnicoSelect.appendChild(criarOpcao('', 'Selecione o tecnico...'));

            tecnicos.forEach((tecnico) => {
                tecnicoSelect.appendChild(
                    criarOpcao(tecnico.name, `${tecnico.name} (${tecnico.email})`, tecnico.name === tecnicoAtual)
                );
            });

            return tecnicos;
        };

        const atualizarTransferencia = () => {
            const selecionado = departamentoSelect.value;
            const habilitar = Boolean(selecionado);
            const tecnicos = preencherTecnicos(selecionado);

            tecnicoSelect.disabled = !habilitar || tecnicos.length === 0;
            btnTransferir.disabled = !habilitar;

            if (!habilitar) {
                tecnicoSelect.value = '';
            }
        };

        const contarCaracteres = () => {
            const length = motivoTextarea.value.length;
            charCount.textContent = `${length} / 180`;
            if (length >= 180) {
                charCount.classList.add('text-danger');
                charCount.classList.remove('text-secondary');
            } else {
                charCount.classList.remove('text-danger');
                charCount.classList.add('text-secondary');
            }
        };

        departamentoSelect.addEventListener('change', atualizarTransferencia);
        motivoTextarea.addEventListener('input', contarCaracteres);

        // Executar uma vez no início
        atualizarTransferencia();
        contarCaracteres();
    })();
</script>
@endsection
