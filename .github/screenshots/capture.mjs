// Tira capturas de tela das páginas do MaintSys (modo claro e escuro).
// Uso: node capture.mjs <base_url> <ids.json> <pasta_saida>
import { chromium } from 'playwright';
import fs from 'node:fs';
import path from 'node:path';

const [base = 'http://127.0.0.1:8000', idsFile = 'demo-ids.json', out = 'screenshots'] = process.argv.slice(2);
const ids = JSON.parse(fs.readFileSync(idsFile, 'utf8'));
fs.mkdirSync(out, { recursive: true });

const pages = [
  ['01-dashboard', '/dashboard'],
  ['02-maquinas', '/maquinas'],
  ['03-maquina-detalhes', `/maquinas/${ids.maquina}`],
  ['04-maquina-nova', '/maquinas/create'],
  ['05-tecnicos', '/tecnicos'],
  ['06-tecnico-detalhes', `/tecnicos/${ids.tecnico}`],
  ['07-ordens', '/ordens'],
  ['08-ordem-detalhes', `/ordens/${ids.ordem_concluida}`],
  ['09-ordem-nova', `/ordens/create?maquina_id=${ids.maquina}`],
  ['10-ordem-editar', `/ordens/${ids.ordem}/edit`],
  ['11-historico', '/historico'],
  ['12-historico-detalhes', `/historico/${ids.historico}`],
  ['13-historico-maquina', `/historico/maquina/${ids.maquina}`],
  ['14-usuarios', '/usuarios'],
  ['15-usuario-novo', '/usuarios/criar'],
  ['16-usuario-permissoes', `/usuarios/${ids.usuario}/permissoes`],
  ['17-acesso', '/acesso'],
  ['18-acesso-niveis', '/acesso/usuarios'],
  ['19-perfil', '/profile'],
];

const browser = await chromium.launch();
const problems = [];

for (const theme of ['light', 'dark']) {
  const context = await browser.newContext({ viewport: { width: 1440, height: 900 }, locale: 'pt-BR' });
  await context.addInitScript(t => { try { localStorage.setItem('theme', t); } catch (e) {} }, theme);
  const page = await context.newPage();
  page.on('pageerror', e => problems.push(`[${theme}] JS: ${e.message}`));

  await page.goto(base + '/login');
  await page.screenshot({ path: path.join(out, `${theme}-00-login.png`), fullPage: true });
  await page.fill('input[name=email]', 'master@maintsys.test');
  await page.fill('input[name=password]', 'master123');
  await Promise.all([page.waitForURL('**/dashboard'), page.click('button[type=submit]')]);

  for (const [name, url] of pages) {
    const res = await page.goto(base + url, { waitUntil: 'networkidle' });
    if (!res || res.status() >= 400) problems.push(`[${theme}] ${url} -> HTTP ${res && res.status()}`);
    await page.waitForTimeout(1100); // contadores animados do dashboard
    await page.screenshot({ path: path.join(out, `${theme}-${name}.png`), fullPage: true });
  }
  await context.close();
}

// Celular (só modo claro): dashboard e lista de O.S.
const mobile = await browser.newContext({ viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, locale: 'pt-BR' });
const mp = await mobile.newPage();
await mp.goto(base + '/login');
await mp.fill('input[name=email]', 'master@maintsys.test');
await mp.fill('input[name=password]', 'master123');
await Promise.all([mp.waitForURL('**/dashboard'), mp.click('button[type=submit]')]);
for (const [name, url] of [['01-dashboard', '/dashboard'], ['07-ordens', '/ordens']]) {
  await mp.goto(base + url, { waitUntil: 'networkidle' });
  await mp.waitForTimeout(1100);
  await mp.screenshot({ path: path.join(out, `mobile-${name}.png`), fullPage: true });
}

await browser.close();
fs.writeFileSync(path.join(out, 'problemas.txt'), problems.join('\n') || 'Nenhum problema encontrado.');
console.log(problems.length ? problems.join('\n') : 'Todas as páginas responderam 200.');
