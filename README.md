# GlowAuth – Tiny PHP Authentication Micro-Framework

GlowAuth is a small PHP micro-framework focused on user authentication.
It was built to understand how login systems work under the hood and
to serve as a portfolio project.

## Features

- Clean routing (GET/POST)
- Register, login, logout
- Password hashing (`password_hash` / `password_verify`)
- Session-based authentication
- Protected dashboard route
- Bootstrap 5 UI for auth screens
- PSR-4 autoload structure

## Requirements

- PHP 8.1+
- MySQL
- Composer
- Apache (or any server that can point document root to `public/`)

## Setup

```bash
git clone https://github.com/harkiratbajw/glowauth.git
cd glowauth
composer install
```

1. Import `schema.sql` into MySQL.
2. Update database credentials in `config/config.php`.
3. Point your local virtual host / server to the `public/` folder.
4. Visit `/register` to create an account, then `/login` and `/dashboard`.
```
