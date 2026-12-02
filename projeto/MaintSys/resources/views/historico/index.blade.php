{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Histórico de Manutenções" --}}
@section('title', 'Histórico de Manutenções')

{{-- Preenche o breadcrumb com o texto "Histórico" --}}
@section('breadcrumb')
    <span>Histórico</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da barra de filtros --}}
@push('styles')
<style>
    .filters { margin-bottom: 20px; }
    .filters-grid { display: grid; grid-template-columns: 1.4fr 1fr 1.2fr 1fr 1fr auto; gap: 14px; align-items: end; }
    .filters-grid .form-group { margin-bottom: 0; }
    .filters-actions { display: flex; gap: 8px; }
    .cell-code a { color: inherit; }
    .cell-code a:hover { text-decoration: underline; }
    @media (max-width: 900px) {
        .filters-grid { grid-template-columns: 1fr 1fr; }
        .filters-actions { grid-column: 1 / -1; }
    }
    @media (max-width: 640px) {
        .filters-grid { grid-template-columns: 1fr; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com título e botões de ação --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo descritivo --}}
    <div class="page-title">
        {{-- Subtítulo indicando o log de intervenções --}}
        <small>Log de intervenções</small>
        {{-- Título principal da página --}}
        Histórico de Manutenções
    </div>
    {{-- GRUPO DE BOTÕES: IMPRIMIR / EXPORTAR
         - Botão Imprimir: abre caixa de diálogo de impressão (window.print)
         - Botão Exportar CSV: faz download do arquivo com os filtros aplicados
         A classe btn-export-group esconde o grupo na impressão --}}
    <div class="page-actions btn-export-group">
        {{-- Botão que aciona a impressão nativa do navegador --}}
        <button type="button" onclick="window.print()" class="btn btn-secondary" title="Imprimir lista">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Imprimir
        </button>
        {{-- Link para exportar o histórico em CSV respeitando os filtros ativos da URL --}}
        <a href="{{ route('historico.exportar', request()->only(['maquina_id','tipo','tecnico_id','data_inicio','data_fim'])) }}"
           class="btn btn-secondary" title="Exportar para CSV">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            Exportar CSV
        </a>
    </div>
</div> {{-- fim do page-header --}}

{{-- Card com o formulário de filtros da listagem --}}
<section class="card filters no-print">
    {{-- Formulário enviado via GET para manter os filtros na URL --}}
    <form method="GET" action="{{ route('historico.index') }}">
        <div class="filters-grid">
            {{-- Filtro por máquina --}}
            <div class="form-group">
                <label>Máquina</label>
                <select name="maquina_id" class="form-control">
                    <option value="">Todas</option>
                    @foreach($maquinas as $m)
                    <option value="{{ $m->id }}" {{ request('maquina_id') == $m->id ? 'selected' : '' }}>{{ $m->modelo }}</option>
                    @endforeach {{-- fim do loop de máquinas --}}
                </select>
            </div>
            {{-- Filtro por tipo de manutenção --}}
            <div class="form-group">
                <label>Tipo</label>
                <select name="tipo" class="form-control">
                    <option value="">Todos</option>
                    <option value="preventiva" {{ request('tipo') == 'preventiva' ? 'selected' : '' }}>Preventiva</option>
                    <option value="corretiva"  {{ request('tipo') == 'corretiva'  ? 'selected' : '' }}>Corretiva</option>
                </select>
            </div>
            {{-- Filtro por técnico responsável --}}
            <div class="form-group">
                <label>Técnico</label>
                <select name="tecnico_id" class="form-control">
                    <option value="">Todos</option>
                    @foreach($tecnicos as $t)
                    <option value="{{ $t->id }}" {{ request('tecnico_id') == $t->id ? 'selected' : '' }}>{{ $t->nome }}</option>
                    @endforeach {{-- fim do loop de técnicos --}}
                </select>
            </div>
            {{-- Filtro de data inicial do período --}}
            <div class="form-group">
                <label>De</label>
                <input type="date" name="data_inicio" class="form-control" value="{{ request('data_inicio') }}">
            </div>
            {{-- Filtro de data final do período --}}
            <div class="form-group">
                <label>Até</label>
                <input type="date" name="data_fim" class="form-control" value="{{ request('data_fim') }}">
            </div>
            {{-- Botões para aplicar ou limpar os filtros --}}
            <div class="filters-actions">
                <button type="submit" class="btn btn-primary">Filtrar</button>
                <a href="{{ route('historico.index') }}" class="btn btn-secondary">Limpar</a>
            </div>
        </div>
    </form>
