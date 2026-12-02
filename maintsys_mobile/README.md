# MaintSys Mobile

Aplicativo **Flutter** do MaintSys, para uso dos técnicos no chão de fábrica (celular, tablet ou navegador).

O app funciona **offline**, com banco de dados **SQLite local** (`sqflite`; no navegador, `sqflite_common_ffi_web`). Ele ainda não se conecta ao back-end Laravel — os dados ficam no próprio aparelho.

## Funcionalidades

- Login com perfis `admin_master`, `admin` e `usuario`
- Dashboard com máquinas por status e ordens ativas
- Máquinas, Técnicos e Ordens de Serviço (listar, ver, cadastrar e editar)
- Histórico de manutenções
- Usuários e permissões (para administradores)
- Perfil do usuário

## Como rodar

Requer o [Flutter SDK](https://docs.flutter.dev/get-started/install) 3.x.

```bash
cd maintsys_mobile
flutter pub get
flutter run            # escolhe o dispositivo conectado/emulador
flutter run -d chrome  # roda no navegador
```

## Contas de teste (criadas no primeiro uso)

| Perfil | E-mail | Senha |
|-------|-------|-------|
| Admin Master | `master@maintsys.test` | `master123` |
| Administrador | `admin@maintsys.test` | `admin123` |
| Usuário | `usuario@maintsys.test` | `usuario123` |

## Estrutura

```
lib/
├── main.dart          # inicialização (banco + tema)
├── theme.dart         # cores (vermelho #E3000F) e tipografia
├── models/            # Maquina, Tecnico, OrdemServico, HistoricoManutencao, User, Permission
├── services/          # auth_service (sessão) e database_service (SQLite)
├── screens/           # telas por módulo
└── widgets/           # componentes reutilizáveis (badge de status, estado vazio)
```
