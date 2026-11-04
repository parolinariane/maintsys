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

{{-- Cabeçalho da página: saudação e data atual --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo com a data de hoje --}}
        <small>{{ now()->format('d/m/Y · H:i') }}</small>
        {{-- Saudação usando o primeiro nome do usuário logado --}}
        Olá, {{ \Illuminate\Support\Str::before(auth()->user()->name, ' ') ?: auth()->user()->name }}
    </div>
    <div class="page-actions">
        <a href="{{ route('maquinas.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova máquina
        </a>
    </div>
</div> {{-- fim do page-header --}}

{{-- STATS: cards de estatísticas do sistema --}}
<div class="stats-grid">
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
    {{-- Card azul: quantidade de técnicos com status ativo --}}
    <div class="stat-card blue">
        <div class="stat-label">Técnicos ativos</div>
        <div class="stat-value">{{ $stats['tecnicos_ativos'] }}</div>
    </div>
</div> {{-- fim da stats-grid --}}

<div class="dash-grid">

    {{-- ALERTAS DE PARADA CRÍTICA --}}
    <section class="card">
        <div class="panel-head">
            <h2>
                Alertas de parada crítica
                @if($alertas->count() > 0)
                <span class="count-pill">{{ $alertas->count() }}</span>
                @endif
            </h2>
            <a href="{{ route('maquinas.index') }}" class="btn btn-secondary btn-sm">Ver máquinas</a>
        </div>

        {{-- Lista as máquinas em parada crítica, ou mostra que está tudo em ordem --}}
        @forelse($alertas as $m)
            <div class="alert-item">
                <span class="alert-dot"></span>
                <div>
                    {{-- Nome/modelo e localização da máquina em parada crítica --}}
                    <b>{{ $m->modelo }}</b>
                    <small>{{ $m->localizacao }} · {{ $m->numero_serie }}</small>
                </div>
                {{-- Link para ver os detalhes da máquina em alerta --}}
                <a href="{{ route('maquinas.show', $m->id) }}" class="btn btn-danger btn-sm">Ver máquina</a>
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

    {{-- AÇÕES RÁPIDAS: atalhos para criação de registros --}}
    <section class="card">
        <div class="panel-head"><h2>Ações rápidas</h2></div>

        {{-- Link para o formulário de cadastro de nova máquina --}}
        <a href="{{ route('maquinas.create') }}" class="quick-action">
            <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2M12 11v6M9 14h6"/></svg></span>
            <div><b>Cadastrar máquina</b><small>Adicionar um equipamento ao inventário</small></div>
            <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        {{-- Link para o formulário de cadastro de novo técnico --}}
        <a href="{{ route('tecnicos.create') }}" class="quick-action">
            <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M19 8v6M22 11h-6"/></svg></span>
            <div><b>Cadastrar técnico</b><small>Registrar um membro da equipe</small></div>
            <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
        {{-- Link para a listagem de técnicos --}}
        <a href="{{ route('tecnicos.index') }}" class="quick-action">
            <span class="qa-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg></span>
            <div><b>Ver equipe técnica</b><small>Lista de técnicos cadastrados</small></div>
            <svg class="arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
        </a>
    </section>

</div>

@endsection {{-- fim da seção content --}}
