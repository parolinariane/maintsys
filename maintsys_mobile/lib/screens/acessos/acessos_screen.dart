import 'package:flutter/material.dart';
import '../../models/permission.dart';
import '../../services/database_service.dart';
import '../../theme.dart';

class AcessosScreen extends StatefulWidget {
  const AcessosScreen({super.key});

  @override
  State<AcessosScreen> createState() => _AcessosScreenState();
}

class _AcessosScreenState extends State<AcessosScreen>
    with SingleTickerProviderStateMixin {
  late TabController _tabs;

  @override
  void initState() {
    super.initState();
    _tabs = TabController(length: 2, vsync: this);
  }

  @override
  void dispose() {
    _tabs.dispose();
    super.dispose();
  }

  @override
  Widget build(BuildContext context) {
    final c = context.colors;
    return Scaffold(
      appBar: AppBar(
        title: const Text('Controle de Acesso'),
        bottom: TabBar(
          controller: _tabs,
          indicatorColor: c.red,
          indicatorSize: TabBarIndicatorSize.tab,
          labelColor: c.red,
          unselectedLabelColor: c.muted,
          dividerColor: c.border,
          labelStyle: AppTheme.sans(fontSize: 13.5, fontWeight: FontWeight.w600),
          unselectedLabelStyle: AppTheme.sans(fontSize: 13.5, fontWeight: FontWeight.w500),
          tabs: const [
            Tab(icon: Icon(Icons.admin_panel_settings), text: 'Administrador'),
            Tab(icon: Icon(Icons.person), text: 'Usuário'),
          ],
        ),
      ),
      body: TabBarView(
        controller: _tabs,
        children: const [
          _RolePermissionsTab(role: 'admin', label: 'Administrador'),
          _RolePermissionsTab(role: 'usuario', label: 'Usuário'),
        ],
      ),
    );
  }
}

class _RolePermissionsTab extends StatefulWidget {
  final String role;
  final String label;
  const _RolePermissionsTab({required this.role, required this.label});

  @override
  State<_RolePermissionsTab> createState() => _RolePermissionsTabState();
}

