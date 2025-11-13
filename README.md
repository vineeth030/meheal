# MeHeal - Mental Wellness Blog

A Laravel-based blog application focused on mental health and wellness.

## Features

- Clean, calming design with TailwindCSS
- Mental health themed content
- Responsive layout
- Blog post listing and single post views
- Seeded with sample mental wellness articles

## Installation

```bash
# Install dependencies
composer install
npm install

# Setup environment
cp .env.example .env
php artisan key:generate

# Run migrations and seed database
php artisan migrate
php artisan db:seed --class=PostSeeder

# Build assets
npm run build

# Start development server
php artisan serve
```

## Development

```bash
# Run dev server with hot reload
npm run dev

# In another terminal
php artisan serve
```

Visit: http://localhost:8000

## Routes

- `/` - Homepage with latest posts
- `/blog` - All blog posts (paginated)
- `/blog/{slug}` - Single post view

## Tech Stack

- Laravel 11
- Blade Templates
- TailwindCSS
- Vite
