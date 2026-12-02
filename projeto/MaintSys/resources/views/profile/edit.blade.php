{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Meu Perfil" --}}
@section('title', 'Meu Perfil')
{{-- Preenche o breadcrumb com o texto "Meu Perfil" --}}
@section('breadcrumb')
    <span>Meu Perfil</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da página de perfil --}}
@push('styles')
<style>
    /* Grade principal: notificações + dados à esquerda, segurança à direita */
    .profile-grid { display: grid; grid-template-columns: minmax(0, 1.2fr) minmax(320px, .8fr); gap: 20px; align-items: start; }
    .profile-col { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
    .profile-card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 18px; }
    .profile-card-head .section-label { margin-bottom: 4px; }
    .profile-card-title { font-size: 18px; font-weight: 700; letter-spacing: -.3px; }

    /* Lista de notificações */
    .notif-list { display: flex; flex-direction: column; gap: 10px; }
    .notif-item { padding: 14px 16px; border: 1px solid var(--border); border-left: 3px solid var(--border-hi); border-radius: 14px; background: var(--surface); }
    .notif-item.is-unread { border-color: color-mix(in srgb, var(--red) 35%, transparent); border-left-color: var(--red); background: var(--red-soft); }
    .notif-top { display: flex; justify-content: space-between; align-items: flex-start; gap: 12px; }
    .notif-title { font-size: 15px; font-weight: 600; }
    .notif-text { color: var(--muted); font-size: 14px; margin-top: 2px; }
    .notif-tags { display: flex; flex-wrap: wrap; gap: 8px; margin-top: 12px; }
    .notif-foot { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 12px; }
    .notif-date { font-family: var(--mono); font-size: 12px; color: var(--muted); }
    .notif-empty { border: 1px dashed var(--border-hi); border-radius: 14px; }

    /* Mensagem "Salvo." ao lado do botão */
    .form-saved { font-size: 13px; font-weight: 600; color: var(--green); }
    .profile-card .form-actions { align-items: center; }

    /* Zona de perigo (excluir conta) */
    .profile-danger { border-color: rgba(220,38,38,.25); }
    .profile-danger .section-label { color: var(--red-badge); }
    .profile-danger p { color: var(--muted); font-size: 14px; line-height: 1.6; margin-bottom: 16px; }

    @media (max-width: 900px) {
        .profile-grid { grid-template-columns: 1fr; }
    }
    @media (max-width: 640px) {
        .profile-grid .form-row { grid-template-columns: 1fr; gap: 0; }
        .profile-card-head { flex-wrap: wrap; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com título e botão de retorno --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo indicando o contexto da página --}}
        <small>Conta e notificações</small>
        {{-- Título principal da página --}}
        Meu Perfil
    </div>
    {{-- Botão para voltar ao dashboard --}}
    <a href="{{ route('dashboard') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

