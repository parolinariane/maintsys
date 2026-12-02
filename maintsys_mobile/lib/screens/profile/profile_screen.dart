import 'package:flutter/material.dart';
import '../../models/user.dart';
import '../../services/auth_service.dart';
import '../../services/database_service.dart';
import '../../theme.dart';

class ProfileScreen extends StatefulWidget {
  const ProfileScreen({super.key});

  @override
  State<ProfileScreen> createState() => _ProfileScreenState();
}

class _ProfileScreenState extends State<ProfileScreen> {
  final _formKey = GlobalKey<FormState>();
  final _infoKey = GlobalKey<FormState>();
  final _nameCtrl = TextEditingController();
  final _emailCtrl = TextEditingController();
  final _currentCtrl = TextEditingController();
  final _newCtrl = TextEditingController();
  final _confirmCtrl = TextEditingController();
  bool _savingInfo = false;
  bool _savingPwd = false;

  @override
  void initState() {
    super.initState();
    final u = AuthService.currentUser!;
    _nameCtrl.text = u.name;
    _emailCtrl.text = u.email;
  }

  @override
  void dispose() {
    _nameCtrl.dispose();
    _emailCtrl.dispose();
    _currentCtrl.dispose();
    _newCtrl.dispose();
    _confirmCtrl.dispose();
    super.dispose();
  }

  Future<void> _saveInfo() async {
    if (!_infoKey.currentState!.validate()) return;
    setState(() => _savingInfo = true);
    final u = AuthService.currentUser!;
    final email = _emailCtrl.text.trim();
    if (email != u.email &&
        await DatabaseService.emailExists(email, exceptId: u.id)) {
      setState(() => _savingInfo = false);
      _snack('E-mail já está em uso.', erro: true);
      return;
    }
    final novo = u.copyWith(name: _nameCtrl.text.trim(), email: email);
    await DatabaseService.updateUser(novo);
    AuthService.updateCurrent(novo);
    setState(() => _savingInfo = false);
    _snack('Perfil atualizado com sucesso.');
  }

  Future<void> _savePassword() async {
    if (!_formKey.currentState!.validate()) return;
    setState(() => _savingPwd = true);
    final u = AuthService.currentUser!;
    final auth = await DatabaseService.authenticate(u.email, _currentCtrl.text);
    if (auth == null) {
      setState(() => _savingPwd = false);
      _snack('Senha atual incorreta.', erro: true);
      return;
    }
    await DatabaseService.updatePassword(u.id!, _newCtrl.text);
    AuthService.updateCurrent(u.copyWith(password: _newCtrl.text));
    _currentCtrl.clear();
    _newCtrl.clear();
    _confirmCtrl.clear();
    setState(() => _savingPwd = false);
    _snack('Senha alterada com sucesso.');
  }

  /// Snackbar de sucesso (ícone verde) ou erro (ícone vermelho) sobre o fundo
  /// escuro padrão do tema (legível no modo claro e no escuro).
  void _snack(String msg, {bool erro = false}) {
    if (!mounted) return;
    final c = context.colors;
    ScaffoldMessenger.of(context).showSnackBar(
      SnackBar(
        content: Row(
          children: [
            Icon(
              erro ? Icons.error_outline : Icons.check_circle_outline,
              color: erro ? c.redBadge : c.green,
              size: 20,
            ),
            const SizedBox(width: 10),
            Expanded(
              child: Text(msg, style: AppTheme.sans(color: Colors.white, fontWeight: FontWeight.w500)),
            ),
          ],
        ),
      ),
    );
  }

  /// Botão vermelho que continua legível (spinner branco) enquanto salva.
  ButtonStyle _primaryStyle() {
    final c = context.colors;
    return ElevatedButton.styleFrom(
      disabledBackgroundColor: c.red.withValues(alpha: 0.7),
      disabledForegroundColor: Colors.white,
    );
  }

  @override
  Widget build(BuildContext context) {
    final user = AuthService.currentUser!;
    return Scaffold(
      appBar: AppBar(title: const Text('Meu Perfil')),
      body: ListView(
        padding: const EdgeInsets.all(16),
        children: [
          _buildHeader(user),
          const SizedBox(height: 16),
          _buildInfoCard(),
          const SizedBox(height: 16),
          _buildPasswordCard(),
        ],
      ),
    );
  }

