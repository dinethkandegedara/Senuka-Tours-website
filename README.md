# Senuka Tours — Sri Lanka Travel & Tourism Platform

A full-featured, production-ready Laravel 13 travel and tourism web application for **Senuka Tours** (`https://senukatours.lk`), featuring a dynamic Sri Lanka tour catalogue, editorial photography gallery, travel blog, customer enquiry system with direct admin email replies, technical SEO infrastructure, and a role-based Administration Control Center protected by Google reCAPTCHA v2 and mandatory 2-Step Email OTP authentication.

---

## Tech Stack

- **Backend:** PHP 8.2 / 8.3 · Laravel 13
- **Database:** MySQL (Production / XAMPP) · SQLite `:memory:` (PHPUnit Test Suite)
- **Frontend:** Blade Templates · Bootstrap 5 · Vanilla JavaScript · Custom Responsive CSS
- **Image Optimization:** Native PHP GD (WebP/JPEG thumbnails & progressive JPEGs — zero external composer image packages, shared-hosting ready)
- **Email:** Laravel Mail (SMTP, environment-configured)

---

## Public Website Features

| Page | Route(s) | Highlights |
| --- | --- | --- |
| **Home** | `/` | Dynamic hero search, top 8 destinations by tour count, top 8 offer tours by discount %, 4 shortest day/escape tours, 2 featured promo banners, Explore by Activity carousel, dynamic travel blog & testimonials |
| **Tours Catalogue & Details** | `/tours`, `/tours/{slug}`, `/tours/category/{slug}`, `/tours/destination/{slug}`, `/tours/activity/{slug}` | Multi-filter sidebar (search, category, destination, activity, price, duration), sorting, pagination, full itinerary & gallery, AJAX Tour Inquiry form with reCAPTCHA v2 + honeypot + email notifications |
| **Destinations & Activities** | `/destinations`, `/destinations/{slug}`, `/activities` | Dynamic Sri Lanka destination & activity showcases linked directly to published tours |
| **Photo Gallery** | `/gallery`, `/gallery/feed` | Editorial asymmetric CSS multi-column masonry gallery, AJAX category filters, Load More pagination (12 per batch), and accessible keyboard/touch-swipe full-screen Lightbox |
| **About Us** | `/about` | 8-section brand story, approach, 5 service cards, Why Choose Senuka Tours, destination highlights, commitment, and CTA |
| **Travel Blog** | `/blog`, `/blog/{slug}`, `/blog/category/{slug}`, `/blog/tag/{slug}` | Categories, tags, search, SEO metadata, `BlogPosting` JSON-LD |
| **Contact Us** | `/contact` | Verified phone/WhatsApp/email/address/social cards, Laravel-backed Contact Enquiry form (reference numbers, rate limiting, honeypot, reCAPTCHA v2, duplicate guard, admin & customer emails), Gokarella Google Map embed |
| **FAQ & Privacy Policy** | `/faq`, `/privacy-policy` | Live-filterable FAQ with `FAQPage` JSON-LD and Senuka Tours Privacy Policy with sticky Table of Contents |
| **Floating WhatsApp Button** | Site-wide | Admin-configurable bottom-right WhatsApp chat widget (`SiteSetting`) |

---

## Administration Control Center (`/control-center-login`)

Protected by custom obscure login URLs, **Google reCAPTCHA v2**, **mandatory 2-Step Email OTP**, and granular role-based permissions (Super Admins bypass module checks automatically):

- **Operations Dashboard (`/control-center`):** Permission-aware live KPIs, recent Tour & Contact enquiries with quick Reply buttons, quick actions, and Super Admin Security/SEO health overview.
- **Tour Management (`manage_tours`):** 6-tab Tour Builder (itinerary, gallery, inclusions, multi-destinations, multi-activities, SEO, draft preview, 301 slug redirects), Categories, Destinations, and Activities CRUD.
- **Tour Inquiries (`manage_inquiries`) & Contact Enquiries (`manage_contact_inquiries`):** Search, status/type filtering, internal admin notes, one-click WhatsApp reply, and **direct in-panel Email Reply Composer with full Sent Replies History** (`inquiry_replies`).
- **Gallery Management (`manage_gallery`):** Drag-and-drop single & multi-image uploader (up to 20 files) with instant previews, per-photo metadata, XHR upload progress bar, automatic GD thumbnail generation, bulk publish/unpublish/delete, and safe category deletion (never deletes photos).
- **Blog Management (`manage_blog`):** Posts, Categories, Tags, rich content sanitization, draft previews, and per-post SEO fields.
- **Testimonials (`manage_testimonials`):** Full CRUD with avatar upload and publish toggle.
- **Super Admin Administration:**
  - **Admin Users (`/control-center/users`):** Create/edit/deactivate admins and assign module permissions.
  - **WhatsApp Button Settings (`/control-center/settings/whatsapp`):** Enable/disable widget, set number, hover label, and default message with live preview.
  - **Static Page SEO Settings (`/control-center/settings/seo`):** Edit SEO titles & meta descriptions for all static public pages.
