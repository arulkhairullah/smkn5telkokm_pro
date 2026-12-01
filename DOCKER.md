# Menjalankan dengan Docker

Ada dua mode deploy:

| Mode | File | Kapan dipakai |
|---|---|---|
| **Mandiri** | `docker-compose.yml` | Lokal/dev, atau VPS yang belum punya MySQL/nginx. Membuat `db` (MySQL 8), `app`, `web`, expose port `8081`. |
| **Menumpang LMS** | `docker-compose.lms.yml` | VPS yang sudah punya MariaDB + nginx reverse proxy dari stack Seminar. Tidak membuat db/nginx, hanya `app` + `web` yang join network Seminar. |

> Project ini Laravel 7 / PHP 7.x. Image sudah memakai **PHP 7.4**.

## A. Mode mandiri (default)

```powershell
Copy-Item .env.docker.example .env.docker
# edit .env.docker: DB_HOST=db, DB_PASSWORD/MYSQL_* konsisten
docker compose up -d --build
docker compose logs -f app
```

URL: `http://localhost:8081` (publik), `http://app.localhost:8081/login` (panel). Login: `superadmin` / `ADMIN_PASSWORD`.

### Hot reload (mode mandiri)

Compose ini me-bind folder `app/`, `resources/`, `config/`, `routes/`, `database/` ke PHP-FPM dan `public/` ke nginx, jadi:

- Edit Blade/PHP → langsung terbaca tanpa `docker compose build` (cukup refresh browser).
- Edit CSS/JS/gambar di `public/` → langsung tersaji; tekan **Ctrl+F5** bila browser masih pakai cache (`expires 7d`).
- `vendor/` dan `bootstrap/cache/` **tidak** di-bind (sengaja memakai versi dari image yang di-build untuk PHP 7.4 `--no-dev`). Kalau ubah `composer.json`, tetap perlu `docker compose up -d --build`.
- Ubah `.env.docker` → jalankan `docker compose up -d` lalu `docker compose exec -T app php artisan config:clear`.
- Blade tidak berubah? Hapus cache view: `docker compose exec -T app php artisan view:clear`.

Mode `docker-compose.lms.yml` (VPS) **tidak** memakai bind mount; kode berasal dari image, jadi setelah push perubahan jalankan `docker compose -f docker-compose.lms.yml up -d --build`.

## B. Mode menumpang stack Seminar (VPS Anda)

Ini yang sesuai dengan kondisi VPS Anda: container `mariadb` dan `nginx` sudah ada dari project `seminar`, dengan network eksternal `seminar_mariadb-network` dan `seminar_proxy-network`.

### 1. Pastikan stack Seminar aktif

```bash
docker ps --format '{{.Names}}\t{{.Networks}}' | grep -E 'mariadb|nginx'
# harus terlihat mariadb di seminar_mariadb-network, nginx di seminar_proxy-network
```

### 2. Buat database & user di MariaDB LMS

```bash
docker exec -it mariadb mariadb -uroot -p
# atau jika root random: docker exec -it mariadb mariadb -umoodle_user -p...
# (gunakan user yang punya privilege CREATE DATABASE / GRANT)
```

```sql
CREATE DATABASE IF NOT EXISTS smkn5app CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
CREATE USER IF NOT EXISTS 'smkn5app'@'%' IDENTIFIED BY 'GANTI_PASSWORD_KUAT';
GRANT ALL PRIVILEGES ON smkn5app.* TO 'smkn5app'@'%';
FLUSH PRIVILEGES;
```

### 3. Siapkan `.env.docker`

```bash
cp .env.docker.example .env.docker
```

Nilai penting untuk VPS + LMS:

