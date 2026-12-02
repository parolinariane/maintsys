import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../models/historico_manutencao.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../widgets/empty_state.dart';
import '../../theme.dart';
import 'historico_form_screen.dart';
import 'historico_detail_screen.dart';

class HistoricoScreen extends StatefulWidget {
  const HistoricoScreen({super.key});

  @override
  State<HistoricoScreen> createState() => _HistoricoScreenState();
}

class _HistoricoScreenState extends State<HistoricoScreen> {
  late Future<List<HistoricoManutencao>> _future;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    _future = DatabaseService.getHistorico();
  }

  void _reload() => setState(() => _load());

  Future<void> _abrirFormulario() async {
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => const HistoricoFormScreen()),
    );
    if (ok == true) _reload();
  }

  Future<void> _abrirDetalhe(HistoricoManutencao h) async {
    await Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => HistoricoDetailScreen(historicoId: h.id!)),
    );
    _reload();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: _abrirFormulario,
        child: const Icon(Icons.add),
      ),
      body: RefreshIndicator(
        onRefresh: () async => _reload(),
        color: context.colors.red,
        child: FutureBuilder<List<HistoricoManutencao>>(
          future: _future,
          builder: (context, snap) {
            if (snap.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            final lista = snap.data ?? [];
            if (lista.isEmpty) {
              return EmptyState(
                icon: Icons.history,
                message: 'Nenhum registro no histórico.',
                actionLabel: 'Registrar manutenção',
                onAction: _abrirFormulario,
              );
            }
            return ListView.builder(
              padding: const EdgeInsets.only(top: 10, bottom: 88),
              itemCount: lista.length,
              itemBuilder: (_, i) => _buildItem(lista[i]),
            );
          },
        ),
      ),
    );
  }

  Widget _buildItem(HistoricoManutencao h) {
    final c = context.colors;
    final fmt = DateFormat('dd/MM/yyyy');
    final dataInicio = h.dataInicio != null ? DateTime.tryParse(h.dataInicio!) : null;
    final dataFim = h.dataFim != null ? DateTime.tryParse(h.dataFim!) : null;
    // Mesmo tom do badge de tipo: preventiva = azul, corretiva = laranja.
    final tom = h.tipo == 'preventiva' ? c.blue : c.orange;
    final dataStyle = AppTheme.mono(fontSize: 11.5, color: c.muted);

    return Card(
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => _abrirDetalhe(h),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Row(
                children: [
                  Container(
                    width: 40,
                    height: 40,
                    decoration: BoxDecoration(
                      color: c.soft(tom),
                      borderRadius: BorderRadius.circular(AppTheme.radiusSm),
                    ),
                    child: Icon(
                      h.tipo == 'preventiva' ? Icons.shield_outlined : Icons.build_outlined,
                      color: tom,
                      size: 20,
                    ),
                  ),
                  const SizedBox(width: 12),
                  Expanded(
                    child: Column(
                      crossAxisAlignment: CrossAxisAlignment.start,
                      children: [
                        Text(
                          h.maquinaModelo ?? 'Máquina #${h.maquinaId}',
                          overflow: TextOverflow.ellipsis,
                          style: AppTheme.sans(
                            fontWeight: FontWeight.w600,
                            fontSize: 15,
                            color: c.text,
                          ),
                        ),
                        const SizedBox(height: 2),
                        Text(
                          h.tecnicoNome ?? 'Técnico #${h.tecnicoId}',
                          overflow: TextOverflow.ellipsis,
                          style: AppTheme.sans(color: c.muted, fontSize: 12.5),
                        ),
                      ],
                    ),
                  ),
                  const SizedBox(width: 8),
                  StatusBadge.tipo(h.tipo),
                ],
              ),
              if (h.descricao != null && h.descricao!.isNotEmpty) ...[
                const SizedBox(height: 10),
                Text(
                  h.descricao!,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: AppTheme.sans(color: c.muted, fontSize: 13),
                ),
              ],
              const SizedBox(height: 12),
              Divider(height: 1, color: c.border),
              const SizedBox(height: 10),
              Row(
                children: [
                  if (dataInicio != null) ...[
                    Icon(Icons.calendar_today_outlined, size: 12, color: c.muted),
                    const SizedBox(width: 5),
                    Text(fmt.format(dataInicio), style: dataStyle),
                    if (dataFim != null) ...[
                      Text(' → ', style: dataStyle),
                      Text(fmt.format(dataFim), style: dataStyle),
                    ],
                  ],
                  const Spacer(),
                  if (h.custo != null)
                    Text(
                      'R\$ ${h.custo!.toStringAsFixed(2)}',
                      style: AppTheme.mono(
                        fontWeight: FontWeight.w600,
                        fontSize: 13,
                        color: c.text,
                      ),
                    ),
                ],
              ),
              if (h.ordemNumero != null) ...[
                const SizedBox(height: 6),
                Row(
                  children: [
                    Icon(Icons.assignment_outlined, size: 12, color: c.muted),
                    const SizedBox(width: 5),
                    Text.rich(
                      TextSpan(
                        children: [
                          TextSpan(text: 'O.S.: ', style: AppTheme.sans(fontSize: 11.5, color: c.muted)),
                          TextSpan(
                            text: h.ordemNumero!,
                            style: AppTheme.mono(fontSize: 11.5, color: c.red, fontWeight: FontWeight.w600),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ],
            ],
          ),
        ),
      ),
    );
  }
}
