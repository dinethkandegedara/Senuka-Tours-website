# Senuka Tours — Production SEO Setup & Operations Guide

This guide explains how to configure, verify, and maintain technical SEO, Google Analytics 4, and Google Search Console for the **Senuka Tours** Laravel application.

---

## 1. Environment Variables Reference

Add and configure the following variables in your production `.env` file (never commit `.env` to Git):

```env
# Primary production website URL (no trailing slash)
APP_URL=https://yourdomain.com

# Optional override for canonical tags, sitemap URLs, and JSON-LD (defaults to APP_URL)
SEO_CANONICAL_URL=https://yourdomain.com

# Enforce 301 redirect from HTTP to HTTPS in production
SEO_FORCE_HTTPS=true

# Enforce 301 redirect to one preferred host (either yourdomain.com OR www.yourdomain.com)
SEO_PREFERRED_HOST=yourdomain.com

# Google Analytics 4 Measurement ID (leave blank until ready)
GA4_MEASUREMENT_ID=G-XXXXXXXXXX

# Optional Google Search Console HTML meta tag token (if using meta tag verification)
GOOGLE_SITE_VERIFICATION=
```

After editing `.env` in production, refresh the config cache:

```bash
php artisan config:clear
php artisan config:cache
```

---

## 2. Configuring the Production Website URL & Preferred www/non-www Version

1. Decide on **one** preferred canonical host: either `https://yourdomain.com` (non-www) or `https://www.yourdomain.com` (www).
2. Set `APP_URL` and `SEO_CANONICAL_URL` to that exact preferred URL with `https://` and **no trailing slash**.
3. Set `SEO_PREFERRED_HOST` to the exact hostname (e.g. `yourdomain.com`) and `SEO_FORCE_HTTPS=true`.
4. `CanonicalRedirectMiddleware` will automatically issue `301` redirects for:
   - `http://` → `https://`
   - non-preferred `www` / non-`www` host → `SEO_PREFERRED_HOST`
   - duplicate trailing slashes on non-root GET URLs (e.g. `/about/` → `/about`)
5. Leave `SEO_FORCE_HTTPS=false` and `SEO_PREFERRED_HOST=` empty on local development (`127.0.0.1:8000`).

---

## 3. Verifying the Dynamic XML Sitemap (`/sitemap.xml`)

1. Open `https://yourdomain.com/sitemap.xml` in a browser (no login required).
2. Confirm:
   - HTTP status is `200 OK` and `Content-Type: application/xml; charset=UTF-8`.
   - Every `<loc>` uses your exact production HTTPS domain.
   - Static public pages (`/`, `/about`, `/contact`, `/tours`, `/destinations`, `/activities`, `/blog`, `/faq`, `/privacy-policy`) and all published tours, active destinations, and published blog posts are listed.
   - Drafts, future-scheduled items, deleted records, and `/control-center` URLs are excluded.

---

## 4. Verifying `robots.txt` (`/robots.txt`)

1. Open `https://yourdomain.com/robots.txt`.
2. Confirm it allows public crawling (`Allow: /`), disallows `/control-center`, `/control-center-login`, and `/control-center-logout`, does **not** block `/assets/` (CSS/JS/images), and ends with:

```text
Sitemap: https://yourdomain.com/sitemap.xml
```

---

## 5. Configuring Google Analytics 4 (GA4)

1. In Google Analytics, create a GA4 Web Data Stream for your production domain and copy the **Measurement ID** (`G-XXXXXXXXXX`).
2. Set `GA4_MEASUREMENT_ID=G-XXXXXXXXXX` in `.env` and run `php artisan config:cache`.
3. The tag loads **once** via `resources/views/partials/seo-head.blade.php` on public pages only (never on `/control-center*`).
4. Privacy-safe events tracked automatically (zero PII — never sends names, emails, phones, or message text):
   - `generate_lead` (`contact_form` / `tour_inquiry`)
   - `whatsapp_click`
   - `phone_click`
   - `view_item` (on tour detail pages)

---

## 6. Verifying Google Search Console Ownership

### Recommended Method: Domain DNS TXT Verification
1. Sign in to [Google Search Console](https://search.google.com/search-console) and choose **Add Property → Domain**.
2. Enter your root domain (e.g. `yourdomain.com`) and copy the `google-site-verification=...` TXT record value.
3. In your domain registrar / DNS host (Cloudflare, Namecheap, cPanel DNS, etc.), add a `TXT` record for `@` with that value.
4. Wait for DNS propagation (usually 5–30 minutes) and click **Verify** in Google Search Console.

### Alternative Method: HTML Meta Tag
1. Choose **URL Prefix** in Google Search Console → **HTML tag** and copy only the `content="..."` token.
2. Set `GOOGLE_SITE_VERIFICATION=your-token-here` in `.env` and run `php artisan config:cache`.
3. Click **Verify** in Google Search Console.

---

## 7. Submitting the Sitemap & Inspecting URLs

1. In Google Search Console, open **Indexing → Sitemaps**.
2. Enter `sitemap.xml` and click **Submit**.
3. Use **URL Inspection** at the top of Search Console to test key URLs (`/`, `/about`, `/tours`, `/contact`, and sample tour/blog pages), verify rendered HTML & canonical selection, and click **Request Indexing** for priority pages.

---

## 8. Managing SEO Titles & Descriptions

- **Static Pages (Home, About, Tours, Destinations, Activities, Blog, Contact, FAQ, Privacy Policy):**
  Log in to `/control-center-login` as Super Admin and open **Administration → SEO Settings** (`/control-center/settings/seo`). Leaving any field blank restores the default from `config/seo.php`.
- **Tours:** Edit any tour in **Tour Management** and use the **SEO** tab to customize the SEO title, meta description, keywords, and slug.
- **Blog Articles:** Edit any article in **Blog Management** and fill in the **SEO Metadata** fields.

---

## 9. How Newly Published Tours & Blog Posts Enter the Sitemap

`/sitemap.xml` is generated dynamically on request by `App\Http\Controllers\SeoController::sitemap()`:
- As soon as a **Tour** or **Blog Post** has status `published` (and its `published_at` timestamp is in the past or now), it appears automatically in `/sitemap.xml` with its real `updated_at` timestamp as `<lastmod>`.
- Drafts, future-scheduled content, and soft-deleted items are excluded automatically.