```dotenv
APP_ENV=production
APP_DEBUG=false
APP_URL=https://smkn5telkom.sch.id
APP_DOMAIN=smkn5telkom.sch.id
APP_KEY=base64:...   # generate sekali, jangan ubah-ubah

DB_CONNECTION=mysql
DB_HOST=mariadb               # container_name MariaDB stack Seminar
DB_PORT=3306
DB_DATABASE=smkn5app
DB_USERNAME=smkn5app
DB_PASSWORD=GANTI_PASSWORD_KUAT

SEED_DB=true                  # sekali; set false setelah sukses
ADMIN_USERNAME=superadmin
ADMIN_PASSWORD=GANTI_PASSWORD_KUAT
ADMIN_EMAIL=admin@smkn5telkom.sch.id

```

> **Network:** `PROXY_NETWORK` / `MARIADB_NETWORK` di `.env.docker` **tidak** dipakai Compose untuk substitusi (env_file hanya masuk ke container). Nilai yang dipakai adalah default di `docker-compose.lms.yml`: `seminar_proxy-network` dan `seminar_mariadb-network`. Kalau nama network di VPS berbeda, buat file `.env` di root project berisi `PROXY_NETWORK=...` / `MARIADB_NETWORK=...`, atau edit langsung compose.

Buat `APP_KEY` sekali:

```bash
docker run --rm php:7.4-cli php -r "echo 'base64:'.base64_encode(random_bytes(32)).PHP_EOL;"
```

### 4. Jalankan

```bash
# stack Seminar harus sudah up
cd /path/to/seminar && docker compose up -d mariadb nginx

cd /path/to/smkn5app_pro
docker compose -f docker-compose.lms.yml up -d --build
docker compose -f docker-compose.lms.yml logs -f app
```

Entrypoint: buat APP_KEY bila kosong → clear cache → `migrate --force` → seed bila `SEED_DB=true`.

Setelah OK, ubah `SEED_DB=false`.

### 5. Tambahkan vhost di nginx stack Seminar

Nginx LMS yang handle 80/443. Tambahkan config yang proxy ke `smkn5app-web:80` (resolvable karena sama-sama di `seminar_proxy-network`).

Contoh `nginx/conf.d/smkn5app.conf` di project Seminar (sesuaikan path cert):

```nginx
server {
    listen 80;
    server_name smkn5telkom.sch.id app.smkn5telkom.sch.id;
    return 301 https://$host$request_uri;
}

server {
    listen 443 ssl http2;
    server_name smkn5telkom.sch.id app.smkn5telkom.sch.id;

    ssl_certificate     /etc/letsencrypt/live/smkn5telkom.sch.id/fullchain.pem;
    ssl_certificate_key /etc/letsencrypt/live/smkn5telkom.sch.id/privkey.pem;

    client_max_body_size 20M;

    location / {
        proxy_pass http://smkn5app-web:80;
        proxy_set_header Host $host;
        proxy_set_header X-Real-IP $remote_addr;
        proxy_set_header X-Forwarded-For $proxy_add_x_forwarded_for;
        proxy_set_header X-Forwarded-Proto $scheme;
    }
}
```

Reload:

```bash
docker exec <nama-container-nginx-lms> nginx -t
docker exec <nama-container-nginx-lms> nginx -s reload
```

Pastikan DNS `smkn5telkom.sch.id` dan `app.smkn5telkom.sch.id` menunjuk ke IP VPS. Request certbot sesuai setup LMS Anda.

## Operasional

```bash
# mandiri
docker compose ps
docker compose up -d --build
docker compose logs -f app

# LMS mode
docker compose -f docker-compose.lms.yml ps
docker compose -f docker-compose.lms.yml up -d --build
docker compose -f docker-compose.lms.yml logs -f app
```

Data upload ada di volume `smkn5app_storage_data`. Jangan `down -v` kecuali memang ingin hapus upload.

## Catatan

- `.env.docker` jangan di-commit. Ganti semua password default.
- `TrustProxies` diset `*` dan `URL::forceScheme('https')` aktif saat `APP_ENV=production` — penting di belakang nginx LMS.
- `core/` dan `public/lms/` tidak masuk image (`.dockerignore`); Moodle tetap terpisah di stack Seminar.
- `DOCKER_WEB_PORT` hanya berlaku untuk mode mandiri. Mode LMS tidak publish port; akses lewat nginx LMS.