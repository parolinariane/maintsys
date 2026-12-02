{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página com o nome do técnico --}}
@section('title', $tecnico->nome)
{{-- Preenche o breadcrumb com link para o índice e o nome do técnico --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de técnicos --}}
    <a href="{{ route('tecnicos.index') }}">Técnicos</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual mostrando o nome do técnico visualizado --}}
    <span>{{ $tecnico->nome }}</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Estilos exclusivos da ficha do técnico --}}
@push('styles')
<style>
    .tec-avatar { width: 64px; height: 64px; border-radius: 18px; display: grid; place-items: center; background: linear-gradient(135deg, var(--red), #ff6b4a); color: #fff; font-size: 22px; font-weight: 700; flex-shrink: 0; }
    .tec-hero b { display: block; font-size: 18px; letter-spacing: -.3px; }
    .tec-hero small { color: var(--muted); font-size: 13px; }
    .contact-link { display: flex; align-items: center; gap: 12px; padding: 14px; border-radius: 14px; border: 1px solid var(--border); transition: border-color .25s, transform .25s var(--ease); }
    .contact-link + .contact-link { margin-top: 10px; }
    .contact-link:hover { border-color: rgba(227,0,15,.35); transform: translateX(4px); }
    .contact-link svg { width: 20px; height: 20px; color: var(--red); }
    .contact-link b { display: block; font-size: 14px; }
    .contact-link small { color: var(--muted); font-size: 12.5px; }
</style>
@endpush

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com matrícula, nome e botões de ação --}}
<div class="page-header">
    {{-- Bloco do título com matrícula como subtítulo e nome como título principal --}}
    <div class="page-title">
        {{-- Subtítulo com a matrícula do técnico --}}
        <small>Técnico · {{ $tecnico->matricula }}</small>
        {{-- Nome completo do técnico como título principal --}}
        {{ $tecnico->nome }}
    </div>
    {{-- Área de botões de ação --}}
    <div class="page-actions">
        <a href="{{ route('tecnicos.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
        {{-- Link para o formulário de edição (permissão tecnicos.editar) --}}
        @if(auth()->user()->hasPermission('tecnicos.editar'))
        <a href="{{ route('tecnicos.edit', $tecnico) }}" class="btn btn-primary">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9M16.5 3.5a2.1 2.1 0 0 1 3 3L7 19l-4 1 1-4z"/></svg>
            Editar
        </a>
        @endif
    </div>
</div> {{-- fim do page-header --}}

{{-- Layout em duas colunas: ficha do técnico e contato --}}
<div class="detail-layout">

    {{-- COLUNA ESQUERDA: ficha com dados do técnico --}}
    <section class="card">
        @php
            // Iniciais do técnico para o avatar
            $iniciais = collect(explode(' ', trim($tecnico->nome)))->filter()->take(2)
                ->map(fn ($p) => mb_strtoupper(mb_substr($p, 0, 1)))->implode('');
            // Telefone formatado: (99) 99999-9999 ou (99) 9999-9999
            $tel = preg_replace('/\D/', '', (string) $tecnico->telefone);
            $telefone = match (strlen($tel)) {
                11 => '('.substr($tel,0,2).') '.substr($tel,2,5).'-'.substr($tel,7),
                10 => '('.substr($tel,0,2).') '.substr($tel,2,4).'-'.substr($tel,6),
                default => $tecnico->telefone,
            };
        @endphp
        <div class="detail-hero tec-hero">
            <div class="tec-avatar">{{ $iniciais }}</div>
            <div>
                <b>{{ $tecnico->nome }}</b>
                {{-- Badge de status do técnico: verde se ativo, cinza se inativo --}}
                <span class="badge {{ $tecnico->ativo ? 'badge-green' : 'badge-gray' }}">
                    {{ $tecnico->ativo ? 'Ativo' : 'Inativo' }}
                </span>
            </div>
        </div>

        {{-- Loop sobre array de pares [rótulo, valor] para renderizar cada dado do técnico --}}
        @foreach([
            ['Matrícula',     $tecnico->matricula],
            ['Especialidade', $tecnico->especialidade ?? '—'],
            ['E-mail',        $tecnico->email],
            ['Telefone',      $telefone ?: '—'],
            ['Cadastro',      $tecnico->created_at->format('d/m/Y')],
            ['Total de O.S.', $tecnico->ordens->count()],
        ] as [$label, $value])
        <div class="detail-row">
            <span class="detail-label">{{ $label }}</span>
            <span class="detail-value">{{ $value }}</span>
        </div>
        @endforeach {{-- fim do loop de dados do técnico --}}
    </section>

    {{-- COLUNA DIREITA: atalhos de contato e acesso ao sistema --}}
    <section class="card">
        <div class="section-label">Contato</div>

        {{-- Link para enviar e-mail ao técnico --}}
        <a href="mailto:{{ $tecnico->email }}" class="contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
            <div><b>Enviar e-mail</b><small>{{ $tecnico->email }}</small></div>
        </a>

        {{-- Link para ligar, exibido apenas se houver telefone --}}
        @if($tecnico->telefone)
        <a href="tel:{{ preg_replace('/\D/', '', $tecnico->telefone) }}" class="contact-link">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg>
            <div><b>Ligar</b><small>{{ $telefone }}</small></div>
        </a>
        @endif

        {{-- Informa se o técnico possui usuário para entrar no sistema --}}
        <div class="section-label" style="margin-top:24px">Acesso ao sistema</div>
        <p class="detail-text">
            @if($tecnico->user)
                Este técnico entra no MaintSys com o e-mail <b>{{ $tecnico->user->email }}</b>.
            @else
                Este técnico ainda não possui usuário de acesso.
            @endif
        </p>
    </section>

</div> {{-- fim do grid da ficha --}}

{{-- ORDENS DE SERVIÇO atribuídas ao técnico (mais recentes primeiro) --}}
<div style="margin-top:24px">
    <div class="section-label">Ordens de serviço atribuídas</div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr><th>Número</th><th>Máquina</th><th>Tipo</th><th>Status</th><th>Abertura</th></tr>
            </thead>
            <tbody>
                @forelse($tecnico->ordens->sortByDesc('created_at') as $os)
                @php $sc = match($os->status){ 'aberta'=>'blue', 'em_andamento'=>'yellow', 'concluida'=>'green', default=>'gray' }; @endphp
                <tr>
                    {{-- Número da O.S. com link para os detalhes --}}
                    <td class="cell-code"><a href="{{ route('ordens.show', $os) }}">{{ $os->numero }}</a></td>
                    <td class="cell-strong">{{ $os->maquina->modelo ?? '—' }}</td>
                    <td><span class="badge {{ $os->tipo === 'corretiva' ? 'badge-orange' : 'badge-blue' }}">{{ $os->tipo_label }}</span></td>
                    <td><span class="badge badge-{{ $sc }}">{{ $os->status_label }}</span></td>
                    <td class="cell-muted">{{ $os->data_abertura?->format('d/m/Y') ?? '—' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="empty-state">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M9 4H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2h-2"/><rect x="9" y="2" width="6" height="4" rx="1"/></svg>
                        <b>Sem ordens atribuídas</b>
                        Nenhuma O.S. foi atribuída a este técnico ainda.
                    </td>
                </tr>
                @endforelse {{-- fim do loop de O.S. do técnico --}}
            </tbody>
        </table>
    </div>
</div>



@endsection {{-- fim da seção content --}}
