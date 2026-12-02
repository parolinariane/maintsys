import 'package:flutter/material.dart';
import '../../models/maquina.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../widgets/empty_state.dart';
import '../../theme.dart';
import 'maquina_form_screen.dart';
import 'maquina_detail_screen.dart';

class MaquinasScreen extends StatefulWidget {
  const MaquinasScreen({super.key});

  @override
  State<MaquinasScreen> createState() => _MaquinasScreenState();
}

class _MaquinasScreenState extends State<MaquinasScreen> {
  late Future<List<Maquina>> _future;
  String? _filtroStatus;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    _future = DatabaseService.getMaquinas();
  }

  void _reload() => setState(() => _load());

  Future<void> _abrirFormulario([Maquina? maquina]) async {
    final resultado = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => MaquinaFormScreen(maquina: maquina)),
    );
    if (resultado == true) _reload();
  }

  Future<void> _abrirDetalhe(Maquina maquina) async {
    await Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => MaquinaDetailScreen(maquinaId: maquina.id!)),
    );
    _reload();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _abrirFormulario(),
        child: const Icon(Icons.add),
      ),
      body: Column(
        children: [
          _buildFiltros(),
          Expanded(
            child: RefreshIndicator(
              onRefresh: () async => _reload(),
              color: context.colors.red,
              child: FutureBuilder<List<Maquina>>(
                future: _future,
                builder: (context, snap) {
                  if (snap.connectionState == ConnectionState.waiting) {
                    return const Center(child: CircularProgressIndicator());
                  }
                  if (snap.hasError) {
                    return Center(child: Text('Erro: ${snap.error}'));
                  }
                  var lista = snap.data!;
                  if (_filtroStatus != null) {
                    lista = lista.where((m) => m.status == _filtroStatus).toList();
                  }
                  if (lista.isEmpty) {
                    return EmptyState(
                      icon: Icons.precision_manufacturing_outlined,
                      message: _filtroStatus != null
                          ? 'Nenhuma máquina com este status.'
                          : 'Nenhuma máquina cadastrada.',
                      actionLabel: 'Cadastrar máquina',
                      onAction: () => _abrirFormulario(),
                    );
                  }
                  return ListView.builder(
                    padding: const EdgeInsets.only(top: 8, bottom: 88),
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
      ('operacional', 'Operacional'),
      ('em_manutencao', 'Manutenção'),
      ('parada_critica', 'Crítica'),
      ('inativa', 'Inativa'),
    ];
    return Container(
      decoration: BoxDecoration(
        color: c.surface,
        border: Border(bottom: BorderSide(color: c.border)),
      ),
      padding: const EdgeInsets.symmetric(vertical: 8),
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
                onSelected: (_) => setState(() => _filtroStatus = f.$1),
                selectedColor: c.redSoft,
                checkmarkColor: c.red,
                side: BorderSide(
                  color: isSelected ? c.red.withValues(alpha: 0.4) : c.border,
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

  Widget _buildItem(Maquina m) {
    final c = context.colors;
    return Card(
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => _abrirDetalhe(m),
        child: Padding(
          padding: const EdgeInsets.all(16),
          child: Row(
            children: [
              Container(
                width: 44,
                height: 44,
                decoration: BoxDecoration(
                  color: c.redSoft,
                  borderRadius: BorderRadius.circular(12),
                ),
                child: Icon(Icons.precision_manufacturing_outlined,
                    color: c.red, size: 22),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(
                      m.modelo,
                      style: AppTheme.sans(
                        color: c.text,
                        fontWeight: FontWeight.w600,
                        fontSize: 15,
                      ),
                    ),
                    const SizedBox(height: 2),
                    Text(
                      m.fabricante,
                      style: AppTheme.sans(color: c.muted, fontSize: 12.5),
                    ),
                    const SizedBox(height: 4),
                    Row(
                      children: [
                        Text(
                          m.numeroSerie,
                          style: AppTheme.mono(fontSize: 12, color: c.red),
                        ),
                        const SizedBox(width: 10),
                        Icon(Icons.location_on_outlined, size: 13, color: c.muted),
                        const SizedBox(width: 2),
                        Expanded(
                          child: Text(
                            m.localizacao,
                            style: AppTheme.sans(color: c.muted, fontSize: 12),
                            overflow: TextOverflow.ellipsis,
                          ),
                        ),
                      ],
                    ),
                    const SizedBox(height: 8),
                    StatusBadge.maquina(m.status),
                  ],
                ),
              ),
              Icon(Icons.chevron_right, color: c.muted),
            ],
          ),
        ),
      ),
    );
  }
}
