{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba com o ID do registro --}}
@section('title', 'Registro #'.$historico->id)
{{-- Breadcrumb: link para o histórico / ID do registro atual --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem do histórico --}}
    <a href="{{ route('historico.index') }}">Histórico</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual com o ID do registro --}}
    <span>Registro #{{ $historico->id }}</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da ficha do registro --}}
@push('styles')
<style>
    .detail-stack { display: flex; flex-direction: column; gap: 20px; min-width: 0; }
    .card-success { border-color: var(--green); }
    .card-success .section-label { color: var(--green); }
    .detail-text-main { color: var(--text); }
    .detail-text-mono { font-family: var(--mono); font-size: 13px; }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com modelo da máquina, ID e botão de retorno --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo com o ID do registro --}}
        <small>Registro de manutenção · #{{ $historico->id }}</small>
        {{-- Modelo da máquina como título principal; "Máquina" se não houver --}}
        {{ $historico->maquina->modelo ?? 'Máquina' }}
    </div>
    {{-- Botão para voltar à listagem do histórico --}}
    <a href="{{ route('historico.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

{{-- Layout em duas colunas: ficha do registro e textos --}}
<div class="detail-layout">

    {{-- COLUNA ESQUERDA: ficha com os dados do registro --}}
    <section class="card">
        <div class="detail-hero">
            <div class="detail-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.8-3.8a6 6 0 0 1-7.9 7.9l-6.9 6.9a2.1 2.1 0 0 1-3-3l6.9-6.9a6 6 0 0 1 7.9-7.9z"/></svg></div>
            {{-- Badge do tipo: laranja para corretiva, azul para preventiva --}}
            <span class="badge {{ $historico->tipo==='corretiva'?'badge-orange':'badge-blue' }} badge-lg">{{ ucfirst($historico->tipo) }}</span>
        </div>

        {{-- Loop sobre array de pares [rótulo, valor] para renderizar cada dado do registro --}}
        @foreach([
            ['Máquina',      $historico->maquina->modelo ?? '—'],
            ['Nº Série',     $historico->maquina->numero_serie ?? '—'],
            ['Localização',  $historico->maquina->localizacao ?? '—'],
            ['Técnico',      $historico->tecnico->nome ?? '—'],
            ['O.S.',         $historico->ordem->numero ?? '—'],
            ['Início',       $historico->data_inicio->format('d/m/Y H:i')],
            ['Fim',          $historico->data_fim ? $historico->data_fim->format('d/m/Y H:i') : '—'],
            ['Parada (h)',   $historico->tempo_parada_horas > 0 ? number_format($historico->tempo_parada_horas,1).'h' : '—'],
            ['Custo',        $historico->custo > 0 ? 'R$ '.number_format($historico->custo,2,',','.') : '—'],
        ] as [$label, $value])
        <div class="detail-row">
            <span class="detail-label">{{ $label }}</span>
            <span class="detail-value">{{ $value }}</span>
        </div>
        @endforeach {{-- fim do loop de dados do registro --}}
    </section>

    {{-- COLUNA DIREITA: descrição, solução, peças e observações --}}
    <div class="detail-stack">

        {{-- Card com a descrição do problema ou serviço realizado --}}
        <section class="card">
            <div class="section-label">Descrição</div>
            <p class="detail-text detail-text-main">{{ $historico->descricao }}</p>
        </section>

        {{-- Card de solução, exibido somente se houver solução registrada --}}
        @if($historico->solucao)
        <section class="card card-success">
            <div class="section-label">Solução aplicada</div>
            <p class="detail-text detail-text-main">{{ $historico->solucao }}</p>
        </section>
        @endif {{-- fim da verificação de solução --}}

        {{-- Card de peças, exibido somente se houver peças registradas (fonte mono facilita ler códigos) --}}
        @if($historico->pecas_utilizadas)
        <section class="card">
            <div class="section-label">Peças utilizadas</div>
            <p class="detail-text detail-text-mono">{{ $historico->pecas_utilizadas }}</p>
        </section>
        @endif {{-- fim da verificação de peças utilizadas --}}

        {{-- Card de observações, exibido somente se houver observações registradas --}}
        @if($historico->observacoes)
        <section class="card">
            <div class="section-label">Observações</div>
            <p class="detail-text detail-text-main">{{ $historico->observacoes }}</p>
        </section>
        @endif {{-- fim da verificação de observações --}}

    </div> {{-- fim da coluna direita --}}

</div> {{-- fim do grid da ficha --}}

@endsection {{-- fim da seção content --}}
