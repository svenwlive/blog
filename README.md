# Blog

A Laravel blog application with a MariaDB database and a Vite-powered frontend. This guide sets it up for local development from a fresh clone.

## Requirements

Install these programs before starting:

- [Git](https://git-scm.com/downloads)
- PHP 8.5 with the CLI and the extensions listed below. Laravel itself supports PHP 8.3, but the development dependencies in the current `composer.lock` require a newer PHP version; PHP 8.5 is the recommended choice for the full setup.
- [Composer 2](https://getcomposer.org/download/)
- [Bun](https://bun.sh/docs/installation), including `bunx`
- [Node.js](https://nodejs.org/) 20.19+ or 22.12+ (Vite's supported version ranges; a current LTS release is recommended)
- [Docker Engine or Docker Desktop](https://docs.docker.com/get-docker/) with the Docker Compose plugin, running before starting the database

Enable the following PHP extensions in the **CLI** `php.ini`: Ctype, cURL, DOM, Fileinfo, Filter, Hash, Mbstring, OpenSSL, PCRE, PDO, PDO MySQL (`pdo_mysql`), Session, SimpleXML, Tokenizer, XML and XMLWriter. Some are built into PHP or included in an XML package, depending on your operating system. `pdo_mysql` is needed for MariaDB. You can check your versions and enabled extensions with:

```bash
git --version
php -v
php -m
composer --version
bun --version
bunx --version
node --version
docker compose version
```

## Installation

Run the following commands in a terminal. The examples use a Unix-like shell; Windows users can use Git Bash or adapt the commands for PowerShell.

### 1. Clone the repository

```bash
git clone https://github.com/svenwlive/blog.git
cd blog
```

If the repository is private, authenticate with GitHub or use your configured SSH clone URL instead.

### 2. Install PHP dependencies

```bash
composer install
```

Composer checks the PHP version and required extensions. If installation reports a missing extension, enable it for CLI PHP and retry. After installation, you can also check the platform requirements with:

```bash
composer check-platform-reqs
```

### 3. Configure the environment and application key

For a fresh installation, copy the example configuration and generate a unique key:

```bash
cp .env.example .env
php artisan key:generate
```

Do not overwrite an existing `.env` or regenerate the key for an established installation without understanding the consequences. Keep `.env` and its key private.

The example configuration is already set up for the included MariaDB container: host `127.0.0.1`, port `33062`, database `blog`, user `root` and password `example`. These credentials are for local development only. If you change them, keep `.env` and `docker-compose.yml` consistent.

### 4. Start MariaDB and run migrations

```bash
docker compose up -d
php artisan migrate
```

The database may need a few seconds to initialize on its first start. If the migration reports a connection error, wait and retry. The Docker volume preserves the database between restarts; if it already exists, changing the Compose initialization credentials does not automatically update existing database users.

Optionally, populate the database with 1,000 sample posts:

```bash
php artisan db:seed
```

Run the seeder only when you want sample data: each run creates another 1,000 posts.

### 5. Install frontend dependencies

```bash
bun install
```

### 6. Start the development server

```bash
composer run dev
```

Open [http://localhost:8000](http://localhost:8000). Leave the command running while developing; it starts the application server, queue worker and Vite. Press `Ctrl+C` to stop them. To stop the database separately without deleting its data:

```bash
docker compose stop
```

On later visits, start the database again with `docker compose up -d`, then run `composer run dev`.

## Troubleshooting

- **Database connection refused:** Check that Docker is running, run `docker compose ps`, and wait for MariaDB to finish starting. Check port `33062` and the database values in `.env` if the problem persists.
- **PHP extension or version errors:** Check `php -v` and `php -m` in the same terminal, enable the missing CLI extension, then retry `composer install`.
- **`bunx` not found:** Install Bun and reopen the terminal so Bun's executable directory is on your `PATH`.
- **Styles or scripts are missing:** Make sure `composer run dev` is still running and Vite started successfully.
