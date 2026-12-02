import 'package:flutter/material.dart';
import '../services/database_service.dart';
import '../theme.dart';

class DashboardScreen extends StatefulWidget {
  const DashboardScreen({super.key});

  @override
  State<DashboardScreen> createState() => _DashboardScreenState();
}

class _DashboardScreenState extends State<DashboardScreen> {
  late Future<Map<String, dynamic>> _statsFuture;

  @override
  void initState() {
    super.initState();
    _load();
  }

  void _load() {
    _statsFuture = DatabaseService.getDashboardStats();
  }

  @override
  Widget build(BuildContext context) {
    final c = context.colors;
    return RefreshIndicator(
      onRefresh: () async {
        setState(() => _load());
        await _statsFuture;
      },
      color: c.red,
      backgroundColor: c.surface,
      child: FutureBuilder<Map<String, dynamic>>(
        future: _statsFuture,
        builder: (context, snap) {
          if (snap.connectionState == ConnectionState.waiting) {
            return const Center(child: CircularProgressIndicator());
          }
          if (snap.hasError) {
            return Center(
              child: Text('Erro: ${snap.error}', style: TextStyle(color: c.muted)),
            );
          }
          final stats = snap.data!;
          final maq = stats['maquinas'] as Map<String, int>;
          final ord = stats['ordens'] as Map<String, int>;
          final tecAtivos = stats['tecnicos_ativos'] as int;
          final totalHist = stats['total_historico'] as int;
          final paradas = stats['paradas_criticas'] as int;

          final totalMaq = maq.values.fold(0, (a, b) => a + b);
          final totalOrd = ord.values.fold(0, (a, b) => a + b);

          return ListView(
            padding: const EdgeInsets.all(16),
            children: [
              if (paradas > 0) _buildAlerta(paradas),
              const SizedBox(height: 8),
              _buildSecao('Máquinas', Icons.precision_manufacturing),
              const SizedBox(height: 10),
              Row(children: [
                _buildCard('Total', '$totalMaq', null, Icons.storage),
                const SizedBox(width: 10),
                _buildCard('Operacionais', '${maq['operacional'] ?? 0}',
                    c.green, Icons.check_circle_outline),
              ]),
              const SizedBox(height: 10),
              Row(children: [
                _buildCard('Em Manutenção', '${maq['em_manutencao'] ?? 0}',
                    c.yellow, Icons.build_outlined),
                const SizedBox(width: 10),
                _buildCard('Parada Crítica', '${maq['parada_critica'] ?? 0}',
                    c.red, Icons.warning_outlined),
              ]),
              const SizedBox(height: 24),
              _buildSecao('Ordens de Serviço', Icons.assignment),
              const SizedBox(height: 10),
              Row(children: [
                _buildCard('Total', '$totalOrd', null, Icons.list_alt),
                const SizedBox(width: 10),
                _buildCard('Abertas', '${ord['aberta'] ?? 0}',
                    c.blue, Icons.inbox_outlined),
              ]),
              const SizedBox(height: 10),
              Row(children: [
                _buildCard('Em Andamento', '${ord['em_andamento'] ?? 0}',
                    c.yellow, Icons.sync),
                const SizedBox(width: 10),
                _buildCard('Concluídas', '${ord['concluida'] ?? 0}',
                    c.green, Icons.task_alt),
              ]),
              const SizedBox(height: 24),
              _buildSecao('Equipe & Histórico', Icons.group),
              const SizedBox(height: 10),
              Row(children: [
                _buildCard('Técnicos Ativos', '$tecAtivos',
                    c.blue, Icons.engineering),
                const SizedBox(width: 10),
                _buildCard('Histórico', '$totalHist',
                    null, Icons.history),
              ]),
              const SizedBox(height: 16),
            ],
          );
        },
      ),
    );
  }

  /// Alerta no estilo do web (.alert-error): fundo suave, borda leve e texto no tom.
  Widget _buildAlerta(int qtd) {
    final c = context.colors;
    final tone = c.redBadge;
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 16, vertical: 14),
      decoration: BoxDecoration(
        color: c.soft(tone),
        borderRadius: BorderRadius.circular(14),
        border: Border.all(color: tone.withValues(alpha: 0.28)),
      ),
      child: Row(
        crossAxisAlignment: CrossAxisAlignment.start,
        children: [
          Icon(Icons.warning_amber_rounded, color: tone, size: 22),
          const SizedBox(width: 12),
          Expanded(
            child: Column(
              crossAxisAlignment: CrossAxisAlignment.start,
              children: [
                Text(
                  'Alerta de Parada Crítica',
                  style: AppTheme.sans(fontWeight: FontWeight.w700, color: tone, fontSize: 14),
                ),
                const SizedBox(height: 2),
                Text(
                  '$qtd máquina${qtd > 1 ? 's' : ''} em parada crítica. Atenção imediata necessária!',
                  style: AppTheme.sans(fontSize: 13, color: tone, fontWeight: FontWeight.w500),
                ),
              ],
            ),
          ),
        ],
      ),
    );
  }

  /// Rótulo de seção no estilo do web (.page-title small): traço vermelho +
  /// texto mono em maiúsculas.
  Widget _buildSecao(String titulo, IconData icon) {
    final c = context.colors;
    return Row(
      children: [
        Container(width: 18, height: 2, color: c.red),
        const SizedBox(width: 8),
        Icon(icon, size: 14, color: c.muted),
        const SizedBox(width: 6),
        Expanded(
          child: Text(
            titulo.toUpperCase(),
            style: AppTheme.sectionLabel(context),
          ),
        ),
      ],
    );
  }

  /// Cartão de estatística no estilo do web (.stat-card): superfície lisa com
  /// borda de 1px; o tom aparece só no ponto do rótulo, no ícone e no número.
  /// Sem tom (null) = cartão neutro, como o "Total de máquinas" do web.
  Widget _buildCard(String titulo, String valor, Color? tone, IconData icon) {
    final c = context.colors;
    final dot = tone ?? c.borderHi;
    final valueColor = tone ?? c.text;
    return Expanded(
      child: Container(
        padding: const EdgeInsets.fromLTRB(16, 14, 14, 16),
        decoration: BoxDecoration(
          color: c.surface,
          borderRadius: BorderRadius.circular(AppTheme.radius),
          border: Border.all(color: c.border),
        ),
        child: Column(
          crossAxisAlignment: CrossAxisAlignment.start,
          children: [
            Row(
              children: [
                Container(
                  width: 8,
                  height: 8,
                  decoration: BoxDecoration(color: dot, shape: BoxShape.circle),
                ),
                const SizedBox(width: 8),
                Expanded(
                  child: Text(
                    titulo,
                    maxLines: 1,
                    overflow: TextOverflow.ellipsis,
                    style: AppTheme.sans(fontSize: 12.5, color: c.muted, fontWeight: FontWeight.w500),
                  ),
                ),
                Icon(icon, color: tone ?? c.muted, size: 18),
              ],
            ),
            const SizedBox(height: 12),
            Text(
              valor,
              style: AppTheme.sans(
                fontSize: 30,
                fontWeight: FontWeight.w700,
                letterSpacing: -1.2,
                color: valueColor,
              ),
            ),
          ],
        ),
      ),
    );
  }
}