</section> {{-- fim do card de filtros --}}

{{-- Container da tabela de registros do histórico --}}
<div class="table-wrap">
    <table>
        {{-- Cabeçalho da tabela com nomes das colunas --}}
        <thead>
            <tr>
                <th>#</th><th>Máquina</th><th>Tipo</th><th>Técnico</th><th>O.S. vinculada</th>
                <th>Início</th><th>Fim</th><th>Parada (h)</th><th>Custo</th>
                <th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre os registros paginados; exibe mensagem se a lista estiver vazia --}}
            @forelse($historicos as $h)
            <tr>
                {{-- ID interno do registro em fonte discreta --}}
                <td class="cell-id">{{ $h->id }}</td>
                {{-- Modelo da máquina em negrito --}}
                <td class="cell-strong">{{ $h->maquina->modelo ?? '—' }}</td>
                {{-- Badge de tipo: laranja para corretiva, azul para preventiva --}}
                <td>
                    <span class="badge {{ $h->tipo === 'corretiva' ? 'badge-orange' : 'badge-blue' }}">{{ ucfirst($h->tipo) }}</span>
                </td>
                {{-- Nome do técnico responsável --}}
                <td class="cell-muted">{{ $h->tecnico->nome ?? '—' }}</td>
                {{-- Link para a O.S. vinculada; "—" se não houver --}}
                @if($h->ordem)
                    <td class="cell-code"><a href="{{ route('ordens.show', $h->ordem) }}">{{ $h->ordem->numero }}</a></td>
                @else
                    <td class="cell-muted">—</td>
                @endif {{-- fim da verificação de O.S. vinculada --}}
                {{-- Data/hora de início da manutenção --}}
                <td class="cell-muted">{{ $h->data_inicio->format('d/m/Y H:i') }}</td>
                {{-- Data/hora de fim; "—" se ainda não finalizada --}}
                <td class="cell-muted">{{ $h->data_fim ? $h->data_fim->format('d/m/Y H:i') : '—' }}</td>
                {{-- Tempo de parada com 1 decimal; "—" se zero --}}
                <td class="cell-muted">{{ $h->tempo_parada_horas > 0 ? number_format($h->tempo_parada_horas, 1) : '—' }}</td>
                {{-- Custo em reais em destaque; "—" se zero --}}
                <td class="{{ $h->custo > 0 ? 'cell-strong' : 'cell-muted' }}">
                    {{ $h->custo > 0 ? 'R$ '.number_format($h->custo, 2, ',', '.') : '—' }}
                </td>
                <td>
                    {{-- Container de botões de ação da linha --}}
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão para ver os detalhes do registro --}}
                        <a href="{{ route('historico.show', $h) }}" class="btn btn-secondary btn-icon" title="Ver detalhes">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                        {{-- Verifica se o usuário tem permissão para deletar registros de histórico --}}
                        @if(auth()->user()->hasPermission('historico.deletar'))
                        {{-- Formulário POST com spoofing de método DELETE para excluir o registro --}}
                        <form method="POST" action="{{ route('historico.destroy', $h) }}"
                              onsubmit="confirmDelete(this, 'Excluir este registro de histórico?'); return false;">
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
            {{-- Fallback: exibido quando não há registros no histórico --}}
            @empty
            <tr>
                {{-- Célula única cobrindo todas as colunas com mensagem de lista vazia --}}
                <td colspan="10" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 3"/></svg>
                    <b>Nenhum registro no histórico</b>
                    Os registros são criados automaticamente ao concluir uma O.S.
                </td>
            </tr>
            @endforelse {{-- fim do loop de registros --}}
        </tbody>
    </table>
    {{-- Renderiza os links de paginação gerados pelo Laravel --}}
    <div class="pagination">{{ $historicos->links() }}</div>
</div> {{-- fim do table-wrap --}}

@endsection {{-- fim da seção content --}}
