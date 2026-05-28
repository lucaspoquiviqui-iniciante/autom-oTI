@php
    $titulo = $departamentoAtual ? "Chamados - {$departamentoAtual}" : 'Chamados';
    if ($statusAtual) {
        $titulo .= ' / '.ucfirst(str_replace('_', ' ', $statusAtual));
    }
@endphp

@extends('layouts.app', ['title' => $titulo, 'header' => $titulo])

@section('content')
<div class="card card-dark-panel">
    <div class="card-header border-secondary">
        <form class="row g-2 align-items-end" method="GET" action="{{ route('chamados.index') }}">
            <div class="col-md-4">
                <label class="form-label">Departamento</label>
                <select name="departamento" class="form-select">
                    <option value="">Todos</option>
                    @foreach($departamentos as $departamento)
                        <option value="{{ $departamento }}" @selected($departamentoAtual === $departamento)>{{ $departamento }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <button class="btn btn-outline-light w-100" type="submit"><i class="fas fa-filter"></i> Filtrar</button>
            </div>
        </form>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-hover table-dark-panel mb-0">
                <thead>
                <tr>
                    <th>ID</th>
                    <th>Solicitante</th>
                    <th>Setor</th>
                    <th>Departamento</th>
                    <th>Status</th>
                    <th>Tecnico</th>
                    <th>Abertura</th>
                    <th></th>
                </tr>
                </thead>
                <tbody>
                @forelse($chamados as $chamado)
                    <tr>
                        <td>#{{ $chamado->id }}</td>
                        <td>
                            <strong>{{ $chamado->nome }}</strong>
                            @if($chamado->telefone)
                                <div class="text-secondary small">{{ $chamado->telefone }}</div>
                            @endif
                        </td>
                        <td>{{ $chamado->setor_usuario }}</td>
                        <td>{{ $chamado->departamento }}</td>
                        <td><span class="badge bg-{{ $chamado->status_badge }}">{{ $chamado->status_label }}</span></td>
                        <td>{{ $chamado->tecnico ?? '-' }}</td>
                        <td>{{ $chamado->created_at->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            <a class="btn btn-sm btn-primary" href="{{ route('chamados.show', $chamado) }}">
                                <i class="fas fa-folder-open"></i> Abrir
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">Nenhum chamado encontrado.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
    @if($chamados->hasPages())
        <div class="card-footer border-secondary">
            {{ $chamados->links() }}
        </div>
    @endif
</div>
@endsection
