# Cinema Management

A cinema booking system with a Laravel REST API and a Vue 3 interface. University team project.

**Stack:** PHP, Laravel 11, Sanctum, SQLite, Vue 3, Vue Router

## Features

- Token authentication with user and admin roles, enforced by policies
- Admins manage movies, halls, seats and showtimes
- Users book seats, and the price is calculated from the movie price
- A seat cannot be booked twice for the same showtime
- The Vue app shows current movies from TMDB, showtime selection and a seat map

## Run the API

You need PHP 8.2+ and Composer.

```bash
cd backend
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
php artisan serve
```

Seeded demo admin: `admin@example.com` / `password`

## Run the interface

```bash
cd frontend
npm install
cp .env.example .env.local    # add a free TMDB API key
npm run serve
```

## Known limitations

- The interface is not connected to the API yet: its login, registration and seat map use demo data.
