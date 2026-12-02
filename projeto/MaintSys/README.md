# MaintSys — Aplicação Laravel

Sistema web para gestão de manutenção industrial, desenvolvido em **Laravel 13**.
Inclui login, dashboard, cadastros de **máquinas** e **técnicos**, **ordens de serviço**, **histórico de manutenções**, **perfil com notificações** e **gestão de usuários e permissões**.

---

## Tecnologias

| Camada | Tecnologia |
|--------|------------|
| Back-end | PHP 8.3+, Laravel 13, Eloquent ORM |
| Front-end | Blade com CSS próprio (sem framework), modo claro/escuro e layout responsivo |
| Banco de dados | SQLite (desenvolvimento) ou MySQL 8+ |
| Autenticação | Login por sessão (Laravel Breeze) + permissões por perfil e por usuário |
| Notificações | Laravel Notifications (canal `database`) |
| Testes | PHPUnit 12 |
| Estilo de código | Laravel Pint (PSR-12) |

---

## Requisitos

- PHP **8.3 ou superior**, com as extensões `pdo_sqlite` (ou `pdo_mysql`), `mbstring`, `openssl`, `fileinfo`, `curl` e `zip`
- [Composer](https://getcomposer.org/)
- MySQL 8+ (somente se for usar MySQL no lugar do SQLite)

---

## Instalação

Execute os comandos dentro da pasta `projeto/MaintSys`.

```bash
# 1. Instalar as dependências do PHP
composer install

# 2. Criar o arquivo de configuração e a chave da aplicação
cp .env.example .env
php artisan key:generate

# 3. Criar o banco SQLite, as tabelas, as permissões e os usuários iniciais
touch database/database.sqlite
php artisan migrate --seed

# 4. Iniciar o servidor
php artisan serve
```

Acesse: **http://127.0.0.1:8000**

> No Windows (PowerShell), troque `cp` por `copy` e `touch database/database.sqlite` por `New-Item database/database.sqlite`.

> **Atualizando de uma versão anterior?** Rode `php artisan migrate` e depois `php artisan db:seed` para criar as novas tabelas, as permissões e a conta master.

### Usando MySQL

Crie um banco vazio (ex.: `maintsys`) e ajuste o `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=maintsys
DB_USERNAME=root
DB_PASSWORD=
```

Depois rode `php artisan migrate --seed`.

### Dados de exemplo

Para popular o sistema com máquinas, técnicos, O.S. e histórico fictícios, descomente o bloco de factories em `database/seeders/DatabaseSeeder.php` e rode `php artisan migrate:fresh --seed`.

---

## Contas de teste

Criadas automaticamente pelo seeder (`database/seeders/UserSeeder.php`):

| Perfil | E-mail | Senha | Acesso |
|-------|-------|-------|-------|
| Admin Master | `master@maintsys.test` | `master123` | Tudo, inclusive gerenciar outros administradores |
| Administrador | `admin@maintsys.test` | `admin123` | Todas as permissões do perfil `admin` |
| Usuário | `usuario@maintsys.test` | `usuario123` | Consulta + abrir/editar O.S. e registrar manutenções |

Cada técnico cadastrado no sistema também passa a entrar com o e-mail e a senha informados no cadastro (perfil `usuario`).

> ⚠️ Contas apenas para teste/demonstração. Troque as senhas antes de colocar o sistema em produção.

---

## Funcionalidades

### 🔐 Autenticação
- Login e logout com e-mail e senha.
- Recuperação de senha por e-mail (em desenvolvimento, o e-mail é gravado em `storage/logs/laravel.log`).
- Todas as telas internas exigem usuário logado.
- O cadastro público de contas está desativado em `routes/auth.php` (os acessos são criados pelo cadastro de técnicos ou pela tela de usuários).

### 📊 Dashboard
- Máquinas por status, técnicos ativos e O.S. abertas, em andamento e concluídas hoje.
- Alertas de máquinas em **parada crítica**, com atalho para abrir uma O.S.
- Ordens de serviço ativas (por prioridade) e últimas manutenções registradas.
- Cada bloco aparece conforme as permissões `dashboard.*` do usuário.

### 🏭 Máquinas
- Cadastrar, listar (com paginação e total de O.S.), ver detalhes, editar e excluir.
- Campos: número de série (único), modelo, fabricante, localização, data de cadastro, status e descrição.
- **Status:** `operacional`, `em_manutencao`, `parada_critica`, `inativa`.
- A página da máquina mostra as O.S. vinculadas e dá acesso ao histórico.
- Não é possível excluir uma máquina que tenha O.S. ou histórico vinculados.

### 👨‍🔧 Técnicos
- Cadastrar, listar, ver detalhes (com as O.S. atribuídas), editar e excluir.
- Ao cadastrar um técnico, é criado automaticamente um **usuário de acesso** com o mesmo e-mail e senha.

### 📋 Ordens de Serviço
- Abertura de O.S. **preventiva** ou **corretiva**, vinculando máquina e técnico, com prioridade (baixa, média, alta, crítica).
- Número gerado automaticamente (ex.: `OS-20261202-0001`).
- Fluxo de status: `aberta` → `em_andamento` → `concluida` (ou `cancelada`).
- **Automações:**
  - o status da máquina é sincronizado com as O.S. ativas (parada crítica / em manutenção / operacional);
  - ao **concluir**, a O.S. gera o registro no **histórico** e, se for preventiva, agenda a **próxima preventiva**;
  - o técnico atribuído recebe uma **notificação** no sistema.
- Filtros, impressão e exportação em **CSV** (lista ou O.S. individual).

### 📊 Histórico de Manutenções
- Lista com filtros por máquina, tipo, técnico e período; exportação em CSV.
- Histórico por máquina com **análise de reincidência** de corretivas por mês.
- Detalhes de cada intervenção: solução, peças, custo e tempo de parada.

### 🔔 Perfil e notificações
- Editar nome, e-mail e senha.
- Ver notificações (ex.: O.S. atribuída) e marcá-las como lidas. O contador aparece no menu lateral.

### 👥 Usuários e permissões
- CRUD de usuários com perfis `admin_master`, `admin` e `usuario`.
- **Gerenciar acesso:** permissões padrão por perfil e permissões individuais por usuário.
- Cada rota é protegida pelo middleware `perm:<permissão>` (ex.: `perm:ordens.criar`) e os botões só aparecem para quem tem a permissão.

---

## Rotas principais

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/` | Página inicial (redireciona ao dashboard se logado) |
| GET/POST | `/login` | Login |
| GET | `/dashboard` | Painel geral |
| — | `/maquinas` · `/tecnicos` | CRUD de máquinas e técnicos |
| — | `/ordens` | CRUD de ordens de serviço |
| GET | `/ordens/exportar` · `/ordens/{id}/exportar` | Exportação CSV |
| GET | `/historico` · `/historico/maquina/{id}` | Histórico geral e por máquina |
| GET | `/historico/exportar` | Exportação CSV do histórico |
| GET/PATCH | `/profile` | Perfil do usuário |
| POST | `/profile/notificacoes/lidas` | Marcar notificações como lidas |
| — | `/usuarios` | CRUD de usuários |
| GET | `/usuarios/{id}/permissoes` | Permissões de um usuário |
| GET | `/acesso` · `/acesso/usuarios` | Gerenciamento de permissões |

Lista completa: `php artisan route:list --except-vendor`

---

## Banco de dados

| Tabela | Descrição |
|--------|-----------|
| `users` | Usuários (nome, e-mail, senha com hash, perfil `admin_master`/`admin`/`usuario`) |
| `maquinas` | Inventário de equipamentos |
| `tecnicos` | Técnicos de manutenção — **FK `user_id` → `users.id`** |
| `ordens_servico` | Ordens de serviço — FKs `maquina_id` e `tecnico_id` |
| `historico_manutencoes` | Intervenções realizadas — FKs `maquina_id`, `tecnico_id` e `ordem_id` |
| `permissions` | Lista de permissões (ex.: `ordens.criar`) |
| `role_permissions` | Permissões padrão de cada perfil |
| `user_permissions` | Permissões individuais por usuário |
| `notifications` | Notificações do sistema |
| `sessions`, `password_reset_tokens`, `cache` | Infraestrutura do Laravel |

---

## Testes

```bash
php artisan test
```

Os testes cobrem: fluxo de técnicos e usuário de acesso, ciclo de vida da O.S. (status da máquina, histórico e próxima preventiva), notificações, rotas protegidas por permissão, gerenciamento de permissões e renderização do breadcrumb.

---

## Comandos úteis

```bash
php artisan migrate:fresh --seed   # Apaga e recria o banco com permissões e usuários iniciais
php artisan route:list             # Lista as rotas
php artisan pint                   # Formata o código no padrão PSR-12
php artisan tinker                 # Console interativo
```

---

## Aplicativo mobile

O app Flutter está em [`maintsys_mobile/`](../../maintsys_mobile/README.md), na raiz do repositório.

## Próximos passos

- 🔌 API REST em JSON com Laravel Sanctum, para o app mobile sincronizar com este back-end

---

## Visual

- Cor principal: `#E3000F` (vermelho)
- Fontes: Instrument Sans (texto) e JetBrains Mono (detalhes)
- Modo claro/escuro (botão no topo das telas, preferência salva no navegador)
- Layout responsivo para computador, tablet e celular
