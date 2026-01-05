# Easy Mail (Laravel + MailHog helper)

A tiny Laravel package that adds an Artisan command to start MailHog and open its dashboard on Windows. Run `php artisan mail:serve` and MailHog launches with the UI on `http://localhost:8025`.

## Features

-   `mail:serve` command: starts MailHog and opens the dashboard
-   Windows-friendly: uses `cmd /c start` to launch the MailHog executable

## Requirements

-   Windows (tested on PowerShell)
-   PHP 8.2+
-   Laravel 12+
-   MailHog executable placed at `packages/bpnpdl/easy-mail/MailHog_windows_386.exe`

## Installation

This package is already wired in this repository:

-   PSR-4 autoload is set for `Bpnpdl\\EasyMail\\` in the root `composer.json`
-   Service provider is registered in `bootstrap/providers.php`

If you are installing in another Laravel app (path repository), add:

```json
{
    "repositories": [{ "type": "path", "url": "packages/bpnpdl/easy-mail" }],
    "autoload": {
        "psr-4": {
            "Bpnpdl\\EasyMail\\": "packages/bpnpdl/easy-mail/src/"
        }
    }
}
```

Then run:

```bash
composer dump-autoload
```

## .env mail configuration

Configure Laravel to send mail through MailHog:

```env
MAIL_MAILER=smtp
MAIL_HOST=localhost
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="no-reply@localhost"
MAIL_FROM_NAME="Local Mail"
```

-   MailHog SMTP listens on port `1025` by default.
-   MailHog web UI runs on `http://localhost:8025`.

## Usage

1. Ensure the MailHog executable exists at:
    - `packages/bpnpdl/easy-mail/MailHog_windows_386.exe`
2. Start MailHog and open dashboard:

```powershell
php artisan mail:serve
```

3. Open `http://localhost:8025` (the command also opens it automatically).
4. Send any Laravel mails; they will appear in MailHog.

## Package structure

-   `src/MailServiceProvider.php` registers the console command.
-   `src/Console/MailServeCommand.php` starts MailHog and opens the browser.

## Troubleshooting

-   "Executable not found" → Check the path `packages/bpnpdl/easy-mail/MailHog_windows_386.exe`.
-   Port 8025 not reachable → Verify your firewall and that MailHog started.
-   SMTP errors → Confirm `.env` values match the section above.

## License

This repository follows the main project license. Use at your own discretion.
