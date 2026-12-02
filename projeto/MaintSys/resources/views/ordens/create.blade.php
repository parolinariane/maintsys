{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Nova O.S." --}}
@section('title', 'Nova O.S.')
{{-- Preenche o breadcrumb com link para o índice e o nó atual "Nova" --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de ordens --}}
    <a href="{{ route('ordens.index') }}">Ordens de Serviço</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Nó atual indicando criação de nova ordem --}}
    <span>Nova</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com título e botão de retorno --}}
<div class="page-header">
    {{-- Bloco do título com subtítulo de contexto --}}
    <div class="page-title">
        {{-- Subtítulo indicando que é uma tela de abertura de ordem --}}
        <small>Abertura de ordem</small>
        {{-- Título principal da página --}}
        Nova Ordem de Serviço
    </div>
    {{-- Botão para voltar à listagem sem salvar --}}
    <a href="{{ route('ordens.index') }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

{{-- Container do formulário de abertura --}}
<div class="form-card">
    {{-- Formulário enviado via POST para a rota de criação de ordens --}}
    <form method="POST" action="{{ route('ordens.store') }}">
        {{-- Token CSRF obrigatório para segurança contra ataques de formulário --}}
        @csrf

        {{-- Primeira linha: Máquina e Técnico Responsável --}}
        <div class="form-row">
            {{-- Grupo do campo Máquina --}}
            <div class="form-group">
                {{-- Rótulo do campo máquina, asterisco indica obrigatoriedade --}}
                <label>Máquina *</label>
                {{-- Select de máquinas; mantém seleção em erro de validação ou via query string (?maquina_id=) --}}
                <select name="maquina_id" class="form-control" required>
                    {{-- Opção vazia padrão para forçar seleção --}}
                    <option value="">Selecione a máquina</option>
                    {{-- Itera sobre todas as máquinas cadastradas --}}
                    @foreach($maquinas as $m)
                    <option value="{{ $m->id }}"
                        {{ (old('maquina_id', request('maquina_id')) == $m->id) ? 'selected' : '' }}>
                        {{-- Exibe modelo, número de série e localização da máquina --}}
                        {{ $m->modelo }} — {{ $m->numero_serie }} [{{ $m->localizacao }}]
                    </option>
                    @endforeach {{-- fim do loop de máquinas --}}
                </select>
                {{-- Exibe mensagem de erro de validação para o campo máquina --}}
                @error('maquina_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            {{-- Grupo do campo Técnico Responsável --}}
            <div class="form-group">
                {{-- Rótulo do campo técnico, asterisco indica obrigatoriedade --}}
                <label>Técnico Responsável *</label>
                {{-- Select de técnicos ativos; mantém seleção em erro de validação --}}
                <select name="tecnico_id" class="form-control" required>
                    {{-- Opção vazia padrão para forçar seleção --}}
                    <option value="">Selecione o técnico</option>
                    {{-- Itera sobre os técnicos ativos --}}
                    @foreach($tecnicos as $t)
                    <option value="{{ $t->id }}" {{ old('tecnico_id') == $t->id ? 'selected' : '' }}>
                        {{-- Exibe nome e especialidade; "Geral" se não houver especialidade --}}
                        {{ $t->nome }} — {{ $t->especialidade ?? 'Geral' }}
                    </option>
                    @endforeach {{-- fim do loop de técnicos --}}
                </select>
                {{-- Exibe mensagem de erro de validação para o campo técnico --}}
                @error('tecnico_id')<div class="form-error">{{ $message }}</div>@enderror
            </div>
        </div> {{-- fim da primeira linha --}}

        {{-- Segunda linha: Tipo de Manutenção e Prioridade --}}
        <div class="form-row">
            {{-- Grupo do campo Tipo de Manutenção --}}
            <div class="form-group">
                {{-- Rótulo do campo tipo, asterisco indica obrigatoriedade --}}
                <label>Tipo de Manutenção *</label>
                {{-- Select para definir se a O.S. é preventiva ou corretiva --}}
                <select name="tipo" class="form-control" required>
                    {{-- Opção vazia padrão --}}
                    <option value="">Selecione</option>
                    {{-- Opção preventiva (manutenção planejada) --}}
                    <option value="preventiva" {{ old('tipo')=='preventiva'?'selected':'' }}>Preventiva</option>
                    {{-- Opção corretiva (correção de falha) --}}
                    <option value="corretiva"  {{ old('tipo')=='corretiva'?'selected':'' }}>Corretiva</option>
                </select>
                {{-- Exibe mensagem de erro de validação para o campo tipo --}}
                @error('tipo')<div class="form-error">{{ $message }}</div>@enderror
            </div>
            {{-- Grupo do campo Prioridade --}}
            <div class="form-group">
                {{-- Rótulo do campo prioridade, asterisco indica obrigatoriedade --}}
                <label>Prioridade *</label>
                {{-- Select para definir a urgência da O.S.; "Média" pré-selecionada --}}
                <select name="prioridade" class="form-control" required>
                    <option value="baixa"   {{ old('prioridade')=='baixa'?'selected':'' }}>Baixa</option>
                    <option value="media"   {{ old('prioridade','media')=='media'?'selected':'' }}>Média</option>
                    <option value="alta"    {{ old('prioridade')=='alta'?'selected':'' }}>Alta</option>
                    <option value="critica" {{ old('prioridade')=='critica'?'selected':'' }}>Crítica</option>
                </select>
            </div>
        </div> {{-- fim da segunda linha --}}

        {{-- Campo de texto longo para a descrição do problema ou serviço --}}
        <div class="form-group">
            {{-- Rótulo do campo descrição, asterisco indica obrigatoriedade --}}
            <label>Descrição do Problema / Serviço *</label>
            {{-- Área de texto com 4 linhas para o detalhamento --}}
            <textarea name="descricao" class="form-control" rows="4"
                      placeholder="Descreva detalhadamente o problema identificado ou o serviço a ser executado..."
                      required>{{ old('descricao') }}</textarea>
            {{-- Exibe mensagem de erro de validação para o campo descrição --}}
            @error('descricao')<div class="form-error">{{ $message }}</div>@enderror
        </div>

        {{-- Terceira linha: Data Prevista (meia largura) --}}
        <div class="form-row">
            {{-- Grupo do campo Data Prevista (opcional) --}}
            <div class="form-group">
                {{-- Rótulo do campo data prevista, sem asterisco pois é opcional --}}
                <label>Data Prevista para Conclusão</label>
                {{-- Campo de data para a conclusão esperada da O.S. --}}
                <input type="date" name="data_prevista" class="form-control"
                       value="{{ old('data_prevista') }}">
            </div>
        </div> {{-- fim da terceira linha --}}

        {{-- Barra de botões de ação do formulário --}}
        <div class="form-actions">
            {{-- Botão principal para enviar o formulário e abrir a O.S. --}}
            <button type="submit" class="btn btn-primary">Abrir Ordem de Serviço</button>
            {{-- Link para cancelar e voltar à listagem sem salvar --}}
            <a href="{{ route('ordens.index') }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div> {{-- fim do form-card --}}

@endsection {{-- fim da seção content --}}
