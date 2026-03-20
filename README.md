# NStarter — Nette Admin Starter Kit

Quick start for new Nette admin projects with full authentication, layout, and tools.

## Features

- 🔐 **Auth** — User login, roles & permissions (nadmin-auth)
- 🎨 **Admin Layout** — Configurable sidebar, topbar, responsive (nadmin-layout)
- 📝 **Audit Log** — Entity change tracking (naudit)
- 🔔 **Toast Notifications** — Animated flash messages (nnotify)
- 🔍 **SEO Manager** — Meta tags, JSON-LD, sitemap (nseo)
- 📥 **Data Import** — CSV/XML pipeline (nimport)
- 📎 **Attachments** — File uploads (nattachments)
- ⌨️ **Shortcodes** — `[prefix:args]` parser (nshortcode)

## Quick Start

```bash
composer create-project jansuchanek/nstarter my-admin
cd my-admin
cp .env.example .env
docker compose up -d
php bin/console migrations:migrate
```

## Project Structure

```
app/
├── Entity/
│   ├── User.php          # implements AdminUserInterface
│   ├── Role.php          # implements AdminRoleInterface
│   └── RolePermission.php # implements AdminPermissionInterface
├── Model/
│   └── UserAuthenticator.php
├── Presentation/
│   └── Admin/
│       ├── BasePresenter.php
│       ├── DashboardPresenter.php
│       ├── SignPresenter.php
│       └── templates/
│           └── @layout.latte
config/
├── common.neon           # all extensions registered
├── services.neon
└── local.neon.example
db/
└── Migrations/
    ├── Version_CreateUsers.php
    ├── Version_CreateRoles.php
    └── Version_CreateAuditLog.php
```

## NEON Configuration

```neon
extensions:
    nadminAuth: NAdminAuth\DI\NAdminAuthExtension
    nadminLayout: NAdminLayout\DI\NAdminLayoutExtension
    audit: NAudit\DI\NAuditExtension
    notify: NNotify\DI\NNotifyExtension
    seo: NSeo\DI\NSeoExtension

nadminAuth:
    userEntity: App\Entity\User
    roleEntity: App\Entity\Role

nadminLayout:
    title: My Admin
    brand: { icon: bi-shop, name: MyApp }
    menu:
        - { section: Navigation }
        - { label: Dashboard, icon: bi-grid, link: ":Admin:Dashboard:default" }
    locales:
        - { code: cs, flag: "🇨🇿", label: Česky }
        - { code: en, flag: "🇬🇧", label: English }
```

## Libraries

| Package | Description |
|---------|------------|
| [nadmin-auth](https://github.com/JanSuchanek/nadmin-auth) | Admin users, roles, permissions |
| [nadmin-layout](https://github.com/JanSuchanek/nadmin-layout) | Configurable admin layout shell |
| [naudit](https://github.com/JanSuchanek/naudit) | Doctrine entity audit log |
| [nnotify](https://github.com/JanSuchanek/nnotify) | Toast notifications |
| [nseo](https://github.com/JanSuchanek/nseo) | SEO meta tags & JSON-LD |
| [nimport](https://github.com/JanSuchanek/nimport) | Data import pipeline |
| [nattachments](https://github.com/JanSuchanek/nattachments) | File attachments |
| [nshortcode](https://github.com/JanSuchanek/nshortcode) | Shortcode parser |

## License

MIT
