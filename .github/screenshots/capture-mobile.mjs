// Capturas do app Flutter (build web) em tela de celular, modo claro e escuro.
// Uso: node capture-mobile.mjs <url-base> <pasta-saida>
import { chromium } from 'playwright';
import fs from 'node:fs';
import path from 'node:path';

const [base = 'http://127.0.0.1:8080', outDir = 'capturas-app'] = process.argv.slice(2);
fs.mkdirSync(outDir, { recursive: true });
const problemas = [];
const espera = (ms) => new Promise((r) => setTimeout(r, ms));

async function ligarSemantica(page) {
  // O Flutter web só expõe os elementos (campos, botões) para o DOM com a acessibilidade ligada.
  await page.evaluate(() => {
    const p = document.querySelector('flt-semantics-placeholder');
    if (p) p.click();
  });
  await espera(800);
}

async function clicarTexto(page, nome) {
  const alvos = [
    page.getByRole('button', { name: nome }),
    page.getByRole('tab', { name: nome }),
    page.getByText(nome, { exact: true }),
    page.getByLabel(nome),
  ];
  for (const alvo of alvos) {
    const el = alvo.first();
    if (await el.count().catch(() => 0)) {
      await el.click({ force: true }).catch(() => {});
      return true;
    }
  }
  return false;
}

async function preencher(page, rotulo, valor) {
  const candidatos = [page.getByLabel(rotulo), page.getByRole('textbox', { name: rotulo })];
  for (const c of candidatos) {
    const el = c.first();
    if (await el.count().catch(() => 0)) {
      await el.click({ force: true });
      await espera(200);
      await page.keyboard.type(valor, { delay: 20 });
      return true;
    }
  }
  return false;
}

async function rodar(tema) {
  const browser = await chromium.launch();
  const context = await browser.newContext({
    viewport: { width: 390, height: 844 },
    deviceScaleFactor: 2,
    colorScheme: tema,
    locale: 'pt-BR',
  });
  const page = await context.newPage();
  page.on('pageerror', (e) => problemas.push(`[${tema}] erro JS: ${e.message}`));

  const shot = async (nome) => {
    await espera(1200);
    await page.screenshot({ path: path.join(outDir, `${tema}-${nome}.png`) });
  };

  await page.goto(base, { waitUntil: 'networkidle' });
  await page.waitForSelector('flutter-view, flt-glass-pane', { timeout: 60000 });
  await espera(3000);
  await ligarSemantica(page);
  await shot('01-login');

  const okEmail = await preencher(page, 'E-mail', 'master@maintsys.test');
  const okSenha = await preencher(page, 'Senha', 'master123');
  if (!okEmail || !okSenha) problemas.push(`[${tema}] não achei os campos de login`);
  if (!(await clicarTexto(page, 'Entrar'))) {
    await page.keyboard.press('Enter');
  }
  await espera(2500);
  await ligarSemantica(page);
  await shot('02-dashboard');

  const abas = [['Máquinas', '03-maquinas'], ['Técnicos', '04-tecnicos'], ['Ordens', '05-ordens'], ['Histórico', '06-historico']];
  for (const [aba, arquivo] of abas) {
    if (!(await clicarTexto(page, aba))) problemas.push(`[${tema}] não achei a aba ${aba}`);
    await shot(arquivo);
  }

  // Detalhe da primeira O.S. da lista
  await clicarTexto(page, 'Ordens');
  await espera(800);
  const primeiraOs = page.getByText(/^OS-/).first();
  if (await primeiraOs.count().catch(() => 0)) {
    await primeiraOs.click({ force: true }).catch(() => {});
    await shot('07-ordem-detalhe');
    await page.goBack().catch(() => {});
  } else {
    problemas.push(`[${tema}] não achei uma O.S. para abrir`);
  }

  // Menu lateral
  const menu = page.getByRole('button', { name: /menu|navigation/i }).first();
  if (await menu.count().catch(() => 0)) {
    await menu.click({ force: true }).catch(() => {});
    await shot('08-menu');
  }

  await browser.close();
}

for (const tema of ['light', 'dark']) {
  try {
    await rodar(tema);
  } catch (e) {
    problemas.push(`[${tema}] falhou: ${e.message}`);
  }
}

fs.writeFileSync(path.join(outDir, 'problemas.txt'), problemas.join('\n') || 'nenhum');
console.log(problemas.length ? problemas.join('\n') : 'Capturas sem problemas.');
