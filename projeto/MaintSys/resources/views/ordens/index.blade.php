{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Ordens de Serviço" --}}
@section('title', 'Ordens de Serviço')

{{-- Preenche o breadcrumb com o texto "Ordens de Serviço" --}}
@section('breadcrumb')
    <span>Ordens de Serviço</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com título e botões de ação --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo descritivo --}}
    <div class="page-title">
        {{-- Subtítulo indicando o contexto de gestão de O.S. --}}
        <small>Gestão de O.S.</small>
        {{-- Título principal da página --}}
        Ordens de Serviço
    </div>
    {{-- GRUPO DE BOTÕES: IMPRIMIR / EXPORTAR / CRIAR
         - Botão Imprimir: abre caixa de diálogo de impressão (window.print)
         - Botão Exportar CSV: faz download do arquivo
         - Botão Nova O.S.: cria nova ordem (visível só com permissão)
         A classe btn-export-group esconde o grupo na impressão --}}
    <div class="page-actions btn-export-group">
        {{-- Botão que aciona a impressão nativa do navegador via JavaScript --}}
        <button type="button" onclick="window.print()" class="btn btn-secondary" title="Imprimir lista">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Imprimir
        </button>
        {{-- Link para exportar a listagem atual de ordens no formato CSV --}}
        <a href="{{ route('ordens.exportar') }}" class="btn btn-secondary" title="Exportar para CSV">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            Exportar CSV
        </a>
        {{-- Verifica se o usuário logado tem permissão para criar ordens --}}
        @if(auth()->user()->hasPermission('ordens.criar'))
        {{-- Botão exibido apenas para quem tem permissão de criar ordens --}}
        <a href="{{ route('ordens.create') }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova O.S.
        </a>
        @endif {{-- fim da verificação de permissão para criar --}}
    </div>
</div> {{-- fim do page-header --}}

{{-- Cards de estatísticas rápidas por status/prioridade das ordens --}}
<div class="stats-grid">
    {{-- Card azul: ordens com status "aberta" --}}
    <div class="stat-card blue"><div class="stat-label">Abertas</div><div class="stat-value">{{ $stats['abertas'] }}</div></div>
    {{-- Card amarelo: ordens em andamento --}}
    <div class="stat-card yellow"><div class="stat-label">Em andamento</div><div class="stat-value">{{ $stats['em_andamento'] }}</div></div>
    {{-- Card verde: ordens concluídas --}}
    <div class="stat-card green"><div class="stat-label">Concluídas</div><div class="stat-value">{{ $stats['concluidas'] }}</div></div>
    {{-- Card vermelho: ordens de prioridade crítica ainda ativas --}}
    <div class="stat-card red"><div class="stat-label">Críticas ativas</div><div class="stat-value">{{ $stats['criticas'] }}</div></div>
</div> {{-- fim da stats-grid --}}

{{-- Container da tabela de listagem de ordens de serviço --}}
<div class="table-wrap">
    <table>
        {{-- Cabeçalho da tabela com nomes das colunas --}}
        <thead>
            <tr>
                <th>Número</th><th>Tipo</th><th>Máquina</th><th>Técnico</th>
                <th>Prioridade</th><th>Status</th><th>Abertura</th><th>Prevista</th>
                <th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre as ordens paginadas; exibe mensagem se a lista estiver vazia --}}
            @forelse($ordens as $os)
            <tr>
                {{-- Número identificador da O.S. com destaque de cor de acento --}}
                <td class="cell-code">{{ $os->numero }}</td>
                {{-- Badge de tipo: laranja para corretiva, azul para preventiva --}}
                <td>
                    <span class="badge {{ $os->tipo === 'corretiva' ? 'badge-orange' : 'badge-blue' }}">{{ $os->tipo_label }}</span>
                </td>
                {{-- Modelo da máquina vinculada em negrito; "—" se não houver --}}
                <td class="cell-strong">{{ $os->maquina->modelo ?? '—' }}</td>
                {{-- Nome do técnico responsável; "—" se não houver --}}
                <td class="cell-muted">{{ $os->tecnico->nome ?? '—' }}</td>
                <td>
                    {{-- Define a cor do badge de prioridade --}}
                    @php $pc = match($os->prioridade){
                        'critica' => 'red',    // vermelho = emergência
                        'alta'    => 'orange', // laranja = urgente
                        'media'   => 'yellow', // amarelo = normal
                        default   => 'gray'    // cinza = baixa
                    }; @endphp
                    <span class="badge badge-{{ $pc }}">{{ $os->prioridade_label }}</span>
                </td>
                <td>
                    {{-- Define a cor do badge de status --}}
                    @php $sc = match($os->status){
                        'aberta'       => 'blue',   // azul = aguardando início
                        'em_andamento' => 'yellow', // amarelo = em execução
                        'concluida'    => 'green',  // verde = finalizada
                        default        => 'gray'    // cinza = cancelada ou desconhecida
                    }; @endphp
                    <span class="badge badge-{{ $sc }}">{{ $os->status_label }}</span>
                </td>
                {{-- Data de abertura no formato DD/MM/AAAA --}}
                <td class="cell-muted">{{ $os->data_abertura->format('d/m/Y') }}</td>
                {{-- Data prevista de conclusão; "—" se não informada --}}
                <td class="cell-muted">{{ $os->data_prevista ? $os->data_prevista->format('d/m/Y') : '—' }}</td>
                <td>
                    {{-- Container de botões de ação da linha --}}
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão para ver os detalhes da O.S. --}}
                        <a href="{{ route('ordens.show', $os) }}" class="btn btn-secondary btn-icon" title="Ver detalhes">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        {{-- Verifica se o usuário tem permissão para editar ordens --}}
                        @if(auth()->user()->hasPermission('ordens.editar'))
                        {{-- Link para o formulário de edição da O.S. --}}
                        <a href="{{ route('ordens.edit', $os) }}" class="btn btn-secondary btn-icon" title="Editar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                        </a>
                        @endif {{-- fim da verificação de permissão para editar --}}
                        {{-- Verifica se o usuário tem permissão para deletar ordens --}}
                        @if(auth()->user()->hasPermission('ordens.deletar'))
                        {{-- Formulário POST com spoofing de método DELETE para excluir a O.S. --}}
                        <form method="POST" action="{{ route('ordens.destroy', $os) }}"
                              onsubmit="confirmDelete(this, 'Excluir a O.S. {{ $os->numero }}?'); return false;">
                            {{-- Token CSRF para segurança + spoofing do método DELETE --}}
                            @csrf @method('DELETE')
                            {{-- Botão de exclusão com estilo de perigo --}}
                            <button type="submit" class="btn btn-danger btn-icon" title="Excluir">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M8 6V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2m3 0v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6"/></svg>
                            </button>
                        </form>
                        @endif {{-- fim da verificação de permissão para deletar --}}
                    </div>
                </td>
            </tr>
            {{-- Fallback: exibido quando não há ordens de serviço --}}
            @empty
            <tr>
                {{-- Célula única cobrindo todas as colunas com mensagem de lista vazia --}}
                <td colspan="9" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg>
                    <b>Nenhuma ordem de serviço</b>
                    Abra a primeira O.S. para registrar uma manutenção.
                </td>
            </tr>
            @endforelse {{-- fim do loop de ordens --}}
        </tbody>
    </table>
    {{-- Renderiza os links de paginação gerados pelo Laravel --}}
    <div class="pagination">{{ $ordens->links() }}</div>
</div> {{-- fim do table-wrap --}}

@endsection {{-- fim da seção content --}}
