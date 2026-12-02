{{-- Herda o layout principal da aplicação --}}
@extends('layouts.app')

{{-- Define o título da aba/página como "Editar O.S." --}}
@section('title', 'Editar O.S.')
{{-- Preenche o breadcrumb com link para o índice, a O.S. e o nó atual "Editar" --}}
@section('breadcrumb')
    {{-- Link clicável para voltar à listagem de ordens --}}
    <a href="{{ route('ordens.index') }}">Ordens de Serviço</a>
    {{-- Separador visual entre os níveis do breadcrumb --}}
    <span class="sep">/</span>
    {{-- Link para os detalhes da O.S. sendo editada --}}
    <a href="{{ route('ordens.show', $ordem) }}">{{ $ordem->numero }}</a>
    <span class="sep">/</span>
    {{-- Nó atual indicando edição --}}
    <span>Editar</span>
@endsection {{-- fim da seção breadcrumb --}}

{{-- Inicia a seção de conteúdo principal --}}
@section('content')

{{-- Cabeçalho da página com número da O.S. e botão de retorno --}}
<div class="page-header">
    {{-- Bloco do título mostrando contexto e número da O.S. editada --}}
    <div class="page-title">
        {{-- Subtítulo indicando que é uma tela de edição --}}
        <small>Edição</small>
        {{-- Número da O.S. sendo editada como título principal --}}
        {{ $ordem->numero }}
    </div>
    {{-- Botão para voltar aos detalhes da O.S. sem salvar alterações --}}
    <a href="{{ route('ordens.show', $ordem) }}" class="btn btn-secondary"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M19 12H5M11 18l-6-6 6-6"/></svg> Voltar</a>
</div> {{-- fim do page-header --}}

