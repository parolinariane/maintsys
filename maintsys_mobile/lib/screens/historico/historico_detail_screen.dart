import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../models/historico_manutencao.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../theme.dart';

class HistoricoDetailScreen extends StatefulWidget {
  final int historicoId;
  const HistoricoDetailScreen({super.key, required this.historicoId});

  @override
  State<HistoricoDetailScreen> createState() => _HistoricoDetailScreenState();
}

class _HistoricoDetailScreenState extends State<HistoricoDetailScreen> {
  HistoricoManutencao? _historico;
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final h = await DatabaseService.getHistoricoById(widget.historicoId);
    if (mounted) setState(() { _historico = h; _loading = false; });
  }

  Future<void> _excluir() async {
    final confirma = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Excluir registro'),
        content: const Text('Excluir este registro do histórico?'),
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
      await DatabaseService.deleteHistorico(widget.historicoId);
      if (mounted) Navigator.pop(context);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Scaffold(body: Center(child: CircularProgressIndicator()));
    if (_historico == null) {
      return const Scaffold(body: Center(child: Text('Registro não encontrado.')));
    }
    final c = context.colors;
    final h = _historico!;
    final fmt = DateFormat('dd/MM/yyyy HH:mm');
    final dataInicio = h.dataInicio != null ? DateTime.tryParse(h.dataInicio!) : null;
    final dataFim = h.dataFim != null ? DateTime.tryParse(h.dataFim!) : null;
    // Mesmo tom do badge de tipo: preventiva = azul, corretiva = laranja.
    final tom = h.tipo == 'preventiva' ? c.blue : c.orange;

    final rows = <Widget>[
      if (h.ordemNumero != null)
        _info('O.S. Vinculada', h.ordemNumero!, mono: true, cor: c.red),
      if (dataInicio != null) _info('Início', fmt.format(dataInicio), mono: true),
      if (dataFim != null) _info('Fim', fmt.format(dataFim), mono: true),
      if (h.tempoParadaHoras != null)
        _info('Tempo parado', '${h.tempoParadaHoras!.toStringAsFixed(1)}h', mono: true),
      if (h.custo != null)
        _info('Custo total', 'R\$ ${h.custo!.toStringAsFixed(2)}', mono: true),
    ];

    return Scaffold(
      appBar: AppBar(
        title: const Text('Histórico de Manutenção'),
        actions: [
          IconButton(
            icon: Icon(Icons.delete_outline, color: c.redBadge),
            onPressed: _excluir,
          ),
        ],
      ),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          Card(
            margin: EdgeInsets.zero,
            child: Padding(
              padding: EdgeInsets.fromLTRB(16, 16, 16, rows.isEmpty ? 16 : 6),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  // Cabeçalho da ficha (web .detail-hero)
                  Row(
                    children: [
                      Container(
                        width: 52,
                        height: 52,
                        decoration: BoxDecoration(
                          color: c.soft(tom),
                          borderRadius: BorderRadius.circular(AppTheme.radius),
                        ),
                        child: Icon(
                          h.tipo == 'preventiva'
                              ? Icons.shield_outlined
                              : Icons.build_outlined,
                          color: tom,
                          size: 26,
                        ),
                      ),
                      const SizedBox(width: 14),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(h.maquinaModelo ?? 'Máquina #${h.maquinaId}',
                                style: AppTheme.sans(
                                  fontSize: 17,
                                  fontWeight: FontWeight.w700,
                                  color: c.text,
                                  letterSpacing: -0.2,
                                )),
                            const SizedBox(height: 2),
                            Text(h.tecnicoNome ?? 'Técnico #${h.tecnicoId}',
                                style: AppTheme.sans(fontSize: 13, color: c.muted)),
                          ],
                        ),
                      ),
                      const SizedBox(width: 8),
                      StatusBadge.tipo(h.tipo),
                    ],
                  ),
                  if (rows.isNotEmpty) ...[
                    const SizedBox(height: 14),
                    Divider(height: 1, color: c.border),
                    for (var i = 0; i < rows.length; i++) ...[
                      if (i > 0) Divider(height: 1, color: c.border),
                      rows[i],
                    ],
                  ],
                ],
              ),
            ),
          ),
          if (h.descricao != null && h.descricao!.isNotEmpty) ...[
            const SizedBox(height: 12),
            _buildSecao('Descrição', h.descricao!, Icons.description_outlined),
          ],
          if (h.solucao != null && h.solucao!.isNotEmpty) ...[
            const SizedBox(height: 12),
            _buildSecao('Solução Aplicada', h.solucao!, Icons.task_alt, tom: c.green),
          ],
          if (h.pecasUtilizadas != null && h.pecasUtilizadas!.isNotEmpty) ...[
            const SizedBox(height: 12),
            _buildSecao('Peças Utilizadas', h.pecasUtilizadas!, Icons.inventory_2_outlined),
          ],
          if (h.observacoes != null && h.observacoes!.isNotEmpty) ...[
            const SizedBox(height: 12),
            _buildSecao('Observações', h.observacoes!, Icons.notes),
          ],
          const SizedBox(height: 20),
        ],
      ),
    );
  }

  /// Linha rótulo/valor da ficha (web .detail-row / .detail-label / .detail-value).
  Widget _info(String label, String valor, {bool mono = false, Color? cor}) {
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
                  ? AppTheme.mono(fontSize: 13, fontWeight: FontWeight.w600, color: cor ?? c.text)
                  : AppTheme.sans(fontSize: 14, fontWeight: FontWeight.w600, color: cor ?? c.text),
            ),
          ),
        ],
      ),
    );
  }

  /// Seção de texto com rótulo mono em maiúsculas (web .section-label).
  /// Com [tom], vira um destaque tingido (web .card-success / .form-callout).
  Widget _buildSecao(String titulo, String conteudo, IconData icon, {Color? tom}) {
    final c = context.colors;
    final labelColor = tom ?? c.muted;
    return Container(
      padding: const EdgeInsets.all(16),
      decoration: BoxDecoration(
        color: tom != null ? c.soft(tom) : c.surface,
        borderRadius: BorderRadius.circular(AppTheme.radius),
        border: Border.all(color: tom != null ? tom.withValues(alpha: 0.45) : c.border),
      ),
      child: Column(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Row(
            children: [
              Icon(icon, size: 15, color: labelColor),
              const SizedBox(width: 6),
              Text(
                titulo.toUpperCase(),
                style: AppTheme.sectionLabel(context).copyWith(color: labelColor),
              ),
            ],
          ),
          const SizedBox(height: 10),
          Text(conteudo,
              style: AppTheme.sans(fontSize: 14, color: c.text).copyWith(height: 1.6)),
        ],
      ),
    );
  }
}
