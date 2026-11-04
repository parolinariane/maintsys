{{-- Herda o layout de visitante (sem menu lateral, sem autenticação) --}}
@extends('layouts.guest')

{{-- Define o título da aba do navegador --}}
@section('title', 'Entrar — MaintSys')

{{-- Inicia a seção principal de conteúdo da página de login --}}
@section('content')
{{-- Container centralizado que envolve o formulário de autenticação --}}
<div class="auth-form-wrap">

    {{-- Título de boas-vindas exibido acima do formulário --}}
    <h1 class="auth-form-title">Bem-vindo de volta</h1>
    {{-- Subtítulo com instrução para o usuário --}}
    <p class="auth-form-sub">Entre com suas credenciais para acessar o painel.</p>

    {{-- Exibe mensagem de status de sessão (ex.: "Link de redefinição enviado") --}}
    @if(session('status'))
    {{-- Bloco de alerta de sucesso para mensagens da sessão --}}
    <div class="alert alert-success">{{ session('status') }}</div>
    @endif {{-- fim da verificação de mensagem de sessão --}}

    {{-- Formulário de login enviado via POST para a rota de autenticação --}}
    <form method="POST" action="{{ route('login') }}">
        {{-- Token CSRF obrigatório para proteção da requisição --}}
        @csrf

        {{-- Grupo do campo de e-mail --}}
        <div class="form-group">
            {{-- Rótulo do campo de e-mail --}}
            <label for="email">E-mail</label>
            <div class="field">
                {{-- Ícone de envelope dentro do campo --}}
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
                {{-- Input de e-mail com foco automático e autocompletar de login --}}
                <input type="email" id="email" name="email"
                       {{-- Mantém o e-mail preenchido em caso de erro de validação --}}
                       value="{{ old('email') }}"
                       placeholder="seu@email.com"
                       required autofocus autocomplete="username">
            </div>
            {{-- Exibe a mensagem de erro de validação para o campo email --}}
            @error('email')
            <span class="form-error">{{ $message }}</span>
            @enderror {{-- fim da exibição de erro do campo email --}}
        </div>

        {{-- Grupo do campo de senha --}}
        <div class="form-group">
            {{-- Rótulo do campo de senha --}}
            <label for="password">Senha</label>
            <div class="field has-toggle">
                {{-- Ícone de cadeado dentro do campo --}}
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="11" width="16" height="10" rx="2"/><path d="M8 11V7a4 4 0 0 1 8 0v4"/></svg>
                {{-- Input de senha com autocompletar para a senha atual --}}
                <input type="password" id="password" name="password"
                       placeholder="••••••••"
                       required autocomplete="current-password">
                {{-- Botão para mostrar/ocultar a senha digitada --}}
                <button type="button" class="toggle-pass" data-target="password" aria-label="Mostrar senha">
                    <svg class="eye-on" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                    <svg class="eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.9 17.9A10.4 10.4 0 0 1 12 19c-6.4 0-10-7-10-7a18.5 18.5 0 0 1 5.1-5.9M9.9 4.2A9.1 9.1 0 0 1 12 4c6.4 0 10 7 10 7a18.5 18.5 0 0 1-2.2 3.2M14.1 14.1a3 3 0 1 1-4.2-4.2M1 1l22 22"/></svg>
                </button>
            </div>
            {{-- Exibe a mensagem de erro de validação para o campo password --}}
            @error('password')
            <span class="form-error">{{ $message }}</span>
            @enderror {{-- fim da exibição de erro do campo password --}}
        </div>

        {{-- Linha com checkbox "Lembrar-me" e link "Esqueceu a senha?" --}}
        <div class="form-row-2">
            {{-- Label clicável com o checkbox de "Lembrar-me" --}}
            <label class="remember">
                {{-- Checkbox que mantém a sessão ativa por período prolongado --}}
                <input type="checkbox" name="remember">
                Lembrar-me
            </label>
            {{-- Verifica se a rota de recuperação de senha existe no sistema --}}
            @if(Route::has('password.request'))
            {{-- Link para a tela de recuperação de senha --}}
            <a href="{{ route('password.request') }}" class="forgot">Esqueceu a senha?</a>
            @endif {{-- fim da verificação da rota de recuperação de senha --}}
        </div>

        {{-- Botão de submissão do formulário de login (mostra um spinner ao enviar) --}}
        <button type="submit" class="btn-submit">
            <span class="label">Entrar no sistema</span>
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
            <span class="spinner"></span>
        </button>
    </form>

    {{-- Verifica se a rota de registro está disponível no sistema --}}
    @if(Route::has('register'))
    {{-- Parágrafo com link alternativo para criar uma conta --}}
    <p class="auth-alt">
        {{-- Texto com link para a tela de registro --}}
        Não tem conta? <a href="{{ route('register') }}">Criar conta</a>
    </p>
    @endif {{-- fim da verificação da rota de registro --}}

</div>
@endsection {{-- fim da seção de conteúdo principal --}}