{{-- Container do formulário de edição --}}
<div class="form-card">
    {{-- Formulário enviado via POST com spoofing para PUT (atualização) --}}
    <form method="POST" action="{{ route('ordens.update', $ordem) }}">
        {{-- Token CSRF obrigatório para segurança --}}
        @csrf
        {{-- Spoofing do método HTTP para PUT, exigido pelo Laravel para updates --}}
        @method('PUT')

        {{-- Primeira linha: Máquina e Técnico Responsável --}}
        <div class="form-row">
            {{-- Grupo do campo Máquina --}}
            <div class="form-group">
                {{-- Rótulo do campo máquina, asterisco indica obrigatoriedade --}}
                <label>Máquina *</label>
                {{-- Select pré-selecionado com a máquina atual da O.S. --}}
                <select name="maquina_id" class="form-control" required>
                    @foreach($maquinas as $m)
                    <option value="{{ $m->id }}" {{ old('maquina_id',$ordem->maquina_id)==$m->id?'selected':'' }}>
                        {{-- Exibe modelo e número de série da máquina --}}
                        {{ $m->modelo }} — {{ $m->numero_serie }}
                    </option>
                    @endforeach {{-- fim do loop de máquinas --}}
                </select>
            </div>
            {{-- Grupo do campo Técnico Responsável --}}
            <div class="form-group">
                {{-- Rótulo do campo técnico, asterisco indica obrigatoriedade --}}
                <label>Técnico Responsável *</label>
                {{-- Select pré-selecionado com o técnico atual da O.S. --}}
                <select name="tecnico_id" class="form-control" required>
                    @foreach($tecnicos as $t)
                    <option value="{{ $t->id }}" {{ old('tecnico_id',$ordem->tecnico_id)==$t->id?'selected':'' }}>
                        {{-- Exibe nome e especialidade; "Geral" se não houver --}}
                        {{ $t->nome }} — {{ $t->especialidade ?? 'Geral' }}
                    </option>
                    @endforeach {{-- fim do loop de técnicos --}}
                </select>
            </div>
        </div> {{-- fim da primeira linha --}}

        {{-- Segunda linha: Tipo e Prioridade --}}
        <div class="form-row">
            {{-- Grupo do campo Tipo --}}
            <div class="form-group">
                {{-- Rótulo do campo tipo, asterisco indica obrigatoriedade --}}
                <label>Tipo *</label>
                {{-- Select do tipo; usado pelo script para exibir o agendamento de preventiva --}}
                <select name="tipo" class="form-control" required>
                    <option value="preventiva" {{ old('tipo',$ordem->tipo)=='preventiva'?'selected':'' }}>Preventiva</option>
                    <option value="corretiva"  {{ old('tipo',$ordem->tipo)=='corretiva'?'selected':'' }}>Corretiva</option>
                </select>
            </div>
            {{-- Grupo do campo Prioridade --}}
            <div class="form-group">
                {{-- Rótulo do campo prioridade, asterisco indica obrigatoriedade --}}
                <label>Prioridade *</label>
                {{-- Select pré-selecionado com a prioridade atual da O.S. --}}
                <select name="prioridade" class="form-control" required>
                    <option value="baixa"   {{ old('prioridade',$ordem->prioridade)=='baixa'?'selected':'' }}>Baixa</option>
                    <option value="media"   {{ old('prioridade',$ordem->prioridade)=='media'?'selected':'' }}>Média</option>
                    <option value="alta"    {{ old('prioridade',$ordem->prioridade)=='alta'?'selected':'' }}>Alta</option>
                    <option value="critica" {{ old('prioridade',$ordem->prioridade)=='critica'?'selected':'' }}>Crítica</option>
                </select>
            </div>
        </div> {{-- fim da segunda linha --}}

        {{-- Terceira linha: Status e Data Prevista --}}
        <div class="form-row">
            {{-- Grupo do campo Status --}}
            <div class="form-group">
                {{-- Rótulo do campo status, asterisco indica obrigatoriedade --}}
                <label>Status *</label>
                {{-- Select com id usado pelo script; "Concluída" exibe os campos de conclusão --}}
                <select name="status" id="status-select" class="form-control" required>
                    <option value="aberta"       {{ old('status',$ordem->status)=='aberta'?'selected':'' }}>Aberta</option>
                    <option value="em_andamento" {{ old('status',$ordem->status)=='em_andamento'?'selected':'' }}>Em Andamento</option>
                    <option value="concluida"    {{ old('status',$ordem->status)=='concluida'?'selected':'' }}>Concluída</option>
                    <option value="cancelada"    {{ old('status',$ordem->status)=='cancelada'?'selected':'' }}>Cancelada</option>
                </select>
            </div>
            {{-- Grupo do campo Data Prevista (opcional) --}}
            <div class="form-group">
                {{-- Rótulo do campo data prevista, sem asterisco pois é opcional --}}
                <label>Data Prevista</label>
                {{-- Campo de data pré-preenchido; operador null-safe evita erro se vazio --}}
                <input type="date" name="data_prevista" class="form-control"
                       value="{{ old('data_prevista', $ordem->data_prevista?->format('Y-m-d')) }}">
            </div>
        </div> {{-- fim da terceira linha --}}

        {{-- Campo de texto longo para a descrição do problema --}}
        <div class="form-group">
            {{-- Rótulo do campo descrição, asterisco indica obrigatoriedade --}}
            <label>Descrição *</label>
            <textarea name="descricao" class="form-control" rows="3" required>{{ old('descricao', $ordem->descricao) }}</textarea>
        </div>

        {{-- Campo de texto longo para a solução aplicada --}}
        <div class="form-group">
            {{-- Rótulo do campo solução, sem asterisco pois é opcional --}}
            <label>Solução Aplicada</label>
            <textarea name="solucao" class="form-control" rows="3"
                      placeholder="Descreva a solução aplicada ao concluir a O.S...">{{ old('solucao', $ordem->solucao) }}</textarea>
        </div>

        {{-- Bloco destacado com os dados de conclusão; oculto por padrão e exibido pelo script quando status = "concluida" --}}
        <div id="campos-conclusao" class="form-callout" style="display:none">
            {{-- Título do bloco de conclusão --}}
            <div class="form-callout-title">
                Dados de conclusão <span>— registrados no histórico de manutenção</span>
            </div>
            {{-- Linha com tempo de parada e custo --}}
            <div class="form-row">
                {{-- Grupo do campo Tempo de Parada --}}
                <div class="form-group">
                    <label>Tempo de Parada (horas)</label>
                    {{-- Campo numérico com incremento de 0,5 hora --}}
                    <input type="number" name="tempo_parada_horas" class="form-control"
                           step="0.5" min="0" value="{{ old('tempo_parada_horas', 0) }}"
                           placeholder="ex: 2.5">
                </div>
                {{-- Grupo do campo Custo Total --}}
                <div class="form-group">
                    <label>Custo Total (R$)</label>
                    {{-- Campo numérico monetário com 2 casas decimais --}}
                    <input type="number" name="custo" class="form-control"
                           step="0.01" min="0" value="{{ old('custo', 0) }}"
                           placeholder="ex: 350.00">
                </div>
            </div> {{-- fim da linha de tempo e custo --}}
            {{-- Grupo do campo Peças Utilizadas --}}
            <div class="form-group">
                <label>Peças Utilizadas</label>
                <textarea name="pecas_utilizadas" class="form-control" rows="2"
                          placeholder="ex: Rolamento 6205, Correia B-52...">{{ old('pecas_utilizadas') }}</textarea>
            </div>
        </div> {{-- fim do bloco de conclusão --}}

        {{-- Bloco de agendamento da próxima preventiva; exibido pelo script quando concluída E tipo = preventiva --}}
        <div id="campos-preventiva" class="form-callout" style="display:none">
            {{-- Título do bloco de agendamento --}}
            <div class="form-callout-title">
                Agendar próxima preventiva <span>— gera uma nova O.S. automaticamente</span>
            </div>
            {{-- Grupo do campo Data da Próxima Preventiva --}}
            <div class="form-group">
                <label>Data da Próxima Manutenção Preventiva</label>
                <input type="date" name="proxima_preventiva" class="form-control"
                       value="{{ old('proxima_preventiva') }}">
                {{-- Dica informando que o campo é opcional --}}
                <div class="form-hint">Deixe em branco se não quiser agendar automaticamente.</div>
            </div>
        </div> {{-- fim do bloco de preventiva --}}

        {{-- Barra de botões de ação do formulário --}}
        <div class="form-actions">
            {{-- Botão para confirmar e salvar as alterações --}}
            <button type="submit" class="btn btn-primary">Salvar Alterações</button>
            {{-- Link para cancelar e voltar aos detalhes sem salvar --}}
            <a href="{{ route('ordens.show', $ordem) }}" class="btn btn-secondary">Cancelar</a>
        </div>
    </form>