<div class="profile-grid">

    {{-- COLUNA ESQUERDA: notificações e dados do perfil --}}
    <div class="profile-col">

        {{-- Card de notificações (O.S. atribuídas) --}}
        <section class="card profile-card">
            <div class="profile-card-head">
                <div>
                    <div class="section-label">Notificações</div>
                    <div class="profile-card-title">Ordens atribuídas</div>
                </div>

                {{-- Botão para marcar todas como lidas, só quando há não lidas --}}
                @if($unreadNotificationsCount > 0)
                    <form method="POST" action="{{ route('profile.notifications.read') }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Marcar como lidas</button>
                    </form>
                @endif
            </div>

            @if (session('status') === 'notifications-read')
                <div class="alert alert-success">Notificações marcadas como lidas.</div>
            @endif

            <div class="notif-list">
                @forelse($notifications as $notification)
                    @php
                        // Dados gravados pela notificação e indicador de não lida
                        $data = $notification->data;
                        $isUnread = is_null($notification->read_at);
                    @endphp

                    <div class="notif-item {{ $isUnread ? 'is-unread' : '' }}">
                        <div class="notif-top">
                            <div>
                                <div class="notif-title">{{ $data['titulo'] ?? 'Notificação' }}</div>
                                <div class="notif-text">{{ $data['mensagem'] ?? '' }}</div>
                            </div>

                            {{-- Badge de status: "Nova" (vermelho) ou "Lida" (cinza) --}}
                            @if($isUnread)
                                <span class="badge badge-red">Nova</span>
                            @else
                                <span class="badge badge-gray">Lida</span>
                            @endif
                        </div>

                        {{-- Etiquetas com os dados da O.S. --}}
                        <div class="notif-tags">
                            @if(!empty($data['numero']))
                                <span class="badge badge-blue">{{ $data['numero'] }}</span>
                            @endif
                            @if(!empty($data['maquina']))
                                <span class="badge badge-gray">{{ $data['maquina'] }}</span>
                            @endif
                            @if(!empty($data['prioridade']))
                                <span class="badge badge-orange">{{ ['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta', 'critica' => 'Crítica'][$data['prioridade']] ?? ucfirst($data['prioridade']) }}</span>
                            @endif
                            @if(!empty($data['data_prevista']))
                                <span class="badge badge-gray">Prevista {{ \Illuminate\Support\Carbon::parse($data['data_prevista'])->format('d/m/Y') }}</span>
                            @endif
                        </div>

                        <div class="notif-foot">
                            <span class="notif-date">{{ $notification->created_at?->format('d/m/Y H:i') }}</span>

                            {{-- Link para a O.S., só para quem pode visualizar ordens --}}
                            @if(!empty($data['url']) && auth()->user()->hasPermission('ordens.visualizar'))
                                <a href="{{ $data['url'] }}" class="btn btn-primary btn-sm">Abrir O.S.</a>
                            @endif
                        </div>
                    </div>
                @empty
                    {{-- Estado vazio: nenhuma notificação --}}
                    <div class="empty-state notif-empty">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg>
                        <b>Nenhuma notificação</b>
                        Você ainda não recebeu notificações.
                    </div>
                @endforelse
            </div>
        </section>

        {{-- Card de dados do perfil (nome e e-mail) --}}
        <section class="card profile-card">
            <div class="section-label">Dados do perfil</div>

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PATCH')

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Nome</label>
                        <input id="name" name="name" type="text" class="form-control" value="{{ old('name', $user->name) }}" required autocomplete="name">
                        @error('name')<div class="form-error">{{ $message }}</div>@enderror
                    </div>

                    <div class="form-group">
                        <label for="email">E-mail</label>
                        <input id="email" name="email" type="email" class="form-control" value="{{ old('email', $user->email) }}" required autocomplete="username">
                        @error('email')<div class="form-error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Salvar perfil</button>
                    @if (session('status') === 'profile-updated')
                        <span class="form-saved">Salvo.</span>
                    @endif
                </div>
            </form>
        </section>
    </div> {{-- fim da coluna esquerda --}}

    {{-- COLUNA DIREITA: segurança e exclusão de conta --}}
    <div class="profile-col">

        {{-- Card de troca de senha (rota do Breeze: password.update, error bag "updatePassword") --}}
        <section class="card profile-card">
            <div class="section-label">Segurança</div>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                @method('PUT')

                <div class="form-group">
                    <label for="update_password_current_password">Senha atual</label>
                    <input id="update_password_current_password" name="current_password" type="password" class="form-control" autocomplete="current-password">
                    @foreach($errors->updatePassword->get('current_password') as $message)
                        <div class="form-error">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="form-group">
                    <label for="update_password_password">Nova senha</label>
                    <input id="update_password_password" name="password" type="password" class="form-control" autocomplete="new-password">
                    @foreach($errors->updatePassword->get('password') as $message)
                        <div class="form-error">{{ $message }}</div>
                    @endforeach
                </div>

                <div class="form-group">
                    <label for="update_password_password_confirmation">Confirmar senha</label>
                    <input id="update_password_password_confirmation" name="password_confirmation" type="password" class="form-control" autocomplete="new-password">
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Atualizar senha</button>
                    @if (session('status') === 'password-updated')
                        <span class="form-saved">Senha atualizada.</span>
                    @endif
                </div>
            </form>
        </section>

        {{-- Zona de perigo: exclusão da própria conta (confirmada pelo modal do layout) --}}
        <section class="card profile-card profile-danger">
            <div class="section-label">Excluir conta</div>
            <p>Esta ação remove sua conta de acesso. Use apenas se tiver certeza.</p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="confirmDelete(this, 'Excluir sua conta?'); return false;">
                @csrf
                @method('DELETE')

                <div class="form-group">
                    <label for="delete_password">Senha</label>
                    <input id="delete_password" name="password" type="password" class="form-control" autocomplete="current-password">
                    @foreach($errors->userDeletion->get('password') as $message)
                        <div class="form-error">{{ $message }}</div>
                    @endforeach
                </div>

                <button type="submit" class="btn btn-danger">Excluir minha conta</button>
            </form>
        </section>
    </div> {{-- fim da coluna direita --}}

</div> {{-- fim da profile-grid --}}

@endsection {{-- fim da seção content --}}
