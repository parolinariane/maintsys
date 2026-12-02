import 'package:flutter/material.dart';
import 'package:google_fonts/google_fonts.dart';

/// Paleta do MaintSys, espelhando as variáveis CSS do sistema web
/// (resources/views/layouts/app.blade.php): --bg, --surface, --border, --text,
/// --muted, --red, --green, --yellow, --blue, --orange etc.
@immutable
class AppColors extends ThemeExtension<AppColors> {
  final Color bg;
  final Color surface;
  final Color field;
  final Color border;
  final Color borderHi;
  final Color text;
  final Color muted;
  final Color red;
  final Color redDark;
  final Color redSoft;
  final Color redBadge;
  final Color green;
  final Color yellow;
  final Color blue;
  final Color orange;
  final Color gray;
  final Color ink;

  const AppColors({
    required this.bg,
    required this.surface,
    required this.field,
    required this.border,
    required this.borderHi,
    required this.text,
    required this.muted,
    required this.red,
    required this.redDark,
    required this.redSoft,
    required this.redBadge,
    required this.green,
    required this.yellow,
    required this.blue,
    required this.orange,
    required this.gray,
    required this.ink,
  });

  static const light = AppColors(
    bg: Color(0xFFF7F7F8),
    surface: Color(0xFFFFFFFF),
    field: Color(0xFFFFFFFF),
    border: Color(0xFFE6E6EA),
    borderHi: Color(0xFFCFCFD8),
    text: Color(0xFF16161A),
    muted: Color(0xFF62626E),
    red: Color(0xFFE3000F),
    redDark: Color(0xFFC4000D),
    redSoft: Color(0x14E3000F),
    redBadge: Color(0xFFDC2626),
    green: Color(0xFF16A34A),
    yellow: Color(0xFFB45309),
    blue: Color(0xFF2563EB),
    orange: Color(0xFFC2410C),
    gray: Color(0xFF62626E),
    ink: Color(0xFF0B0B0E),
  );

  static const dark = AppColors(
    bg: Color(0xFF0E0E12),
    surface: Color(0xFF141419),
    field: Color(0xFF1B1B21),
    border: Color(0xFF26262E),
    borderHi: Color(0xFF383843),
    text: Color(0xFFECECF1),
    muted: Color(0xFF9A9AA6),
    red: Color(0xFFFF2A37),
    redDark: Color(0xFFE0101D),
    redSoft: Color(0x1AFF2A37),
    redBadge: Color(0xFFFF5C66),
    green: Color(0xFF3CCF6E),
    yellow: Color(0xFFE3B341),
    blue: Color(0xFF60A5FA),
    orange: Color(0xFFF0883E),
    gray: Color(0xFF9A9AA6),
    ink: Color(0xFF0B0B0E),
  );

  /// Atalho: `AppColors.of(context).muted`
  static AppColors of(BuildContext context) =>
      Theme.of(context).extension<AppColors>() ?? light;

  /// Fundo suave de um badge/alerta (equivale ao color-mix com transparência do CSS).
  Color soft(Color c) => c.withValues(alpha: 0.12);

  @override
  AppColors copyWith() => this;

  @override
  AppColors lerp(ThemeExtension<AppColors>? other, double t) {
    if (other is! AppColors) return this;
    Color l(Color a, Color b) => Color.lerp(a, b, t)!;
    return AppColors(
      bg: l(bg, other.bg),
      surface: l(surface, other.surface),
      field: l(field, other.field),
      border: l(border, other.border),
      borderHi: l(borderHi, other.borderHi),
      text: l(text, other.text),
      muted: l(muted, other.muted),
      red: l(red, other.red),
      redDark: l(redDark, other.redDark),
      redSoft: l(redSoft, other.redSoft),
      redBadge: l(redBadge, other.redBadge),
      green: l(green, other.green),
      yellow: l(yellow, other.yellow),
      blue: l(blue, other.blue),
      orange: l(orange, other.orange),
      gray: l(gray, other.gray),
      ink: l(ink, other.ink),
    );
  }
}

/// Atalho de extensão: `context.colors.muted`
extension AppColorsContext on BuildContext {
  AppColors get colors => AppColors.of(this);
}

class AppTheme {
  /// Vermelho da marca (--red no modo claro). Mantido por compatibilidade;
  /// prefira `context.colors.red`, que muda no modo escuro.
  static const Color kPrimary = Color(0xFFE3000F);
  static const Color kPrimaryDark = Color(0xFFC4000D);

  /// Raio dos cards (--radius: 16px) e dos campos/botões (10px no web).
  static const double radius = 16;
  static const double radiusSm = 10;

