@extends('layouts.app', ['title' => 'Dashboard Helpdesk', 'header' => 'Dashboard'])

@section('content')
<div class="row">
    <div class="col-lg-3 col-6">
        <div class="small-box bg-warning">
            <div class="inner">
                <h3>{{ $aguardando }}</h3>
                <p>Aguardando</p>
            </div>
            <div class="icon"><i class="fas fa-clock"></i></div>
            <a href="{{ route('chamados.aguardando') }}" class="small-box-footer">Ver chamados <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-primary">
            <div class="inner">
                <h3>{{ $emAtendimento }}</h3>
                <p>Em atendimento</p>
            </div>
            <div class="icon"><i class="fas fa-headset"></i></div>
            <a href="{{ route('chamados.em_atendimento') }}" class="small-box-footer">Ver chamados <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-success">
            <div class="inner">
                <h3>{{ $finalizadosHoje }}</h3>
                <p>Finalizados hoje</p>
            </div>
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <a href="{{ route('chamados.finalizados') }}" class="small-box-footer">Ver chamados <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
    <div class="col-lg-3 col-6">
        <div class="small-box bg-info">
            <div class="inner">
                <h3>{{ $chamadosMensais }}</h3>
                <p>Chamados mensais</p>
            </div>
            <div class="icon"><i class="fas fa-calendar-alt"></i></div>
            <a href="{{ route('chamados.index') }}" class="small-box-footer">Todos <i class="fas fa-arrow-circle-right"></i></a>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-lg-8">
        <div class="card card-dark-panel">
            <div class="card-header border-secondary">
                <h3 class="card-title">Ultimos chamados</h3>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-dark-panel mb-0">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th>Setor</th>
                            <th>Departamento</th>
                            <th>Status</th>
                            <th>Tecnico</th>
                            <th></th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse($chamados as $chamado)
                            <tr>
                                <td>#{{ $chamado->id }}</td>
                                <td>{{ $chamado->nome }}</td>
                                <td>{{ $chamado->setor_usuario }}</td>
                                <td>{{ $chamado->departamento }}</td>
                                <td><span class="badge bg-{{ $chamado->status_badge }}">{{ $chamado->status_label }}</span></td>
                                <td>{{ $chamado->tecnico ?? '-' }}</td>
                                <td><a class="btn btn-sm btn-outline-light" href="{{ route('chamados.show', $chamado) }}">Abrir</a></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4">Nenhum chamado cadastrado.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-dark-panel">
            <div class="card-header border-secondary">
                <h3 class="card-title">Metricas</h3>
            </div>
            <div class="card-body">
                <div class="d-flex justify-content-between border-bottom border-secondary pb-2 mb-2">
                    <span>Tempo medio</span>
                    <strong>{{ $tempoMedioMinutos }} min</strong>
                </div>
                <h6 class="text-uppercase text-secondary mt-3">Por departamento</h6>
                @forelse($porDepartamento as $item)
                    <div class="d-flex justify-content-between py-2">
                        <span>{{ $item->departamento }}</span>
                        <span class="badge bg-light text-dark">{{ $item->total }}</span>
                    </div>
                @empty
                    <p class="text-secondary mb-0">Sem dados para exibir.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
