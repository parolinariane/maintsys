{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba do navegador --}}
@section('title', 'Usuários')

{{-- Preenche o breadcrumb com o texto "Usuários" --}}
@section('breadcrumb')
    <span>Usuários</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da listagem de usuários --}}
@push('styles')
<style>
    /* Card de estatística laranja (administradores) — o layout só define green/red/yellow/blue */
    .stat-card.orange { --tone: var(--orange); }
    .stat-card.orange .stat-label::before { background: var(--orange) !important; }
    /* Espaço entre o badge de nível e o badge "Individual" */
    .badge + .badge { margin-left: 6px; }
</style>
@endpush

{{-- Inicia a seção principal de conteúdo da página --}}
@section('content')

{{-- Cabeçalho da página com título e botões condicionais --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo descritivo --}}
    <div class="page-title">
        {{-- Subtítulo indicando a seção de administração --}}
        <small>Administração</small>
        {{-- Título principal da página --}}
        Gerenciar Usuários
    </div>
    {{-- Container dos botões de ação condicionados por permissão --}}
    <div class="page-actions">
        {{-- Verifica se o usuário tem permissão para gerenciar acesso --}}
        @if(auth()->user()->hasPermission('acesso.gerenciar'))
        {{-- Link para a tela de gerenciamento de permissões por role --}}
        <a href="{{ route('acesso.index') }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
            Gerenciar acesso
        </a>
        @endif {{-- fim da verificação de permissão de acesso --}}
        {{-- Verifica se o usuário tem permissão para criar novos usuários --}}
        @if(auth()->user()->hasPermission('usuarios.criar'))
        {{-- Botão para navegar ao formulário de criação de usuário --}}
        <a href="{{ route('usuarios.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Novo usuário
        </a>
        @endif {{-- fim da verificação de permissão para criar --}}
    </div>
</div> {{-- fim do page-header --}}

{{-- Grade de estatísticas com totais de usuários por role --}}
<div class="stats-grid">
    {{-- Card com total geral de usuários cadastrados --}}
    <div class="stat-card"><div class="stat-label">Total de usuários</div><div class="stat-value">{{ $users->count() }}</div></div>
    {{-- Card laranja com total de usuários com role "admin" --}}
    <div class="stat-card orange"><div class="stat-label">Administradores</div><div class="stat-value">{{ $users->where('role', 'admin')->count() }}</div></div>
    {{-- Card azul com total de usuários com role "usuario" --}}
    <div class="stat-card blue"><div class="stat-label">Usuários comuns</div><div class="stat-value">{{ $users->where('role', 'usuario')->count() }}</div></div>
</div> {{-- fim da stats-grid --}}

{{-- Container da tabela de usuários --}}
<div class="table-wrap">
    <table>
        {{-- Cabeçalho da tabela com os nomes das colunas --}}
        <thead>
            <tr>
                <th>Usuário</th><th>E-mail</th><th>Nível</th><th>Criado em</th><th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre os usuários; exibe mensagem se a lista estiver vazia --}}
            @forelse($users as $user)
            <tr>
                {{-- Nome do usuário em negrito --}}
                <td class="cell-strong">{{ $user->name }}</td>
                {{-- E-mail do usuário em tom discreto --}}
                <td class="cell-muted">{{ $user->email }}</td>
                {{-- Coluna de nível com badge colorido e badge "Individual" condicional --}}
                <td>
                    {{-- Badge laranja para admin, azul para usuário comum --}}
                    <span class="badge {{ $user->role === 'admin' ? 'badge-orange' : 'badge-blue' }}">
                        {{ $user->role === 'admin' ? 'Admin' : 'Usuário' }}
                    </span>
                    {{-- Badge amarelo quando as permissões foram personalizadas individualmente --}}
                    @if($user->permissions_overridden)
                    <span class="badge badge-yellow" title="Permissões individuais, diferentes do padrão do nível">Individual</span>
                    @endif {{-- fim da verificação de permissões individuais --}}
                </td>
                {{-- Data de criação do usuário formatada como DD/MM/AAAA --}}
                <td class="cell-muted">{{ $user->created_at->format('d/m/Y') }}</td>
                <td>
                    {{-- Container de botões de ação da linha --}}
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão de edição: só para quem tem permissão "usuarios.editar" --}}
                        @if(auth()->user()->hasPermission('usuarios.editar'))
                        <a href="{{ route('usuarios.edit', $user) }}" class="btn btn-secondary btn-icon" title="Editar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                        </a>
                        @endif {{-- fim da verificação de permissão para editar --}}
                        {{-- Botão de permissões: só para quem tem permissão "usuarios.permissoes" --}}
                        @if(auth()->user()->hasPermission('usuarios.permissoes'))
                        <a href="{{ route('usuarios.permissions', $user) }}" class="btn btn-secondary btn-icon" title="Permissões">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
                        </a>
                        @endif {{-- fim da verificação de permissão para ver permissões --}}
                        {{-- Exclusão com modal de confirmação: só para quem tem "usuarios.deletar" --}}
                        @if(auth()->user()->hasPermission('usuarios.deletar'))
                        <form method="POST" action="{{ route('usuarios.destroy', $user) }}"
                              onsubmit="confirmDelete(this, @js('Excluir o usuário '.$user->name.'?')); return false;">
                            {{-- Token CSRF para segurança + spoofing do método DELETE --}}
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-icon" title="Excluir">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                            </button>
                        </form>
                        @endif {{-- fim da verificação de permissão para deletar --}}
                    </div>
                </td>
            </tr>
            {{-- Fallback: exibido quando não há usuários cadastrados --}}
            @empty
            <tr>
                <td colspan="5" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <b>Nenhum usuário cadastrado</b>
                    Comece adicionando o primeiro usuário do sistema.
                </td>
            </tr>
            @endforelse {{-- fim do loop de usuários --}}
        </tbody>
    </table>
</div> {{-- fim do table-wrap --}}

@endsection {{-- fim da seção content --}}
