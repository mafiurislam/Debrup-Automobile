# DEBRUP AUTOMOBILE SOLUTION — Dynamic Product Showcase & Booking Portal

A complete, colorful, responsive, database-driven automobile spare parts showcase and booking web application built strictly with **PHP Laravel 12 + SQLite ONLY + HTML5 + CSS3 + JavaScript + Bootstrap 5** (zero React, zero Node.js, zero MySQL, zero paid APIs).

## Business Information
- **Business Name:** DEBRUP AUTOMOBILE SOLUTION
- **Location:** Kolkata - 700091, West Bengal
- **GSTIN:** `19EKVPS99451Z2`
- **Email:** `debrupautomobile@gmail.com`
- **WhatsApp / Primary Contact:** `9433053668`
- **Call Line:** `9432430360`
- **Parts Counter:** `9477814897`

---

## Admin Login Credentials
- **Admin URL:** `/admin/login`
- **Username:** `admin12345` *(also accepts `debrupautomobile@gmail.com`)*
- **Password:** `admin123`

> **Security Tip:** After deploying live, you can update the admin password anytime via `php artisan tinker` or a password reset command.

---

## Key Features
1. **Portal-Grade Colorful Frontend (Inspired by WBTDCL layout)**
   - Top utility strip with GST, Kolkata location, email, phone & Admin shortcut
   - Sticky responsive multi-level header with dynamic Categories dropdown
   - Full-width dynamic Hero Banner slider + Floating Quick Part Search widget
   - Welcome section, Destination-style Category cards, Featured / Latest / Popular Products, Lightbox Gallery, Why Choose Us, Contact & Enquiry form, Rich Footer
   - Integrated floating **WhatsApp Button** + one-click **WhatsApp Product Enquiry**
2. **Unlimited Dynamic Products & Minimum 5-Image Uploader**
   - Strictly enforces **minimum 5 images** per product (server-side & client-side)
   - Supports uploading 5, 6, 10+ images simultaneously with instant preview, removal, replacement, and Featured/Main Image selection
   - Images stored in Laravel public storage (`storage/app/public/products/`) with paths in SQLite (never binaries in DB)
3. **Individual Dynamic Product Detail Page (`/products/{slug}`)**
   - Large main photo, minimum 5 interactive thumbnails, full-screen Lightbox zoom, full specifications, Related & More Products, Book Now & WhatsApp Enquiry
4. **Functional Booking & Enquiry System (`/booking`)**
   - Pre-selects clicked product, validates input, saves to SQLite, generates unique Booking ID (`DA-YYYYMMDD-XXXX`), displays printable receipt + WhatsApp share
   - Admin status workflow: `Pending`, `Confirmed`, `Contacted`, `Completed`, `Cancelled`
5. **Admin Dashboard with Left Sidebar Menu (`/admin`)**
   - Live KPI overview + full CRUD for Products, Categories, Bookings, Hero Banners, Gallery, Contact Enquiries, and Website Settings (Logo, About Us, Contact, Footer)

---

## Local Installation (Windows / Mac / Linux)
Requirements: **PHP 8.2+** with `pdo_sqlite`, `sqlite3`, `gd`, `fileinfo`, `mbstring`, `openssl`, and **Composer**.

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan storage:link
php artisan serve
```

Visit `http://127.0.0.1:8000` (Frontend) and `http://127.0.0.1:8000/admin/login` (Admin Panel).

---

## Hostinger Shared Hosting Deployment via GitHub (Zero-Error Guide)

This repository is pre-configured to eliminate common Hostinger Git deployment errors (HTTP 500, 403 Forbidden, broken storage symlink, missing `.env`, Vite manifest errors, or SQLite lock errors):
- **Root `.htaccess`** routes requests cleanly to `/public/` while blocking access to `.env`, `database/`, `storage/`, and `vendor/`.
- **Zero Node.js / Vite** — pure Bootstrap 5 + CSS/JS in `public/assets/`.
- **SQLite auto-path** (`config/database.php` automatically resolves `database/database.sqlite`), with `SESSION_DRIVER=file` and `CACHE_STORE=file` to prevent SQLite write locks.
- **Hostinger-safe `/storage/{path}` fallback route** ensures all product, banner, category, and gallery images load even if `public/storage` symlinks are restricted.
- **`storage/app/public/seed/`** is tracked in Git so initial images work immediately on deploy.

### Step-by-Step Hostinger Git Deployment:
1. **Set PHP Version on Hostinger hPanel:**
   - Go to **hPanel → Advanced → PHP Configuration** and select **PHP 8.2** or **PHP 8.3** (ensure `pdo_sqlite`, `sqlite3`, `fileinfo`, `gd`, `mbstring` are enabled — enabled by default on Hostinger).
2. **Push Project to GitHub:**
   ```bash
   git init
   git add .
   git commit -m "Initial Debrup Automobile Laravel SQLite portal"
   git branch -M main
   git remote add origin https://github.com/YOUR_USERNAME/YOUR_REPO.git
   git push -u origin main
   ```
3. **Connect Git in Hostinger hPanel:**
   - Go to **hPanel → Advanced → Git**.
   - Enter your GitHub repository URL, branch `main`, and leave Install Path blank (deploys into `public_html/`).
   - Click **Create** and then **Deploy**.
4. **Run the One-Command Setup via Hostinger SSH (or Terminal):**
   ```bash
   cd ~/domains/yourdomain.com/public_html
   bash hostinger-deploy.sh
   ```
   *(If you prefer manual commands instead of `hostinger-deploy.sh`, copy `.env.example` to `.env`, set `APP_URL=https://yourdomain.com`, then run `composer install --no-dev --optimize-autoloader`, `php artisan key:generate --force`, `touch database/database.sqlite`, `chmod -R 775 storage bootstrap/cache database`, `php artisan migrate --force`, `php artisan db:seed --force`, `php artisan storage:link`.)*
5. **Update `APP_URL` in `.env`:**
   - Edit `public_html/.env` via Hostinger File Manager and set:
     ```env
     APP_ENV=production
     APP_DEBUG=false
     APP_URL=https://yourdomain.com
     ```
   - Run `php artisan config:cache` (or delete `bootstrap/cache/config.php` if editing without SSH).

Your live website is now ready at `https://yourdomain.com` and Admin Panel at `https://yourdomain.com/admin/login`!
