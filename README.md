# User Management CRUD

A compact Laravel exercise: create, list, edit and delete users, with photo upload.

## What it covers

- Validation in a Form Request
- Photo upload to the public disk, and removal of the file when the user is deleted
- Blade views with success messages

## Routes

| Method | Path | Action |
|---|---|---|
| GET | `/` | List of users |
| GET / POST | `/users/create`, `/users` | Create a user |
| GET / POST | `/users/{id}/edit`, `/users/{id}/update` | Edit a user |
| DELETE | `/users/{id}/delete` | Delete a user and the photo |

## Tech stack

PHP 8.2, Laravel 12, Blade

## Getting started

```bash
git clone https://github.com/mirmakhmudx/Crud_Project-.git
cd Crud_Project-
composer install
cp .env.example .env
php artisan key:generate
# set the DB_* values in .env, then:
php artisan migrate
php artisan storage:link
php artisan serve
```

## Author

Mirmakhmud Kamilov · [GitHub](https://github.com/mirmakhmudx) · [LinkedIn](https://www.linkedin.com/in/mirmakhmud-kamilov-a2bb53335)
