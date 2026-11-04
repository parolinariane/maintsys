<div align="center">

# ⚙️ MaintSys
**Sistema de Manutenção Industrial 4.0**

<img src="https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/PHP_8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white"/>
<img src="https://img.shields.io/badge/Status-1ª_Entrega-E3000F?style=for-the-badge"/>

> Sistema que substitui as fichas de papel penduradas nas máquinas pelo controle digital da manutenção industrial.

**Projeto Integrador · 2026**

</div>

---

## 🚀 1ª Entrega — o que está pronto

Esta versão do repositório corresponde à **primeira entrega** do projeto. Ela contém a base do sistema: acesso com login, painel geral e os cadastros de **máquinas** e **técnicos**.

| Funcionalidade | Status |
|---|---|
| 🔐 Login, logout e recuperação de senha | ✅ Entregue |
| 📊 Dashboard (máquinas por status, técnicos ativos e alertas de parada crítica) | ✅ Entregue |
| 🏭 Inventário de Máquinas (cadastrar, listar, ver, editar e excluir) | ✅ Entregue |
| 👨‍🔧 Gestão de Técnicos (cadastrar, listar, ver, editar e excluir) | ✅ Entregue |
| 🚨 Aviso ao mudar o status de uma máquina | ✅ Entregue (aviso na tela) |
| 📋 Ordens de Serviço (preventiva/corretiva) | ⏳ Próxima entrega |
| 📊 Histórico de Manutenções | ⏳ Próxima entrega |
| 👥 Usuários, perfis e permissões | ⏳ Próxima entrega |
| 🔌 API REST em JSON com Laravel Sanctum | ⏳ Próxima entrega |
| 📱 Aplicativo mobile | ⏳ Próxima entrega |

➡️ Instalação, contas de teste e detalhes técnicos: [`projeto/MaintSys/README.md`](projeto/MaintSys/README.md)

---

## 🔗 Protótipo e Gestão do Projeto

