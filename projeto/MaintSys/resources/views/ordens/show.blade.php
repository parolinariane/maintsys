{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba com o número da O.S. --}}
@section('title', $ordem->numero)
{{-- Breadcrumb: link para listagem de ordens / número atual --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de ordens --}}
    <a href="{{ route('ordens.index') }}">Ordens de Serviço</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual com o número da O.S. --}}
    <span>{{ $ordem->numero }}</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da ficha da O.S. --}}
@push('styles')
<style>
    .detail-stack { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
    .detail-badges { display: flex; flex-wrap: wrap; gap: 8px; }
    .card-success { border-color: var(--green); }
    .card-success .section-label { color: var(--green); }
    .detail-text-main { color: var(--text); }
    .metric-row { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; }
    .metric { padding: 14px 16px; border: 1px solid var(--border); border-radius: 12px; }
    .metric small { display: block; font-size: 12.5px; color: var(--muted); margin-bottom: 4px; }
    .metric b { font-size: 15px; font-weight: 600; }
    .metric-accent b { color: var(--red); }
    @media (max-width: 640px) {
        .metric-row { grid-template-columns: 1fr 1fr; }
    }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Define as cores dos badges de prioridade ($pc) e status ($sc) --}}
@php
    $pc = match($ordem->prioridade){'critica'=>'red','alta'=>'orange','media'=>'yellow',default=>'gray'};
    $sc = match($ordem->status){'aberta'=>'blue','em_andamento'=>'yellow','concluida'=>'green',default=>'gray'};
@endphp

{{-- Cabeçalho da página com número da O.S. e botões de ação --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo com o tipo da ordem --}}
        <small>Ordem de serviço · {{ $ordem->tipo_label }}</small>
        {{-- Número da O.S. como título principal --}}
        {{ $ordem->numero }}
    </div>
    {{-- GRUPO DE BOTÕES: VOLTAR / IMPRIMIR / EXPORTAR / EDITAR
         - Botão Imprimir: abre caixa de diálogo de impressão (window.print)
         - Botão Exportar CSV: faz download do arquivo desta O.S.
         - Botão Editar: link para edição (visível só com permissão)
         A classe btn-export-group esconde o grupo na impressão --}}
    <div class="page-actions btn-export-group">
        {{-- Botão para voltar à listagem --}}
        <a href="{{ route('ordens.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
        {{-- Botão que aciona a impressão nativa do navegador --}}
        <button type="button" onclick="window.print()" class="btn btn-secondary" title="Imprimir O.S.">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9V2h12v7M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
            Imprimir
        </button>
        {{-- Link para exportar os dados desta O.S. em CSV --}}
        <a href="{{ route('ordens.exportar-single', $ordem) }}" class="btn btn-secondary" title="Exportar para CSV">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4M7 10l5 5 5-5M12 15V3"/></svg>
            Exportar CSV
        </a>
        {{-- Verifica se o usuário tem permissão para editar ordens --}}
        @if(auth()->user()->hasPermission('ordens.editar'))
        {{-- Link para o formulário de edição da O.S. --}}
        <a href="{{ route('ordens.edit', $ordem) }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
            Editar
        </a>
        @endif {{-- fim da verificação de permissão para editar --}}
    </div>
</div> {{-- fim do page-header --}}

{{-- Layout em duas colunas: ficha da O.S. e textos/histórico --}}
<div class="detail-layout">

    {{-- COLUNA ESQUERDA: ficha com os dados da O.S. --}}
    <section class="card">
        <div class="detail-hero">
            <div class="detail-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2"/><rect x="9" y="3" width="6" height="4" rx="1"/><path d="M9 12h6M9 16h4"/></svg></div>
            {{-- Badges de status, prioridade e tipo da O.S. --}}
            <div class="detail-badges">
                <span class="badge badge-{{ $sc }}">{{ $ordem->status_label }}</span>
                <span class="badge badge-{{ $pc }}">{{ $ordem->prioridade_label }}</span>
                <span class="badge {{ $ordem->tipo==='corretiva'?'badge-orange':'badge-blue' }}">{{ $ordem->tipo_label }}</span>
            </div>
        </div>

        {{-- Loop sobre array de pares [rótulo, valor] para renderizar cada dado da O.S. --}}
        @foreach([
            ['Número',    $ordem->numero],
            ['Máquina',   $ordem->maquina->modelo ?? '—'],
            ['Nº Série',  $ordem->maquina->numero_serie ?? '—'],
            ['Local',     $ordem->maquina->localizacao ?? '—'],
            ['Técnico',   $ordem->tecnico->nome ?? '—'],
            ['Abertura',  $ordem->data_abertura->format('d/m/Y H:i')],
            ['Prevista',  $ordem->data_prevista ? $ordem->data_prevista->format('d/m/Y') : '—'],
            ['Conclusão', $ordem->data_conclusao ? $ordem->data_conclusao->format('d/m/Y H:i') : '—'],
        ] as [$label, $value])
        <div class="detail-row">
            <span class="detail-label">{{ $label }}</span>
            <span class="detail-value">{{ $value }}</span>
        </div>
        @endforeach {{-- fim do loop de dados da O.S. --}}
    </section>

    {{-- COLUNA DIREITA: descrição, solução e registro no histórico --}}
    <div class="detail-stack">

        {{-- Card com a descrição do problema ou serviço --}}
        <section class="card">
            <div class="section-label">Descrição do problema / serviço</div>
            <p class="detail-text detail-text-main">{{ $ordem->descricao }}</p>
        </section>

        {{-- Card de solução, exibido somente se houver solução registrada --}}
        @if($ordem->solucao)
        <section class="card card-success">
            <div class="section-label">Solução aplicada</div>
            <p class="detail-text detail-text-main">{{ $ordem->solucao }}</p>
        </section>
        @endif {{-- fim da verificação de solução --}}

        {{-- Card do histórico, exibido somente se houver registro vinculado a esta O.S. --}}
        @if($ordem->historico)
        <section class="card">
            <div class="section-label">Registro no histórico</div>
            <div class="metric-row">
                {{-- Data/hora de início da manutenção --}}
                <div class="metric">
                    <small>Início</small>
                    <b>{{ $ordem->historico->data_inicio?->format('d/m/Y H:i') ?? '—' }}</b>
                </div>
                {{-- Data/hora de fim da manutenção --}}
                <div class="metric">
                    <small>Fim</small>
                    <b>{{ $ordem->historico->data_fim?->format('d/m/Y H:i') ?? '—' }}</b>
                </div>
                {{-- Custo total, exibido somente se houver custo registrado --}}
                {{-- (custo usa cast decimal:2 e vem como string "0.00", por isso a comparação > 0) --}}
                @if($ordem->historico->custo > 0)
                <div class="metric metric-accent">
                    <small>Custo</small>
                    <b>R$ {{ number_format($ordem->historico->custo, 2, ',', '.') }}</b>
                </div>
                @endif {{-- fim da verificação de custo --}}
            </div>
        </section>
        @endif {{-- fim da verificação de histórico --}}

    </div> {{-- fim da coluna direita --}}

</div> {{-- fim do grid da ficha --}}

@endsection {{-- fim da seção content --}}
