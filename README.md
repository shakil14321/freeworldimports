<p align="center"><img src="https://res.cloudinary.com/dtfbvvkyp/image/upload/v1566331377/laravel-logolockup-cmyk-red.svg" width="400"></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/d/total.svg" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/v/stable.svg" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/license.svg" alt="License"></a>
</p>

## Docker Deployment

This project is Dockerized for both local use and VPS deployment.

### Included services

- `app`: Nginx + PHP-FPM 8.4
- `db`: MariaDB 11.8
- `redis`: Redis 7 for cache, session, queue, and response cache
- `queue`: Laravel queue worker
- `scheduler`: Laravel scheduler worker
- `caddy`: automatic HTTPS reverse proxy for VPS deployment

### SQL bootstrap

The first container boot imports the production dump from [`u555641743_fwi.sql`](./u555641743_fwi.sql) when the database is empty.

If the database already contains tables, the import is skipped automatically.

### Local setup

1. Copy the local Docker env file:

```bash
cp .env.docker.local.example .env.docker.local
```

2. Generate an app key and place it into `.env.docker.local`:

```bash
docker run --rm php:8.4-cli php -r 'echo "base64:".base64_encode(random_bytes(32)).PHP_EOL;'
```

3. Start the local stack:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local up -d --build
```

4. Open the site:

```text
http://localhost:8080
```

Mail testing UI:

```text
http://localhost:8025
```

### VPS setup

1. Install Docker on Ubuntu:

```bash
sudo apt update
sudo apt install -y ca-certificates curl gnupg git
sudo install -m 0755 -d /etc/apt/keyrings
curl -fsSL https://download.docker.com/linux/ubuntu/gpg | sudo gpg --dearmor -o /etc/apt/keyrings/docker.gpg
echo "deb [arch=$(dpkg --print-architecture) signed-by=/etc/apt/keyrings/docker.gpg] https://download.docker.com/linux/ubuntu $(. /etc/os-release && echo $VERSION_CODENAME) stable" | sudo tee /etc/apt/sources.list.d/docker.list >/dev/null
sudo apt update
sudo apt install -y docker-ce docker-ce-cli containerd.io docker-buildx-plugin docker-compose-plugin
sudo usermod -aG docker "$USER"
newgrp docker
```

2. Open the firewall:

```bash
sudo ufw allow OpenSSH
sudo ufw allow 80
sudo ufw allow 443
sudo ufw --force enable
```

3. Upload the project to the VPS:

```bash
rsync -avz --delete /home/aurnob/Downloads/Optimize1.0/ user@your-vps-ip:/srv/freeworldimports/
```

4. Prepare the VPS env file:

```bash
cd /srv/freeworldimports
cp .env.docker.vps.example .env.docker.vps
```

5. Generate an app key and put it in `.env.docker.vps`:

```bash
docker run --rm php:8.4-cli php -r 'echo "base64:".base64_encode(random_bytes(32)).PHP_EOL;'
```

6. Point `freeworldimports.com` and `www.freeworldimports.com` to the VPS IP.

7. Start the VPS stack:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.vps.yml --env-file .env.docker.vps up -d --build
```

### Useful commands

Start local:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local up -d --build
```

Stop local:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local down
```

Reset local database and re-import the SQL dump:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local down -v
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local up -d --build
```

Show logs:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local logs -f app queue scheduler db redis
```

Run Artisan inside Docker:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local exec app php artisan about
```

Manual SQL import into an existing Docker database:

```bash
COMPOSE_DISABLE_ENV_FILE=1 docker compose -f docker-compose.yml -f docker-compose.local.yml --env-file .env.docker.local exec -T db sh -lc 'mariadb -u"$MARIADB_USER" -p"$MARIADB_PASSWORD" "$MARIADB_DATABASE"' < u555641743_fwi.sql
```

### Production notes

- `RUN_OPTIMIZE=true` builds Laravel caches on container boot.
- Redis is the default Docker backend for cache, session, queue, and response cache.
- Caddy provides TLS automatically on VPS after DNS is pointed to the server.
- The application runs `php artisan migrate --force` automatically on startup.
- Set real SMTP credentials in `.env.docker.vps` before sending mail from production.
- Use `COMPOSE_DISABLE_ENV_FILE=1` with Docker Compose here because the app's Laravel `.env` contains `$` values that Docker Compose would otherwise try to interpolate.

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
