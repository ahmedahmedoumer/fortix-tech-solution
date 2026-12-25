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

The homepage promotes a free live session for business owners. Manage it in the admin panel:

- **Free session > Session settings:** first day, number of days, length, live link, headline, topics, buying checklist, tools, teachers, gifts, FAQ.
  Changes show immediately. Empty lists are hidden. `config/live_session.php` holds the starting values.
- **Free session > Registrations:** follow-up status, notes, call and WhatsApp links, Excel and CSV export.
- **Training > Business types:** adds more choices to the "Your business" question.

For the next session, change the date and the session code. Turn the first switch off to show the normal homepage.

The software finder and cost calculator texts are in `config/live_session.php` under `try`; the admin panel can hide them.
The countdown follows the first day, number of days and length.

Links can preselect a need: `/?interest=free#register` (`understand`, `choose`, `free`, `build`).
Add `lang=am` for Amharic. English is the default.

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
