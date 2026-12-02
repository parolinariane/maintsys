{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Gerenciar Acesso" --}}
@section('title', 'Gerenciar Acesso')

{{-- Preenche o breadcrumb com o texto "Gerenciar Acesso" --}}
@section('breadcrumb')
    <span>Gerenciar Acesso</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos do painel de acesso (abas, lista de usuários, grade de permissões) --}}
@push('styles')
<style>
    /* Abas "Por usuário" / "Por nível" */
    .access-tabs { display: inline-flex; gap: 4px; padding: 4px; margin-bottom: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: 999px; }
    .access-tab { display: inline-flex; align-items: center; gap: 8px; padding: 9px 18px; border: 0; border-radius: 999px; background: transparent; color: var(--muted); font: 600 14px var(--sans); cursor: pointer; transition: background .2s, color .2s; }
    .access-tab svg { width: 16px; height: 16px; }
    .access-tab:hover { color: var(--text); }
    .access-tab.active { background: var(--red); color: #fff; }

    /* Aba por usuário: lista à esquerda, permissões à direita */
    .access-layout { display: grid; grid-template-columns: 280px minmax(0, 1fr); gap: 20px; align-items: start; }
    .access-list { padding: 0; overflow: hidden; }
    .access-list-head { display: flex; align-items: center; justify-content: space-between; padding: 16px 18px 6px; }
    .access-list-head .section-label { margin: 0; }
    .access-list-body { max-height: 600px; overflow-y: auto; padding: 6px 8px 8px; }
    .access-user { width: 100%; display: flex; align-items: center; gap: 10px; padding: 10px 12px; border: 0; border-radius: 12px; background: transparent; color: var(--text); font: 500 14px var(--sans); text-align: left; cursor: pointer; transition: background .2s, color .2s; }
    .access-user:hover { background: var(--red-soft); }
    .access-user.active { background: var(--red-soft); color: var(--red); font-weight: 600; }
    .access-user-name { flex: 1; min-width: 0; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
    .perm-dot { width: 8px; height: 8px; border-radius: 50%; flex-shrink: 0; background: var(--border-hi); }
    .perm-dot.is-individual { background: var(--orange); }

    .access-panel-head { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; margin-bottom: 22px; }
    .access-panel-head h2 { font-size: 22px; font-weight: 700; letter-spacing: -.5px; }
    .access-empty { padding: 0; }
    .access-empty .empty-state { display: block; }

    /* Módulos de permissão (usados nas duas abas) */
    .perm-module { padding-bottom: 18px; margin-bottom: 18px; border-bottom: 1px solid var(--border); }
    .perm-module-title { font-size: 14px; font-weight: 600; margin-bottom: 12px; }
    .perm-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 10px 18px; }
    .perm-list .form-check { align-items: flex-start; line-height: 1.4; }
    .perm-list .form-check input { margin-top: -1px; flex-shrink: 0; }

    /* Aba por nível: um card por nível */
    .role-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 20px; }
    .role-card-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 20px; }
    .role-card-head h2 { font-size: 18px; font-weight: 700; letter-spacing: -.3px; }
    .role-grid .perm-list { grid-template-columns: 1fr; }

    /* Garante que [hidden] vença o display de classes como .alert */
    #section-users[hidden], #section-roles[hidden], .access-layout [hidden], .access-status[hidden] { display: none !important; }
    .access-status { margin: 0 0 4px; }
    .access-note { margin-top: 20px; }
    .access-note p { color: var(--muted); font-size: 14px; line-height: 1.6; }
    .access-note strong { color: var(--text); }

    @media (max-width: 900px) {
        .access-layout { grid-template-columns: 1fr; }
        .access-list-body { max-height: 280px; }
    }
    @media (max-width: 640px) {
        .access-tabs { display: flex; }
        .access-tab { flex: 1; justify-content: center; padding: 9px 10px; }
        .role-grid { grid-template-columns: 1fr; }
        .perm-list { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Inicia a seção principal de conteúdo da página --}}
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

{{-- Cabeçalho da página com título e atalho para a troca de nível dos usuários --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo indicando o contexto de acesso e permissões --}}
        <small>Acesso e permissões</small>
        {{-- Título principal da página --}}
        Gerenciar Acesso
    </div>
    {{-- Atalho para a tela de troca de nível (rota protegida pela mesma permissão desta página) --}}
    <a href="{{ route('acesso.usuarios') }}" class="btn btn-secondary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        Nível dos usuários
    </a>
