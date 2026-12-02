{{-- Herda o layout principal da aplicação (layouts/app.blade.php) --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Dashboard" --}}
@section('title', 'Dashboard')

{{-- Preenche o slot de breadcrumb com o texto "dashboard" --}}
@section('breadcrumb')
    <span>Dashboard</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos do dashboard --}}
@push('styles')
<style>
    .dash-grid { display: grid; grid-template-columns: minmax(0, 1.6fr) minmax(0, 1fr); gap: 20px; align-items: start; }
    .panel-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .panel-head h2 { font-size: 17px; font-weight: 700; letter-spacing: -.3px; display: flex; align-items: center; gap: 10px; }
    .count-pill { font: 600 12px var(--mono); padding: 3px 10px; border-radius: 999px; background: var(--red-soft); color: var(--red); }

    .alert-item {
        display: flex; align-items: center; gap: 14px;
        padding: 14px; border-radius: 14px;
        border: 1px solid rgba(227,0,15,.22); background: var(--red-soft);
        transition: transform .25s var(--ease), border-color .25s;
    }
    .alert-item + .alert-item { margin-top: 10px; }
    .alert-item:hover { transform: translateX(4px); border-color: rgba(227,0,15,.45); }
    .alert-dot { width: 10px; height: 10px; border-radius: 50%; background: var(--red); position: relative; flex-shrink: 0; }
    .alert-dot::after { content: ''; position: absolute; inset: 0; border-radius: 50%; background: inherit; animation: ping 1.8s var(--ease) infinite; }
    @keyframes ping { 0% { transform: scale(1); opacity: .7; } 100% { transform: scale(3); opacity: 0; } }
    .alert-item b { display: block; font-size: 15px; }
    .alert-item small { color: var(--muted); font-size: 13px; }
    .alert-item .btn { margin-left: auto; }

    .all-good { display: flex; align-items: center; gap: 16px; padding: 18px; border-radius: 14px; background: rgba(22,163,74,.08); color: var(--green); }
    .all-good svg { width: 28px; height: 28px; }
    .all-good b { display: block; color: var(--text); font-size: 15px; }
    .all-good small { color: var(--muted); font-size: 13px; }

    .quick-action {
        display: flex; align-items: center; gap: 14px;
        padding: 16px; border-radius: 14px; border: 1px solid var(--border);
        transition: transform .25s var(--ease), border-color .25s, box-shadow .25s;
    }
    .quick-action + .quick-action { margin-top: 10px; }
    .quick-action:hover { transform: translateY(-2px); border-color: rgba(227,0,15,.35); box-shadow: var(--shadow); }
    .qa-icon { width: 44px; height: 44px; border-radius: 12px; display: grid; place-items: center; background: var(--red-soft); color: var(--red); transition: background .25s, color .25s, transform .3s var(--ease); }
    .qa-icon svg { width: 22px; height: 22px; }
    .quick-action:hover .qa-icon { background: var(--red); color: #fff; transform: rotate(-6deg); }
    .quick-action b { display: block; font-size: 15px; }
    .quick-action small { color: var(--muted); font-size: 13px; }
    .quick-action .arrow { margin-left: auto; width: 18px; height: 18px; color: var(--muted); transition: transform .25s var(--ease), color .25s; }
    .quick-action:hover .arrow { transform: translateX(4px); color: var(--red); }

    .dash-col { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
    .panel-link { font-size: 13px; font-weight: 600; color: var(--red); display: inline-flex; align-items: center; gap: 4px; }
    .panel-link:hover { text-decoration: underline; }
    tr.row-link { cursor: pointer; }
    tr.row-link:hover td { background: var(--red-soft); }

    @media (max-width: 1100px) { .dash-grid { grid-template-columns: 1fr; } }
    @media (max-width: 600px) {
        .alert-item { flex-wrap: wrap; }
        .alert-item > div { flex: 1; min-width: 0; }
        .alert-item .btn { margin-left: 24px; }
        .panel-head { flex-wrap: wrap; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal da página --}}
@section('content')

@php $u = auth()->user(); @endphp

{{-- Cabeçalho da página: saudação e data atual --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo com a data de hoje --}}
        <small>{{ now()->format('d/m/Y · H:i') }}</small>
        {{-- Saudação usando o primeiro nome do usuário logado --}}
        Olá, {{ \Illuminate\Support\Str::before($u->name, ' ') ?: $u->name }}
    </div>
    <div class="page-actions">
        {{-- Atalho principal: nova O.S. (ou nova máquina, para quem não abre O.S.) --}}
        @if($u->hasPermission('ordens.criar'))
        <a href="{{ route('ordens.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova O.S.
        </a>
        @elseif($u->hasPermission('maquinas.criar'))
        <a href="{{ route('maquinas.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova máquina
        </a>
        @endif
    </div>
</div> {{-- fim do page-header --}}

{{-- STATS: cards de estatísticas (cada grupo depende de uma permissão do dashboard) --}}
<div class="stats-grid">
    @if($u->hasPermission('dashboard.maquinas'))
    {{-- Card: total de máquinas cadastradas no sistema --}}
    <div class="stat-card">
        <div class="stat-label">Total de máquinas</div>
        <div class="stat-value">{{ $stats['maquinas_total'] }}</div>
    </div>
    {{-- Card verde: máquinas com status "operacional" --}}
    <div class="stat-card green">
        <div class="stat-label">Operacionais</div>
        <div class="stat-value">{{ $stats['operacionais'] }}</div>
    </div>
    {{-- Card amarelo: máquinas em processo de manutenção --}}
    <div class="stat-card yellow">
        <div class="stat-label">Em manutenção</div>
        <div class="stat-value">{{ $stats['em_manutencao'] }}</div>
    </div>
    {{-- Card vermelho: máquinas em parada crítica (urgente) --}}
    <div class="stat-card red">
        <div class="stat-label">Parada crítica</div>
        <div class="stat-value">{{ $stats['parada_critica'] }}</div>
    </div>
    @endif {{-- fim do bloco dashboard.maquinas --}}

    @if($u->hasPermission('dashboard.tecnicos'))
    {{-- Card azul: quantidade de técnicos com status ativo --}}
    <div class="stat-card blue">
        <div class="stat-label">Técnicos ativos</div>
        <div class="stat-value">{{ $stats['tecnicos_ativos'] }}</div>
    </div>
    @endif {{-- fim do bloco dashboard.tecnicos --}}

    @if($u->hasPermission('dashboard.ordens'))
    {{-- Cards de ordens de serviço: abertas, em andamento e concluídas hoje --}}
    <div class="stat-card">
        <div class="stat-label">O.S. abertas</div>
        <div class="stat-value">{{ $stats['os_abertas'] }}</div>
    </div>
    <div class="stat-card yellow">
        <div class="stat-label">O.S. em andamento</div>
        <div class="stat-value">{{ $stats['os_em_andamento'] }}</div>
    </div>
    <div class="stat-card green">
        <div class="stat-label">Concluídas hoje</div>
        <div class="stat-value">{{ $stats['os_concluidas_hoje'] }}</div>
    </div>
    @endif {{-- fim do bloco dashboard.ordens --}}
</div> {{-- fim da stats-grid --}}

<div class="dash-grid">

    {{-- COLUNA ESQUERDA: alertas e ordens ativas --}}
    <div class="dash-col">

        @if($u->hasPermission('dashboard.alertas'))
        {{-- ALERTAS DE PARADA CRÍTICA --}}
        <section class="card">
            <div class="panel-head">
                <h2>
                    Alertas de parada crítica
                    @if($alertas->count() > 0)
                    <span class="count-pill">{{ $alertas->count() }}</span>
                    @endif
                </h2>
                @if($u->hasPermission('maquinas.visualizar'))
                <a href="{{ route('maquinas.index') }}" class="btn btn-secondary btn-sm">Ver máquinas</a>
                @endif
            </div>

            {{-- Lista as máquinas em parada crítica, ou mostra que está tudo em ordem --}}
            @forelse($alertas as $m)
                <div class="alert-item">
                    <span class="alert-dot"></span>
                    <div>
                        {{-- Nome/modelo, localização e O.S. ainda ativas da máquina --}}
                        <b>{{ $m->modelo }}</b>
                        <small>
                            {{ $m->localizacao }} · {{ $m->numero_serie }}
                            · {{ $m->ordens->count() }} O.S. ativa{{ $m->ordens->count() === 1 ? '' : 's' }}
                        </small>
                    </div>
                    {{-- Abre uma O.S. já com a máquina selecionada --}}
                    @if($u->hasPermission('ordens.criar'))
                    <a href="{{ route('ordens.create', ['maquina_id' => $m->id]) }}" class="btn btn-danger btn-sm">Abrir O.S.</a>
                    @elseif($u->hasPermission('maquinas.visualizar'))
                    <a href="{{ route('maquinas.show', $m->id) }}" class="btn btn-danger btn-sm">Ver máquina</a>
                    @endif
                </div>
            @empty
                <div class="all-good">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.1V12a10 10 0 1 1-5.9-9.1"/><path d="M22 4 12 14l-3-3"/></svg>
                    <div>
                        <b>Tudo funcionando</b>
                        <small>Nenhuma máquina em parada crítica no momento.</small>
                    </div>
                </div>
            @endforelse {{-- fim do loop de alertas --}}
        </section>
        @endif {{-- fim do bloco dashboard.alertas --}}

        @if($u->hasPermission('dashboard.ordens'))
        {{-- ORDENS DE SERVIÇO ATIVAS (abertas ou em andamento, por prioridade) --}}
        <section class="card">
            <div class="panel-head">
                <h2>Ordens de serviço ativas</h2>
                @if($u->hasPermission('ordens.visualizar'))
                <a href="{{ route('ordens.index') }}" class="panel-link">Ver todas →</a>
                @endif
            </div>

            <div class="table-wrap">
                <table>
                    <thead>
                        <tr><th>Número</th><th>Máquina</th><th>Técnico</th><th>Prioridade</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        @php $podeVerOrdem = $u->hasPermission('ordens.visualizar'); @endphp
                        @forelse($ordensRecentes as $ordem)
                            @php
                                // Cor do badge de prioridade
                                $pc = match($ordem->prioridade) {
                                    'critica' => 'red',
                                    'alta'    => 'orange',
                                    'media'   => 'yellow',
                                    default   => 'gray',
                                };
                                // Cor do badge de status
                                $sc = match($ordem->status) {
                                    'aberta'       => 'blue',
                                    'em_andamento' => 'yellow',
                                    default        => 'gray',
                                };
                            @endphp
                            {{-- A linha inteira leva aos detalhes da O.S. --}}
                            <tr @if($podeVerOrdem) class="row-link" onclick="window.location.href=this.dataset.href" data-href="{{ route('ordens.show', $ordem->id) }}" @endif>
                                <td class="cell-code">{{ $ordem->numero }}</td>
                                <td class="cell-strong">{{ $ordem->maquina->modelo ?? '—' }}</td>
                                <td class="cell-muted">{{ $ordem->tecnico->nome ?? '—' }}</td>
                                <td><span class="badge badge-{{ $pc }}">{{ $ordem->prioridade_label }}</span></td>
                                <td><span class="badge badge-{{ $sc }}">{{ $ordem->status_label }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="empty-state">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="m9 14 2 2 4-4"/></svg>
                                    <b>Nenhuma ordem ativa</b>
                                    Não há ordens abertas ou em andamento.
                                </td>
                            </tr>
                        @endforelse {{-- fim do loop de ordens recentes --}}
                    </tbody>
                </table>
            </div>
        </section>
        @endif {{-- fim do bloco dashboard.ordens --}}

    </div> {{-- fim da coluna esquerda --}}

    {{-- COLUNA DIREITA: últimas manutenções e ações rápidas --}}
    <div class="dash-col">

        @if($u->hasPermission('dashboard.historico'))
        {{-- ÚLTIMAS MANUTENÇÕES REGISTRADAS --}}
        <section class="card">
            <div class="panel-head">
                <h2>Últimas manutenções</h2>
                @if($u->hasPermission('historico.visualizar'))
                <a href="{{ route('historico.index') }}" class="panel-link">Ver todas →</a>
                @endif
            </div>

            <div class="table-wrap">
                <table>
                    <thead><tr><th>Máquina</th><th>Tipo</th><th>Data</th></tr></thead>
                    <tbody>
                        @forelse($ultimasManutencoes as $h)
                            <tr>
                                <td class="cell-strong">{{ $h->maquina->modelo ?? '—' }}</td>
                                <td>
                                    {{-- Corretiva = laranja, preventiva = azul --}}
                                    <span class="badge {{ $h->tipo === 'corretiva' ? 'badge-orange' : 'badge-blue' }}">{{ ucfirst($h->tipo) }}</span>
                                </td>
                                <td class="cell-muted">{{ optional($h->data_inicio)->format('d/m H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty-state">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 3"/></svg>
                                    <b>Sem registros</b>
                                    Nenhuma manutenção registrada ainda.
                                </td>
                            </tr>
                        @endforelse {{-- fim do loop de últimas manutenções --}}
                    </tbody>
                </table>
            </div>
        </section>
        @endif {{-- fim do bloco dashboard.historico --}}

        {{-- AÇÕES RÁPIDAS: atalhos conforme as permissões do usuário --}}
        <section class="card">
            <div class="panel-head"><h2>Ações rápidas</h2></div>

            @if($u->hasPermission('ordens.criar'))
            {{-- Abrir nova ordem de serviço --}}
            <a href="{{ route('ordens.create') }}" class="quick-action">
                <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M12 11v6M9 14h6"/></svg></span>
                <div><b>Nova ordem de serviço</b><small>Abrir manutenção preventiva ou corretiva</small></div>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            @endif
            @if($u->hasPermission('maquinas.criar'))
            {{-- Link para o formulário de cadastro de nova máquina --}}
            <a href="{{ route('maquinas.create') }}" class="quick-action">
                <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M12 11v6M9 14h6"/></svg></span>
                <div><b>Cadastrar máquina</b><small>Adicionar um equipamento ao inventário</small></div>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            @endif
            @if($u->hasPermission('tecnicos.criar'))
            {{-- Link para o formulário de cadastro de novo técnico --}}
            <a href="{{ route('tecnicos.create') }}" class="quick-action">
                <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
                <div><b>Cadastrar técnico</b><small>Registrar um membro da equipe</small></div>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            @endif
            @if($u->hasPermission('historico.visualizar'))
            {{-- Link para o histórico de manutenções --}}
            <a href="{{ route('historico.index') }}" class="quick-action">
                <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 3"/></svg></span>
                <div><b>Histórico de manutenções</b><small>Consultar e exportar registros</small></div>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
            @endif
            {{-- Perfil e notificações (sempre disponível) --}}
            <a href="{{ route('profile.edit') }}" class="quick-action">
                <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9M13.7 21a2 2 0 0 1-3.4 0"/></svg></span>
                <div><b>Perfil e notificações</b><small>Seus dados e avisos de O.S.</small></div>
                <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            </a>
        </section>

    </div> {{-- fim da coluna direita --}}
</div> {{-- fim do dash-grid --}}

@endsection {{-- fim da seção content --}}