class _RolePermissionsTabState extends State<_RolePermissionsTab>
    with AutomaticKeepAliveClientMixin {
  Map<String, List<Permission>> _byModulo = {};
  Set<int> _selected = {};
  bool _loading = true;
  bool _saving = false;

  @override
  bool get wantKeepAlive => true;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final byModulo = await DatabaseService.getPermissionsByModulo();
    final ids = await DatabaseService.getRolePermissionIds(widget.role);
    setState(() {
      _byModulo = byModulo;
      _selected = ids.toSet();
      _loading = false;
    });
  }

  Future<void> _save() async {
    setState(() => _saving = true);
    await DatabaseService.setRolePermissions(widget.role, _selected.toList());
    setState(() => _saving = false);
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Row(
          children: [
            Icon(Icons.check_circle_outline, color: context.colors.green, size: 20),
            const SizedBox(width: 10),
            Expanded(
              child: Text(
                'Permissões do role "${widget.label}" atualizadas.',
                style: AppTheme.sans(color: Colors.white, fontWeight: FontWeight.w500),
              ),
            ),
          ],
        ),
      ),
    );
  }

  @override
  Widget build(BuildContext context) {
    super.build(context);
    if (_loading) return const Center(child: CircularProgressIndicator());
    final c = context.colors;

    return Column(
      children: [
        // Alerta informativo no estilo do web (.alert): fundo suave azul,
        // borda leve e texto no tom.
        Container(
          margin: const EdgeInsets.fromLTRB(16, 16, 16, 0),
          padding: const EdgeInsets.symmetric(horizontal: 14, vertical: 12),
          decoration: BoxDecoration(
            color: c.soft(c.blue),
            borderRadius: BorderRadius.circular(14),
            border: Border.all(color: c.blue.withValues(alpha: 0.28)),
          ),
          child: Row(
            crossAxisAlignment: CrossAxisAlignment.start,
            children: [
              Icon(Icons.info_outline, color: c.blue, size: 18),
              const SizedBox(width: 10),
              Expanded(
                child: Text(
                  'Definindo permissões padrão do role "${widget.label}". Usuários sem configuração individual recebem essas permissões.',
                  style: AppTheme.sans(fontSize: 12.5, color: c.blue, fontWeight: FontWeight.w500),
                ),
              ),
            ],
          ),
        ),
        Expanded(
          child: ListView(
            padding: const EdgeInsets.all(16),
            children: _byModulo.entries.map(_buildModulo).toList(),
          ),
        ),
        Container(
          decoration: BoxDecoration(
            color: c.surface,
            border: Border(top: BorderSide(color: c.border)),
          ),
          child: SafeArea(
            top: false,
            child: Padding(
              padding: const EdgeInsets.all(16),
              child: ElevatedButton.icon(
                onPressed: _saving ? null : _save,
                style: ElevatedButton.styleFrom(
                  disabledBackgroundColor: c.red.withValues(alpha: 0.7),
                  disabledForegroundColor: Colors.white,
                ),
                icon: _saving
                    ? const SizedBox(height: 16, width: 16, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                    : const Icon(Icons.save),
                label: Text('Salvar Permissões (${widget.label})'),
              ),
            ),
          ),
        ),
      ],
    );
  }

  Widget _buildModulo(MapEntry<String, List<Permission>> entry) {
    final c = context.colors;
    final perms = entry.value;
    final label = perms.first.moduloLabel;
    final allSelected = perms.every((p) => _selected.contains(p.id));

    return Card(
      margin: const EdgeInsets.only(bottom: 10),
      clipBehavior: Clip.antiAlias,
      child: ExpansionTile(
        initiallyExpanded: true,
        // Sem as linhas que o ExpansionTile desenha ao expandir.
        shape: const Border(),
        collapsedShape: const Border(),
        iconColor: c.muted,
        collapsedIconColor: c.muted,
        leading: Container(
          width: 36,
          height: 36,
          decoration: BoxDecoration(
            color: c.redSoft,
            borderRadius: BorderRadius.circular(AppTheme.radiusSm),
          ),
          child: Icon(_moduloIcon(entry.key), color: c.red, size: 19),
        ),
        title: Text(
          label,
          style: AppTheme.sans(fontWeight: FontWeight.w700, fontSize: 15, color: c.text),
        ),
        subtitle: Text(
          '${perms.where((p) => _selected.contains(p.id)).length} de ${perms.length} selecionadas',
          style: AppTheme.mono(fontSize: 11, color: c.muted),
        ),
        trailing: Checkbox(
          value: allSelected,
          tristate: true,
          onChanged: (v) {
            setState(() {
              if (allSelected) {
                _selected.removeAll(perms.map((p) => p.id!));
              } else {
                _selected.addAll(perms.map((p) => p.id!));
              }
            });
          },
        ),
        children: [
          Divider(height: 1, color: c.border),
          ...perms.map((p) => CheckboxListTile(
                value: _selected.contains(p.id),
                onChanged: (v) {
                  setState(() {
                    if (v == true) {
                      _selected.add(p.id!);
                    } else {
                      _selected.remove(p.id!);
                    }
                  });
                },
                title: Text(p.descricao, style: AppTheme.sans(fontSize: 14, color: c.text)),
                subtitle: Text(p.name, style: AppTheme.mono(fontSize: 11, color: c.muted)),
                dense: true,
                controlAffinity: ListTileControlAffinity.leading,
              )),
        ],
      ),
    );
  }

  IconData _moduloIcon(String modulo) => switch (modulo) {
        'maquinas' => Icons.precision_manufacturing,
        'tecnicos' => Icons.engineering,
        'ordens' => Icons.assignment,
        'historico' => Icons.history,
        'dashboard' => Icons.dashboard,
        _ => Icons.shield_outlined,
      };
}
