{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Máquinas" --}}
@section('title', 'Máquinas')

{{-- Preenche o breadcrumb com o texto "máquinas" --}}
@section('breadcrumb')
    <span>Máquinas</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com título e botão de criação --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo descritivo --}}
    <div class="page-title">
        {{-- Subtítulo indicando o contexto de inventário --}}
        <small>Inventário de equipamentos</small>
        {{-- Título principal da página --}}
        Máquinas
    </div>
    {{-- Link para o formulário de cadastro (somente com permissão maquinas.criar) --}}
    @if(auth()->user()->hasPermission('maquinas.criar'))
    <a href="{{ route('maquinas.create') }}" class="btn btn-primary">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
        Nova máquina
    </a>
    @endif
</div> {{-- fim do page-header --}}

{{-- Cards de estatísticas rápidas de status das máquinas --}}
<div class="stats-grid">
    {{-- Card: total geral de máquinas cadastradas no sistema --}}
    <div class="stat-card"><div class="stat-label">Total</div><div class="stat-value">{{ $stats['total'] }}</div></div>
    {{-- Card verde: máquinas com status "operacional" --}}
    <div class="stat-card green"><div class="stat-label">Operacionais</div><div class="stat-value">{{ $stats['operacional'] }}</div></div>
    {{-- Card amarelo: máquinas em processo de manutenção --}}
    <div class="stat-card yellow"><div class="stat-label">Em manutenção</div><div class="stat-value">{{ $stats['em_manutencao'] }}</div></div>
    {{-- Card vermelho: máquinas em parada crítica (urgente) --}}
    <div class="stat-card red"><div class="stat-label">Parada crítica</div><div class="stat-value">{{ $stats['parada_critica'] }}</div></div>
</div> {{-- fim da stats-grid --}}

{{-- Container da tabela de listagem de máquinas --}}
<div class="table-wrap">
    <table>
        {{-- Cabeçalho da tabela com nomes das colunas --}}
        <thead>
            <tr>
                <th>#</th><th>Nº Série</th><th>Modelo</th><th>Fabricante</th>
                <th>Localização</th><th>Cadastro</th><th>Status</th><th style="text-align:center">O.S.</th><th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre as máquinas paginadas; exibe mensagem se a lista estiver vazia --}}
            @forelse($maquinas as $m)
            <tr>
                {{-- ID interno da máquina em fonte discreta --}}
                <td class="cell-id">{{ $m->id }}</td>
                {{-- Número de série da máquina com destaque de cor de acento --}}
                <td class="cell-code">{{ $m->numero_serie }}</td>
                {{-- Modelo da máquina em negrito --}}
                <td class="cell-strong">{{ $m->modelo }}</td>
                {{-- Fabricante da máquina; exibe "—" se não cadastrado --}}
                <td class="cell-muted">{{ $m->fabricante ?? '—' }}</td>
                {{-- Localização física da máquina no galpão --}}
                <td>{{ $m->localizacao }}</td>
                {{-- Data de cadastro formatada como DD/MM/AAAA; exibe "—" se não preenchida --}}
                <td class="cell-muted">
                    {{ $m->data_cadastro ? $m->data_cadastro->format('d/m/Y') : '—' }}
                </td>
                <td>
                    {{-- Define a cor do badge de status com base no valor do campo status --}}
                    @php $sc = match($m->status){
                        'operacional'    => 'green',  // verde = funcionando normalmente
                        'em_manutencao'  => 'yellow', // amarelo = em reparo
                        'parada_critica' => 'red',    // vermelho = parada urgente
                        default          => 'gray'    // cinza = inativa ou desconhecida
                    }; @endphp
                    {{-- Badge colorido com o rótulo legível do status --}}
                    <span class="badge badge-{{ $sc }}">{{ $m->status_label }}</span>
                </td>
                {{-- Quantidade de ordens de serviço da máquina (withCount no controller) --}}
                <td class="cell-muted" style="text-align:center">{{ $m->ordens_count }}</td>
                <td>
                    {{-- Container de botões de ação da linha --}}
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão para ver os detalhes da máquina --}}
                        <a href="{{ route('maquinas.show', $m) }}" class="btn btn-secondary btn-icon" title="Ver detalhes">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        {{-- Link para o formulário de edição (permissão maquinas.editar) --}}
                        @if(auth()->user()->hasPermission('maquinas.editar'))
                        <a href="{{ route('maquinas.edit', $m) }}" class="btn btn-secondary btn-icon" title="Editar">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
                        </a>
                        @endif
                        {{-- Exclusão (permissão maquinas.deletar): POST com spoofing de método DELETE --}}
                        @if(auth()->user()->hasPermission('maquinas.deletar'))
                        <form method="POST" action="{{ route('maquinas.destroy', $m) }}"
                              onsubmit="confirmDelete(this, 'Excluir a máquina {{ $m->modelo }}?'); return false;">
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
            {{-- Fallback: exibido quando não há máquinas cadastradas --}}
            @empty
            <tr>
                {{-- Célula única cobrindo todas as colunas com mensagem de lista vazia --}}
                <td colspan="9" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
                    <b>Nenhuma máquina cadastrada</b>
                    Comece adicionando o primeiro equipamento do inventário.
                </td>
            </tr>
            @endforelse {{-- fim do loop de máquinas --}}
        </tbody>
    </table>
    {{-- Renderiza os links de paginação gerados pelo Laravel --}}
    <div class="pagination">{{ $maquinas->links() }}</div>
</div> {{-- fim do table-wrap --}}

@endsection {{-- fim da seção content --}}
