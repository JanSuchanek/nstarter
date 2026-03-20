# NStarter

Nette Admin Starter Kit — full admin panel with authentication, dynamic sidebar, and tools. **One command to get a working admin.**

## Quick Start

```bash
composer create-project jansuchanek/nstarter my-admin
cd my-admin
cp config/local.neon.dist config/local.neon
# Edit config/local.neon with your DB credentials
php vendor/bin/doctrine-migrations migrate
# Visit /admin → login: admin@admin.cz / admin123
```

## What's Included

### Entities
- `User` — implements `AdminUserInterface` (email, password, role, locale)
- `Role` — implements `AdminRoleInterface` (name, slug, permissions)
- `RolePermission` — implements `AdminPermissionInterface` (resource + privilege)

### Presenters
- `BasePresenter` — auth check, layout config, toast notifications
- `DashboardPresenter` — landing page
- `SignPresenter` — login/logout with form

### Config
- `common.neon` — all extensions pre-configured (Doctrine, nadmin-auth, nadmin-layout, nnotify, translation)
- `local.neon.dist` — database connection template
- Dynamic sidebar from NEON config
- Locale switcher (CS/EN by default)

### Stack
- Bootstrap 5 + Bootstrap Icons
- Doctrine ORM + Migrations (PostgreSQL)
- Nette Security with role-based ACL
- Toast notifications (NNotify)

## Bundled Libraries

| Library | Purpose |
|---------|---------|
| [nadmin-auth](https://github.com/JanSuchanek/nadmin-auth) | Authentication + authorization |
| [nadmin-layout](https://github.com/JanSuchanek/nadmin-layout) | Configurable sidebar + branding |
| [nnotify](https://github.com/JanSuchanek/nnotify) | Toast notifications |
| [nseo](https://github.com/JanSuchanek/nseo) | SEO meta tags + JSON-LD |
| [naudit](https://github.com/JanSuchanek/naudit) | Entity audit log |
| [nimport](https://github.com/JanSuchanek/nimport) | Data import pipeline |
| [nattachments](https://github.com/JanSuchanek/nattachments) | File attachments |
| [nshortcode](https://github.com/JanSuchanek/nshortcode) | Shortcode parser |

## Default Login

- **Email:** admin@admin.cz
- **Password:** admin123

## License

MIT
