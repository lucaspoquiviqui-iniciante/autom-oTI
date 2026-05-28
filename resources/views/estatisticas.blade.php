@extends('layouts.app', ['title' => 'Estatísticas Helpdesk', 'header' => 'Estatísticas'])

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card card-dark-panel h-100">
            <div class="card-header border-secondary">
                <h3 class="card-title">Filtros</h3>
            </div>
            <div class="card-body">
                <form method="GET" action="{{ route('estatisticas.index') }}">
                    <div class="mb-3">
                        <label class="form-label">Tipo de filtro</label>
                        <select name="periodo" class="form-select" id="periodo-select">
                            <option value="dia" @selected($periodo === 'dia')>Dia</option>
                            <option value="mes" @selected($periodo === 'mes')>Mês</option>
                            <option value="ano" @selected($periodo === 'ano')>Ano</option>
                        </select>
                    </div>
                    <div class="mb-3" id="campo-data">
                        <label class="form-label">Data</label>
                        <input type="date" name="data" class="form-control" value="{{ $dataFiltro }}">
                    </div>
                    <div class="mb-3" id="campo-mes">
                        <label class="form-label">Mês</label>
                        <select name="mes" class="form-select">
                            @for($mes = 1; $mes <= 12; $mes++)
                                <option value="{{ $mes }}" @selected((int) ($mesFiltro ?? now()->month) === $mes)>{{ str_pad($mes, 2, '0', STR_PAD_LEFT) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="mb-3" id="campo-ano">
                        <label class="form-label">Ano</label>
                        <input type="number" name="ano" class="form-control" min="2020" value="{{ $anoFiltro ?? now()->year }}">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-filter"></i> Aplicar filtro
                    </button>
                </form>
                <div class="mt-4">
                    <div class="small text-uppercase fw-bold">Resumo</div>
                    <ul class="list-unstyled mb-0 mt-3">
                        <li class="d-flex justify-content-between py-1">
                            <span>Chamados no período</span>
                            <strong>{{ $totalChamados }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-1">
                            <span>Finalizados no período</span>
                            <strong>{{ $totalFinalizados }}</strong>
                        </li>
                        <li class="d-flex justify-content-between py-1">
                            <span>Tempo médio de fechamento</span>
                            <strong>{{ $tempoMedioMinutos }} min</strong>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="row g-3">
            <div class="col-12">
                <div class="card card-dark-panel h-100">
                    <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Distribuição por setor</h3>
                        <span class="badge bg-primary">{{ ucfirst($indicador) }}</span>
                    </div>
                    <div class="card-body">
                        @if($setores->isEmpty())
                            <div class="text-center py-5 text-secondary">
                                <i class="fas fa-chart-pie fa-2x mb-3"></i>
                                <div>Nenhum chamado encontrado para este período.</div>
                            </div>
                        @else
                            <div class="row g-4 align-items-center">
                                <div class="col-md-5 text-center">
                                    <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center"
                                         style="width: 260px; height: 260px; background: conic-gradient({{ collect($chartSegments)->map(fn ($segment) => $segment['cor'].' '.number_format($segment['inicio'], 1, '.', '').'% '.number_format($segment['fim'], 1, '.', '').'%')->implode(', ') }});">
                                        <div class="rounded-circle d-flex flex-column justify-content-center align-items-center"
                                             style="width: 180px; height: 180px; background: var(--app-card-bg);">
                                            <div class="display-6 fw-bold">{{ $totalChamados }}</div>
                                            <div class="text-secondary">chamados</div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-7">
                                    <div class="table-responsive">
                                        <table class="table table-striped table-dark-panel mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Setor</th>
                                                    <th>Total</th>
                                                    <th>%</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                @foreach($setores as $item)
                                                    <tr>
                                                        <td>
                                                            <span class="d-inline-block rounded-circle me-2"
                                                                  style="width: 12px; height: 12px; background: {{ $chartSegments[$loop->index]['cor'] }};"></span>
                                                            {{ $item['setor'] }}
                                                        </td>
                                                        <td>{{ $item['total'] }}</td>
                                                        <td>{{ $item['percentual'] }}%</td>
                                                    </tr>
                                                @endforeach
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="card card-dark-panel h-100">
                    <div class="card-header border-secondary d-flex justify-content-between align-items-center">
                        <h3 class="card-title mb-0">Média de chamados por dia</h3>
                        <span class="badge bg-primary">Média diária: {{ $dailyAverage }}</span>
                    </div>
                    <div class="card-body">
                        @if(empty($dailyLabels))
                            <div class="text-center py-5 text-secondary">Nenhum dado diário para este período.</div>
                        @else
                            <div class="d-flex align-items-end gap-2" style="min-height: 240px;">
                                @foreach($dailyData as $index => $value)
                                    <div class="flex-fill text-center">
                                        <div class="rounded-top" style="height: {{ max(30, ($value / $dailyMax) * 200) }}px; background: linear-gradient(180deg, var(--page-accent), #93c5fd);"></div>
                                        <div class="small mt-2 text-secondary">{{ $dailyLabels[$index] }}</div>
                                        <div class="small fw-bold">{{ $value }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    (function () {
        const periodoSelect = document.getElementById('periodo-select');
        const campoData = document.getElementById('campo-data');
        const campoMes = document.getElementById('campo-mes');
        const campoAno = document.getElementById('campo-ano');

        const atualizarCampos = () => {
            const valor = periodoSelect.value;
            campoData.style.display = valor === 'dia' ? 'block' : 'none';
            campoMes.style.display = valor === 'mes' || valor === 'ano' ? 'block' : 'none';
            campoAno.style.display = valor === 'mes' || valor === 'ano' ? 'block' : 'none';
        };

        atualizarCampos();
        periodoSelect.addEventListener('change', atualizarCampos);
    })();
</script>
@endsection
