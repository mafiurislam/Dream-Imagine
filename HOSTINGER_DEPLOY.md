# Dream Imagine — Hostinger Git Deployment Guide

This project is built with **PHP 8.3+**, **Laravel 13**, and **SQLite** with zero-error Hostinger Git deployment safeguards.

## Default Admin Dashboard Login
- **Dashboard URL:** `/admin` (or `/admin/login`)
- **Username:** `admin12345`
- **Password:** `admin1234`
- After logging in, open **Admin Security → Username & Password** from the left slide menu to replace the username and password permanently.

## Push to GitHub
```bash
git init
git add .
git commit -m "Initial Dream Imagine Laravel SQLite CMS release"
git branch -M main
git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
git push -u origin main
```

## Deploy on Hostinger (Git / Laravel Hosting)
1. In Hostinger hPanel, select **PHP 8.3** (or PHP 8.4) under **Advanced → PHP Configuration**.
2. Go to **Websites → Deploy from Git / Laravel Web Hosting** and connect your GitHub repository (`main` branch).
3. Why Steps 6 & 7 succeed cleanly:
   - `composer.json` automatically creates `.env`, `database/database.sqlite`, `public/uploads`, and all `storage/framework/*` directories during `composer install`.
   - `package.json` uses a lightweight zero-native-binary build script (`scripts/build.mjs`) that succeeds on any Node version without memory or platform errors.
   - `routes/web.php` contains **zero closure routes**, so `php artisan route:cache` and `php artisan optimize` always pass.
   - `SESSION_DRIVER=file` and `CACHE_STORE=file` prevent SQLite lock or missing-table issues during deployment.
   - On first visit after `php artisan migrate --force`, the app automatically seeds the default admin account (`admin12345` / `admin1234`) and all initial website sections, services, projects, and testimonials — even if `db:seed` is not executed separately.
   - Uploaded images are stored in `public/uploads/` so they work reliably even if shared hosting restricts symlinks.
   - `database/database.sqlite` and `public/uploads/*` are excluded from Git so future `git push` updates never overwrite your live dashboard edits or uploaded photos.
