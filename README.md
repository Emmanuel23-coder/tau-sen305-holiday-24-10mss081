# Blogify: Multi-User Blog, Categories & Comments Platform

TAU-SEN 305 Holiday Practical Assignment

- **Name:** Adeyemo Emmanuel Aduramigba
- **Matric No.:** 24/10MSS081
- **PHP:** 8.4.29
- **Laravel:** 13.49.0

## Features
- Public home page with pagination, search and category filter
- Single post page with comments
- Registration and login, with post and comment management
- Featured image uploads
- REST API (`/api/v1`) secured with JWT and ownership checks

## Setup
Requirements: PHP 8.3+ (with the `sodium` and `pdo_mysql` extensions), Composer and MySQL.

```bash
git clone https://github.com/Emmanuel23-coder/tau-sen305-holiday-24-10mss081.git
cd tau-sen305-holiday-24-10mss081
composer install
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan storage:link
php artisan migrate --seed
php artisan serve
```

On Windows Command Prompt, use `copy` instead of `cp`. Set your database details in `.env` before migrating.

Open http://127.0.0.1:8000

**Test account:** `test@example.com` / `password`

## API Endpoints
| Method | Endpoint | Auth |
|---|---|---|
| POST | /api/v1/auth/register, /auth/login | No |
| GET | /api/v1/auth/me | JWT |
| POST | /api/v1/auth/refresh, /auth/logout | JWT |
| GET | /api/v1/categories, /posts, /posts/{id} | No |
| POST | /api/v1/posts, /posts/{id}/comments | JWT |
| PUT/PATCH | /api/v1/posts/{id} | JWT (owner) |
| DELETE | /api/v1/posts/{id}, /comments/{id} | JWT (owner) |

The collection is in `docs/api_collection.json`, and screenshots are in `screenshots/`.