  /// Usa as fontes do web (Instrument Sans / JetBrains Mono) via google_fonts.
  /// Os testes desligam para não depender de internet.
  static bool useGoogleFonts = true;

  /// Fonte principal (--sans: 'Instrument Sans').
  static TextStyle sans({double? fontSize, Color? color, FontWeight? fontWeight, double? letterSpacing}) =>
      useGoogleFonts
          ? GoogleFonts.instrumentSans(fontSize: fontSize, color: color, fontWeight: fontWeight, letterSpacing: letterSpacing)
          : TextStyle(fontSize: fontSize, color: color, fontWeight: fontWeight, letterSpacing: letterSpacing);

  /// Fonte monoespaçada de códigos, números de O.S. e rótulos de seção
  /// (--mono: 'JetBrains Mono').
  static TextStyle mono({double fontSize = 12, Color? color, FontWeight? fontWeight, double? letterSpacing}) =>
      useGoogleFonts
          ? GoogleFonts.jetBrainsMono(fontSize: fontSize, color: color, fontWeight: fontWeight, letterSpacing: letterSpacing)
          : TextStyle(fontFamily: 'monospace', fontSize: fontSize, color: color, fontWeight: fontWeight, letterSpacing: letterSpacing);

  /// Rótulo de seção no estilo do web (.section-label): mono, maiúsculas, espaçado.
  static TextStyle sectionLabel(BuildContext context) => mono(
        fontSize: 10.5,
        color: context.colors.muted,
        fontWeight: FontWeight.w600,
        letterSpacing: 1.4,
      );

  static ThemeData get light => _build(AppColors.light, Brightness.light);
  static ThemeData get dark => _build(AppColors.dark, Brightness.dark);

