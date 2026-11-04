# MaintSys — Aplicação Laravel

Sistema web para gestão de manutenção industrial, desenvolvido em **Laravel 13**.
Esta é a **1ª entrega**: login, dashboard e os cadastros completos de **máquinas** e **técnicos**.

---

## Tecnologias

| Camada | Tecnologia |
|--------|------------|
| Back-end | PHP 8.3+, Laravel 13, Eloquent ORM |
| Front-end | Blade com CSS próprio (sem framework), modo claro/escuro e layout responsivo |
| Banco de dados | SQLite (desenvolvimento) ou MySQL 8+ |
| Autenticação | Login por sessão (Laravel Breeze) |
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

# 3. Criar o banco SQLite, as tabelas e os usuários iniciais
touch database/database.sqlite
php artisan migrate --seed

# 4. Iniciar o servidor
php artisan serve
```

Acesse: **http://127.0.0.1:8000**

> No Windows (PowerShell), troque `cp` por `copy` e `touch database/database.sqlite` por `New-Item database/database.sqlite`.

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

---

## Contas de teste

Criadas automaticamente pelo seeder (`database/seeders/UserSeeder.php`):

| Perfil | E-mail | Senha |
|-------|-------|-------|
| Administrador | `admin@maintsys.test` | `admin123` |
| Usuário | `usuario@maintsys.test` | `usuario123` |

Cada técnico cadastrado no sistema também passa a entrar com o e-mail e a senha informados no cadastro.

> ⚠️ Contas apenas para teste/demonstração. Troque as senhas antes de colocar o sistema em produção.

---

## Funcionalidades (1ª entrega)

### 🔐 Autenticação
- Login e logout com e-mail e senha.
- Recuperação de senha por e-mail (em desenvolvimento, o e-mail é gravado em `storage/logs/laravel.log`).
- Todas as telas internas exigem usuário logado.
- O cadastro público de contas está desativado em `routes/auth.php` (os acessos são criados pelo cadastro de técnicos).

### 📊 Dashboard
- Total de máquinas e quantidade por status (operacional, em manutenção, parada crítica).
- Quantidade de técnicos ativos.
- Painel de alertas com as máquinas em **parada crítica**.
- Atalhos para cadastrar máquinas e técnicos.

### 🏭 Máquinas
- Cadastrar, listar (com paginação), ver detalhes, editar e excluir.
- Campos: número de série (único), modelo, fabricante, localização, data de cadastro, status e descrição.
- **Status:** `operacional`, `em_manutencao`, `parada_critica`, `inativa`.
- Ao mudar o status, o sistema exibe um aviso (ex.: *"🚨 Torno CNC entrou em Parada Crítica!"*).

### 👨‍🔧 Técnicos
- Cadastrar, listar (com paginação), ver detalhes, editar e excluir.
- Campos: nome, matrícula (única), e-mail, senha, especialidade, telefone e situação (ativo/inativo).
- Ao cadastrar um técnico, é criado automaticamente um **usuário de acesso** com o mesmo e-mail e senha.
- Editar o técnico atualiza esse usuário; excluir o técnico remove o usuário junto (tudo em transação).

---

## Rotas principais

| Método | Rota | Descrição |
|--------|------|-----------|
| GET | `/` | Página inicial (redireciona ao dashboard se logado) |
| GET/POST | `/login` | Login |
| POST | `/logout` | Logout |
| GET | `/dashboard` | Painel geral |
| GET | `/maquinas` | Lista de máquinas |
| GET/POST | `/maquinas/create` · `/maquinas` | Cadastro de máquina |
| GET | `/maquinas/{id}` | Detalhes da máquina |
| GET/PUT | `/maquinas/{id}/edit` · `/maquinas/{id}` | Edição de máquina |
| DELETE | `/maquinas/{id}` | Exclusão de máquina |
| GET | `/tecnicos` | Lista de técnicos |
| GET/POST | `/tecnicos/create` · `/tecnicos` | Cadastro de técnico |
| GET | `/tecnicos/{id}` | Detalhes do técnico |
| GET/PUT | `/tecnicos/{id}/edit` · `/tecnicos/{id}` | Edição de técnico |
| DELETE | `/tecnicos/{id}` | Exclusão de técnico |

Lista completa: `php artisan route:list --except-vendor`

---

## Banco de dados

| Tabela | Descrição |
|--------|-----------|
| `users` | Usuários do sistema (nome, e-mail, senha com hash, perfil `admin`/`usuario`) |
| `maquinas` | Inventário de equipamentos |
| `tecnicos` | Técnicos de manutenção — **FK `user_id` → `users.id`** |
| `sessions` | Sessões de login |
| `password_reset_tokens` | Tokens de redefinição de senha |
| `cache` | Cache da aplicação |

Relacionamento: **um técnico pertence a um usuário** (`Tecnico::user()`) e **um usuário pode ter um técnico** (`User::tecnico()`).

---

## Estrutura do projeto

```
app/
├── Http/Controllers/
│   ├── DashboardController.php
│   ├── MaquinaController.php
│   ├── TecnicoController.php
│   └── Auth/                  # Login, logout e recuperação de senha
└── Models/                    # User, Maquina, Tecnico
database/
├── migrations/                # users, cache, maquinas, tecnicos
├── seeders/                   # UserSeeder, DatabaseSeeder
└── factories/                 # User, Maquina, Tecnico
lang/pt_BR/                    # Mensagens em português
resources/views/
├── layouts/                   # app (área logada) e guest (telas de acesso)
├── auth/                      # Login, recuperação e confirmação de senha
├── maquinas/                  # index, create, edit, show
├── tecnicos/                  # index, create, edit, show
├── dashboard.blade.php
└── welcome.blade.php          # Página inicial
routes/
├── web.php                    # Rotas do sistema
└── auth.php                   # Rotas de autenticação
```

---

## Testes

```bash
php artisan test
```

Os testes cobrem a página inicial e o fluxo de técnicos (o usuário de acesso é criado, atualizado e removido junto com o técnico).

---

## Comandos úteis

```bash
php artisan migrate:fresh --seed   # Apaga e recria o banco com os usuários iniciais
php artisan route:list             # Lista as rotas
php artisan pint                   # Formata o código no padrão PSR-12
php artisan tinker                 # Console interativo
```

---

## Próximas entregas

- 📋 Ordens de Serviço (preventiva/corretiva) vinculando máquina e técnico
- 📊 Histórico de manutenções e análise de reincidência
- 🔔 Notificações e perfil do usuário
- 👥 Gestão de usuários e permissões
- 🔌 API REST em JSON com Laravel Sanctum e testes no Insomnia/Postman
- 📱 Aplicativo mobile

---

## Visual

- Cor principal: `#E3000F` (vermelho)
- Fontes: Instrument Sans (texto) e JetBrains Mono (detalhes)
- Modo claro/escuro (botão no topo das telas, preferência salva no navegador)
- Layout responsivo para computador, tablet e celular
