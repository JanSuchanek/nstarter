# nstarter

Nette Admin Starter Kit — full project skeleton with auth, layout, and tools.

## Usage
```bash
composer create-project jansuchanek/nstarter my-admin
```

## Includes
- User/Role/RolePermission entities + initial migration
- Admin BasePresenter, DashboardPresenter, SignPresenter
- Layout template with dynamic sidebar
- Default login: admin@admin.cz / admin123

## Conventions
- PHP 8.2+ with `declare(strict_types=1)`
- PSR-4 autoloading in `src/`
- Nette DI Extension for service registration
- PHPStan level 9
- Part of `jansuchanek/*` on Packagist
- GitHub: https://github.com/JanSuchanek/nstarter