| Recurso | Link |
|-------|------|
| 📋 **Trello** | [Quadro do projeto](https://trello.com/invite/b/699895865de97ce9e1ed0a19/ATTI092d2e5ed783761fc1dc5a293b494341499AB6EA/projeto-integrador) |
| 🎨 **Figma** | [Protótipo](https://cleat-pickle-20252208.figma.site/login) |
| 📄 **Documentação** | [`Documentação/MaintSys_Documentacao.docx`](Documentação/MaintSys_Documentacao.docx) |

---

## 📌 Sobre o Projeto

### 🏭 Situação-Problema
Na era da **Indústria 4.0**, a disponibilidade das máquinas é crucial para a produtividade.
Paradas não planejadas podem gerar prejuízos de milhares de reais e atrasar toda a cadeia produtiva.

Muitas fábricas ainda utilizam **fichas de papel penduradas nas máquinas** para registrar manutenções, o que dificulta o controle, o histórico e a análise de falhas.

Uma indústria contratou uma consultoria para substituir esse método por um **sistema digital centralizado**, onde:

- Técnicos registrem manutenções em tempo real.
- Gestores acompanhem o estado das máquinas.
- O histórico de intervenções seja armazenado e analisado.

### 🎯 Desafio
Desenvolver o **Back-End do MaintSys** para controle de manutenção de maquinário industrial, que deve:

- Garantir **integridade dos dados**
- Permitir **registro de intervenções por técnicos**
- Ser preparado para **integração futura com tablets e terminais industriais**

---

## ⚙️ Funcionalidades do projeto completo

| # | Funcionalidade | Descrição | Status |
|---|---|---|---|
| 1 | 👨‍🔧 **Gestão de Técnicos e Acesso** | Cadastro de técnicos com autenticação segura. Cada técnico ganha um usuário de acesso. | ✅ 1ª entrega |
| 2 | 🏭 **Inventário de Máquinas** | Número de série, modelo, fabricante, localização no galpão, data de cadastro e status. | ✅ 1ª entrega |
| 3 | 📋 **Ordens de Serviço** | Manutenção preventiva ou corretiva, vinculando um técnico e uma máquina. | ⏳ Próxima entrega |
| 4 | 📊 **Histórico de Manutenções** | Registro das intervenções para análise de falhas e reincidência de defeitos. | ⏳ Próxima entrega |
| 5 | 🚨 **Alertas de Status** | Aviso quando uma máquina muda de status (ex.: `Máquina 04 em Parada Crítica`). | 🟡 Parcial — aviso na tela e painel de alertas no dashboard |

---

## 🧱 Requisitos Técnicos

| Requisito | Situação na 1ª entrega |
|---|---|
| Back-End em **Laravel (PHP)** | ✅ Laravel 13 + PHP 8.3+ |
| Banco de dados **MySQL** | ✅ Configurável no `.env` (SQLite usado no desenvolvimento) |
| **Eloquent ORM** para modelagem | ✅ Models `User`, `Maquina` e `Tecnico` (um técnico pertence a um usuário) |
| **Integridade** com chaves estrangeiras | ✅ `tecnicos.user_id` → `users.id` |
| API **RESTful** retornando **JSON** | ⏳ Próxima entrega (hoje o sistema é web, com telas Blade) |
| Autenticação com **Laravel Sanctum** (token Bearer) | ⏳ Próxima entrega (hoje: login por sessão) |
| Testes de API com **Insomnia ou Postman** | ⏳ Próxima entrega (junto com a API) |
| Testes automatizados | ✅ PHPUnit |
| Padrão **PSR-12** / Clean Code | ✅ Laravel Pint disponível (`php artisan pint`) |
| Versionamento no **GitHub** | ✅ |

---

## 📋 Requisitos Funcionais

| Requisito | Status |
|---|---|
| Cadastro de técnicos com autenticação segura | ✅ |
| Cadastro de máquinas com número de série, modelo e localização | ✅ |
| Acompanhamento do status das máquinas e alertas de parada crítica | ✅ |
| Criação de Ordens de Serviço (preventiva ou corretiva) | ⏳ |
| Registro de intervenções realizadas pelos técnicos | ⏳ |
| Consulta do histórico de manutenção de uma máquina | ⏳ |
| Atualização do status de uma Ordem de Serviço | ⏳ |

## ⚙️ Requisitos Não Funcionais

| Requisito | Status |
|---|---|
| Senhas armazenadas com hash (Bcrypt) | ✅ |
| Validação de todos os formulários no servidor | ✅ |
| Integridade com chaves estrangeiras (FK) | ✅ |
| Interface responsiva (computador, tablet e celular) com modo claro/escuro | ✅ |
| API RESTful com respostas em JSON | ⏳ |
| Autenticação com Laravel Sanctum (tokens Bearer) | ⏳ |
| Consultas de histórico em menos de 2 segundos | ⏳ (depende do módulo de histórico) |

---

## 📋 Metodologia e Planejamento

- **Levantamento de requisitos:** identificação dos problemas da gestão de manutenção (falta de organização, demora nos atendimentos e ausência de histórico).
- **Prototipagem:** telas de login, cadastro e dashboard desenhadas no **Figma**.
- **Metodologias ágeis:** desenvolvimento em **sprints**, com entregas contínuas.
- **Versionamento:** **Git e GitHub** para controle de versões e colaboração.
- **Documentação:** documento do projeto na pasta [`Documentação`](Documentação).

### 📅 Sprints

| Sprint | Período | Entregas |
|--------|---------|---------|
| Sprint 1 | 20/02 – 25/02/2026 | Requisitos, Prototipagem, Metodologias, Versionamento, Documentação |
| Sprint 2 | 13/03 – 18/03/2026 | Revisão geral + Diagrama de Classes e Sequência |
| Sprint 3 | 01/04 – 10/04/2026 | Revisão geral + Diagramação de Banco de Dados |
| Sprint 4 | 29/04 – 08/05/2026 | Revisão geral + Testes de Acessibilidade e Funcionalidades |
| Sprint 5 | 27/05 – 29/05/2026 | Revisão geral + Qualidade de Software + Implantação (Parte I) |
| Sprint 6 | 12/06 – 17/06/2026 | Implantação (Parte II) + Entrega e Apresentação |

---

## 📁 Estrutura do repositório

```
├── Documentação/            # Documento do projeto (.docx)
└── projeto/
    └── MaintSys/            # Aplicação Laravel (ver README próprio)
```

---

## 👥 Equipe

| Douglas Nogueira | Hayron de Oliveira | Gabriel Marques |
|:---:|:---:|:---:|
| Desenvolvedor | PO / Scrum Master | Desenvolvedor |

<div align="center">
<sub>Projeto Integrador — Indústria 4.0 · 2026</sub>
</div>
