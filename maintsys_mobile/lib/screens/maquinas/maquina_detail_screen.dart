import 'package:flutter/material.dart';
import 'package:intl/intl.dart';
import '../../models/maquina.dart';
import '../../models/ordem_servico.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../theme.dart';
import 'maquina_form_screen.dart';
import '../ordens/ordem_detail_screen.dart';

class MaquinaDetailScreen extends StatefulWidget {
  final int maquinaId;
  const MaquinaDetailScreen({super.key, required this.maquinaId});

  @override
  State<MaquinaDetailScreen> createState() => _MaquinaDetailScreenState();
}

class _MaquinaDetailScreenState extends State<MaquinaDetailScreen> {
  Maquina? _maquina;
  List<OrdemServico> _ordens = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final m = await DatabaseService.getMaquinaById(widget.maquinaId);
    final o = await DatabaseService.getOrdensByMaquina(widget.maquinaId);
    if (mounted) setState(() { _maquina = m; _ordens = o; _loading = false; });
  }

  Future<void> _editar() async {
    if (_maquina == null) return;
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => MaquinaFormScreen(maquina: _maquina)),
    );
    if (ok == true) _load();
  }

  Future<void> _excluir() async {
    if (_maquina == null) return;
    final pode = await DatabaseService.canDeleteMaquina(_maquina!.id!);
    if (!mounted) return;
    if (!pode) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: const Text('Não é possível excluir: máquina possui ordens vinculadas.'),
        backgroundColor: context.colors.redBadge,
      ));
      return;
    }
    final confirma = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Excluir máquina'),
        content: Text('Excluir "${_maquina!.modelo}"? Esta ação não pode ser desfeita.'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancelar')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: Text('Excluir', style: TextStyle(color: ctx.colors.redBadge)),
          ),
        ],
      ),
    );
    if (confirma == true) {
      await DatabaseService.deleteMaquina(_maquina!.id!);
      if (mounted) Navigator.pop(context);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) {
      return const Scaffold(body: Center(child: CircularProgressIndicator()));
    }
    if (_maquina == null) {
      return const Scaffold(body: Center(child: Text('Máquina não encontrada.')));
    }
    final m = _maquina!;
    return Scaffold(
      appBar: AppBar(
        title: Text(m.modelo, overflow: TextOverflow.ellipsis),
        actions: [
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
          _buildInfoCard(m),
          const SizedBox(height: 24),
          _buildOrdensSection(),
        ],
      ),
    );
  }

  Widget _buildInfoCard(Maquina m) {
    final c = context.colors;
    final fmt = DateFormat('dd/MM/yyyy');
    final dataCad = DateTime.tryParse(m.dataCadastro);
    return Card(
      margin: EdgeInsets.zero,
      child: Padding(
        padding: const EdgeInsets.fromLTRB(20, 20, 20, 6),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  width: 56,
                  height: 56,
                  decoration: BoxDecoration(
                    color: c.redSoft,
                    borderRadius: BorderRadius.circular(AppTheme.radius),
                  ),
                  child: Icon(Icons.precision_manufacturing_outlined,
                      color: c.red, size: 26),
                ),
                const SizedBox(width: 16),
                Expanded(
                  child: Column(
                    crossAxisAlignment: CrossAxisAlignment.start,
                    children: [
                      Text(m.modelo,
                          style: AppTheme.sans(
                            color: c.text,
                            fontSize: 18,
                            fontWeight: FontWeight.w700,
                            letterSpacing: -0.2,
                          )),
                      const SizedBox(height: 2),
                      Text(m.fabricante,
                          style: AppTheme.sans(color: c.muted, fontSize: 13)),
                    ],
                  ),
                ),
                const SizedBox(width: 8),
                StatusBadge.maquina(m.status),
              ],
            ),
            const SizedBox(height: 16),
            _info('Nº de Série', m.numeroSerie, mono: true),
            _info('Localização', m.localizacao),
            _info('Cadastro',
                dataCad != null ? fmt.format(dataCad) : m.dataCadastro),
            if (m.descricao != null && m.descricao!.isNotEmpty)
              _info('Descrição', m.descricao!),
          ],
        ),
      ),
    );
  }

  /// Linha rótulo/valor no estilo do web (.detail-row).
  Widget _info(String label, String valor, {bool mono = false}) {
    final c = context.colors;
    return Container(
      padding: const EdgeInsets.symmetric(vertical: 13),
      decoration: BoxDecoration(
        border: Border(top: BorderSide(color: c.border)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          SizedBox(
            width: 110,
            child: Text(label, style: AppTheme.sans(color: c.muted, fontSize: 13)),
          ),
          Expanded(
            child: Text(
              valor,
              textAlign: TextAlign.right,
              style: mono
                  ? AppTheme.mono(fontSize: 13, color: c.red, fontWeight: FontWeight.w600)
                  : AppTheme.sans(color: c.text, fontSize: 14, fontWeight: FontWeight.w600),
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildOrdensSection() {
    final c = context.colors;
    return Column(
      crossAxisAlignment: CrossAxisAlignment.start,
      children: [
        Padding(
          padding: const EdgeInsets.only(left: 4, bottom: 10),
          child: Text('Ordens de Serviço'.toUpperCase(),
              style: AppTheme.sectionLabel(context)),
        ),
        if (_ordens.isEmpty)
          Container(
            padding: const EdgeInsets.all(24),
            decoration: BoxDecoration(
              color: c.surface,
              borderRadius: BorderRadius.circular(AppTheme.radius),
              border: Border.all(color: c.border),
            ),
            child: Center(
              child: Text('Nenhuma ordem vinculada.',
                  style: AppTheme.sans(color: c.muted, fontSize: 14)),
            ),
          )
        else
          ..._ordens.map((o) => Card(
                margin: const EdgeInsets.only(bottom: 8),
                clipBehavior: Clip.antiAlias,
                child: ListTile(
                  contentPadding: const EdgeInsets.symmetric(horizontal: 16, vertical: 2),
                  title: Text(o.numero,
                      style: AppTheme.mono(
                          fontSize: 13, color: c.red, fontWeight: FontWeight.w600)),
                  subtitle: Padding(
                    padding: const EdgeInsets.only(top: 2),
                    child: Text('${o.tipoLabel} • ${o.prioridadeLabel}',
                        style: AppTheme.sans(color: c.muted, fontSize: 12.5)),
                  ),
                  trailing: Row(
                    mainAxisSize: MainAxisSize.min,
                    children: [
                      StatusBadge.ordem(o.status),
                      const SizedBox(width: 4),
                      Icon(Icons.chevron_right, color: c.muted),
                    ],
                  ),
                  onTap: () async {
                    await Navigator.push(
                      context,
                      MaterialPageRoute(
                          builder: (_) => OrdemDetailScreen(ordemId: o.id!)),
                    );
                    _load();
                  },
                ),
              )),
      ],
    );
  }
}
