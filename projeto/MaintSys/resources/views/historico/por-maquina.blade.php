{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba com o modelo da máquina --}}
@section('title', 'Histórico — '.$maquina->modelo)
{{-- Breadcrumb: link para o histórico geral / modelo da máquina --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem geral do histórico --}}
    <a href="{{ route('historico.index') }}">Histórico</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual com o modelo da máquina --}}
    <span>{{ $maquina->modelo }}</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da análise de reincidência --}}
@push('styles')
<style>
    .recurrence { margin-bottom: 20px; }
    .recurrence-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: 12px; }
    .recurrence-item { padding: 14px 16px; border: 1px solid var(--border); border-radius: 12px; text-align: center; }
    .recurrence-item small { display: block; font-family: var(--mono); font-size: 12px; color: var(--muted); }
    .recurrence-item b { display: block; font-size: 30px; font-weight: 700; line-height: 1.2; margin: 4px 0 2px; }
    .recurrence-item span { font-size: 12.5px; color: var(--muted); }
    .recurrence-item.is-mid b  { color: var(--yellow); }
    .recurrence-item.is-high   { border-color: var(--red); }
    .recurrence-item.is-high b { color: var(--red); }
    .cell-code a { color: inherit; }
    .cell-code a:hover { text-decoration: underline; }
    @media (max-width: 640px) {
        .recurrence-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com modelo, número de série e botões de ação --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo com o número de série da máquina --}}
        <small>Histórico por equipamento · {{ $maquina->numero_serie }}</small>
        {{-- Modelo da máquina como título principal --}}
        {{ $maquina->modelo }}
    </div>
    <div class="page-actions">
        {{-- Link para a ficha da máquina --}}
        @if(auth()->user()->hasPermission('maquinas.visualizar'))
        <a href="{{ route('maquinas.show', $maquina) }}" class="btn btn-secondary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg>
            Ver máquina
        </a>
        @endif
        {{-- Link para abrir nova O.S. já com esta máquina pré-selecionada --}}
        @if(auth()->user()->hasPermission('ordens.criar'))
        <a href="{{ route('ordens.create') }}?maquina_id={{ $maquina->id }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>
            Nova O.S.
        </a>
        @endif
    </div>
</div> {{-- fim do page-header --}}

{{-- ANÁLISE DE REINCIDÊNCIA: exibida somente se houver corretivas registradas --}}
@if($reincidencias->count() > 0)
<section class="card recurrence">
    <div class="section-label">Análise de reincidência — manutenções corretivas por mês</div>
    <div class="recurrence-grid">
        {{-- Itera sobre cada mês/ano com corretivas; destaque amarelo se >= 2 e vermelho se >= 3 --}}
        @foreach($reincidencias as $r)
        <div class="recurrence-item {{ $r->total >= 3 ? 'is-high' : ($r->total >= 2 ? 'is-mid' : '') }}">
            {{-- Mês com zero à esquerda e ano --}}
            <small>{{ str_pad($r->mes,2,'0',STR_PAD_LEFT) }}/{{ $r->ano }}</small>
            {{-- Total de corretivas no período --}}
            <b>{{ $r->total }}</b>
            <span>corretivas</span>
        </div>
        @endforeach {{-- fim do loop de reincidências --}}
    </div>
</section>
@endif {{-- fim da verificação de reincidências --}}

{{-- Container da tabela com o histórico desta máquina --}}
<div class="table-wrap">
    <table>
        {{-- Cabeçalho da tabela com nomes das colunas --}}
        <thead>
            <tr>
                <th>#</th><th>Tipo</th><th>Técnico</th><th>O.S.</th><th>Início</th>
                <th>Fim</th><th>Parada (h)</th><th>Custo</th>
                <th style="text-align:right">Ações</th>
            </tr>
        </thead>
        <tbody>
            {{-- Itera sobre os registros paginados; exibe mensagem se a lista estiver vazia --}}
            @forelse($historicos as $h)
            <tr>
                {{-- ID interno do registro em fonte discreta --}}
                <td class="cell-id">{{ $h->id }}</td>
                {{-- Badge de tipo: laranja para corretiva, azul para preventiva --}}
                <td><span class="badge {{ $h->tipo==='corretiva'?'badge-orange':'badge-blue' }}">{{ ucfirst($h->tipo) }}</span></td>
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
                <td class="cell-muted">{{ $h->tempo_parada_horas > 0 ? number_format($h->tempo_parada_horas,1) : '—' }}</td>
                {{-- Custo em reais em destaque; "—" se zero --}}
                <td class="{{ $h->custo > 0 ? 'cell-strong' : 'cell-muted' }}">
                    {{ $h->custo > 0 ? 'R$ '.number_format($h->custo,2,',','.') : '—' }}
                </td>
                <td>
                    {{-- Container de botões de ação da linha --}}
                    <div class="actions" style="justify-content:flex-end">
                        {{-- Botão para ver os detalhes do registro --}}
                        <a href="{{ route('historico.show', $h) }}" class="btn btn-secondary btn-icon" title="Ver detalhes">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                        </a>
                    </div>
                </td>
            </tr>
            {{-- Fallback: exibido quando a máquina não possui histórico --}}
            @empty
            <tr>
                {{-- Célula única cobrindo todas as colunas com mensagem de lista vazia --}}
                <td colspan="9" class="empty-state">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12a9 9 0 1 0 3-6.7L3 8"/><path d="M3 3v5h5M12 7v5l3 3"/></svg>
                    <b>Nenhum histórico para esta máquina</b>
                    As manutenções concluídas deste equipamento aparecerão aqui.
                </td>
            </tr>
            @endforelse {{-- fim do loop de registros --}}
        </tbody>
    </table>
    {{-- Renderiza os links de paginação gerados pelo Laravel --}}
    <div class="pagination">{{ $historicos->links() }}</div>
</div> {{-- fim do table-wrap --}}

@endsection {{-- fim da seção content --}}
