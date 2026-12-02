{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Novo Usuário" --}}
@section('title', 'Novo Usuário')
{{-- Preenche o breadcrumb com link para o índice e o nó atual "Novo" --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de usuários --}}
    <a href="{{ route('usuarios.index') }}">Usuários</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual indicando criação de novo usuário --}}
    <span>Novo</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos do formulário de usuário (formulário + coluna informativa) --}}
@push('styles')
<style>
    .user-form-layout { display: grid; grid-template-columns: minmax(0, 1fr) 300px; gap: 20px; align-items: start; max-width: 1140px; }
    .user-form-layout .form-card { max-width: none; }
    .level-item + .level-item { margin-top: 14px; padding-top: 14px; border-top: 1px solid var(--border); }
    .level-item .badge { margin-bottom: 6px; }
    .level-item p, .user-tip { color: var(--muted); font-size: 13.5px; line-height: 1.6; }
    @media (max-width: 900px) {
        .user-form-layout { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com título e botão de retorno --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo de contexto --}}
    <div class="page-title">
        {{-- Subtítulo indicando que é uma tela de cadastro --}}
        <small>Cadastro</small>
        {{-- Título principal da página --}}
        Novo Usuário
    </div>
    {{-- Botão para voltar à listagem sem salvar --}}
    <a href="{{ route('usuarios.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

{{-- Layout em duas colunas: formulário à esquerda e informações à direita --}}
<div class="user-form-layout">

    {{-- Container do formulário de cadastro --}}
    <div class="form-card">
        {{-- Formulário enviado via POST para a rota de armazenamento --}}
        <form method="POST" action="{{ route('usuarios.store') }}">
            {{-- Token CSRF obrigatório para proteção da requisição --}}
            @csrf

            {{-- Primeira linha: Nome Completo e E-mail --}}
            <div class="form-row">
                {{-- Grupo do campo de nome completo --}}
                <div class="form-group">
                    <label for="name">Nome Completo *</label>
                    {{-- Mantém o valor preenchido em caso de erro de validação --}}
                    <input type="text" id="name" name="name" class="form-control"
                           value="{{ old('name') }}" placeholder="ex: João Silva" required>
                    @error('name')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                {{-- Grupo do campo de e-mail --}}
                <div class="form-group">
                    <label for="email">E-mail *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           value="{{ old('email') }}" placeholder="ex: joao@maintsys.test" required>
                    @error('email')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div> {{-- fim da primeira linha --}}

            {{-- Segunda linha: Senha e Nível de Acesso --}}
            <div class="form-row">
                {{-- Grupo do campo de senha; o valor nunca é repreenchido por segurança --}}
                <div class="form-group">
                    <label for="password">Senha *</label>
                    <input type="password" id="password" name="password" class="form-control"
                           placeholder="Mínimo 6 caracteres" required>
                    @error('password')<div class="form-error">{{ $message }}</div>@enderror
                </div>
                {{-- Grupo do campo de seleção do nível de acesso --}}
                <div class="form-group">
                    <label for="role">Nível de Acesso *</label>
                    <select id="role" name="role" class="form-control" required>
                        {{-- Opção padrão vazia para forçar seleção --}}
                        <option value="">Selecione um nível...</option>
                        {{-- Opção de usuário comum com acesso limitado --}}
                        <option value="usuario" {{ old('role') === 'usuario' ? 'selected' : '' }}>Usuário — acesso limitado</option>
                        {{-- Opção de administrador com acesso completo --}}
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Administrador — acesso completo</option>
                    </select>
                    @error('role')<div class="form-error">{{ $message }}</div>@enderror
                </div>
            </div> {{-- fim da segunda linha --}}

            {{-- Barra de botões de ação do formulário --}}
            <div class="form-actions">
                {{-- Botão principal para enviar o formulário e criar o usuário --}}
                <button type="submit" class="btn btn-primary">Criar Usuário</button>
                {{-- Link para cancelar e voltar à listagem sem salvar --}}
                <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">Cancelar</a>
            </div>
        </form>
    </div> {{-- fim do form-card --}}

    {{-- COLUNA DIREITA: explicação dos níveis de acesso --}}
    <aside class="card">
        <div class="section-label">Níveis de acesso</div>

        {{-- Bloco explicativo do nível "Usuário" --}}
        <div class="level-item">
            <span class="badge badge-blue">Usuário</span>
            <p>Acesso limitado. Pode visualizar e criar ordens.</p>
        </div>

        {{-- Bloco explicativo do nível "Administrador" --}}
        <div class="level-item">
            <span class="badge badge-orange">Administrador</span>
            <p>Acesso completo ao sistema.</p>
        </div>

        {{-- Dica sobre a senha --}}
        <div class="section-label" style="margin-top:24px">Dica</div>
        <p class="user-tip">Guarde a senha com segurança. Você pode alterar os dados depois.</p>
    </aside>

</div> {{-- fim do layout em duas colunas --}}

@endsection {{-- fim da seção content --}}
