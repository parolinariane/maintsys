import 'package:flutter/material.dart';
import '../../models/user.dart';
import '../../services/auth_service.dart';
import '../../services/database_service.dart';
import '../../theme.dart';
import '../../widgets/empty_state.dart';
import '../../widgets/status_badge.dart';
import 'usuario_form_screen.dart';
import 'usuario_permissions_screen.dart';

class UsuariosScreen extends StatefulWidget {
  const UsuariosScreen({super.key});

  @override
  State<UsuariosScreen> createState() => _UsuariosScreenState();
}

class _UsuariosScreenState extends State<UsuariosScreen> {
  late Future<List<User>> _future;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    _future = DatabaseService.getUsers(excludeMaster: !AuthService.isMaster);
  }

  Future<void> _refresh() async {
    setState(() => _load());
    await _future;
  }

  Future<void> _abrirForm({User? user}) async {
    final ok = await Navigator.push<bool>(
      context,
      MaterialPageRoute(builder: (_) => UsuarioFormScreen(user: user)),
    );
    if (ok == true) _refresh();
  }

  Future<void> _confirmarDelete(User user) async {
    final ok = await showDialog<bool>(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Excluir usuário'),
        content: Text('Tem certeza que deseja excluir "${user.name}"?'),
        actions: [
          TextButton(onPressed: () => Navigator.pop(ctx, false), child: const Text('Cancelar')),
          TextButton(
            onPressed: () => Navigator.pop(ctx, true),
            child: Text('Excluir', style: TextStyle(color: ctx.colors.redBadge)),
          ),
        ],
      ),
    );
    if (ok != true) return;
    await DatabaseService.deleteUser(user.id!);
    if (!mounted) return;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Text('Usuário "${user.name}" excluído.'),
        backgroundColor: context.colors.green,
      ),
    );
    _refresh();
  }

  @override
  Widget build(BuildContext context) {
    return Scaffold(
      appBar: AppBar(title: const Text('Usuários')),
      body: RefreshIndicator(
        onRefresh: _refresh,
        color: context.colors.red,
        child: FutureBuilder<List<User>>(
          future: _future,
          builder: (context, snap) {
            if (snap.connectionState == ConnectionState.waiting) {
              return const Center(child: CircularProgressIndicator());
            }
            final users = snap.data ?? const <User>[];
            if (users.isEmpty) {
              return ListView(children: const [
                SizedBox(height: 80),
                EmptyState(
                  icon: Icons.group_outlined,
                  message: 'Nenhum usuário cadastrado.',
                ),
              ]);
            }
            return ListView.builder(
              padding: const EdgeInsets.only(top: 8, bottom: 88),
              itemCount: users.length,
              itemBuilder: (_, i) => _UserCard(
                user: users[i],
                onEdit: () => _abrirForm(user: users[i]),
                onDelete: users[i].isMaster ? null : () => _confirmarDelete(users[i]),
                onPermissions: users[i].isMaster
                    ? null
                    : () => Navigator.push(
                          context,
                          MaterialPageRoute(
                            builder: (_) => UsuarioPermissionsScreen(user: users[i]),
                          ),
                        ).then((_) => _refresh()),
              ),
            );
          },
        ),
      ),
      floatingActionButton: FloatingActionButton.extended(
        onPressed: () => _abrirForm(),
        icon: const Icon(Icons.person_add),
        label: const Text('Novo Usuário'),
      ),
    );
  }
}

class _UserCard extends StatelessWidget {
  final User user;
  final VoidCallback onEdit;
  final VoidCallback? onDelete;
  final VoidCallback? onPermissions;

  const _UserCard({
    required this.user,
    required this.onEdit,
    this.onDelete,
    this.onPermissions,
  });

  /// Tom do nível, como no web: master em vermelho, admin em laranja,
  /// usuário comum em azul.
  BadgeTone get _roleTone => switch (user.role) {
        'admin_master' => BadgeTone.red,
        'admin' => BadgeTone.orange,
        _ => BadgeTone.blue,
      };

  @override
  Widget build(BuildContext context) {
    final c = context.colors;
    final roleColor = StatusBadge.toneColor(context, _roleTone);
    return Card(
      child: Padding(
        padding: const EdgeInsets.fromLTRB(14, 12, 4, 12),
        child: Row(
          children: [
            CircleAvatar(
              radius: 21,
              backgroundColor: c.soft(roleColor),
              child: Text(
                user.name.isNotEmpty ? user.name[0].toUpperCase() : '?',
                style: AppTheme.sans(
                  color: roleColor,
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
                  Text(user.name,
                      style: AppTheme.sans(
                        color: c.text,
                        fontSize: 15,
                        fontWeight: FontWeight.w600,
                      )),
                  const SizedBox(height: 2),
                  Text(user.email,
                      style: AppTheme.sans(fontSize: 12.5, color: c.muted)),
                  const SizedBox(height: 8),
                  StatusBadge(label: user.roleLabel, tone: _roleTone),
                ],
              ),
            ),
            PopupMenuButton<String>(
              icon: Icon(Icons.more_vert, color: c.muted),
              onSelected: (v) {
                if (v == 'edit') onEdit();
                if (v == 'perm' && onPermissions != null) onPermissions!();
                if (v == 'del' && onDelete != null) onDelete!();
              },
              itemBuilder: (_) => [
                const PopupMenuItem(value: 'edit', child: ListTile(leading: Icon(Icons.edit_outlined), title: Text('Editar'), dense: true)),
                if (onPermissions != null)
                  const PopupMenuItem(value: 'perm', child: ListTile(leading: Icon(Icons.shield_outlined), title: Text('Permissões'), dense: true)),
                if (onDelete != null)
                  PopupMenuItem(
                    value: 'del',
                    child: ListTile(
                      leading: Icon(Icons.delete_outline, color: c.redBadge),
                      title: Text('Excluir', style: TextStyle(color: c.redBadge)),
                      dense: true,
                    ),
                  ),
              ],
            ),
          ],
        ),
      ),
    );
  }
}
