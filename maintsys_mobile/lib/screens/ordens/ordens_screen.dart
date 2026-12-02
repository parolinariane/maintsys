import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../models/ordem_servico.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../widgets/empty_state.dart';
import '../../theme.dart';
import 'ordem_form_screen.dart';
import 'ordem_detail_screen.dart';

class OrdensScreen extends StatefulWidget {
  const OrdensScreen({super.key});

  @override
  State<OrdensScreen> createState() => _OrdensScreenState();
}

class _OrdensScreenState extends State<OrdensScreen> {
  late Future<List<OrdemServico>> _future;
  String? _filtroStatus;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    _future = DatabaseService.getOrdens(statusFiltro: _filtroStatus);
  }

  void _reload() => setState(() => _load());

  Future<void> _abrirFormulario() async {
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => const OrdemFormScreen()),
    );
    if (ok == true) _reload();
  }

  Future<void> _abrirDetalhe(OrdemServico o) async {
    await Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => OrdemDetailScreen(ordemId: o.id!)),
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
      body: Column(
        children: [
          _buildFiltros(),
          Expanded(
            child: RefreshIndicator(
              onRefresh: () async => _reload(),
              color: context.colors.red,
              child: FutureBuilder<List<OrdemServico>>(
                future: _future,
                builder: (context, snap) {
                  if (snap.connectionState == ConnectionState.waiting) {
                    return const Center(child: CircularProgressIndicator());
                  }
                  final lista = snap.data ?? [];
                  if (lista.isEmpty) {
                    return EmptyState(
                      icon: Icons.assignment_outlined,
                      message: _filtroStatus != null
                          ? 'Nenhuma ordem com este status.'
                          : 'Nenhuma ordem de serviço.',
                      actionLabel: 'Criar ordem',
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
          ),
        ],
      ),
    );
  }

  Widget _buildFiltros() {
    final c = context.colors;
    const filtros = [
      (null, 'Todas'),
      ('aberta', 'Abertas'),
      ('em_andamento', 'Em Andamento'),
      ('concluida', 'Concluídas'),
      ('cancelada', 'Canceladas'),
    ];
    return Container(
      decoration: BoxDecoration(
        color: c.surface,
        border: Border(bottom: BorderSide(color: c.border)),
      ),
      padding: const EdgeInsets.symmetric(vertical: 10),
      child: SingleChildScrollView(
        scrollDirection: Axis.horizontal,
        padding: const EdgeInsets.symmetric(horizontal: 12),
        child: Row(
          children: filtros.map((f) {
            final isSelected = _filtroStatus == f.$1;
            return Padding(
              padding: const EdgeInsets.only(right: 8),
              child: FilterChip(
                label: Text(f.$2),
                selected: isSelected,
                onSelected: (_) => setState(() {
                  _filtroStatus = f.$1;
                  _load();
                }),
                backgroundColor: c.surface,
                selectedColor: c.redSoft,
                checkmarkColor: c.red,
                side: BorderSide(
                  color: isSelected ? c.red.withValues(alpha: 0.35) : c.border,
                ),
                labelStyle: AppTheme.sans(
                  fontSize: 13,
                  color: isSelected ? c.red : c.text,
                  fontWeight: isSelected ? FontWeight.w600 : FontWeight.w500,
                ),
              ),
            );
          }).toList(),
        ),
      ),
    );
  }

  Widget _buildItem(OrdemServico o) {
    final c = context.colors;
    final fmt = DateFormat('dd/MM/yyyy');
    final dataAb = DateTime.tryParse(o.dataAbertura);

    return Card(
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => _abrirDetalhe(o),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              // Número da O.S. em mono vermelho (web .cell-code) + status
              Row(
                children: [
                  Expanded(
                    child: Text(
                      o.numero,
                      style: AppTheme.mono(
                        fontSize: 12.5,
                        color: c.red,
                        fontWeight: FontWeight.w600,
                      ),
                    ),
                  ),
                  StatusBadge.ordem(o.status),
                ],
              ),
              const SizedBox(height: 10),
              // Máquina em destaque com o técnico abaixo (web .cell-sub)
              Text(
                o.maquinaModelo ?? 'Máquina #${o.maquinaId}',
                style: AppTheme.sans(
                  fontSize: 15,
                  fontWeight: FontWeight.w600,
                  color: c.text,
                ),
                overflow: TextOverflow.ellipsis,
              ),
              const SizedBox(height: 2),
              Text(
                o.tecnicoNome ?? 'Técnico #${o.tecnicoId}',
                style: AppTheme.sans(fontSize: 12.5, color: c.muted),
                overflow: TextOverflow.ellipsis,
              ),
              if (o.descricao != null && o.descricao!.isNotEmpty) ...[
                const SizedBox(height: 8),
                Text(
                  o.descricao!,
                  maxLines: 2,
                  overflow: TextOverflow.ellipsis,
                  style: AppTheme.sans(fontSize: 13, color: c.muted),
                ),
              ],
              const SizedBox(height: 12),
              Row(
                children: [
                  StatusBadge.tipo(o.tipo),
                  const SizedBox(width: 6),
                  StatusBadge.prioridade(o.prioridade),
                  const Spacer(),
                  if (dataAb != null)
                    Text(
                      fmt.format(dataAb),
                      style: AppTheme.mono(fontSize: 11.5, color: c.muted),
                    ),
                ],
              ),
            ],
          ),
        ),
      ),
    );
  }
}
