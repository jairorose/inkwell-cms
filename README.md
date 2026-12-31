# Inkwell — Blog CMS

Inkwell is a small blog CMS written in object-oriented PHP (MVC), backed by a relational database (PostgreSQL or MySQL), with HTML5 and CSS3 on the front end. Visitors read published posts; logged-in users manage them through an admin area.

## Features

- Blog overview page (only published posts)
- Detail page per post
- Log in and log out for the admin (sessions + `password_hash` / `password_verify`)
- Manage posts: create, edit and delete (CRUD)
- Draft vs. published: drafts are only visible in the CMS
- Tags on posts via a many-to-many relation (`posts_tags`)
- Responsive layout (HTML5, CSS3)
- CSRF protection on forms, XSS escaping in the views, prepared statements everywhere
- Runs on PostgreSQL and MySQL: the database engine is a configuration choice, not a code change

## Requirements

- PHP 8.1 or higher
- PHP extensions: `pdo`, plus `pdo_pgsql` (PostgreSQL) or `pdo_mysql` (MySQL)
- PostgreSQL 14 or higher, **or** MySQL 8+ / MariaDB 10.5+
- Git (only to clone the repository)

## Installation — PostgreSQL (recommended)

1. Clone the repository:

   ```bash
   git clone https://github.com/jairorose/inkwell-cms.git inkwell
   cd inkwell
   ```

2. Create a database and import the schema and seed data:

   ```bash
   createdb inkwell
   psql -d inkwell -f sql/database_setup.postgres.sql
   psql -d inkwell -f sql/seed.sql
   ```

3. Copy the configuration file and fill in your local database credentials:

   ```bash
   cp database.ini.example src/Database/database.ini
   ```

   Edit `src/Database/database.ini`: set `driver = pgsql`, and `host`, `port`, `database`, `user` and `password`. `database.ini` is listed in `.gitignore` and must never be committed. When the `driver` key is missing, the application assumes PostgreSQL.

4. Start the application:

   ```bash
   php -S localhost:8000 -t public
   ```

5. Open http://localhost:8000 in your browser.

## Installation — MySQL / MariaDB (shared hosting)

1. Clone the repository as above.

2. Create a database, then import the schema and seed data:

   ```bash
   mysql -u <user> -p inkwell < sql/database_setup.mysql.sql
   mysql -u <user> -p inkwell < sql/seed.sql
   ```

   On shared hosting your host usually creates the database and user for you; skip the create step and use those credentials.

3. Copy `database.ini.example` to `src/Database/database.ini`, set `driver = mysql`, `port = 3306` and fill in the credentials from your host.

4. Point the web server document root at `public/` (or start locally with `php -S localhost:8000 -t public`).

5. Open http://localhost:8000 in your browser.

## Demo login credentials

| Username | Password |
|----------|----------|
| `admin`  | `wachtwoord` |

This user is seeded in both `sql/database_setup.postgres.sql` and `sql/database_setup.mysql.sql`; the demo posts and tags are seeded by `sql/seed.sql`.

## Project structure

```
inkwell/
├── sql/
│   ├── database_setup.postgres.sql   # schema + admin seed (PostgreSQL)
│   ├── database_setup.mysql.sql      # schema + admin seed (MySQL / MariaDB)
│   └── seed.sql                      # demo posts and tags (both engines)
├── public/                           # index.php, .htaccess, css/, js/
├── src/
│   ├── Controllers/
│   ├── Models/                       # Post, Tag, User
│   ├── Database/                     # Connection.php
│   └── Helpers.php
├── views/                            # blog/, admin/, errors/, partials/
├── database.ini.example
└── .gitignore
```
