{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba com o modelo da máquina --}}
@section('title', $maquina->modelo)
{{-- Breadcrumb: link para listagem de máquinas / modelo atual --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de máquinas --}}
    <a href="{{ route('maquinas.index') }}">Máquinas</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual com o modelo da máquina --}}
    <span>{{ $maquina->modelo }}</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Define a cor do badge de status com base no status atual da máquina --}}
@php $sc = match($maquina->status){
    'operacional'=>'green',     // verde = funcionando normalmente
    'em_manutencao'=>'yellow',  // amarelo = em reparo
    'parada_critica'=>'red',    // vermelho = parada urgente
    default=>'gray'             // cinza = inativa ou desconhecida
}; @endphp

{{-- Cabeçalho da página com nome da máquina e botões de ação --}}
<div class="page-header">
    <div class="page-title">
        {{-- Subtítulo com o número de série --}}
        <small>Equipamento · {{ $maquina->numero_serie }}</small>
        {{-- Modelo da máquina como título principal --}}
        {{ $maquina->modelo }}
    </div>
    <div class="page-actions">
        {{-- Botão para voltar à listagem --}}
        <a href="{{ route('maquinas.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
        {{-- Link para o formulário de edição da máquina --}}
        <a href="{{ route('maquinas.edit', $maquina) }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
            Editar
        </a>
    </div>
</div> {{-- fim do page-header --}}

{{-- Layout em duas colunas: ficha da máquina e descrição --}}
<div class="detail-layout">

    {{-- COLUNA ESQUERDA: ficha com os dados da máquina --}}
    <section class="card">
        <div class="detail-hero">
            <div class="detail-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2"/><path d="M16 7V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v2"/></svg></div>
            {{-- Badge grande com o rótulo legível do status atual --}}
            <span class="badge badge-{{ $sc }} badge-lg">{{ $maquina->status_label }}</span>
        </div>

        {{-- Loop sobre array de pares [rótulo, valor] para renderizar cada dado da máquina --}}
        @foreach([
            ['Nº Série',     $maquina->numero_serie],
            ['Modelo',       $maquina->modelo],
            ['Fabricante',   $maquina->fabricante ?? '—'],
            ['Localização',  $maquina->localizacao],
            ['Cadastro',     $maquina->data_cadastro?->format('d/m/Y') ?? '—'],
        ] as [$label, $value])
        <div class="detail-row">
            <span class="detail-label">{{ $label }}</span>
            <span class="detail-value">{{ $value }}</span>
        </div>
        @endforeach {{-- fim do loop de dados da máquina --}}
    </section>

    {{-- COLUNA DIREITA: descrição/observações do equipamento --}}
    <section class="card">
        <div class="section-label">Descrição / observações</div>
        @if($maquina->descricao)
            <p class="detail-text">{{ $maquina->descricao }}</p>
        @else
            <p class="detail-text">Nenhuma observação cadastrada para este equipamento.</p>
        @endif {{-- fim do bloco de descrição --}}
    </section>

</div> {{-- fim do grid da ficha --}}

@endsection {{-- fim da seção content --}}
