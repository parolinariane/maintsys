import 'package:flutter/material.dart';
import '../../models/tecnico.dart';
import '../../services/database_service.dart';
import '../../widgets/empty_state.dart';
import '../../widgets/status_badge.dart';
import '../../theme.dart';
import 'tecnico_form_screen.dart';
import 'tecnico_detail_screen.dart';

class TecnicosScreen extends StatefulWidget {
  const TecnicosScreen({super.key});

  @override
  State<TecnicosScreen> createState() => _TecnicosScreenState();
}

class _TecnicosScreenState extends State<TecnicosScreen> {
  late Future<List<Tecnico>> _future;
  bool _apenasAtivos = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    _future = DatabaseService.getTecnicos();
  }

  void _reload() => setState(() => _load());

  Future<void> _abrirFormulario([Tecnico? tecnico]) async {
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => TecnicoFormScreen(tecnico: tecnico)),
    );
    if (ok == true) _reload();
  }

  Future<void> _abrirDetalhe(Tecnico t) async {
    await Navigator.push(
      context,
      MaterialPageRoute(builder: (_) => TecnicoDetailScreen(tecnicoId: t.id!)),
    );
    _reload();
  }

  @override
  Widget build(BuildContext context) {
    final c = context.colors;
    return Scaffold(
      floatingActionButton: FloatingActionButton(
        onPressed: () => _abrirFormulario(),
        child: const Icon(Icons.person_add),
      ),
      body: Column(
        children: [
          Container(
            decoration: BoxDecoration(
              color: c.surface,
              border: Border(bottom: BorderSide(color: c.border)),
            ),
            padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 4),
            child: Row(
              children: [
                Text('Somente ativos',
                    style: AppTheme.sans(fontSize: 14, color: c.text, fontWeight: FontWeight.w500)),
                const Spacer(),
                Switch(
                  value: _apenasAtivos,
                  onChanged: (v) => setState(() => _apenasAtivos = v),
                ),
              ],
            ),
          ),
          Expanded(
            child: RefreshIndicator(
              onRefresh: () async => _reload(),
              color: c.red,
              child: FutureBuilder<List<Tecnico>>(
                future: _future,
                builder: (context, snap) {
                  if (snap.connectionState == ConnectionState.waiting) {
                    return const Center(child: CircularProgressIndicator());
                  }
                  var lista = snap.data ?? [];
                  if (_apenasAtivos) lista = lista.where((t) => t.ativo).toList();
                  if (lista.isEmpty) {
                    return EmptyState(
                      icon: Icons.engineering_outlined,
                      message: 'Nenhum técnico cadastrado.',
                      actionLabel: 'Cadastrar técnico',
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

  Widget _buildItem(Tecnico t) {
    final c = context.colors;
    return Card(
      clipBehavior: Clip.antiAlias,
      child: InkWell(
        onTap: () => _abrirDetalhe(t),
        child: Padding(
          padding: const EdgeInsets.all(14),
          child: Row(
            children: [
              CircleAvatar(
                radius: 22,
                backgroundColor: c.red,
                child: Text(
                  t.nome.substring(0, 1).toUpperCase(),
                  style: AppTheme.sans(
                    color: Colors.white,
                    fontWeight: FontWeight.w700,
                    fontSize: 16,
                  ),
                ),
              ),
              const SizedBox(width: 14),
              Expanded(
                child: Column(
                  crossAxisAlignment: CrossAxisAlignment.start,
                  children: [
                    Text(t.nome,
                        style: AppTheme.sans(
                          color: c.text,
                          fontWeight: FontWeight.w600,
                          fontSize: 15,
                        )),
                    const SizedBox(height: 2),
                    Text(t.especialidade,
                        style: AppTheme.sans(color: c.muted, fontSize: 12.5)),
                    const SizedBox(height: 2),
                    Text.rich(
                      TextSpan(
                        text: 'Matrícula: ',
                        style: AppTheme.sans(color: c.muted, fontSize: 12),
                        children: [
                          TextSpan(
                            text: t.matricula,
                            style: AppTheme.mono(fontSize: 12, color: c.red),
                          ),
                        ],
                      ),
                    ),
                  ],
                ),
              ),
              StatusBadge(
                label: t.ativo ? 'Ativo' : 'Inativo',
                tone: t.ativo ? BadgeTone.green : BadgeTone.gray,
              ),
              const SizedBox(width: 4),
              Icon(Icons.chevron_right, color: c.muted),
            ],
          ),
        ),
      ),
    );
  }
}
