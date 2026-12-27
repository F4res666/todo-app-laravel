# TodoApp — Laravel To-Do List

A full-featured to-do list web application built with **Laravel 11**, Blade templates and SQLite (MySQL also supported).

## Features
- ✅ User registration & login
- ✅ Add, edit, delete tasks
- ✅ Task priorities (Low / Medium / High)
- ✅ Task categories with custom colours
- ✅ Due dates
- ✅ Filter tasks: All / Pending / Completed / Overdue
- ✅ Task stats dashboard
- ✅ Mark tasks complete with one click

## Quick Start

### Requirements
- PHP 8.2+
- Composer

### Setup (run once)
```bash
cd todo-app-laravel
bash setup.sh
```

### Start the server
```bash
php artisan serve
```
Open http://localhost:8000 and register your account.

### Using MySQL instead of SQLite
Edit `.env`:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=todo_app
DB_USERNAME=root
DB_PASSWORD=yourpassword
```
Then run `php artisan migrate`.

## Tech

PHP 8.2 · Laravel 11 · Blade · Eloquent ORM · SQLite / MySQL · HTML · CSS

---
Made by **Fares Ghazali**, Big Data student at EPI Sousse.