</div> {{-- fim do page-header --}}

{{-- Seletor de abas: configurar por usuário ou por nível --}}
<div class="access-tabs" role="tablist">
    <button type="button" id="tab-users" class="access-tab active" onclick="switchTab('users')" role="tab">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/></svg>
        Por usuário
    </button>
    <button type="button" id="tab-roles" class="access-tab" onclick="switchTab('roles')" role="tab">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
        Por nível
    </button>
</div>

{{-- ABA: GERENCIAR POR USUÁRIO --}}
<div id="section-users">
    <div class="access-layout">

        {{-- Lista de usuários (bolinha laranja = permissões individuais) --}}
        <section class="card access-list">
            <div class="access-list-head">
                <div class="section-label">Usuários</div>
                <span class="cell-id">{{ $users->count() }}</span>
            </div>
            <div class="access-list-body">
                @forelse($users as $user)
                    <button type="button"
                            class="access-user"
                            id="user-btn-{{ $user->id }}"
                            data-user-id="{{ $user->id }}"
                            data-user-name="{{ $user->name }}"
                            data-user-role="{{ $user->role }}"
                            onclick="selectUser(this.dataset.userId, this.dataset.userName)">
                        <span class="access-user-name">{{ $user->name }}</span>
                        <span class="perm-dot {{ $userHasIndividual[$user->id] ? 'is-individual' : '' }}"
                              title="{{ $userHasIndividual[$user->id] ? 'Permissões individuais configuradas' : 'Usando permissões do nível' }}"></span>
                    </button>
                @empty
                    <p class="cell-muted" style="padding:10px 12px;font-size:14px">Nenhum usuário cadastrado.</p>
                @endforelse
            </div>
        </section>

        {{-- Permissões do usuário selecionado (montadas via JavaScript) --}}
        <section class="card" id="user-permissions-container" hidden>
            <div class="section-label">Permissões de</div>
            <div class="access-panel-head">
                <h2 id="selected-user-name"></h2>
                <span id="perm-source-badge" class="badge" hidden></span>
            </div>

            {{-- Checkboxes agrupados por módulo, preenchidos por selectUser() --}}
            <div id="user-permissions-form"></div>

            {{-- Mensagem de retorno do salvamento --}}
            <div id="save-status" class="alert access-status" hidden></div>

            <div class="form-actions">
                <button type="button" id="user-save-btn" class="btn btn-primary" onclick="saveUserPermissions()">Salvar permissões</button>
                <button type="button" id="user-reset-btn" class="btn btn-secondary" onclick="resetToRole()"
                        title="Remove a configuração individual e volta a usar as permissões do nível">Voltar ao padrão do nível</button>
                <button type="button" class="btn btn-secondary" onclick="closeUserPermissions()">Fechar</button>
            </div>
        </section>

        {{-- Instrução exibida quando nenhum usuário está selecionado --}}
        <section class="card access-empty" id="user-empty-state">
            <div class="empty-state">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="4"/><path d="M4 21v-1a6 6 0 0 1 6-6h4a6 6 0 0 1 6 6v1"/></svg>
                <b>Selecione um usuário</b>
                Clique em um usuário da lista para ver e editar suas permissões.
            </div>
        </section>

    </div>
</div> {{-- fim da aba por usuário --}}

{{-- ABA: GERENCIAR POR NÍVEL --}}
<div id="section-roles" hidden>
    <div class="role-grid">
        @foreach(['admin' => 'Administrador', 'usuario' => 'Usuário'] as $roleKey => $roleLabel)
            <section class="card">
                <div class="role-card-head">
                    <h2>{{ $roleLabel }}</h2>
                    <span class="badge {{ $roleKey === 'admin' ? 'badge-orange' : 'badge-blue' }}">{{ $roleKey }}</span>
                </div>

                {{-- Formulário sem action: o envio é feito via fetch em saveRolePermissions() --}}
                <form id="form-{{ $roleKey }}">
                    @csrf
                    @foreach($permissions as $modulo => $perms)
                        <div class="perm-module">
                            <div class="perm-module-title">{{ $modulosLabel[$modulo] ?? ucfirst($modulo) }}</div>
                            <div class="perm-list">
                                @foreach($perms as $permission)
                                    <label class="form-check">
                                        <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                                               {{ in_array($permission->id, $rolePermissions[$roleKey] ?? []) ? 'checked' : '' }}>
                                        {{ $permission->descricao }}
                                    </label>
                                @endforeach
                            </div>
                        </div>
                    @endforeach

                    {{-- Mensagem de retorno do salvamento deste nível --}}
                    <div id="role-status-{{ $roleKey }}" class="alert access-status" hidden></div>

                    <div class="form-actions" style="border-top:0;padding-top:4px">
                        <button type="button" class="btn btn-primary" onclick="saveRolePermissions('{{ $roleKey }}', this)">Salvar nível</button>
                    </div>
                </form>
            </section>
        @endforeach
    </div>

    {{-- Aviso sobre o alcance das permissões por nível --}}
    <section class="card access-note">
        <div class="section-label">Nível de acesso</div>
        <p>Permissões configuradas aqui aplicam-se a <strong>todos os usuários</strong> daquele nível, a menos que você customize permissões individuais.</p>
    </section>
