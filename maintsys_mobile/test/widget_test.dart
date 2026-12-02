import 'package:flutter_test/flutter_test.dart';
import 'package:maintsys_mobile/main.dart';
import 'package:maintsys_mobile/theme.dart';

void main() {
  // Sem internet nos testes: usa a fonte padrão em vez de baixar do Google Fonts.
  AppTheme.useGoogleFonts = false;

  testWidgets('App renderiza sem erros', (WidgetTester tester) async {
    await tester.pumpWidget(const MaintSysApp());
    expect(find.text('MaintSys'), findsAny);
  });
}