- **Account Security (`/control-center/account/password`):** 2-Step Email OTP password reset from the login screen (`/control-center-login/forgot-password`) and 2-Step Email OTP password change after logging in.

---

## Technical SEO & Performance

- **Dynamic XML Sitemap (`/sitemap.xml`):** Auto-includes all canonical static pages, published tours, active destinations, and published blog posts while excluding drafts, future-scheduled items, deleted records, and `/control-center*`.
- **Dynamic `robots.txt` (`/robots.txt`):** Allows public pages & assets, disallows `/control-center*`, and declares the absolute sitemap URL.
- **Central SEO & JSON-LD (`config/seo.php`, `App\Services\SeoManager`):** Unique titles, meta descriptions, canonicals, Open Graph, Twitter/X Cards, and valid `Organization`, `TravelAgency`, `WebSite`, `BreadcrumbList`, `TouristTrip`, `BlogPosting`, and `FAQPage` schemas.
- **Analytics & Search Console:** Environment-driven GA4 (`GA4_MEASUREMENT_ID`, zero-PII events, never loaded on admin pages) and Google Search Console meta verification (`GOOGLE_SITE_VERIFICATION`).
- **Performance:** Apache Gzip/Deflate compression & long-lived asset caching in `public/.htaccess`, progressive web-optimized JPEGs, lazy loading below the fold, and cached `SiteSetting` queries.
- See [docs/SEO_SETUP_GUIDE.md](docs/SEO_SETUP_GUIDE.md) for Google Search Console, GA4, and canonical redirect instructions.

---

## Local Development Setup

```bash
# 1. Install PHP dependencies
composer install

# 2. Configure environment
cp .env.example .env
php artisan key:generate

# 3. Configure MySQL credentials in .env, then run migrations
php artisan migrate

# 4. (Optional) Seed sample data
php artisan db:seed

# 5. Start local development server
php artisan serve --host=127.0.0.1 --port=8000
```

---

## Production Environment Variables (`.env`)

Configure these values in your production `.env` (never commit `.env` to Git):

```env
APP_NAME="Senuka Tours"
APP_ENV=production
APP_KEY=base64:YOUR_APP_KEY
APP_DEBUG=false
APP_URL=https://senukatours.lk

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_db_name
DB_USERNAME=your_db_user
DB_PASSWORD="your_db_password"

SESSION_DRIVER=database
CACHE_STORE=database
QUEUE_CONNECTION=sync

# SMTP Email
MAIL_MAILER=smtp
MAIL_HOST=your_smtp_host
MAIL_PORT=465
MAIL_USERNAME=info@senukatours.lk
MAIL_PASSWORD="your_mail_password"
MAIL_ENCRYPTION=ssl
MAIL_FROM_ADDRESS=info@senukatours.lk
MAIL_FROM_NAME="Senuka Tours"
ADMIN_INQUIRY_EMAIL=info@senukatours.lk

# Google reCAPTCHA v2 ("I'm not a robot" Checkbox)
RECAPTCHA_ENABLED=true
RECAPTCHA_SITE_KEY=your_recaptcha_site_key
RECAPTCHA_SECRET_KEY=your_recaptcha_secret_key

# Mandatory Admin 2-Step Email Verification
ADMIN_2FA_ENABLED=true
ADMIN_2FA_TTL_MINUTES=10

# Technical SEO & Analytics
SEO_CANONICAL_URL=https://senukatours.lk
SEO_FORCE_HTTPS=true
SEO_PREFERRED_HOST=senukatours.lk
GA4_MEASUREMENT_ID=
GOOGLE_SITE_VERIFICATION=
```

---

## Shared Hosting Deployment (cPanel / Namecheap)

1. Place all Laravel application files **outside** `public_html` (e.g. `/home/USER/senukatours_app/`).
2. Place the **contents of `public/`** directly inside `/home/USER/public_html/`.
3. Update the 3 paths in `/home/USER/public_html/index.php` from `/../` to `/../senukatours_app/`.
4. Set `senukatours_app/storage` and `senukatours_app/bootstrap/cache` permissions to `775`.
5. Run migrations (`php artisan migrate --force`) and cache configuration (`php artisan config:cache && php artisan route:cache && php artisan view:cache`).
6. Uploaded media is served safely via `/media/{path}` (`MediaController`) so images work even if `storage:link` symlinks are disabled on shared hosting.

---

## Running Automated Tests

The project includes a full PHPUnit feature & unit test suite (**62 tests, 963 assertions**) covering authentication, 2-step OTP, reCAPTCHA v2, RBAC permissions, Tours, Destinations, Activities, Tour & Contact Inquiries + Direct Admin Replies, Gallery, Blog, Testimonials, WhatsApp settings, and SEO infrastructure:

```bash
php -d extension=gd vendor/bin/phpunit --testdox
```

---

Developed by **Dineth Kandegedara** for **Senuka Tours** (Gokarella, Sri Lanka).