  static ThemeData _build(AppColors c, Brightness brightness) {
    final scheme = ColorScheme.fromSeed(
      seedColor: c.red,
      brightness: brightness,
    ).copyWith(
      primary: c.red,
      onPrimary: Colors.white,
      secondary: c.text,
      onSecondary: c.surface,
      error: c.redBadge,
      surface: c.surface,
      onSurface: c.text,
      onSurfaceVariant: c.muted,
      outline: c.borderHi,
      outlineVariant: c.border,
      surfaceContainerLowest: c.surface,
      surfaceContainerLow: c.surface,
      surfaceContainer: c.surface,
      surfaceContainerHigh: c.surface,
      surfaceContainerHighest: c.field,
      surfaceTint: Colors.transparent,
    );

    final base = ThemeData(useMaterial3: true, brightness: brightness, colorScheme: scheme);
    final textTheme = (useGoogleFonts ? GoogleFonts.instrumentSansTextTheme(base.textTheme) : base.textTheme).apply(
      bodyColor: c.text,
      displayColor: c.text,
    );

    final smallRadius = BorderRadius.circular(radiusSm);
    OutlineInputBorder inputBorder(Color color, [double width = 1]) =>
        OutlineInputBorder(borderRadius: smallRadius, borderSide: BorderSide(color: color, width: width));

    return base.copyWith(
      scaffoldBackgroundColor: c.bg,
      canvasColor: c.bg,
      textTheme: textTheme,
      extensions: [c],
      dividerColor: c.border,
      appBarTheme: AppBarTheme(
        backgroundColor: c.surface,
        foregroundColor: c.text,
        surfaceTintColor: Colors.transparent,
        elevation: 0,
        scrolledUnderElevation: 0,
        centerTitle: false,
        shape: Border(bottom: BorderSide(color: c.border)),
        titleTextStyle: sans(
          color: c.text,
          fontSize: 19,
          fontWeight: FontWeight.w700,
          letterSpacing: -0.3,
        ),
        iconTheme: IconThemeData(color: c.text),
        actionsIconTheme: IconThemeData(color: c.text),
      ),
      floatingActionButtonTheme: FloatingActionButtonThemeData(
        backgroundColor: c.red,
        foregroundColor: Colors.white,
        elevation: 2,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(radius)),
      ),
      elevatedButtonTheme: ElevatedButtonThemeData(
        style: ElevatedButton.styleFrom(
          backgroundColor: c.red,
          foregroundColor: Colors.white,
          elevation: 0,
          minimumSize: const Size.fromHeight(48),
          textStyle: sans(fontSize: 15, fontWeight: FontWeight.w600),
          shape: RoundedRectangleBorder(borderRadius: smallRadius),
        ),
      ),
      filledButtonTheme: FilledButtonThemeData(
        style: FilledButton.styleFrom(
          backgroundColor: c.red,
          foregroundColor: Colors.white,
          minimumSize: const Size.fromHeight(48),
          shape: RoundedRectangleBorder(borderRadius: smallRadius),
        ),
      ),
      outlinedButtonTheme: OutlinedButtonThemeData(
        style: OutlinedButton.styleFrom(
          foregroundColor: c.text,
          backgroundColor: c.surface,
          side: BorderSide(color: c.borderHi),
          minimumSize: const Size.fromHeight(48),
          textStyle: sans(fontSize: 15, fontWeight: FontWeight.w600),
          shape: RoundedRectangleBorder(borderRadius: smallRadius),
        ),
      ),
      textButtonTheme: TextButtonThemeData(
        style: TextButton.styleFrom(foregroundColor: c.red),
      ),
      inputDecorationTheme: InputDecorationTheme(
        filled: true,
        fillColor: c.field,
        labelStyle: TextStyle(color: c.muted),
        floatingLabelStyle: TextStyle(color: c.red),
        hintStyle: TextStyle(color: c.muted),
        prefixIconColor: c.muted,
        suffixIconColor: c.muted,
        border: inputBorder(c.border),
        enabledBorder: inputBorder(c.border),
        focusedBorder: inputBorder(c.red, 1.6),
        errorBorder: inputBorder(c.redBadge),
        focusedErrorBorder: inputBorder(c.redBadge, 1.6),
        contentPadding: const EdgeInsets.symmetric(horizontal: 14, vertical: 14),
      ),
      cardTheme: CardThemeData(
        color: c.surface,
        surfaceTintColor: Colors.transparent,
        elevation: 0,
        shape: RoundedRectangleBorder(
          borderRadius: BorderRadius.circular(radius),
          side: BorderSide(color: c.border),
        ),
        margin: const EdgeInsets.symmetric(horizontal: 16, vertical: 6),
      ),
      listTileTheme: ListTileThemeData(
        iconColor: c.muted,
        textColor: c.text,
      ),
      navigationBarTheme: NavigationBarThemeData(
        backgroundColor: c.surface,
        surfaceTintColor: Colors.transparent,
        elevation: 0,
        indicatorColor: c.redSoft,
        labelTextStyle: WidgetStateProperty.resolveWith((states) {
          if (states.contains(WidgetState.selected)) {
            return sans(color: c.red, fontWeight: FontWeight.w600, fontSize: 12);
          }
          return sans(color: c.muted, fontSize: 12);
        }),
        iconTheme: WidgetStateProperty.resolveWith((states) {
          if (states.contains(WidgetState.selected)) {
            return IconThemeData(color: c.red);
          }
          return IconThemeData(color: c.muted);
        }),
      ),
      drawerTheme: DrawerThemeData(
        backgroundColor: c.surface,
        surfaceTintColor: Colors.transparent,
      ),
      dialogTheme: DialogThemeData(
        backgroundColor: c.surface,
        surfaceTintColor: Colors.transparent,
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(radius)),
      ),
      bottomSheetTheme: BottomSheetThemeData(
        backgroundColor: c.surface,
        surfaceTintColor: Colors.transparent,
      ),
      popupMenuTheme: PopupMenuThemeData(
        color: c.surface,
        surfaceTintColor: Colors.transparent,
        shape: RoundedRectangleBorder(
          borderRadius: smallRadius,
          side: BorderSide(color: c.border),
        ),
      ),
      snackBarTheme: SnackBarThemeData(
        backgroundColor: c.ink,
        contentTextStyle: sans(color: Colors.white),
        behavior: SnackBarBehavior.floating,
        shape: RoundedRectangleBorder(borderRadius: smallRadius),
      ),
      chipTheme: ChipThemeData(
        backgroundColor: c.surface,
        selectedColor: c.redSoft,
        side: BorderSide(color: c.border),
        labelStyle: sans(color: c.text, fontSize: 13),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(999)),
      ),
      switchTheme: SwitchThemeData(
        thumbColor: WidgetStateProperty.resolveWith(
            (s) => s.contains(WidgetState.selected) ? Colors.white : c.borderHi),
        trackColor: WidgetStateProperty.resolveWith(
            (s) => s.contains(WidgetState.selected) ? c.red : c.field),
        trackOutlineColor: WidgetStateProperty.resolveWith(
            (s) => s.contains(WidgetState.selected) ? c.red : c.borderHi),
      ),
      checkboxTheme: CheckboxThemeData(
        fillColor: WidgetStateProperty.resolveWith(
            (s) => s.contains(WidgetState.selected) ? c.red : Colors.transparent),
        side: BorderSide(color: c.borderHi, width: 1.5),
        shape: RoundedRectangleBorder(borderRadius: BorderRadius.circular(4)),
      ),
      progressIndicatorTheme: ProgressIndicatorThemeData(color: c.red),
      dividerTheme: DividerThemeData(space: 1, color: c.border),
    );
  }
}
