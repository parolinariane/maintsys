{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página --}}
@section('title', 'Nível dos Usuários')
{{-- Breadcrumb: link para o painel de acesso / nó atual --}}
@section('breadcrumb')
    {{-- Link clicável para voltar ao painel de acesso --}}
    <a href="{{ route('acesso.index') }}">Gerenciar Acesso</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual indicando a lista de usuários --}}
    <span>Usuários</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos desta tela --}}
@push('styles')
<style>
    /* Select compacto dentro da tabela */
    .role-select { height: 38px; min-width: 180px; font-size: 14px; }
    .access-note { margin-top: 20px; }
    .access-note p { color: var(--muted); font-size: 14px; line-height: 1.6; }
    .access-note strong { color: var(--text); }
</style>
@endpush

{{-- Inicia a seção principal de conteúdo da página --}}
@section('content')

{{-- Cabeçalho da página com título e botão de retorno --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo indicando o contexto de acesso e permissões --}}
        <small>Acesso e permissões</small>
        {{-- Título principal da página --}}
        Nível dos Usuários
    </div>
    {{-- Botão para voltar ao painel de acesso --}}
    <a href="{{ route('acesso.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

{{-- Container da tabela de usuários --}}
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>Nome</th><th>E-mail</th><th>Nível atual</th><th>Novo nível</th><th style="text-align:right">Ação</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre os usuários; exibe mensagem se a lista estiver vazia --}}
            @forelse($users as $user)
            <tr>
                {{-- Nome do usuário em negrito --}}
                <td class="cell-strong">{{ $user->name }}</td>
                {{-- E-mail em tom discreto --}}
                <td class="cell-muted">{{ $user->email }}</td>
                {{-- Badge do nível atual: laranja para admin, azul para usuário --}}
                <td>
                    <span class="badge {{ $user->role === 'admin' ? 'badge-orange' : 'badge-blue' }}">
                        {{ $user->role === 'admin' ? 'Administrador' : 'Usuário' }}
                    </span>
                </td>
                {{-- Select com o novo nível; lido por alterarUsuario() pelo id --}}
                <td>
                    <select id="role-{{ $user->id }}" class="form-control role-select">
                        <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Administrador</option>
                        <option value="usuario" {{ $user->role === 'usuario' ? 'selected' : '' }}>Usuário</option>
                    </select>
                </td>
                <td>
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão que envia a troca de nível via AJAX --}}
                        <button type="button" class="btn btn-secondary btn-sm" onclick="alterarUsuario({{ $user->id }}, @js($user->name))">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>
                            Alterar
                        </button>
                    </div>
                </td>
            </tr>
            {{-- Fallback: exibido quando não há usuários --}}
            @empty
            <tr>
                <td colspan="5" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <b>Nenhum usuário encontrado</b>
                    Cadastre usuários para definir o nível de acesso de cada um.
                </td>
            </tr>
            @endforelse {{-- fim do loop de usuários --}}
        </tbody>
    </table>
</div> {{-- fim do table-wrap --}}

{{-- Aviso sobre o efeito da troca de nível --}}
<section class="card access-note">
    <div class="section-label">Aviso</div>
    <p>
        Usuários com nível <strong>Administrador</strong> terão acesso às mesmas permissões configuradas para o nível "Administrador".
        Usuários com nível <strong>Usuário</strong> terão acesso apenas às permissões do nível "Usuário".
        Ao mudar o nível, as permissões individuais do usuário são descartadas.
    </p>
</section>

@push('scripts')
<script>
// Envia a troca de nível de um usuário via AJAX (PATCH) e recarrega a página
function alterarUsuario(userId, userName) {
    const selectElement = document.getElementById('role-' + userId);
    const newRole = selectElement.value;

    if (!confirm(`Alterar nível de "${userName}" para "${newRole === 'admin' ? 'Administrador' : 'Usuário'}"?`)) {
        return;
    }

    fetch(`{{ url('/acesso/usuario') }}/${userId}`, {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({ role: newRole })
    })
    .then(response => response.json())
    .then(data => {
        if (data.message) {
            alert(data.message);
            location.reload();
        } else if (data.error) {
            alert('Erro: ' + data.error);
        }
    })
    .catch(error => {
        console.error('Erro:', error);
        alert('Erro ao alterar usuário');
    });
}
</script>
@endpush

@endsection {{-- fim da seção de conteúdo principal --}}
