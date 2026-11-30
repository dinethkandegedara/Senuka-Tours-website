# Senuka-Tours-website

A fully functional tours & travel website built with **Laravel** (backend) and a custom HTML/CSS template (frontend).

## Tech Stack
- **Backend:** Laravel 13 (PHP 8.3)
- **Frontend:** HTML5 / Bootstrap / Custom template
- **Database:** MySQL (via XAMPP)
- **Local Server:** XAMPP (Apache + MySQL)

## Project Structure

```
senukatours/
├── app/                   # Laravel application logic
├── config/                # Laravel configuration files
├── database/              # Migrations & seeders
├── public/                # Web root (index.php + compiled assets)
│   └── assets/            # CSS, JS, fonts, images from template
├── resources/
│   ├── views/             # Blade templates
│   ├── template/          # Original HTML template reference files
│   └── css/ js/           # Frontend source files
├── routes/                # web.php, api.php
├── storage/               # Logs, cache, uploads
└── vendor/                # Composer dependencies
```

## Local Development Setup

### Requirements
- XAMPP (Apache + MySQL + PHP 8.3+)
- Composer
- Git

### Steps

```bash
# 1. Clone the repository
git clone https://github.com/dinethkandegedara/Senuka-Tours-website.git
cd Senuka-Tours-website

# 2. Install PHP dependencies
composer install

# 3. Copy environment file
cp .env.example .env

# 4. Generate application key
php artisan key:generate

# 5. Create the database in phpMyAdmin (or CLI):
#    Database name: senuka_tours

# 6. Run migrations
php artisan migrate

# 7. Access via XAMPP:
#    http://localhost/senukatours/public
```

## Database

- **Name:** `senuka_tours`
- **Host:** `127.0.0.1`
- **Port:** `3306`
- **Username:** `root`
- **Password:** *(empty for XAMPP default)*
