# Inkwell — Blog CMS

Inkwell is a small blog CMS written in object-oriented PHP (MVC), backed by a PostgreSQL database, with HTML5 and CSS3 on the front end. Visitors read published posts; logged-in users manage them through an admin area.

## Features

- Blog overview page (only published posts)
- Detail page per post
- Log in and log out for the admin (sessions + `password_hash` / `password_verify`)
- Manage posts: create, edit and delete (CRUD)
- Draft vs. published: drafts are only visible in the CMS
- Tags on posts via a many-to-many relation (`posts_tags`)
- Responsive layout (HTML5, CSS3)
- CSRF protection on forms, XSS escaping in the views, prepared statements everywhere

## Requirements

- PHP 8.1 or higher
- PHP extensions: `pdo`, `pdo_pgsql`
- PostgreSQL 14 or higher
- Git (only to clone the repository)

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/jairorose/inkwell-cms.git inkwell
   cd inkwell
   ```

2. Create a database (for example `inkwell`):

   ```bash
   createdb inkwell
   ```

3. Import the schema and seed data:

   ```bash
   psql -d inkwell -f sql/database_setup.sql
   ```

4. Copy the configuration file and fill in your local database credentials:

   ```bash
   cp database.ini.example database.ini
   ```

   Edit `database.ini` and set `host`, `port`, `database`, `user` and `password`. `database.ini` is listed in `.gitignore` and must never be committed.

5. Start the application:

   ```bash
   php -S localhost:8000 -t public
   ```

6. Open http://localhost:8000 in your browser.

## Demo login credentials

| Username | Password |
|----------|----------|
| `admin`  | `wachtwoord` |

This user is seeded in `sql/database_setup.sql`.

## Project structure

```
inkwell/
├── sql/
│   └── database_setup.sql   # schema + seed data
├── public/                  # index.php, css/
├── src/
│   ├── Controllers/
│   ├── Database/            # Connection.php
│   └── Helpers.php
├── views/                   # blog/, admin/, errors/, partials/
├── database.ini.example
└── .gitignore
```
