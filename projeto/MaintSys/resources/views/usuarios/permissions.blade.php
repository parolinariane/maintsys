{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página com o nome do usuário --}}
@section('title', 'Permissões — '.$user->name)
{{-- Breadcrumb: link para listagem de usuários / nome do usuário / permissões --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de usuários --}}
    <a href="{{ route('usuarios.index') }}">Usuários</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual indicando a tela de permissões --}}
    <span>Permissões</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da grade de permissões (somente leitura) --}}
@push('styles')
<style>
    .perm-summary { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; margin-bottom: 24px; color: var(--muted); font-size: 14px; }
    .perm-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 16px; margin-bottom: 20px; }
    .perm-card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; padding-bottom: 14px; margin-bottom: 14px; border-bottom: 1px solid var(--border); }
    .perm-card-head h2 { font-size: 15px; font-weight: 600; letter-spacing: -.2px; }
    .perm-card-head small { font-family: var(--mono); font-size: 11px; color: var(--muted); }
    .perm-item { display: flex; align-items: flex-start; gap: 12px; }
    .perm-item + .perm-item { margin-top: 12px; }
    .perm-icon { width: 22px; height: 22px; border-radius: 7px; display: grid; place-items: center; flex-shrink: 0; margin-top: 1px; }
    .perm-icon svg { width: 13px; height: 13px; }
    .perm-icon.on  { color: var(--green); background: rgba(22,163,74,.12); }
    .perm-icon.off { color: var(--red-badge); background: rgba(220,38,38,.1); }
    .perm-item b { display: block; font-size: 13.5px; font-weight: 600; }
    .perm-item code { font-family: var(--mono); font-size: 11px; color: var(--muted); }
    .perm-item.is-off b { color: var(--muted); font-weight: 500; }
    .perm-help { display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 16px; }
    .perm-help b { display: block; font-size: 13.5px; margin-bottom: 2px; }
    .perm-help p { color: var(--muted); font-size: 13.5px; line-height: 1.6; }
    .perm-help .on  { color: var(--green); }
    .perm-help .off { color: var(--red-badge); }
    @media (max-width: 640px) {
        .perm-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

@php
    // Nomes amigáveis dos módulos de permissão (fallback: primeira letra maiúscula)
    $modulosLabel = [
        'maquinas'  => 'Máquinas',
        'tecnicos'  => 'Técnicos',
        'ordens'    => 'Ordens de serviço',
        'historico' => 'Histórico',
        'dashboard' => 'Dashboard',
        'usuarios'  => 'Usuários',
        'acesso'    => 'Acesso',
    ];
@endphp

{{-- Cabeçalho da página com nome do usuário e botões de ação --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo indicando a tela de permissões --}}
        <small>Permissões do usuário</small>
        {{-- Nome do usuário como título principal --}}
        {{ $user->name }}
    </div>
    <div class="page-actions">
        {{-- Botão para voltar à listagem --}}
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
        {{-- Botão de edição do usuário visível apenas para quem tem permissão --}}
        @if(auth()->user()->hasPermission('usuarios.editar'))
        <a href="{{ route('usuarios.edit', $user) }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
            Editar usuário
        </a>
        @endif {{-- fim da verificação de permissão para editar --}}
    </div>
</div> {{-- fim do page-header --}}

{{-- Resumo: nível atual do usuário e origem das permissões --}}
<div class="perm-summary">
    Nível:
    {{-- Badge laranja para admin, azul para usuário comum --}}
    <span class="badge {{ $user->role === 'admin' ? 'badge-orange' : 'badge-blue' }}">
        {{ $user->role === 'admin' ? 'Admin' : 'Usuário' }}
    </span>
    {{-- Indica se o usuário tem permissões personalizadas --}}
    @if($user->permissions_overridden)
        <span class="badge badge-yellow">Individual</span>
    @endif
</div>

{{-- Grade responsiva que exibe os cards de permissões por módulo --}}
<div class="perm-grid">
    {{-- Itera sobre cada módulo do sistema e suas permissões --}}
    @foreach($permissions as $modulo => $perms)
        @php $ativas = $perms->filter(fn ($p) => in_array($p->id, $userPermissions ?? []))->count(); @endphp
        <section class="card">
            {{-- Cabeçalho do card com o nome do módulo e contagem de permissões ativas --}}
            <div class="perm-card-head">
                <h2>{{ $modulosLabel[$modulo] ?? ucfirst($modulo) }}</h2>
                <small>{{ $ativas }}/{{ $perms->count() }}</small>
            </div>

            {{-- Itera sobre cada permissão do módulo --}}
            @foreach($perms as $permission)
                @php $tem = in_array($permission->id, $userPermissions ?? []); @endphp
                <div class="perm-item {{ $tem ? '' : 'is-off' }}">
                    {{-- Ícone de status: check verde (tem) ou X vermelho (bloqueado) --}}
                    @if($tem)
                        <span class="perm-icon on" title="Acesso ativo"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg></span>
                    @else
                        <span class="perm-icon off" title="Acesso bloqueado"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M18 6 6 18M6 6l12 12"/></svg></span>
                    @endif {{-- fim da verificação de permissão do usuário --}}
                    <div>
                        {{-- Descrição legível da permissão --}}
                        <b>{{ $permission->descricao }}</b>
                        {{-- Nome técnico da permissão no formato "modulo.acao" --}}
                        <code>{{ $permission->name }}</code>
                    </div>
                </div>
            @endforeach {{-- fim da iteração sobre as permissões do módulo --}}
        </section>
    @endforeach {{-- fim da iteração sobre os módulos --}}
</div> {{-- fim da perm-grid --}}

{{-- Card informativo explicando como o sistema de permissões funciona --}}
<section class="card">
    <div class="section-label">Como funciona</div>
    <div class="perm-help">
        <div><b class="on">Acesso ativo</b><p>O usuário pode acessar e usar esta funcionalidade.</p></div>
        <div><b class="off">Acesso bloqueado</b><p>O usuário não pode acessar esta funcionalidade.</p></div>
        <div><b>Nível determina</b><p>As permissões são definidas pelo nível (Admin/Usuário).</p></div>
        <div><b>Para alterar</b><p>Use a tela "Gerenciar acesso", por usuário ou por nível.</p></div>
    </div>

    {{-- Barra de botões no rodapé --}}
    <div class="form-actions">
        {{-- Link de retorno à listagem de usuários --}}
        <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Voltar à lista</a>
        {{-- Link para a tela de gerenciamento de acesso: só para "acesso.gerenciar" --}}
        @if(auth()->user()->hasPermission('acesso.gerenciar'))
        <a href="{{ route('acesso.index') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Gerenciar permissões
        </a>
        @endif {{-- fim da verificação de permissão para gerenciar acesso --}}
    </div>
</section>

@endsection {{-- fim da seção content --}}