</div> {{-- fim da aba por nível --}}

@push('scripts')
<script>
// Usuário atualmente selecionado na aba "Por usuário"
let currentUserId = null;

// Dados vindos do controller (mutáveis para refletir o que foi salvo sem recarregar)
const permissionsByModule = @json($permissions);
const userPerms           = @json($userPermissions);
const hasIndividual       = @json($userHasIndividual);
const rolePerms           = @json($rolePermissions);
const moduleLabels        = @json($modulosLabel);

// URLs das rotas AJAX (o ID é substituído no momento da chamada)
@php
    $urlUserPerms = route('acesso.updateUserPermissions', ['user' => '__ID__']);
    $urlRole = route('acesso.updateRole', ['role' => '__ROLE__']);
@endphp
const urlUserPerms = @json($urlUserPerms);
const urlRole      = @json($urlRole);

// Alterna entre as abas "Por usuário" e "Por nível"
function switchTab(tab) {
    document.getElementById('section-users').hidden = tab !== 'users';
    document.getElementById('section-roles').hidden = tab !== 'roles';
    document.getElementById('tab-users').classList.toggle('active', tab === 'users');
    document.getElementById('tab-roles').classList.toggle('active', tab === 'roles');
}

// Atualiza o badge de origem das permissões e a bolinha do usuário na lista
function setSource(userId, individual) {
    hasIndividual[userId] = individual;
    const badge = document.getElementById('perm-source-badge');
    badge.hidden = false;
    badge.className = 'badge ' + (individual ? 'badge-orange' : 'badge-gray');
    badge.textContent = individual ? 'Individual' : 'Herdado do nível';
    const dot = document.querySelector(`#user-btn-${userId} .perm-dot`);
    if (dot) {
        dot.classList.toggle('is-individual', individual);
        dot.title = individual ? 'Permissões individuais configuradas' : 'Usando permissões do nível';
    }
}

// Seleciona um usuário e monta o formulário com suas permissões efetivas
function selectUser(userId, userName) {
    currentUserId = userId;

    // Atualiza a seleção visual na lista
    document.querySelectorAll('.access-user').forEach(btn => btn.classList.remove('active'));
    document.getElementById(`user-btn-${userId}`).classList.add('active');

    document.getElementById('selected-user-name').textContent = userName;
    document.getElementById('user-empty-state').hidden = true;
    document.getElementById('user-permissions-container').hidden = false;
    document.getElementById('save-status').hidden = true;

    setSource(userId, !!hasIndividual[userId]);

    // Constrói os checkboxes agrupados por módulo
    const container = document.getElementById('user-permissions-form');
    container.innerHTML = '';
    const currentUserPerms = (userPerms[userId] || []).map(Number);

    Object.entries(permissionsByModule).forEach(([modulo, perms]) => {
        const section = document.createElement('div');
        section.className = 'perm-module';

        const title = document.createElement('div');
        title.className = 'perm-module-title';
        title.textContent = moduleLabels[modulo] || (modulo.charAt(0).toUpperCase() + modulo.slice(1));
        section.appendChild(title);

        const list = document.createElement('div');
        list.className = 'perm-list';

        perms.forEach(perm => {
            const label = document.createElement('label');
            label.className = 'form-check';

            const checkbox = document.createElement('input');
            checkbox.type = 'checkbox';
            checkbox.className = 'user-perm-checkbox';
            checkbox.dataset.permId = perm.id;
            checkbox.checked = currentUserPerms.includes(Number(perm.id));

            label.appendChild(checkbox);
            label.appendChild(document.createTextNode(perm.descricao));
            list.appendChild(label);
        });

        section.appendChild(list);
        container.appendChild(section);
    });
}

