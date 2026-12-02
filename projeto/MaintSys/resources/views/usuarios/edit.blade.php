{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Editar Usuário" --}}
@section('title', 'Editar Usuário')
{{-- Preenche o breadcrumb com link para o índice e o nó atual "Editar" --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de usuários --}}
    <a href="{{ route('usuarios.index') }}">Usuários</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual indicando edição --}}
    <span>Editar</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos do formulário de usuário (formulário + ficha lateral) --}}
@push('styles')
<style>
    .user-form-layout { display: grid; grid-template-columns: minmax(0, 1fr) 320px; gap: 20px; align-items: start; max-width: 1160px; }
    .user-form-layout .form-card { max-width: none; }
    .user-hero b { display: block; font-size: 16px; letter-spacing: -.2px; margin-bottom: 4px; word-break: break-word; }
    .user-side-btn { width: 100%; margin-top: 18px; }
    .user-tip { color: var(--muted); font-size: 13.5px; line-height: 1.6; }
    @media (max-width: 900px) {
        .user-form-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com nome do usuário e botão de retorno --}}
<div class="page-header">
    {{-- Bloco do título mostrando contexto e nome do usuário sendo editado --}}
    <div class="page-title">
        {{-- Subtítulo indicando que é uma tela de edição --}}
        <small>Edição de usuário</small>
        {{-- Nome do usuário sendo editado como título principal --}}
        {{ $user->name }}
    </div>
    {{-- Botão para voltar à listagem sem salvar alterações --}}
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

{{-- Layout em duas colunas: formulário à esquerda e ficha do usuário à direita --}}
<div class="user-form-layout">

    {{-- Container do formulário de edição --}}
    <div class="form-card">
        {{-- Formulário enviado via POST com spoofing para PUT (atualização) --}}
        <form method="POST" action="{{ route('usuarios.update', $user) }}">
            {{-- Token CSRF obrigatório para segurança --}}
            @csrf
            {{-- Spoofing do método HTTP para PUT, exigido pelo Laravel para updates --}}
            @method('PUT')

            {{-- Primeira linha: Nome Completo e E-mail --}}
            <div class="form-row">
                {{-- Grupo do campo de nome; prioriza o valor enviado, senão o atual --}}
                <div class="form-group">
                    <label for="name">Nome Completo *</label>
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name', $user->name) }}" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                {{-- Grupo do campo de e-mail --}}
                <div class="form-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email', $user->email) }}" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div> {{-- fim da primeira linha --}}

            {{-- Grupo do campo de nível de acesso, com o nível atual pré-selecionado --}}
            <div class="form-group">
                <label for="role">Nível de Acesso *</label>
                <select id="role" name="role" class="form-control" required>
                    <option value="usuario" {{ old('role', $user->role) === 'usuario' ? 'selected' : '' }}>Usuário — acesso limitado</option>
                    <option value="admin" {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>Administrador — acesso completo</option>
                </select>
                @error('role')<div class="form-error">{{ $message }}</div>@enderror
                {{-- Aviso: ao trocar o nível, as permissões individuais são descartadas --}}
                <div class="form-hint">Ao mudar o nível, as permissões individuais deste usuário voltam ao padrão do novo nível.</div>
            </div>

            {{-- Bloco destacado de redefinição de senha (opcional na edição) --}}
            <div class="form-callout">
                <div class="form-callout-title">
                    Redefinir senha <span>— deixe em branco para manter a atual</span>
                </div>
                {{-- Campo de senha sem valor pré-preenchido; vazio mantém a senha existente --}}
                <div class="form-group">
                    <label for="password">Nova Senha</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="Mínimo 6 caracteres">
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div> {{-- fim do bloco de redefinição de senha --}}

            {{-- Barra de botões de ação do formulário --}}
            <div class="form-actions">
                {{-- Botão para confirmar e salvar as alterações --}}
                <button type="submit" class="btn btn-primary">Salvar Alterações</button>
                {{-- Link para cancelar e voltar sem salvar --}}
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div> {{-- fim do form-card --}}

    {{-- COLUNA DIREITA: ficha resumida do usuário sendo editado --}}
    <aside class="card">
        @php
            // Iniciais do usuário para o avatar (ex.: "Carlos Silva" → "CS")
            $iniciais = collect(explode(' ', trim($user->name)))->filter()->take(2)
                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
        @endphp
        <div class="detail-hero user-hero">
            <div class="avatar">{{ $iniciais }}</div>
            <div>
                <b>{{ $user->name }}</b>
                {{-- Badge do nível atual: laranja para admin, azul para usuário --}}
                <span class="badge {{ $user->role === 'admin' ? 'badge-orange' : 'badge-blue' }}">
                    {{ $user->role === 'admin' ? 'Admin' : 'Usuário' }}
                </span>
            </div>
        </div>

        {{-- Dados resumidos do usuário --}}
        <div class="detail-row">
            <span class="detail-label">E-mail</span>
            <span class="detail-value">{{ $user->email }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Membro desde</span>
            <span class="detail-value">{{ $user->created_at->format('d/m/Y') }}</span>
        </div>
        <div class="detail-row">
            <span class="detail-label">Permissões</span>
            <span class="detail-value">{{ $user->permissions_overridden ? 'Individuais' : 'Do nível' }}</span>
        </div>

        {{-- Link para a tela de permissões: só para quem tem "usuarios.permissoes" --}}
        @if(auth()->user()->hasPermission('usuarios.permissoes'))
        <a href="{{ route('usuarios.permissions', $user) }}" class="btn btn-secondary user-side-btn">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
            Ver permissões
        </a>
        @endif

        {{-- Informação sobre como as permissões são determinadas --}}
        <div class="section-label" style="margin-top:24px">Informação</div>
        <p class="user-tip">As permissões são determinadas pelo nível de acesso.</p>
    </aside>

</div> {{-- fim do layout em duas colunas --}}

@endsection {{-- fim da seção content --}}
