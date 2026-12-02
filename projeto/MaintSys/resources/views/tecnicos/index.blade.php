{{--
    VIEW: tecnicos/index.blade.php
    ROTA:    GET /tecnicos  →  TecnicoController::index()
    SEÇÕES:
      Linha 16 — Cabeçalho da página + botão "Novo Técnico"
      Linha 21 — Tabela de listagem de técnicos
      Linha 36 — Loop @forelse: cada linha da tabela
      Linha 44 — Coluna telefone com formatação automática
      Linha 59 — Coluna de status (badge verde/cinza)
      Linha 65 — Coluna de ações: Ver, Editar, Deletar
      Linha 88 — Paginação
--}}
{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Técnicos" --}}
@section('title', 'Técnicos')

{{-- Preenche o breadcrumb com o texto "técnicos" --}}
@section('breadcrumb')
    <span>Técnicos</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- CABEÇALHO: título da página + botão "Novo Técnico" --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo decorativo --}}
    <div class="page-title">
        {{-- Subtítulo descritivo da seção --}}
        <small>Equipe de manutenção</small>
        {{-- Título principal da página --}}
        Técnicos
    </div>
    {{-- Botão para cadastrar um novo técnico --}}
    {{-- Link/botão para o formulário de criação (somente com permissão tecnicos.criar) --}}
    @if(auth()->user()->hasPermission('tecnicos.criar'))
    <a href="{{ route('tecnicos.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Novo técnico
    </a>
    @endif
</div> {{-- fim do page-header --}}

{{-- TABELA: lista todos os técnicos cadastrados --}}
<div class="table-wrap">
    <table>
        {{-- Cabeçalho da tabela com os nomes das colunas --}}
        <thead>
            <tr>
                <th>#</th>
                <th>Matrícula</th>
                <th>Nome</th>
                <th>Especialidade</th>
                <th>E-mail</th>
                <th>Telefone</th>
                <th style="text-align:center">O.S.</th>
                <th>Status</th>
                <th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre os técnicos paginados; exibe mensagem se a lista estiver vazia --}}
            @forelse($tecnicos as $t)
            <tr>
                {{-- ID interno do técnico, em fonte monoespaçada e cor discreta --}}
                <td class="cell-id">{{ $t->id }}</td>
                {{-- Matrícula do técnico, destacada com cor de acento --}}
                <td class="cell-code">{{ $t->matricula }}</td>
                {{-- Nome completo do técnico em negrito --}}
                <td class="cell-strong">{{ $t->nome }}</td>
                {{-- Especialidade do técnico; exibe "—" se não cadastrada --}}
                <td class="cell-muted">{{ $t->especialidade ?? '—' }}</td>
                {{-- E-mail do técnico em fonte menor e cor discreta --}}
                <td class="cell-muted">{{ $t->email }}</td>

                {{-- Formata telefone: (99) 99999-9999 ou (99) 9999-9999 --}}
                <td class="cell-muted">
                    {{-- Verifica se o telefone está preenchido antes de formatar --}}
                    @if($t->telefone)
                        @php
                            // Remove todos os caracteres não numéricos do telefone
                            $tel = preg_replace('/\D/', '', $t->telefone);
                            // Formata como celular (11 dígitos) ou fixo (10 dígitos)
                            $formatted = strlen($tel) === 11
                                ? '('.substr($tel,0,2).') '.substr($tel,2,5).'-'.substr($tel,7)
                                : (strlen($tel) === 10
                                    ? '('.substr($tel,0,2).') '.substr($tel,2,4).'-'.substr($tel,6)
                                    : $t->telefone); // mantém o valor original se não encaixar nos padrões
                        @endphp
                        {{-- Exibe o telefone já formatado --}}
                        {{ $formatted }}
                    @else
                        {{-- Exibe traço quando o técnico não tem telefone cadastrado --}}
                        —
                    @endif {{-- fim da verificação de telefone --}}
                </td>

                {{-- Quantidade de O.S. atribuídas ao técnico (withCount no controller) --}}
                <td class="cell-muted" style="text-align:center">{{ $t->ordens_count }}</td>

                {{-- Badge verde = ativo, cinza = inativo --}}
                <td>
                    {{-- Aplica classe badge-green se ativo, badge-gray se inativo --}}
                    <span class="badge {{ $t->ativo ? 'badge-green' : 'badge-gray' }}">
                        {{-- Exibe o texto correspondente ao status do técnico --}}
                        {{ $t->ativo ? 'Ativo' : 'Inativo' }}
                    </span>
                </td>

                {{-- Ações: Ver, Editar e Deletar --}}
                <td>
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão sempre visível para ver os detalhes do técnico --}}
                        <a href="{{ route('tecnicos.show', $t) }}" class="btn btn-secondary btn-icon" title="Ver detalhes">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        {{-- Link para o formulário de edição (permissão tecnicos.editar) --}}
                        @if(auth()->user()->hasPermission('tecnicos.editar'))
                        <a href="{{ route('tecnicos.edit', $t) }}" class="btn btn-secondary btn-icon" title="Editar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                        </a>
                        @endif
                        {{-- Exclusão (permissão tecnicos.deletar): DELETE via POST com spoofing de método --}}
                        @if(auth()->user()->hasPermission('tecnicos.deletar'))
                        <form method="POST" action="{{ route('tecnicos.destroy', $t) }}"
                              onsubmit="confirmDelete(this, 'Excluir o técnico {{ $t->nome }}?'); return false;">
                            {{-- Token CSRF para segurança + spoofing do método DELETE --}}
                            @csrf @method('DELETE')
                            {{-- Botão de exclusão com estilo de perigo --}}
                            <button type="submit" class="btn btn-danger btn-icon" title="Excluir">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            {{-- Fallback: exibido quando não há técnicos cadastrados --}}
            @empty
            <tr>
                {{-- Célula única cobrindo todas as colunas com mensagem de lista vazia --}}
                <td colspan="9" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8"/></svg>
                    <b>Nenhum técnico cadastrado</b>
                    Cadastre o primeiro membro da equipe técnica.
                </td>
            </tr>
            @endforelse {{-- fim do loop de técnicos --}}
        </tbody>
    </table>
    {{-- Renderiza os links de paginação gerados pelo Laravel --}}
    <div class="pagination">{{ $tecnicos->links() }}</div>
</div> {{-- fim do table-wrap --}}

@endsection {{-- fim da seção content --}}
