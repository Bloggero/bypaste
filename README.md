# bypaste

A small pastebin-style web project in PHP. It allows storing and displaying text "pastes" through a simple web interface using a basic MVC structure (controllers, models, views). I created this project a few years ago — I hope you find it useful.

## What it does
- Provides web pages to create, list, and view "pastes" (text snippets).
- Manages users/members (there are controllers and models for administration and user management).
- Integrates PHPMailer for sending emails (located in `extensions/vendor/phpmailer`).
- Uses encryption/secrets in `controladores/mcript.php` for operations that require cryptographic functions.

> Note: This README describes configuration and requirements based on the files in this project. Some pieces (like the full database schema) are not included in the repo and must be created manually as needed.

## Main structure (summary)
- `index.php` — Public entry point.
- `controladores/` — Controllers logic (e.g. `auth.ctr.php`, `members.ctr.php`, `mcript.php`).
- `modelos/` — Data models and connection (e.g. `conexion.mdl.php`, `members.mdl.php`).
- `vistas/` — Templates and static assets (CSS, JS, images).
- `extensions/` — Composer-managed dependencies (contains `composer.json` and `vendor/`).

## Requirements
- PHP >= 7.4 (8.0+ recommended).
- Required PHP extensions:
  - PDO (pdo_mysql)
  - OpenSSL (for encryption)
  - mbstring (recommended)
  - fileinfo (optional, for uploads/validation)
- Web server (Apache, Nginx, or use Laragon / PHP built-in server for development).
- MySQL / MariaDB (or another DBMS with a PDO driver).
- Composer (to install dependencies if `vendor/` is not present).

## Installation and quick configuration
Follow these steps for a local Windows (PowerShell) environment:

1) Place the project in your web server's document root (for example, Laragon uses `www`).

2) Install dependencies with Composer (if `vendor/` is missing or you want to update):

```powershell
cd extensions
composer install
```

3) Configure the database connection:
- Open `modelos/conexion.mdl.php`.
- Replace the example constants with your credentials:
  - `DBNAME` → database name
  - `USERDBNAME` → database user
  - `PASSWORDDB` → password

The file contains something like:

```php
$link = new PDO("mysql:host=localhost;dbname=DBNAME", "USERDBNAME", "PASSWORDDB");
```

Also ensure your MySQL server accepts connections from the configured host (usually `localhost`).

4) Configure encryption keys (change for security):
- Open `controladores/mcript.php`.
- Replace the `$clave` variable with a strong, unique string (do not share publicly).
- Optionally generate a new IV (initialization vector) using the included `$getIV()` function and replace `$iv` with the resulting base64 value.

Do not leave default keys in production and avoid committing credentials to public repositories.

5) Database and tables:
- This repository includes two SQL scripts for the database tables. Create the database manually and run the scripts. Both scripts are equivalent; one is the original and the other is a cleaner copy.

6) Configure your web server:
- Point the DocumentRoot to the project folder or use Laragon to serve it.
- Open `http://localhost/your-project` according to your server configuration.

## Running locally
- Start your web server (or Laragon).
- Open `index.php` in your browser.
- If you use Laragon: place the folder in `C:\\laragon\\www\\` (or your chosen path) and start the services.

## Notes about PHPMailer
- PHPMailer is already included under `extensions/vendor/phpmailer` as referenced in `extensions/composer.json`.
- To reconfigure or update it, run `composer install` or `composer update` inside `extensions`.
- Configure the SMTP parameters where emails are sent (check controllers that perform mail — for example `mail.ctr.php` — and set host, user, password, port and TLS/SSL settings accordingly).

## Security best practices
- Do not commit credentials, keys or IVs to public repositories.
- Move sensitive values to environment variables when possible and load them from a file not tracked by version control (for example, a `.env` file kept out of the repo).
- Use HTTPS in production.

## Suggestions / next steps
- Add an example SQL script (e.g. `schema.sql`) to make database creation easier.
- Document the available endpoints and routes.
- Add a `config.example.php` or `.env.example` file listing required variables (without real values).

## Contact / support
If you want me to write an example SQL schema, create a `.env.example`, or document specific routes/functions, tell me which tables you expect and I will prepare them.

---
Auto-generated file: provides guidance to configure the project locally. Be sure to review and adapt these instructions for production deployments.
