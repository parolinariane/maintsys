import 'package:flutter/material.dart';
import '../models/user.dart';
import '../services/auth_service.dart';
import '../theme.dart';
import 'login_screen.dart';
import 'dashboard_screen.dart';
import 'maquinas/maquinas_screen.dart';
import 'tecnicos/tecnicos_screen.dart';
import 'ordens/ordens_screen.dart';
import 'historico/historico_screen.dart';
import 'profile/profile_screen.dart';
import 'usuarios/usuarios_screen.dart';
import 'acessos/acessos_screen.dart';

class HomeScreen extends StatefulWidget {
  const HomeScreen({super.key});

  @override
  State<HomeScreen> createState() => _HomeScreenState();
}

class _HomeScreenState extends State<HomeScreen> {
  int _currentIndex = 0;

  static const _destinos = [
    NavigationDestination(
      icon: Icon(Icons.dashboard_outlined),
      selectedIcon: Icon(Icons.dashboard),
      label: 'Dashboard',
    ),
    NavigationDestination(
      icon: Icon(Icons.precision_manufacturing_outlined),
      selectedIcon: Icon(Icons.precision_manufacturing),
      label: 'Máquinas',
    ),
    NavigationDestination(
      icon: Icon(Icons.engineering_outlined),
      selectedIcon: Icon(Icons.engineering),
      label: 'Técnicos',
    ),
    NavigationDestination(
      icon: Icon(Icons.assignment_outlined),
      selectedIcon: Icon(Icons.assignment),
      label: 'Ordens',
    ),
    NavigationDestination(
      icon: Icon(Icons.history_outlined),
      selectedIcon: Icon(Icons.history),
      label: 'Histórico',
    ),
  ];

  final _telas = const [
    DashboardScreen(),
    MaquinasScreen(),
    TecnicosScreen(),
    OrdensScreen(),
    HistoricoScreen(),
  ];

  void _logout() {
    showDialog(
      context: context,
      builder: (ctx) => AlertDialog(
        title: const Text('Sair'),
        content: const Text('Deseja encerrar sua sessão?'),
        actions: [
          TextButton(
            onPressed: () => Navigator.pop(ctx),
            style: TextButton.styleFrom(foregroundColor: ctx.colors.muted),
            child: const Text('Cancelar'),
          ),
          TextButton(
            onPressed: () {
              AuthService.logout();
              Navigator.of(context).pushAndRemoveUntil(
                MaterialPageRoute(builder: (_) => const LoginScreen()),
                (_) => false,
              );
            },
            child: Text(
              'Sair',
              style: TextStyle(color: ctx.colors.red, fontWeight: FontWeight.w600),
            ),
          ),
        ],
      ),
    );
  }

  void _abrir(Widget page) {
    Navigator.pop(context);
    Navigator.push(context, MaterialPageRoute(builder: (_) => page));
  }

  @override
  Widget build(BuildContext context) {
    final user = AuthService.currentUser;
    final c = context.colors;
    return Scaffold(
      appBar: AppBar(
        // Marca no estilo do web: "Maint" + "Sys" em vermelho.
        title: Text.rich(
          TextSpan(
            children: [
              const TextSpan(text: 'Maint'),
              TextSpan(text: 'Sys', style: TextStyle(color: c.red)),
            ],
          ),
        ),
        actions: [
          if (user != null)
            Padding(
              padding: const EdgeInsets.only(right: 4),
              child: Row(
                children: [
                  Icon(Icons.account_circle, size: 20, color: c.muted),
                  const SizedBox(width: 6),
                  Text(
                    user.name,
                    style: AppTheme.sans(fontSize: 14, color: c.text, fontWeight: FontWeight.w500),
                  ),
                  const SizedBox(width: 4),
                ],
              ),
            ),
          IconButton(
            icon: const Icon(Icons.logout),
            tooltip: 'Sair',
            onPressed: _logout,
          ),
        ],
      ),
      drawer: _buildDrawer(user),
      body: IndexedStack(index: _currentIndex, children: _telas),
      bottomNavigationBar: DecoratedBox(
        decoration: BoxDecoration(
          border: Border(top: BorderSide(color: c.border)),
        ),
        child: NavigationBar(
          selectedIndex: _currentIndex,
          onDestinationSelected: (i) => setState(() => _currentIndex = i),
          destinations: _destinos,
          height: 65,
          labelBehavior: NavigationDestinationLabelBehavior.alwaysShow,
        ),
      ),
    );
  }

  /// Cabeçalho do menu no estilo do cartão de usuário da barra lateral do web
  /// (.user-card): avatar vermelho com a inicial, nome, e-mail e o papel num
  /// pequeno badge em fonte mono.
  Widget _buildDrawerHeader(User? user) {
    final c = context.colors;
    return Container(
      padding: EdgeInsets.fromLTRB(20, MediaQuery.paddingOf(context).top + 24, 20, 20),
      decoration: BoxDecoration(
        color: c.surface,
        border: Border(bottom: BorderSide(color: c.border)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Container(
            width: 48,
            height: 48,
            alignment: Alignment.center,
            decoration: BoxDecoration(
              color: c.red,
              borderRadius: BorderRadius.circular(12),
            ),
            child: Text(
              user?.name.isNotEmpty == true ? user!.name[0].toUpperCase() : '?',
              style: AppTheme.sans(color: Colors.white, fontSize: 20, fontWeight: FontWeight.w700),
            ),
          ),
          const SizedBox(width: 14),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  user?.name ?? 'Usuário',
                  maxLines: 1,
                  overflow: TextOverflow.ellipsis,
                  style: AppTheme.sans(color: c.text, fontSize: 16, fontWeight: FontWeight.w700),
                ),
                if (user != null) ...[
                  const SizedBox(height: 2),
                  Text(
                    user.email,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: AppTheme.sans(color: c.muted, fontSize: 12.5),
                  ),
                  Container(
                    margin: const EdgeInsets.only(top: 8),
                    padding: const EdgeInsets.symmetric(horizontal: 8, vertical: 3),
                    decoration: BoxDecoration(
                      color: c.redSoft,
                      borderRadius: BorderRadius.circular(999),
                    ),
                    child: Text(
                      user.roleLabel.toUpperCase(),
                      style: AppTheme.mono(
                        color: c.red,
                        fontSize: 9.5,
                        fontWeight: FontWeight.w600,
                        letterSpacing: 1.2,
                      ),
                    ),
                  ),
                ],
              ],
            ),
          ),
        ],
      ),
    );
  }

  Widget _buildDrawer(User? user) {
    return Drawer(
      shape: const RoundedRectangleBorder(),
      child: ListView(
        padding: EdgeInsets.zero,
        children: [
          _buildDrawerHeader(user),
          const SizedBox(height: 8),
          ListTile(
            leading: const Icon(Icons.person_outline),
            title: const Text('Meu Perfil'),
            onTap: () => _abrir(const ProfileScreen()),
          ),
          if (AuthService.isAdmin)
            const Divider(),
          if (AuthService.isAdmin)
            ListTile(
              leading: const Icon(Icons.group_outlined),
              title: const Text('Usuários'),
              onTap: () => _abrir(const UsuariosScreen()),
            ),
          if (AuthService.isAdmin)
            ListTile(
              leading: const Icon(Icons.shield_outlined),
              title: const Text('Controle de Acesso'),
              onTap: () => _abrir(const AcessosScreen()),
            ),
          const Divider(),
          ListTile(
            leading: const Icon(Icons.logout),
            title: const Text('Sair'),
            onTap: () {
              Navigator.pop(context);
              _logout();
            },
          ),
        ],
      ),
    );
  }
}
