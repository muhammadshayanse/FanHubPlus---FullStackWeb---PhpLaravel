# Fan Hub Plus: InfinityFree deployment

## Prepare locally (PowerShell, from the project root)

```powershell
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Then create the clean, shared-hosting package:

```powershell
.\make-deploy-zip.ps1 -SkipDatabaseExport
```

`-SkipDatabaseExport` reuses the checked-in `database/fanhubplus.sql`. The script runs `optimize:clear`, verifies `route:cache`, clears local caches again, stages the deployment and runs a PHP built-in-server smoke check. It excludes local config, route, and view cache files. To regenerate the dump from XAMPP instead, omit `-SkipDatabaseExport`; it only targets `fanhubplus_local` and refuses to reset it if tables already exist unless you explicitly pass `-ResetLocalDatabase`.

The SQL dump has schema and seeded data and can be imported through phpMyAdmin without a `CREATE DATABASE` or `USE` statement. Do not import it over a production database that already contains data.

## Upload layout

The package creates:

- `htdocs/`: all files from Laravel's `public/`, plus `storage/` for public-disk uploads.
- `htdocs/laravel/`: the Laravel application, `vendor/`, `.env`, and `storage/`.

Upload `deploy.zip` into `htdocs/` and extract it there if your file manager accepts its size. Otherwise upload every generated ZIP part (`vendor.zip`, `vendor-02.zip`...; `app-code.zip`; `public.zip`, `public-02.zip`...) to `htdocs/` and extract each there. The archive entries preserve their paths under `htdocs/`.

After extraction, edit `htdocs/laravel/.env` in File Manager and provide InfinityFree's actual MySQL host/name/user/password and SMTP credentials. Keep `APP_KEY` and the seeded admin credentials from `.env.production` unchanged so the seeded admin can sign in. Production settings use `APP_DEBUG=false`, file sessions/cache, synchronous queues, and single-file logging. PHP `mail()` is not used; SMTP must be configured for password-reset and email features.

Remove InfinityFree's default `index2.html` and any default landing files from `htdocs/` so `index.php` is selected. Keep the app folder name exactly lowercase `laravel`. `public/index.php` loads the app from that path, and both `.htaccess` files block direct access to application and secret files.

## Uploads and writable folders

There is no storage symlink. The production public disk writes to `htdocs/storage/`, which the package creates and includes. Set `htdocs/storage/`, `htdocs/laravel/storage/` and its subfolders, and `htdocs/laravel/bootstrap/cache/` writable (try `775`, or `755` if required by the host). Existing public avatar files in `htdocs/uploads/avatars/` are directly served.

## Verify after upload

1. Home page and Vite CSS/JS load.
2. Register and log in; check that the session persists.
3. Log in with the seeded admin and open `/admin`.
4. Upload an avatar or poster; verify the file appears in `htdocs/storage/` and renders.
5. Visit a nonexistent URL and confirm Laravel's 404 page appears.
6. Confirm `/.env` and `/laravel/` are denied.
7. Check the browser console and network panel for failed assets or mixed content.
