# Fortix Tech Solutions Website

Corporate website for **Fortix Tech Solutions** — a software and technology company based in Addis Ababa, Ethiopia.

Built with **Laravel 13**, **Tailwind CSS 4**, and **Filament 4** admin panel.

## Features

- Modern responsive company website
- **Filament Admin Panel** at `/admin` for full content management
- Editable web settings (company info, hero, stats, contact, SEO)
- Dynamic navigation tabs (add/remove/reorder)
- Announcements with scheduling
- Promotions with multiple display templates (banner, card, hero, sidebar, strip)
- News articles
- Job announcements / careers page
- Products and services management
- Page sections for custom content blocks

## Requirements

- PHP 8.4.1+ (required by the locked Composer packages)
- Composer
- Node.js 18+
- SQLite (default) or MySQL

## Setup

```bash
# Install PHP dependencies
composer install

# Install frontend dependencies
npm install

# Copy environment file (if needed)
cp .env.example .env
php artisan key:generate

# Run migrations and seed demo data
php artisan migrate --seed

# Link storage for file uploads
php artisan storage:link

# Build frontend assets
npm run build

# Start development server
php artisan serve
```

Visit:
- **Website:** http://localhost:8000
- **Admin Panel:** http://localhost:8000/admin

### Admin Login

- **Email:** admin@fortixtech.com
- **Password:** password

> Change the admin password after first login.

## Free live session

All session text (EN/አማ), the date, live link, teachers, gifts, testimonials and FAQ are in
`config/live_session.php`. Empty values are hidden on the website.

1. Set `name`, `starts_at` (Addis Ababa time, `2027-01-10 14:00`) and `join_url`.
2. Run `php artisan optimize:clear && php artisan optimize`, or push to `master`.
3. See registrations at `/admin/live-session-registrations` and export them to Excel or CSV.
4. For the next session, change `id` and `starts_at`. Set `enabled` to `false` to hide the session.

Links for ads can preselect the audience: `/?lang=am&audience=student#register` or
`/?lang=am&audience=business_owner#register`.

Confirmation emails are sent only after a real `MAIL_MAILER` is set in `.env`.

## Admin Panel Sections

| Section | Description |
|---------|-------------|
| **Web Settings** | Company name, hero, about, stats, contact, social links, SEO |
| **Navigation Tabs** | Add/edit/remove header and footer menu items |
| **Page Sections** | Custom content blocks for each website section |
| **Products** | ZemenStock, SkillXPlus, Adewire, etc. |
| **Services** | Software development, digital marketing, etc. |
| **Announcements** | Top bar announcements with date scheduling |
| **Promotions** | Ads with template selection (banner, card, hero...) |
| **News** | Blog/news articles |
| **Job Announcements** | Career openings with apply links |

## Development

```bash
# Run Vite dev server alongside Laravel
npm run dev
php artisan serve
```

## Company Info (Seeded)

- **Location:** Megengna City Mall, 10th Floor, Addis Ababa, Ethiopia
- **Hours:** Monday – Saturday, 9:00 AM – 6:00 PM (Closed Sunday)
- **Products:** zemenstock.com, skillxplus.com, adewire.com, addisgeneralservice.com, langanoberlin.com
# fortix-tech-solution
