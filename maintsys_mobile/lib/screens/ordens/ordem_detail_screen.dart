import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../models/ordem_servico.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../theme.dart';
import 'ordem_form_screen.dart';

class OrdemDetailScreen extends StatefulWidget {
  final int ordemId;
  const OrdemDetailScreen({super.key, required this.ordemId});

  @override
  State<OrdemDetailScreen> createState() => _OrdemDetailScreenState();
}

class _OrdemDetailScreenState extends State<OrdemDetailScreen> {
  OrdemServico? _ordem;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final o = await DatabaseService.getOrdemById(widget.ordemId);
    if (mounted) setState(() { _ordem = o; _loading = false; });
  }

  Future<void> _iniciar() async {
    await DatabaseService.iniciarOrdem(widget.ordemId);
    _load();
  }

  Future<void> _cancelar() async {
    final confirma = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Cancelar ordem'),
        content: const Text('Confirma o cancelamento desta O.S.?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            style: TextButton.styleFrom(foregroundColor: ctx.colors.muted),
            child: const Text('Não'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            style: TextButton.styleFrom(foregroundColor: ctx.colors.redBadge),
            child: const Text('Cancelar O.S.'),
          ),
        ],
      ),
    );
    if (confirma == true) {
      await DatabaseService.cancelarOrdem(widget.ordemId);
      _load();
    }
  }

  Future<void> _concluir() async {
    final solucaoCtrl = TextEditingController();
    final pecasCtrl = TextEditingController();
    final tempoCtrl = TextEditingController();
    final custoCtrl = TextEditingController();
    final obsCtrl = TextEditingController();

    final ok = await showModalBottomSheet<bool>(
      context: context,
      isScrollControlled: true,
      shape: const RoundedRectangleBorder(
          borderRadius: BorderRadius.vertical(top: Radius.circular(20))),
      builder: (ctx) => Padding(
        padding: EdgeInsets.fromLTRB(
            16, 16, 16, MediaQuery.of(ctx).viewInsets.bottom + 16),
        child: SingleChildScrollView(
          child: Column(
            mainAxisSize: MainAxisSize.min,
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Center(
                child: Container(
                  width: 36,
                  height: 4,
                  margin: const EdgeInsets.only(bottom: 14),
                  decoration: BoxDecoration(
                    color: ctx.colors.borderHi,
                    borderRadius: BorderRadius.circular(999),
                  ),
                ),
              ),
              Text('Concluir Ordem de Serviço',
                  style: AppTheme.sans(
                    fontSize: 18,
                    fontWeight: FontWeight.w700,
                    color: ctx.colors.text,
                    letterSpacing: -0.2,
                  )),
              const SizedBox(height: 16),
              TextField(
                controller: solucaoCtrl,
                maxLines: 3,
                decoration: const InputDecoration(
                  labelText: 'Solução aplicada *',
                ),
              ),
              const SizedBox(height: 12),
              TextField(
                controller: pecasCtrl,
                decoration: const InputDecoration(
                  labelText: 'Peças utilizadas',
                ),
              ),
              const SizedBox(height: 12),
              Row(
                children: [
                  Expanded(
                    child: TextField(
                      controller: tempoCtrl,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: 'Tempo parado (h)',
                      ),
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: TextField(
                      controller: custoCtrl,
                      keyboardType: TextInputType.number,
                      decoration: const InputDecoration(
                        labelText: 'Custo (R\$)',
                      ),
                    ),
                  ),
                ],
              ),
              const SizedBox(height: 12),
              TextField(
                controller: obsCtrl,
                maxLines: 2,
                decoration: const InputDecoration(
                  labelText: 'Observações',
                ),
              ),
              const SizedBox(height: 20),
              SizedBox(
                width: double.infinity,
                child: ElevatedButton(
                  onPressed: () {
                    if (solucaoCtrl.text.trim().isEmpty) {
                      ScaffoldMessenger.of(ctx).showSnackBar(
                        const SnackBar(
                            content: Text('Informe a solução aplicada.')),
                      );
                      return;
                    }
                    Navigator.pop(ctx, true);
                  },
                  child: const Text('Concluir O.S.'),
                ),
              ),
            ],
          ),
        ),
      ),
    );

    if (ok == true) {
      await DatabaseService.concluirOrdem(
        widget.ordemId,
        solucaoCtrl.text.trim(),
        pecasUtilizadas:
            pecasCtrl.text.trim().isEmpty ? null : pecasCtrl.text.trim(),
        tempoParadaHoras: double.tryParse(tempoCtrl.text.trim()),
        custo: double.tryParse(custoCtrl.text.trim()),
        observacoes:
            obsCtrl.text.trim().isEmpty ? null : obsCtrl.text.trim(),
      );
      _load();
    }
  }

  Future<void> _editar() async {
    if (_ordem == null) return;
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => OrdemFormScreen(ordem: _ordem)),
    );
    if (ok == true) _load();
  }

  Future<void> _excluir() async {
    final confirma = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Excluir ordem'),
        content: const Text('Excluir esta O.S.? Esta ação não pode ser desfeita.'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx, false),
            style: TextButton.styleFrom(foregroundColor: ctx.colors.muted),
            child: const Text('Cancelar'),
          ),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            style: TextButton.styleFrom(foregroundColor: ctx.colors.redBadge),
            child: const Text('Excluir'),
          ),
        ],
      ),
    );
    if (confirma == true) {
      await DatabaseService.deleteOrdem(widget.ordemId);
      if (mounted) Navigator.pop(context);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Scaffold(body: Center(child: CircularProgressIndicator()));
    if (_ordem == null) {
      return const Scaffold(body: Center(child: Text('Ordem não encontrada.')));
    }
    final o = _ordem!;

    return Scaffold(
      appBar: AppBar(
        title: Text(o.numero, style: AppTheme.mono(
          fontSize: 17,
          fontWeight: FontWeight.w700,
          color: context.colors.text,
        )),
        actions: [
          if (!o.isConcluida && !o.isCancelada)
            IconButton(icon: const Icon(Icons.edit_outlined), onPressed: _editar),
          IconButton(
            icon: Icon(Icons.delete_outline, color: context.colors.redBadge),
            onPressed: _excluir,
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _buildStatusCard(o),
          const SizedBox(height: 12),
          _buildDetalhesCard(o),
          if (o.descricao != null && o.descricao!.isNotEmpty) ...[
            const SizedBox(height: 12),
            _buildDescricaoCard(o),
          ],
          if (o.solucao != null) ...[
            const SizedBox(height: 12),
            _buildSolucaoCard(o),
          ],
          const SizedBox(height: 20),
          _buildAcoes(o),
        ],
      ),
    );
  }

  /// Cabeçalho da ficha (web .detail-hero): ícone em fundo vermelho suave,
  /// número da O.S. em mono e badges de status, prioridade e tipo.
  Widget _buildStatusCard(OrdemServico o) {
    final c = context.colors;
    return Card(
      margin: EdgeInsets.zero,
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Row(
          children: [
            Container(
              width: 52,
              height: 52,
              decoration: BoxDecoration(
                color: c.redSoft,
                borderRadius: BorderRadius.circular(AppTheme.radius),
              ),
              child: Icon(Icons.assignment_outlined, color: c.red, size: 26),
            ),
            const SizedBox(width: 14),
            Expanded(
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Text(o.numero,
                      style: AppTheme.mono(
                        fontSize: 16,
                        fontWeight: FontWeight.w700,
                        color: c.red,
                      )),
                  const SizedBox(height: 8),
                  Wrap(
                    spacing: 6,
                    runSpacing: 6,
                    children: [
                      StatusBadge.ordem(o.status),
                      StatusBadge.prioridade(o.prioridade),
                      StatusBadge.tipo(o.tipo),
                    ],
                  ),
                ],
              ),
            ),
          ],
        ),
      ),
    );
  }

  Widget _buildDetalhesCard(OrdemServico o) {
    final c = context.colors;
    final fmt = DateFormat('dd/MM/yyyy HH:mm');
    final fmtD = DateFormat('dd/MM/yyyy');
    final dataAb = DateTime.tryParse(o.dataAbertura);
    final dataPrev = o.dataPrevista != null ? DateTime.tryParse(o.dataPrevista!) : null;
    final dataCon = o.dataConclusao != null ? DateTime.tryParse(o.dataConclusao!) : null;

    final rows = <Widget>[
      _info('Máquina', o.maquinaModelo ?? '#${o.maquinaId}'),
      _info('Técnico', o.tecnicoNome ?? '#${o.tecnicoId}'),
      if (dataAb != null) _info('Abertura', fmt.format(dataAb), mono: true),
      if (dataPrev != null) _info('Previsão', fmtD.format(dataPrev), mono: true),
      if (dataCon != null) _info('Conclusão', fmt.format(dataCon), mono: true),
    ];

    return Card(
      margin: EdgeInsets.zero,
      child: Padding(
        padding: const EdgeInsets.fromLTRB(16, 16, 16, 6),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Detalhes'.toUpperCase(), style: AppTheme.sectionLabel(context)),
            const SizedBox(height: 4),
            for (var i = 0; i < rows.length; i++) ...[
              if (i > 0) Divider(height: 1, color: c.border),
              rows[i],
            ],
          ],
        ),
      ),
    );
  }

  Widget _buildDescricaoCard(OrdemServico o) {
    final c = context.colors;
    return Card(
      margin: EdgeInsets.zero,
      child: Padding(
        padding: const EdgeInsets.all(16),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Text('Descrição'.toUpperCase(), style: AppTheme.sectionLabel(context)),
            const SizedBox(height: 10),
            Text(o.descricao!,
                style: AppTheme.sans(fontSize: 14, color: c.text).copyWith(height: 1.6)),
          ],
        ),
      ),
    );
  }

  /// Card de solução no estilo do web (.card-success): borda e rótulo verdes.
  Widget _buildSolucaoCard(OrdemServico o) {
    final c = context.colors;
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: c.soft(c.green),
        borderRadius: BorderRadius.circular(AppTheme.radius),
        border: Border.all(color: c.green.withValues(alpha: 0.45)),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(Icons.task_alt, color: c.green, size: 16),
              const SizedBox(width: 6),
              Text('Solução Aplicada'.toUpperCase(),
                  style: AppTheme.sectionLabel(context).copyWith(color: c.green)),
            ],
          ),
          const SizedBox(height: 10),
          Text(o.solucao!,
              style: AppTheme.sans(fontSize: 14, color: c.text).copyWith(height: 1.6)),
        ],
      ),
    );
  }

  Widget _buildAcoes(OrdemServico o) {
    final c = context.colors;
    if (o.isConcluida || o.isCancelada) {
      final tom = o.isConcluida ? c.green : c.gray;
      return Container(
        padding: const EdgeInsets.all(14),
        decoration: BoxDecoration(
          color: c.soft(tom),
          borderRadius: BorderRadius.circular(AppTheme.radiusSm),
          border: Border.all(color: tom.withValues(alpha: 0.3)),
        ),
        child: Center(
          child: Text(
            o.isConcluida ? 'Ordem concluída.' : 'Ordem cancelada.',
            style: AppTheme.sans(fontSize: 14, fontWeight: FontWeight.w600, color: tom),
          ),
        ),
      );
    }

    return Column(
      crossAxisAlignment: CrossAxisAlignment.stretch,
      children: [
        if (o.isAberta)
          ElevatedButton.icon(
            icon: const Icon(Icons.play_arrow),
            label: const Text('Iniciar Atendimento'),
            onPressed: _iniciar,
          ),
        if (o.isEmAndamento) ...[
          ElevatedButton.icon(
            icon: const Icon(Icons.task_alt),
            label: const Text('Concluir Ordem'),
            onPressed: _concluir,
          ),
          const SizedBox(height: 8),
        ],
        if (!o.isCancelada) ...[
          if (o.isAberta) const SizedBox(height: 8),
          OutlinedButton.icon(
            icon: const Icon(Icons.cancel_outlined),
            label: const Text('Cancelar O.S.'),
            onPressed: _cancelar,
            style: OutlinedButton.styleFrom(
              foregroundColor: c.redBadge,
              side: BorderSide(color: c.redBadge.withValues(alpha: 0.5)),
            ),
          ),
        ],
      ],
    );
  }

  /// Linha rótulo/valor da ficha (web .detail-row / .detail-label / .detail-value).
  Widget _info(String label, String valor, {bool mono = false}) {
    final c = context.colors;
    return Padding(
      padding: const EdgeInsets.symmetric(vertical: 12),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Text(label, style: AppTheme.sans(fontSize: 13, color: c.muted)),
          const SizedBox(width: 16),
          Expanded(
            child: Text(
              valor,
              textAlign: TextAlign.right,
              style: mono
                  ? AppTheme.mono(fontSize: 13, fontWeight: FontWeight.w600, color: c.text)
                  : AppTheme.sans(fontSize: 14, fontWeight: FontWeight.w600, color: c.text),
            ),
          ),
        ],
      ),
    );
  }
}
