<!doctype html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Helpdesk TI' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.7.2/css/all.min.css">
    <style>
        :root {
            --app-bg: #f3f4f6;
            --app-surface: #ffffff;
            --app-text: #111827;
            --app-muted: #4b5563;
            --app-border: #d1d5db;
            --app-sidebar-bg: #ffffff;
            --app-sidebar-text: #111827;
            --app-navbar-bg: #ffffff;
            --app-navbar-text: #111827;
            --app-card-bg: #ffffff;
            --app-table-bg: #ffffff;
            --app-table-striped-bg: #f9fafb;
            --app-table-text: #111827;
            --app-shadow: 0 0.15rem 0.75rem rgba(15, 23, 42, 0.08);
            --page-accent: #2563eb;
            --page-accent-soft: rgba(37, 99, 235, 0.16);
        }

        body[data-theme="dark"] {
            --app-bg: #111827;
            --app-surface: #172033;
            --app-text: #e5e7eb;
            --app-muted: #9ca3af;
            --app-border: #243244;
            --app-sidebar-bg: #0b1120;
            --app-sidebar-text: #dbeafe;
            --app-navbar-bg: #0f172a;
            --app-navbar-text: #e5e7eb;
            --app-card-bg: #172033;
            --app-table-bg: #172033;
            --app-table-striped-bg: #1d2940;
            --app-table-text: #e5e7eb;
            --app-shadow: none;
        }

        body[data-accent="green"] {
            --page-accent: #16a34a;
            --page-accent-soft: rgba(22, 163, 74, 0.18);
        }

        body[data-accent="violet"] {
            --page-accent: #7c3aed;
            --page-accent-soft: rgba(124, 58, 237, 0.18);
        }

        body[data-accent="rose"] {
            --page-accent: #e11d48;
            --page-accent-soft: rgba(225, 29, 72, 0.18);
        }

        body {
            background: var(--app-bg);
            color: var(--app-text);
        }

        .wrapper {
            min-height: 100vh;
        }

        .main-header.navbar {
            background: var(--app-navbar-bg) !important;
            border-bottom: 1px solid var(--app-border);
        }

        .main-header .nav-link,
        .main-header .navbar-brand,
        .main-header .navbar-item,
        .main-header .nav-item span {
            color: var(--app-navbar-text) !important;
        }

        .content-wrapper {
            background: var(--app-bg);
            min-height: 100vh;
            color: var(--app-text);
        }

        .main-sidebar {
            background: var(--app-sidebar-bg) !important;
            border-right: 1px solid var(--app-border);
        }

        .brand-link,
        .nav-sidebar .nav-link,
        .nav-sidebar .nav-header {
            color: var(--app-sidebar-text) !important;
        }

        .nav-sidebar .nav-link.active,
        .nav-sidebar .nav-link:hover {
            background: var(--page-accent-soft) !important;
            color: var(--page-accent) !important;
        }

        .content-header h1 {
            color: var(--app-text);
        }

        .card,
        .modal-content {
            background: var(--app-card-bg);
            color: var(--app-text);
            border: 1px solid var(--app-border);
            box-shadow: var(--app-shadow);
        }

        .card-header,
        .card-footer,
        .modal-header,
        .modal-footer {
            border-color: var(--app-border) !important;
        }

        .card-dark-panel,
        .table-dark-panel {
            background: var(--app-card-bg);
            color: var(--app-text);
        }

        .table-dark-panel {
            --bs-table-bg: var(--app-table-bg);
            --bs-table-striped-bg: var(--app-table-striped-bg);
            --bs-table-color: var(--app-table-text);
            --bs-emphasis-color: var(--app-table-text);
            color: var(--app-table-text);
        }

        .table-dark-panel th,
        .table-dark-panel td,
        .table-dark-panel thead,
        .table-dark-panel tbody {
            border-color: var(--app-border);
        }

        .small-box {
            border-radius: 6px;
        }

        .direct-chat-messages {
            height: 380px;
        }

        .timeline-item {
            background: var(--app-card-bg) !important;
            color: var(--app-text);
            border-color: var(--app-border) !important;
        }

        .timeline-item .timeline-header,
        .timeline-item .timeline-body,
        .timeline-item .time,
        .timeline-item .text-secondary {
            color: var(--app-text) !important;
        }

        .form-control,
        .form-select,
        .input-group-text,
        .custom-select,
        .custom-control-label,
        .pagination .page-link {
            background-color: var(--app-surface);
            color: var(--app-text);
            border-color: var(--app-border);
        }

        .page-item .page-link {
            background-color: var(--app-surface);
            color: var(--app-text);
            border-color: var(--app-border);
        }

        .page-item.active .page-link,
        .btn-primary,
        .btn-outline-primary,
        .badge.bg-primary {
            background-color: var(--page-accent);
            border-color: var(--page-accent);
            color: #ffffff;
        }

        .btn-outline-primary {
            background-color: transparent;
            color: var(--page-accent);
        }

        .btn-outline-primary:hover {
            background-color: var(--page-accent);
            color: #ffffff;
        }

        .text-secondary,
        .small {
            color: var(--app-muted) !important;
        }

        .alert {
            border-color: var(--app-border);
        }

        .settings-menu .dropdown-menu {
            background: var(--app-surface);
            border: 1px solid var(--app-border);
            box-shadow: var(--app-shadow);
            color: var(--app-text);
            min-width: 18rem;
        }

        .settings-menu .dropdown-item,
        .settings-menu .dropdown-header,
        .settings-menu .theme-status,
        .settings-menu .color-label {
            color: var(--app-text);
        }

        .settings-menu .dropdown-item:hover {
            background: var(--app-table-striped-bg);
            color: var(--app-text);
        }

        .settings-menu .dropdown-divider {
            border-color: var(--app-border);
        }

        .settings-menu .color-option {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 0.75rem;
        }

        .settings-menu .color-option.is-active {
            border-color: var(--page-accent);
            box-shadow: 0 0 0 0.15rem var(--page-accent-soft);
        }

        .settings-menu .swatch {
            width: 1rem;
            height: 1rem;
            border-radius: 999px;
            border: 1px solid rgba(255, 255, 255, 0.5);
            display: inline-block;
        }

        .settings-menu .swatch.blue { background: #2563eb; }
        .settings-menu .swatch.green { background: #16a34a; }
        .settings-menu .swatch.violet { background: #7c3aed; }
        .settings-menu .swatch.rose { background: #e11d48; }

        .settings-menu .settings-button {
            min-width: 8.75rem;
        }
    </style>
</head>
<body class="hold-transition sidebar-mini layout-fixed" data-theme="dark" data-accent="blue">
<div class="wrapper">
    <nav class="main-header navbar navbar-expand" style="background: var(--app-navbar-bg);">
        <ul class="navbar-nav">
            <li class="nav-item">
                <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
            </li>
            <li class="nav-item d-none d-sm-inline-block">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
            </li>
        </ul>
        <ul class="navbar-nav ml-auto align-items-center">
            <li class="nav-item me-2">
                <span class="nav-link">Central de TI</span>
            </li>
            <li class="nav-item settings-menu">
                <div class="dropdown">
                    <button class="btn btn-sm btn-outline-secondary dropdown-toggle settings-button" type="button" id="settingsDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="fas fa-cog"></i> Configurações
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-3" aria-labelledby="settingsDropdown">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong>Preferências</strong>
                            <span id="theme-status" class="theme-status">Escuro</span>
                        </div>
                        <button id="theme-action-button" type="button" class="btn btn-sm btn-outline-secondary w-100 mb-3 text-start">
                            <i class="fas fa-sun"></i> Ativar modo claro
                        </button>

                        <div class="mb-2">
                            <div class="small text-uppercase fw-bold mb-2">Mudar cor</div>
                            <div class="d-grid gap-2">
                                <button type="button" class="btn btn-sm btn-outline-secondary color-option is-active" data-color="blue">
                                    <span>Azul</span>
                                    <span class="swatch blue"></span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary color-option" data-color="green">
                                    <span>Verde</span>
                                    <span class="swatch green"></span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary color-option" data-color="violet">
                                    <span>Roxo</span>
                                    <span class="swatch violet"></span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary color-option" data-color="rose">
                                    <span>Rosa</span>
                                    <span class="swatch rose"></span>
                                </button>
                            </div>
                        </div>

                        <div class="dropdown-divider"></div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                <i class="fas fa-sign-out-alt"></i> Sair da conta
                            </button>
                        </form>
                    </div>
                </div>
            </li>
        </ul>
    </nav>

    <aside class="main-sidebar sidebar-dark-primary elevation-4">
        <a href="{{ route('dashboard') }}" class="brand-link">
            <span class="brand-text font-weight-light">Helpdesk WhatsApp</span>
        </a>
        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-line"></i><p>Dashboard</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('estatisticas.index') }}" class="nav-link {{ request()->routeIs('estatisticas.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-chart-pie"></i><p>Estatísticas</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('chamados.index') }}" class="nav-link {{ request()->routeIs('chamados.index') || request()->routeIs('chamados.aguardando') || request()->routeIs('chamados.em_atendimento') || request()->routeIs('chamados.finalizados') || request()->routeIs('chamados.arquivados') || request()->routeIs('departamentos.show') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ticket-alt"></i><p>Todos os chamados</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('chamados.aguardando') }}" class="nav-link">
                            <i class="nav-icon fas fa-clock"></i><p>Aguardando</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('chamados.em_atendimento') }}" class="nav-link">
                            <i class="nav-icon fas fa-headset"></i><p>Em atendimento</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('chamados.finalizados') }}" class="nav-link">
                            <i class="nav-icon fas fa-check-circle"></i><p>Finalizados</p>
                        </a>
                    </li>
                    <li class="nav-header">DEPARTAMENTOS</li>
                    @foreach(\App\Models\Chamado::DEPARTAMENTOS as $departamento)
                        <li class="nav-item">
                            <a href="{{ route('departamentos.show', $departamento) }}" class="nav-link">
                                <i class="nav-icon fas fa-layer-group"></i><p>{{ $departamento }}</p>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>
        </div>
    </aside>

    <main class="content-wrapper">
        <section class="content-header">
            <div class="container-fluid">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <h1 class="m-0">{{ $header ?? 'Central de TI' }}</h1>
                    <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#novoChamadoModal">
                        <i class="fas fa-plus"></i> Novo chamado
                    </button>
                </div>
            </div>
        </section>

        <section class="content">
            <div class="container-fluid">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="alert alert-danger">
                        <strong>Confira os dados informados.</strong>
                    </div>
                @endif
                @yield('content')
            </div>
        </section>
    </main>
