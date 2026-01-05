# Contribution Guide

Thank you for your interest in improving this project. Below are guidelines to help you contribute effectively to the Laravel app and the `easy-locale` package.

## How to Contribute

-   Fork the repository you want to change (either this app or the `easy-locale` package).
-   Create a feature branch: `feature/your-change`.
-   Make focused changes with clear commit messages.
-   Open a Pull Request (PR) describing your changes and rationale.

## Development Setup (App)

-   Requirements: PHP 8.2+, Composer, Node.js (for frontend build), MySQL/SQLite.
-   Initial setup:

```powershell
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --force
npm install
npm run build
```

-   Run locally:

```powershell
php artisan serve
```

## Editing the `easy-locale` Package Locally (Optional)

If you plan to iterate on the package inside this app:

-   Clone the package:

```powershell
mkdir -Force packages\bpnpdl
git clone https://github.com/bpnpdl1/easy-locale.git packages\bpnpdl\easy-locale
```

-   Ensure PSR-4 autoload is mapped in this app's `composer.json`:

```json
{
    "autoload": {
        "psr-4": {
            "Bpnpdl\\EasyLocale\\": "packages/bpnpdl/easy-locale/src/"
        }
    }
}
```

-   Register the provider in `bootstrap/providers.php`:

```php
return [
    App\Providers\AppServiceProvider::class,
    App\Providers\FortifyServiceProvider::class,
    Bpnpdl\EasyLocale\EasyLocaleServiceProvider::class,
];
```

-   Rebuild autoload and smoke test:

```powershell
composer dump-autoload -o
php artisan route:list
```

-   Publish optional assets:

```powershell
php artisan vendor:publish --provider="Bpnpdl\EasyLocale\EasyLocaleServiceProvider" --tag=config
php artisan vendor:publish --provider="Bpnpdl\EasyLocale\EasyLocaleServiceProvider" --tag=lang
php artisan vendor:publish --provider="Bpnpdl\EasyLocale\EasyLocaleServiceProvider" --tag=views
```

## Coding Standards

-   Follow PSR-12 coding style and Laravel conventions.
-   Keep changes minimal and focused; avoid unrelated refactors.
-   Add tests or usage examples where appropriate.

## Commit Messages

-   Use concise, descriptive messages:
    -   `feat: add locale-aware route grouping`
    -   `fix: correct default locale behavior`
    -   `docs: update README usage`

## Opening a PR

-   Provide context, screenshots (if UI), and steps to reproduce/test.
-   Reference related issues or discussions.
-   Keep PRs small to ease review.

## Contact

-   Email: bipinpaudel6774@gmail.com
-   LinkedIn: https://www.linkedin.com/in/bpnpdl/

## License

-   The `easy-locale` package is licensed under MIT.
-   Changes submitted are assumed to be licensed under the same terms.
