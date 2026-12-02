import 'package:flutter/material.dart';
import '../../models/permission.dart';
import '../../models/user.dart';
import '../../services/database_service.dart';
import '../../theme.dart';

class UsuarioPermissionsScreen extends StatefulWidget {
  final User user;
  const UsuarioPermissionsScreen({super.key, required this.user});

  @override
  State<UsuarioPermissionsScreen> createState() => _UsuarioPermissionsScreenState();
}

class _UsuarioPermissionsScreenState extends State<UsuarioPermissionsScreen> {
  Map<String, List<Permission>> _byModulo = {};
  Set<int> _selected = {};
  bool _hasIndividual = false;
  bool _loading = true;
  bool _saving = false;

  @override
  void initState() {
    super.initState();
    _load();
  }

  Future<void> _load() async {
    setState(() => _loading = true);
    final byModulo = await DatabaseService.getPermissionsByModulo();
    final hasIndividual =
        await DatabaseService.userHasIndividualPermissions(widget.user.id!);
    final ids = hasIndividual
        ? await DatabaseService.getUserPermissionIds(widget.user.id!)
        : await DatabaseService.getRolePermissionIds(widget.user.role);
    setState(() {
      _byModulo = byModulo;
      _selected = ids.toSet();
      _hasIndividual = hasIndividual;
      _loading = false;
    });
  }

  Future<void> _save() async {
    setState(() => _saving = true);
    await DatabaseService.setUserPermissions(
      widget.user.id!,
      _selected.toList(),
    );
    setState(() {
      _saving = false;
      _hasIndividual = true;
    });
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: const Text('Permissões individuais salvas.'),
        backgroundColor: context.colors.green,
      ),
    );
  }

  Future<void> _resetToRole() async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Restaurar padrão do role'),
        content: const Text(
          'Isso remove a configuração individual deste usuário e faz com que ele volte a usar as permissões padrão do role.',
        ),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancelar')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: Text('Restaurar', style: TextStyle(color: ctx.colors.red)),
          ),
        ],
      ),
    );
    if (ok != true) return;
    await DatabaseService.clearUserPermissions(widget.user.id!);
    _load();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(
        title: Text('Permissões: ${widget.user.name}'),
        actions: [
          if (_hasIndividual)
            IconButton(
              icon: const Icon(Icons.restart_alt),
              tooltip: 'Restaurar padrão do role',
              onPressed: _resetToRole,
            ),
        ],
      ),
      body: _loading
          ? const Center(child: CircularProgressIndicator())
          : ListView(
              padding: const EdgeInsets.all(16),
              children: [
                Container(
                  padding: const EdgeInsets.all(14),
                  decoration: BoxDecoration(
                    color: context.colors.soft(_bannerColor(context)),
                    borderRadius: BorderRadius.circular(AppTheme.radiusSm),
                    border: Border.all(
                      color: _bannerColor(context).withValues(alpha: 0.3),
                    ),
                  ),
                  child: Row(
                    children: [
                      Icon(
                        _hasIndividual ? Icons.person_pin : Icons.group,
                        color: _bannerColor(context),
                      ),
                      const SizedBox(width: 12),
                      Expanded(
                        child: Text(
                          _hasIndividual
                              ? 'Este usuário possui configuração individual. Marcações abaixo são exclusivas dele.'
                              : 'Este usuário usa as permissões padrão do role "${widget.user.roleLabel}". Ao salvar, será criada uma configuração individual.',
                          style: AppTheme.sans(fontSize: 12.5, color: context.colors.text),
                        ),
                      ),
                    ],
                  ),
                ),
                const SizedBox(height: 12),
                ..._byModulo.entries.map(_buildModulo),
                const SizedBox(height: 16),
                ElevatedButton.icon(
                  onPressed: _saving ? null : _save,
                  icon: _saving
                      ? SizedBox(height: 16, width: 16, child: CircularProgressIndicator(color: context.colors.red, strokeWidth: 2))
                      : const Icon(Icons.save),
                  label: const Text('Salvar Permissões'),
                ),
              ],
            ),
    );
  }

  Widget _buildModulo(MapEntry<String, List<Permission>> entry) {
    final modulo = entry.key;
    final perms = entry.value;
    final label = perms.first.moduloLabel;
    final allSelected = perms.every((p) => _selected.contains(p.id));
    final someSelected = perms.any((p) => _selected.contains(p.id));

    final c = context.colors;
    return Card(
      margin: const EdgeInsets.only(bottom: 10),
      clipBehavior: Clip.antiAlias,
      child: ExpansionTile(
        initiallyExpanded: true,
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
          child: Icon(_moduloIcon(modulo), color: c.red, size: 20),
        ),
        title: Text(label,
            style: AppTheme.sans(color: c.text, fontWeight: FontWeight.w600, fontSize: 15)),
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
          activeColor: someSelected ? c.red : null,
        ),
        children: perms
            .map((p) => CheckboxListTile(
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
                  title: Text(p.descricao, style: AppTheme.sans(color: c.text, fontSize: 14)),
                  subtitle: Text(p.name, style: AppTheme.mono(fontSize: 11, color: c.muted)),
                  dense: true,
                  controlAffinity: ListTileControlAffinity.leading,
                ))
            .toList(),
      ),
    );
  }

  /// Aviso amarelo para configuração individual, azul para padrão do role.
  Color _bannerColor(BuildContext context) =>
      _hasIndividual ? context.colors.yellow : context.colors.blue;

  IconData _moduloIcon(String modulo) => switch (modulo) {
        'maquinas' => Icons.precision_manufacturing,
        'tecnicos' => Icons.engineering,
        'ordens' => Icons.assignment,
        'historico' => Icons.history,
        'dashboard' => Icons.dashboard,
        _ => Icons.shield_outlined,
      };
}
