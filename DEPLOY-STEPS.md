# Fan Hub Plus: InfinityFree deployment

1. In phpMyAdmin, select the InfinityFree database and import `database/fanhubplus.sql`. The SQL dump has no `CREATE DATABASE` or `USE` statements.
2. The builder generates `deploy/htdocs/laravel/.env` from `.env.production`. After extracting, edit that `.env` in File Manager: set the actual InfinityFree DB host/name/user/password and SMTP host/user/password/from address. Keep `APP_KEY` unchanged. The seeded admin email and password are in this file; the SQL contains the matching password hash.
3. `deploy.zip` is the complete archive. If your upload limit allows it, upload it into `htdocs/` and extract it there. This project's current archive exceeds 10 MB, so use all generated parts instead: `vendor.zip`, `vendor-02.zip` through `vendor-05.zip`, `app-code.zip`, and `public.zip`, `public-02.zip` through `public-09.zip`. Upload every part into `htdocs/` and extract each there; all entries retain their paths under `htdocs/`.
4. Remove InfinityFree's default `index2.html` and other landing-page files from `htdocs/` so `index.php` is used.
5. In File Manager, set `htdocs/laravel/storage/`, `htdocs/laravel/bootstrap/cache/`, and `htdocs/storage/` writable (try `775`, or `755` if required by the host).

## Check after upload

- Home page loads and Vite CSS/JS are styled.
- Register a user and sign in.
- Sign in with the seeded admin and open `/admin`.
- Upload an avatar or poster; confirm it is stored under `htdocs/storage/` and displays.
- Open a made-up URL; it should show Laravel's 404 page.
- Confirm `/.env` and `/laravel/` are denied.

The ZIP builder uses only the local XAMPP database named `fanhubplus_local`. If it already contains tables, the script stops unless you pass `-ResetLocalDatabase`; it never runs a migration or export against the hosted database. To reuse an existing `database/fanhubplus.sql`, run `.\make-deploy-zip.ps1 -SkipDatabaseExport`.
