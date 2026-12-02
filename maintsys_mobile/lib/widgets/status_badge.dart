import 'package:flutter/material.dart';
import '../theme.dart';

/// Tons de badge do sistema web (.badge-green, .badge-red, .badge-yellow,
/// .badge-blue, .badge-orange, .badge-gray).
enum BadgeTone { green, red, yellow, blue, orange, gray }

/// Badge arredondado no estilo do web: fundo suave, borda leve e texto na cor do tom.
class StatusBadge extends StatelessWidget {
  final String label;
  final BadgeTone tone;
  final double fontSize;

  const StatusBadge({
    super.key,
    required this.label,
    this.tone = BadgeTone.gray,
    this.fontSize = 11,
  });

  /// Cor do tom no tema atual (claro ou escuro).
  static Color toneColor(BuildContext context, BadgeTone tone) {
    final c = context.colors;
    return switch (tone) {
      BadgeTone.green => c.green,
      BadgeTone.red => c.redBadge,
      BadgeTone.yellow => c.yellow,
      BadgeTone.blue => c.blue,
      BadgeTone.orange => c.orange,
      BadgeTone.gray => c.gray,
    };
  }

  factory StatusBadge.maquina(String status) {
    final (label, tone) = switch (status) {
      'operacional' => ('Operacional', BadgeTone.green),
      'em_manutencao' => ('Em Manutenção', BadgeTone.yellow),
      'parada_critica' => ('Parada Crítica', BadgeTone.red),
      'inativa' => ('Inativa', BadgeTone.gray),
      _ => ('Desconhecido', BadgeTone.gray),
    };
    return StatusBadge(label: label, tone: tone);
  }

  factory StatusBadge.ordem(String status) {
    final (label, tone) = switch (status) {
      'aberta' => ('Aberta', BadgeTone.blue),
      'em_andamento' => ('Em Andamento', BadgeTone.yellow),
      'concluida' => ('Concluída', BadgeTone.green),
      'cancelada' => ('Cancelada', BadgeTone.gray),
      _ => ('Desconhecido', BadgeTone.gray),
    };
    return StatusBadge(label: label, tone: tone);
  }

  factory StatusBadge.prioridade(String prioridade) {
    final (label, tone) = switch (prioridade) {
      'baixa' => ('Baixa', BadgeTone.gray),
      'media' => ('Média', BadgeTone.yellow),
      'alta' => ('Alta', BadgeTone.orange),
      'critica' => ('Crítica', BadgeTone.red),
      _ => ('Normal', BadgeTone.gray),
    };
    return StatusBadge(label: label, tone: tone);
  }

  factory StatusBadge.tipo(String tipo) {
    final (label, tone) = switch (tipo) {
      'preventiva' => ('Preventiva', BadgeTone.blue),
      'corretiva' => ('Corretiva', BadgeTone.orange),
      _ => ('Desconhecido', BadgeTone.gray),
    };
    return StatusBadge(label: label, tone: tone);
  }

  @override
  Widget build(BuildContext context) {
    final color = toneColor(context, tone);
    return Container(
      padding: const EdgeInsets.symmetric(horizontal: 9, vertical: 3),
      decoration: BoxDecoration(
        color: color.withValues(alpha: 0.10),
        borderRadius: BorderRadius.circular(999),
        border: Border.all(color: color.withValues(alpha: 0.28)),
      ),
      child: Text(
        label,
        style: AppTheme.sans(
          color: color,
          fontSize: fontSize,
          fontWeight: FontWeight.w600,
        ),
      ),
    );
  }
}