</div>

<div class="modal fade" id="novoChamadoModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form class="modal-content" method="POST" action="{{ route('chamados.store') }}">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Novo chamado manual</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fechar"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Nome</label>
                        <input name="nome" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">WhatsApp</label>
                        <input name="telefone" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Setor do usuario</label>
                        <input name="setor_usuario" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Departamento responsavel</label>
                        <select name="departamento" class="form-select" required>
                            @foreach(\App\Models\Chamado::DEPARTAMENTOS as $departamento)
                                <option value="{{ $departamento }}">{{ $departamento }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-12">
                        <label class="form-label">Mensagem inicial</label>
                        <textarea name="descricao" class="form-control" rows="4"></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
                <button type="submit" class="btn btn-success">Criar chamado</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery@3.7.1/dist/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<script>
    (function () {
        const themeStatus = document.getElementById('theme-status');
        const themeActionButton = document.getElementById('theme-action-button');
        const colorOptions = document.querySelectorAll('.color-option');

        const themeStorageKey = 'helpdesk-theme';
        const accentStorageKey = 'helpdesk-accent';

        const preferredTheme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
        const savedTheme = localStorage.getItem(themeStorageKey) || preferredTheme;
        const savedAccent = localStorage.getItem(accentStorageKey) || 'blue';

        const applyTheme = (theme) => {
            document.body.setAttribute('data-theme', theme);
            themeStatus.textContent = theme === 'dark' ? 'Escuro' : 'Claro';
            themeActionButton.innerHTML = theme === 'dark'
                ? '<i class="fas fa-sun"></i> Ativar modo claro'
                : '<i class="fas fa-moon"></i> Ativar modo escuro';
        };

        const applyAccent = (accent) => {
            document.body.setAttribute('data-accent', accent);
            colorOptions.forEach((option) => {
                option.classList.toggle('is-active', option.dataset.color === accent);
            });
        };

        applyTheme(savedTheme);
        applyAccent(savedAccent);

        themeActionButton.addEventListener('click', function () {
            const nextTheme = document.body.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
            localStorage.setItem(themeStorageKey, nextTheme);
            applyTheme(nextTheme);
        });

        colorOptions.forEach((option) => {
            option.addEventListener('click', function () {
                const nextAccent = option.dataset.color;
                localStorage.setItem(accentStorageKey, nextAccent);
                applyAccent(nextAccent);
            });
        });
    })();
</script>
</body>
</html>
