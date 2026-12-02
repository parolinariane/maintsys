import 'package:flutter/material.dart';
import '../../models/tecnico.dart';
import '../../models/ordem_servico.dart';
import '../../services/database_service.dart';
import '../../widgets/status_badge.dart';
import '../../theme.dart';
import 'tecnico_form_screen.dart';
import '../ordens/ordem_detail_screen.dart';

class TecnicoDetailScreen extends StatefulWidget {
  final int tecnicoId;
  const TecnicoDetailScreen({super.key, required this.tecnicoId});

  @override
  State<TecnicoDetailScreen> createState() => _TecnicoDetailScreenState();
}

class _TecnicoDetailScreenState extends State<TecnicoDetailScreen> {
  Tecnico? _tecnico;
  List<OrdemServico> _ordens = [];
  bool _loading = true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final t = await DatabaseService.getTecnicoById(widget.tecnicoId);
    final todas = await DatabaseService.getOrdens();
    final ordens = todas.where((o) => o.tecnicoId == widget.tecnicoId).toList();
    if (mounted) setState(() { _tecnico = t; _ordens = ordens; _loading = false; });
  }

  Future<void> _editar() async {
    if (_tecnico == null) return;
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => TecnicoFormScreen(tecnico: _tecnico)),
    );
    if (ok == true) _load();
  }

  Future<void> _excluir() async {
    if (_tecnico == null) return;
    final pode = await DatabaseService.canDeleteTecnico(_tecnico!.id!);
    if (!mounted) return;
    if (!pode) {
      ScaffoldMessenger.of(context).showSnackBar(SnackBar(
        content: const Text('Não é possível excluir: técnico possui ordens vinculadas.'),
        backgroundColor: context.colors.redBadge,
      ));
      return;
    }
    final confirma = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Excluir técnico'),
        content: Text('Excluir "${_tecnico!.nome}"?'),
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
      await DatabaseService.deleteTecnico(_tecnico!.id!);
      if (mounted) Navigator.pop(context);
    }
  }

  @override
  Widget build(BuildContext context) {
    if (_loading) return const Scaffold(body: Center(child: CircularProgressIndicator()));
    if (_tecnico == null) return const Scaffold(body: Center(child: Text('Técnico não encontrado.')));
    final t = _tecnico!;
    final c = context.colors;

    return Scaffold(
      appBar: AppBar(
        title: Text(t.nome, overflow: TextOverflow.ellipsis),
        actions: [
          IconButton(icon: const Icon(Icons.edit_outlined), onPressed: _editar),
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
              padding: const EdgeInsets.fromLTRB(20, 20, 20, 6),
              child: Column(
                crossAxisAlignment: CrossAxisAlignment.start,
                children: [
                  Row(
                    children: [
                      CircleAvatar(
                        radius: 28,
                        backgroundColor: c.red,
                        child: Text(
                          t.nome.substring(0, 1).toUpperCase(),
                          style: AppTheme.sans(
                            color: Colors.white,
                            fontWeight: FontWeight.w700,
                            fontSize: 22,
                          ),
                        ),
                      ),
                      const SizedBox(width: 16),
                      Expanded(
                        child: Column(
                          crossAxisAlignment: CrossAxisAlignment.start,
                          children: [
                            Text(t.nome,
                                style: AppTheme.sans(
                                  color: c.text,
                                  fontSize: 18,
                                  fontWeight: FontWeight.w700,
                                  letterSpacing: -0.2,
                                )),
                            const SizedBox(height: 2),
                            Text(t.especialidade,
                                style: AppTheme.sans(color: c.muted, fontSize: 13)),
                          ],
                        ),
                      ),
                      const SizedBox(width: 8),
                      StatusBadge(
                        label: t.ativo ? 'Ativo' : 'Inativo',
                        tone: t.ativo ? BadgeTone.green : BadgeTone.gray,
                        fontSize: 12,
                      ),
                    ],
                  ),
                  const SizedBox(height: 16),
                  _info('Matrícula', t.matricula, mono: true),
                  _info('E-mail', t.email),
                  if (t.telefone != null)
                    _info('Telefone', t.telefone!),
                ],
              ),
            ),
          ),
          const SizedBox(height: 24),
          Padding(
            padding: const EdgeInsets.only(left: 4, bottom: 10),
            child: Text('Ordens Vinculadas'.toUpperCase(),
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
                      style: AppTheme.sans(color: c.muted, fontSize: 14))),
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
                      child: Text(
                          '${o.maquinaModelo ?? ''} • ${o.tipoLabel} • ${o.prioridadeLabel}',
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
            width: 100,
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
}
