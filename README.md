<p align="center">
    <h1 align="center">Orchid Modular Dashboard</h1>
    <p align="center">A modular admin dashboard built with Laravel 13 & Laravel Orchid — source-integrated, not vendor-locked.</p>
</p>

<p align="center">
<a href="https://github.com/abwahab/orchid-modular-dashboard"><img src="https://img.shields.io/badge/Laravel-13-red.svg" alt="Laravel 13"></a>
<a href="https://github.com/abwahab/orchid-modular-dashboard"><img src="https://img.shields.io/badge/Orchid-Source%20Integrated-blue.svg" alt="Orchid"></a>
<a href="https://github.com/abwahab/orchid-modular-dashboard/blob/master/LICENSE"><img src="https://img.shields.io/badge/license-MIT-green.svg" alt="License"></a>
<a href="https://github.com/abwahab/orchid-modular-dashboard"><img src="https://img.shields.io/badge/PRs-Welcome-brightgreen.svg" alt="PRs Welcome"></a>
</p>

---

## What is this?

**Orchid Modular Dashboard** is an open-source starter project that integrates [Laravel Orchid](https://orchid.software/) directly into the source code — not as a Composer package. Every Orchid file lives inside a `Modules/Orchid/` directory, giving you complete ownership to read, modify, and extend.

Built with **Laravel 13** and organized with **nwidart/laravel-modules**, this project is designed for developers who want:

- Full control over the admin panel code
- No vendor lock-in or black-box packages
- A modular, maintainable architecture
- A ready-to-use dashboard with auth, permissions, forms, and more

## Why source-integrated?

Most Laravel projects install Orchid via `composer require orchid/platform` — the code gets buried in `vendor/`, locked and untouchable. This project takes a different approach:

| Traditional | This Project |
|---|---|
| `vendor/orchid/platform/` | `Modules/Orchid/Src/` |
| Read-only, vendor-locked | Full read-write access |
| Update via composer | Update manually, on your terms |
| Can't modify core | Modify anything freely |
| Namespace: `Orchid\*` | Same namespace, local files |

## Architecture

```
orchid-modular-dashboard/
├── app/                            # Your application code
│   ├── Http/Controllers/
│   ├── Models/
│   ├── Orchid/                     # Your screens & layouts
│   │   ├── Screens/
│   │   ├── Layouts/
│   │   └── PlatformProvider.php
│   └── Providers/
│       └── AppServiceProvider.php
│
├── Modules/
│   └── Orchid/                     # Orchid source code (yours to edit)
│       ├── Src/                    # All PHP classes (Orchid\* namespace)
│       │   ├── Access/             # Permissions engine
│       │   ├── Alert/              # Notification system
│       │   ├── Attachment/         # File management
│       │   ├── Filters/            # Query filters
│       │   ├── Metrics/            # Charts & graphs
│       │   ├── Platform/           # Core (commands, config, providers)
│       │   ├── Presenter/          # Data presenters
│       │   ├── Screen/             # Screens, fields, layouts, actions
│       │   └── Support/            # Facades, helpers, colors
│       ├── config/orchid.php       # Dashboard configuration
│       ├── database/               # Migrations, seeders, factories
│       ├── public/assets/          # Pre-built JS & CSS
│       ├── resources/              # Blade views, JS, SCSS, translations
│       ├── routes/orchid.php       # Dashboard routes
│       └── stubs/                  # Code generation templates
│
├── config/
├── database/
├── public/
├── resources/
└── routes/
```

## Features

Out of the box, you get everything Orchid offers — plus full source access:

- **Screen System** — Build admin pages as PHP classes, no controllers needed
- **Form Builder** — 30+ field types (text, select, datetime, upload, WYSIWYG, code editor, map, etc.)
- **Table Layouts** — Sortable, filterable, paginated data tables
- **Permissions & Roles** — Fine-grained access control per screen/action
- **File Attachments** — Drag-and-drop uploads with thumbnail previews
- **Charts & Metrics** — Line, bar, pie, and donut charts
- **Global Search** — Full-text search powered by Laravel Scout
- **SPA Navigation** — Turbo-powered page transitions without reload
- **Notifications** — Toast, alert, and modal notifications
- **Dark/Light Theme** — Built-in theme support

## Requirements

| Requirement | Version |
|---|---|
| PHP | >= 8.3 |
| Composer | >= 2.2 |
| Node.js | >= 18.x |
| Database | SQLite / MySQL / PostgreSQL |

## Quick Start

```bash
# Clone the repo
git clone https://github.com/abwahab/orchid-modular-dashboard.git
cd orchid-modular-dashboard

# Install dependencies
composer install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations
php artisan migrate

# Create your first admin user
php artisan orchid:admin admin admin@admin.com password

# Start the server
php artisan serve
```

Open **http://localhost:8000/admin** and log in:

| Field | Value |
|---|---|
| Email | `admin@admin.com` |
| Password | `password` |

## Usage Examples

### Create a Screen

```php
// app/Orchid/Screens/UserListScreen.php
namespace App\Orchid\Screens;

use App\Models\User;
use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;
use Orchid\Screen\TD;

class UserListScreen extends Screen
{
    public function name(): string
    {
        return 'Users';
    }

    public function query(): array
    {
        return [
            'users' => User::paginate(),
        ];
    }

    public function layout(): array
    {
        return [
            Layout::table('users', [
                TD::make('name'),
                TD::make('email'),
                TD::make('created_at')->sort(),
            ]),
        ];
    }
}
```

### Modify Orchid Core

Since the source code is in `Modules/Orchid/`, you can edit anything:

```bash
# Customize a field type
vim Modules/Orchid/Src/Screen/Fields/Input.php

# Change a Blade template
vim Modules/Orchid/resources/views/layouts/main.blade.php

# Tweak the permission system
vim Modules/Orchid/Src/Access/Impersonation.php
```

### Configuration

Key settings in `Modules/Orchid/config/orchid.php`:

| Option | Default | Description |
|---|---|---|
| `prefix` | `/admin` | Dashboard URL prefix |
| `domain` | `null` | Sub-domain routing |
| `auth` | `true` | Show built-in login/register |
| `middleware.private` | `web, orchid` | Protected route middleware |
| `attachment.disk` | `public` | File upload storage disk |
| `workspace` | `orchid::workspace.compact` | Layout width (compact/full) |

## Tech Stack

- **[Laravel](https://laravel.com/)** — The PHP framework for web artisans
- **[Laravel Orchid](https://orchid.software/)** — RAD admin panel (source-integrated)
- **[nwidart/laravel-modules](https://nwidart.github.io/laravel-modules/)** — Module management
- **[Bootstrap 5](https://getbootstrap.com/)** — UI framework
- **[Hotwire Turbo](https://hotwired.dev/)** — SPA-like navigation
- **[Tabuna Breadcrumbs](https://github.com/tabuna/breadcrumbs)** — Navigation breadcrumbs
- **[Laravel Scout](https://laravel.com/docs/scout)** — Full-text search

## Integration Documentation

For technical details on how the Orchid source code was integrated, what files were modified from the original, and how the autoload/service provider workarounds function — see [INTEGRATION.md](INTEGRATION.md).

## Contributing

Contributions are what make the open-source community great. Any contributions you make are **greatly appreciated**.

1. Fork the Project
2. Create your Feature Branch (`git checkout -b feature/amazing-feature`)
3. Commit your Changes (`git commit -m 'Add some amazing feature'`)
4. Push to the Branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

## Security

If you discover a security vulnerability within this project, please send an email to the maintainers. All vulnerabilities will be promptly addressed.

## Credits

- **[Laravel](https://laravel.com/)** by Taylor Otwell — MIT License
- **[Laravel Orchid](https://orchid.software/)** by Alexandr Chernyaev — MIT License
- **[nwidart/laravel-modules](https://nwidart.github.io/laravel-modules/)** by Nicolas Widart — MIT License

## License

This project is open-sourced software licensed under the [MIT License](LICENSE).