</div> {{-- fim do form-card --}}

{{-- Injeta o script JS na seção "scripts" do layout --}}
@push('scripts')
<script>
    // Captura o select de status pelo id
    const statusSelect = document.getElementById('status-select');
    // Captura o select de tipo pelo atributo name
    const tipoSelect = document.querySelector('select[name="tipo"]');
    // Captura os blocos de conclusão e de preventiva
    const camposConclusao = document.getElementById('campos-conclusao');
    const camposPreventiva = document.getElementById('campos-preventiva');

    // Mostra/oculta os blocos extras conforme o status e o tipo selecionados
    function toggleCampos() {
        const isConcluida = statusSelect.value === 'concluida';
        const isPreventiva = tipoSelect.value === 'preventiva';

        // Dados de conclusão: somente quando o status for "concluida"
        camposConclusao.style.display = isConcluida ? 'block' : 'none';
        // Próxima preventiva: somente quando concluída E tipo preventiva
        camposPreventiva.style.display = (isConcluida && isPreventiva) ? 'block' : 'none';
    }

    // Reavalia ao mudar o status ou o tipo
    statusSelect.addEventListener('change', toggleCampos);
    tipoSelect.addEventListener('change', toggleCampos);
    // Executa ao carregar para refletir o estado inicial do formulário
    toggleCampos();
</script>
@endpush {{-- fim do bloco de scripts --}}

@endsection {{-- fim da seção content --}}
