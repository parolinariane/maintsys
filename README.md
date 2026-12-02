<div align="center">

# ⚙️ MaintSys
**Sistema de Manutenção Industrial 4.0**

<img src="https://img.shields.io/badge/Laravel_13-FF2D20?style=for-the-badge&logo=laravel&logoColor=white"/>
<img src="https://img.shields.io/badge/PHP_8.3+-777BB4?style=for-the-badge&logo=php&logoColor=white"/>
<img src="https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white"/>
<img src="https://img.shields.io/badge/SQLite-003B57?style=for-the-badge&logo=sqlite&logoColor=white"/>
<img src="https://img.shields.io/badge/Status-2ª_Entrega-E3000F?style=for-the-badge"/>

> Sistema que substitui as fichas de papel penduradas nas máquinas pelo controle digital da manutenção industrial.

**Projeto Integrador · 2026**

</div>

---

## 🚀 2ª Entrega — o que está pronto

Esta versão do repositório corresponde à **segunda entrega** do projeto: além da base (login, dashboard, máquinas e técnicos), traz **ordens de serviço**, **histórico de manutenções**, **notificações**, **usuários e permissões** e o **aplicativo mobile**.

| Funcionalidade | Status |
|---|---|
| 🔐 Login, logout e recuperação de senha | ✅ Entregue |
| 📊 Dashboard (máquinas, técnicos, O.S., alertas e últimas manutenções) | ✅ Entregue |
| 🏭 Inventário de Máquinas (cadastrar, listar, ver, editar e excluir) | ✅ Entregue |
| 👨‍🔧 Gestão de Técnicos (cadastrar, listar, ver, editar e excluir) | ✅ Entregue |
| 🚨 Aviso ao mudar o status de uma máquina | ✅ Entregue (aviso na tela) |
| 📋 Ordens de Serviço (preventiva/corretiva, com exportação CSV) | ✅ Entregue |
| 📊 Histórico de Manutenções e análise de reincidência | ✅ Entregue |
| 🔔 Perfil e notificações de O.S. atribuída | ✅ Entregue |
| 👥 Usuários, perfis e permissões | ✅ Entregue |
| 🔌 API REST em JSON com Laravel Sanctum | ⏳ Próxima entrega |
| 📱 Aplicativo mobile (Flutter, offline) | ✅ Entregue — [`maintsys_mobile/`](maintsys_mobile/README.md) |

➡️ Instalação, contas de teste e detalhes técnicos: [`projeto/MaintSys/README.md`](projeto/MaintSys/README.md)

---

## 📄 Documentação

A documentação do projeto está em [`Documentação/MaintSys_Documentacao.docx`](Documentação/MaintSys_Documentacao.docx).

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
| 3 | 📋 **Ordens de Serviço** | Manutenção preventiva ou corretiva, vinculando um técnico e uma máquina. | ✅ 2ª entrega |
| 4 | 📊 **Histórico de Manutenções** | Registro das intervenções para análise de falhas e reincidência de defeitos. | ✅ 2ª entrega |
| 5 | 🚨 **Alertas de Status** | Aviso quando uma máquina muda de status (ex.: `Máquina 04 em Parada Crítica`). | ✅ Aviso na tela, alertas no dashboard e notificação ao técnico |

---

## 🧱 Requisitos Técnicos

| Requisito | Situação |
|---|---|
| Back-End em **Laravel (PHP)** | ✅ Laravel 13 + PHP 8.3+ |
| Banco de dados **MySQL** | ✅ Configurável no `.env` (SQLite usado no desenvolvimento) |
| **Eloquent ORM** para modelagem | ✅ Models `User`, `Maquina`, `Tecnico`, `OrdemServico`, `HistoricoManutencao` e permissões |
| **Integridade** com chaves estrangeiras | ✅ `tecnicos.user_id`, `ordens_servico.maquina_id/tecnico_id`, `historico_manutencoes.ordem_id` etc. |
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
| Criação de Ordens de Serviço (preventiva ou corretiva) | ✅ |
| Registro de intervenções realizadas pelos técnicos | ✅ |
| Consulta do histórico de manutenção de uma máquina | ✅ |
| Atualização do status de uma Ordem de Serviço | ✅ |

## ⚙️ Requisitos Não Funcionais

| Requisito | Status |
|---|---|
| Senhas armazenadas com hash (Bcrypt) | ✅ |
| Validação de todos os formulários no servidor | ✅ |
| Integridade com chaves estrangeiras (FK) | ✅ |
| Interface responsiva (computador, tablet e celular) com modo claro/escuro | ✅ |
| API RESTful com respostas em JSON | ⏳ |
| Autenticação com Laravel Sanctum (tokens Bearer) | ⏳ |
| Consultas de histórico em menos de 2 segundos | ✅ (paginação e eager loading) |

---

## 📋 Metodologia e Planejamento

- **Levantamento de requisitos:** identificação dos problemas da gestão de manutenção (falta de organização, demora nos atendimentos e ausência de histórico).
- **Desenvolvimento incremental:** o sistema é construído por etapas, com entregas parciais que vão somando funcionalidades (esta é a 2ª entrega).
- **Versionamento:** **Git e GitHub** para controle de versões e colaboração.
- **Documentação:** documento do projeto na pasta [`Documentação`](Documentação).

---

## 👥 Equipe

- Hayron de Oliveira
- Ariane Parolin Calarga
- Pedro de Brito
- Julia Leao Rodrigues

<div align="center">
<sub>Projeto Integrador — Indústria 4.0 · 2026</sub>
</div>