// Fecha o painel e volta ao estado "selecione um usuário"
function closeUserPermissions() {
    document.getElementById('user-permissions-container').hidden = true;
    document.getElementById('save-status').hidden = true;
    document.getElementById('user-empty-state').hidden = false;
    document.querySelectorAll('.access-user').forEach(btn => btn.classList.remove('active'));
    currentUserId = null;
}

// Mostra uma mensagem de sucesso/erro dentro de um elemento .alert
function showStatus(message, isError = false, el = document.getElementById('save-status')) {
    el.textContent = message;
    el.className = 'alert access-status ' + (isError ? 'alert-error' : 'alert-success');
    el.hidden = false;
}

// Envia uma requisição JSON com o token CSRF do layout
function postJson(url, body) {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
    return fetch(url, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Content-Type': 'application/json',
            'Accept': 'application/json'
        },
        body: JSON.stringify(body)
    }).then(response => {
        if (!response.ok) {
            throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
    });
}

// Salva as permissões individuais do usuário selecionado
function saveUserPermissions() {
    if (!currentUserId) {
        showStatus('Nenhum usuário selecionado.', true);
        return;
    }

    const btn = document.getElementById('user-save-btn');
    const originalText = btn.textContent;
    btn.textContent = 'Salvando...';
    btn.disabled = true;

    // Coleta os checkboxes marcados
    const permissions = Array.from(document.querySelectorAll('.user-perm-checkbox:checked')).map(cb => cb.dataset.permId);
    const userId = currentUserId;

    postJson(urlUserPerms.replace('__ID__', userId), { permissions: permissions })
        .then(data => {
            if (data.message) {
                showStatus(data.message);
                userPerms[userId] = permissions.map(Number);
                setSource(userId, true);
            } else if (data.error) {
                showStatus(data.error, true);
            }
        })
        .catch(error => {
            console.error('Erro completo:', error);
            showStatus('Erro ao salvar: ' + error.message, true);
        })
        .finally(() => {
            btn.textContent = originalText;
            btn.disabled = false;
        });
}

// Remove a configuração individual e volta a herdar as permissões do nível
function resetToRole() {
    if (!currentUserId) return;

    if (!confirm('Remover configuração individual e voltar a usar as permissões do nível?')) return;

    const btn = document.getElementById('user-reset-btn');
    const originalText = btn.textContent;
    btn.textContent = 'Aguarde...';
    btn.disabled = true;

    const userId = currentUserId;
    const userBtn = document.getElementById(`user-btn-${userId}`);

    postJson(urlUserPerms.replace('__ID__', userId), { inherit: true })
        .then(data => {
            if (data.message) {
                // Passa a usar as permissões do nível e redesenha os checkboxes
                userPerms[userId] = (rolePerms[userBtn.dataset.userRole] || []).map(Number);
                hasIndividual[userId] = false;
                selectUser(userId, userBtn.dataset.userName);
                showStatus('Configuração individual removida. Usando permissões do nível.');
            } else if (data.error) {
                showStatus(data.error, true);
            }
        })
        .catch(error => {
            showStatus('Erro: ' + error.message, true);
        })
        .finally(() => {
            btn.textContent = originalText;
            btn.disabled = false;
        });
}

// Salva as permissões de um nível (admin/usuario)
function saveRolePermissions(role, btn) {
    const form = document.getElementById(`form-${role}`);
    const permissions = new FormData(form).getAll('permissions[]');
    const statusEl = document.getElementById(`role-status-${role}`);

    const originalText = btn.textContent;
    btn.textContent = 'Salvando...';
    btn.disabled = true;

    postJson(urlRole.replace('__ROLE__', role), { permissions: permissions })
        .then(data => {
            if (data.message) {
                showStatus(data.message, false, statusEl);
                // Usuários que herdam deste nível passam a ter as novas permissões
                rolePerms[role] = permissions.map(Number);
                document.querySelectorAll(`.access-user[data-user-role="${role}"]`).forEach(b => {
                    if (!hasIndividual[b.dataset.userId]) userPerms[b.dataset.userId] = rolePerms[role];
                });
            } else if (data.error) {
                showStatus(data.error, true, statusEl);
            }
        })
        .catch(error => {
            console.error('Erro completo:', error);
            showStatus('Erro ao salvar: ' + error.message, true, statusEl);
        })
        .finally(() => {
            btn.textContent = originalText;
            btn.disabled = false;
        });
}
</script>
@endpush

@endsection {{-- fim da seção de conteúdo principal --}}