  /// Cartão do usuário no estilo do web (.user-card / .avatar / .user-role).
  Widget _buildHeader(User user) {
    final c = context.colors;
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 24),
      decoration: BoxDecoration(
        color: c.surface,
        borderRadius: BorderRadius.circular(AppTheme.radius),
        border: Border.all(color: c.border),
      ),
      child: Column(
        children: [
          CircleAvatar(
            radius: 40,
            backgroundColor: c.red,
            child: Text(
              user.name.isNotEmpty ? user.name[0].toUpperCase() : '?',
              style: AppTheme.sans(fontSize: 32, color: Colors.white, fontWeight: FontWeight.w700),
            ),
          ),
          const SizedBox(height: 14),
          Text(
            user.name,
            textAlign: TextAlign.center,
            style: AppTheme.sans(fontSize: 20, fontWeight: FontWeight.w700, letterSpacing: -0.4, color: c.text),
          ),
          const SizedBox(height: 4),
          Text(user.email, textAlign: TextAlign.center, style: AppTheme.sans(color: c.muted, fontSize: 14)),
          const SizedBox(height: 10),
          Container(
            padding: const EdgeInsets.symmetric(horizontal: 10, vertical: 4),
            decoration: BoxDecoration(
              color: c.redSoft,
              borderRadius: BorderRadius.circular(999),
              border: Border.all(color: c.red.withValues(alpha: 0.25)),
            ),
            child: Text(
              user.roleLabel.toUpperCase(),
              style: AppTheme.mono(color: c.red, fontWeight: FontWeight.w600, fontSize: 10, letterSpacing: 1.2),
            ),
          ),
        ],
      ),
    );
  }

  /// Título de cartão no estilo do web: rótulo mono em maiúsculas.
  Widget _cardTitle(String titulo) {
    return Text(titulo.toUpperCase(), style: AppTheme.sectionLabel(context));
  }

  Widget _buildInfoCard() {
    return Card(
      margin: EdgeInsets.zero,
      child: Padding(
        padding: const EdgeInsets.all(18),
        child: Form(
          key: _infoKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              _cardTitle('Informações Pessoais'),
              const SizedBox(height: 16),
              TextFormField(
                controller: _nameCtrl,
                decoration: const InputDecoration(
                  labelText: 'Nome',
                  prefixIcon: Icon(Icons.person_outline),
                ),
                validator: (v) => (v == null || v.trim().isEmpty) ? 'Informe o nome' : null,
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _emailCtrl,
                keyboardType: TextInputType.emailAddress,
                decoration: const InputDecoration(
                  labelText: 'E-mail',
                  prefixIcon: Icon(Icons.email_outlined),
                ),
                validator: (v) {
                  if (v == null || v.trim().isEmpty) return 'Informe o e-mail';
                  if (!v.contains('@')) return 'E-mail inválido';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: _savingInfo ? null : _saveInfo,
                style: _primaryStyle(),
                icon: _savingInfo
                    ? const SizedBox(height: 16, width: 16, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                    : const Icon(Icons.save),
                label: const Text('Salvar Informações'),
              ),
            ],
          ),
        ),
      ),
    );
  }

  Widget _buildPasswordCard() {
    return Card(
      margin: EdgeInsets.zero,
      child: Padding(
        padding: const EdgeInsets.all(18),
        child: Form(
          key: _formKey,
          child: Column(
            crossAxisAlignment: CrossAxisAlignment.stretch,
            children: [
              _cardTitle('Alterar Senha'),
              const SizedBox(height: 16),
              TextFormField(
                controller: _currentCtrl,
                obscureText: true,
                decoration: const InputDecoration(
                  labelText: 'Senha atual',
                  prefixIcon: Icon(Icons.lock_outline),
                ),
                validator: (v) => (v == null || v.isEmpty) ? 'Informe a senha atual' : null,
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _newCtrl,
                obscureText: true,
                decoration: const InputDecoration(
                  labelText: 'Nova senha',
                  prefixIcon: Icon(Icons.lock),
                ),
                validator: (v) {
                  if (v == null || v.isEmpty) return 'Informe a nova senha';
                  if (v.length < 6) return 'Mínimo de 6 caracteres';
                  return null;
                },
              ),
              const SizedBox(height: 12),
              TextFormField(
                controller: _confirmCtrl,
                obscureText: true,
                decoration: const InputDecoration(
                  labelText: 'Confirmar nova senha',
                  prefixIcon: Icon(Icons.lock),
                ),
                validator: (v) {
                  if (v == null || v.isEmpty) return 'Confirme a senha';
                  if (v != _newCtrl.text) return 'As senhas não coincidem';
                  return null;
                },
              ),
              const SizedBox(height: 16),
              ElevatedButton.icon(
                onPressed: _savingPwd ? null : _savePassword,
                style: _primaryStyle(),
                icon: _savingPwd
                    ? const SizedBox(height: 16, width: 16, child: CircularProgressIndicator(color: Colors.white, strokeWidth: 2))
                    : const Icon(Icons.key),
                label: const Text('Alterar Senha'),
              ),
            ],
          ),
        ),
      ),
    );
  }
}
