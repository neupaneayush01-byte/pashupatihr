# Pashupati HR Solution Pvt. Ltd. — Laravel 13 Web Application & CMS

Modernized corporate recruitment website, applicant CV tracker, CMS, and internal operations portal for **Pashupati HR Solution Pvt. Ltd.** (Kathmandu & Itahari, Nepal — Gov. Lic. No. `1400/074/075`).

> **Non-destructive migration:** The original PHP application (`../pashupatihr/`), original SQL dump (`../pashupatihr.sql`), and backup (`../backups/original/`) remain untouched.

---

## Tech Stack

- **Backend:** Laravel 13 (`^13.17`) on PHP 8.3+ (verified on PHP 8.5.11)
- **Database:** MySQL 8.0+ / MariaDB 10.4+ (SQLite supported for local testing)
- **Frontend:** Blade Components, Tailwind CSS v4 (`@tailwindcss/vite`), Alpine.js, Laravel Vite
- **Architecture:** Controllers, Eloquent Models, FormRequests, Policies, Role Middleware, Service Layer (`SeoService`, `CandidateTrackingService`, `FileUploadService`, `ActivityLogger`)

---

## Local Development Setup

### 1. Install Dependencies
```bash
cd pashupatihr-laravel
composer install
npm install
npm run build
```

### 2. Environment Configuration
Copy `.env.example` to `.env` (already configured for local testing) and generate an application key:
```bash
cp .env.example .env
php artisan key:generate
```

For **MySQL** (create a **separate** development database so the legacy `pashupatihr` database is never modified):
```sql
CREATE DATABASE pashupatihr_laravel CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```
Update `.env`:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pashupatihr_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 3. Run Migrations, Seeders & Storage Link
```bash
php artisan migrate --seed
php artisan storage:link
php artisan app:verify-migration
```

The seeders (`LegacyDatabaseSeeder` and `CmsContentSeeder`) preserve all original user accounts, candidates, stage histories, contact messages, office rent dues, staff payroll dues, and official website content without duplicates.

### 4. Start Development Server
```bash
php artisan serve
# Optional live Vite hot reload:
npm run dev
```

---

## Owner Account

The sole default owner administrator account is preserved with full CMS and recruitment access:
- **Owner / Admin:** `cao.ayushneupane@gmail.com` / `9841946102` (Role: `admin`)

Additional staff and agent accounts can be created anytime from **Admin -> Users & Roles**.

> **Security note:** Legacy passwordless agent login was removed. Every account now requires password authentication; admins can generate a secure temporary password from **Admin -> Users & Roles -> Reset Password**.

---

## Admin CMS & Portal Guide

- **Sign In:** `/login` (accepts email or phone number; rate-limited to 5 attempts/minute)
- **Portal Dashboard (`/portal/dashboard`):** Enquiry counts, published/draft vacancies, candidate pipeline metrics, Shram Ready & Ticketed tables, pending rent/payroll, and recent activity logs. All portal endpoints use the non-obvious `/portal/*` path prefix (`robots.txt` disallows `/portal`).
- **Owner Permissions Manager (`/portal/permissions`):** Exclusive to `cao.ayushneupane@gmail.com` to grant per-user module overrides (`candidates`, `deployment_records`, `payroll`, `rent`, `cms_customizer`, `create_agents_only`, `users`).
- **Email OTP & First-Login Enforcement:** Sign-in dispatches a 6-digit email verification code (`/verify-otp`), sets an HttpOnly HMAC-signed `phr_trusted_device` cookie when "Remember me" is checked, re-verifies after 30 days of inactivity, and enforces mandatory password change (`/portal/force-password-change`) on new/reset accounts.
- **CMS & Website Customizer (`/portal/settings`, `/portal/pages`, `/portal/countries`, `/portal/sectors`):** Customize Hero background **image or video**, brand palette CSS variables, transparent navbar logo, destination countries & flags, industry sectors, job vacancies, services, leadership, gallery, documents, and enquiries.
- **Candidates Dossier & Clearance PDF (`/portal/candidates`):** Sourcing ledger with CSV import/export, inline stage tracking, 8-document private clearance dossier storage (`local` disk), and downloadable Shram clearance PDF (`/portal/candidates/{candidate}/clearance-pdf`).
- **Self-Service Profile (`/portal/profile`), Staff Dashboard (`/portal/staff-dashboard`), and Agent Portal (`/portal/agent-dashboard`)**.

---

## Running Automated Tests & Code Quality

```bash
php artisan test
./vendor/bin/pint --test
```

---

## Additional Documentation

- [URL Migration & 301 Redirect Map](docs/URL_MIGRATION_MAP.md)
- [Production Deployment Guide](docs/DEPLOYMENT_GUIDE.md)
- [Security Configuration Checklist](docs/SECURITY_CHECKLIST.md)
