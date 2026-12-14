# Local PHP 8.4 (Windows)

Laravel 13 + Symfony 8 require **PHP 8.4** (property hooks). XAMPP PHP 8.2 cannot boot this app.

## Installed via winget (Phase 0)

```
winget install --id PHP.PHP.8.4 -e
```

Typical path:

```
C:\Users\<you>\AppData\Local\Microsoft\WinGet\Packages\PHP.PHP.8.4_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe
```

Open a **new** terminal so PATH picks up `php`, or call the full path.

## Enabled extensions (php.ini)

`mbstring`, `openssl`, `curl`, `pdo_sqlite`, `sqlite3`, `pdo_mysql`, `fileinfo`, XML stack, `zip`, `gd`, `intl`, `bcmath`, `ctype`, `tokenizer`

`extension_dir = "ext"`

## Quick check

```bash
php -v          # should show 8.4.x
php artisan about
php artisan test
```

## Helper script

From repo root (PowerShell):

```powershell
.\scripts\php84.ps1 artisan serve
```
