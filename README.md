# Wykresix

Aplikacja webowa mobile-first do śledzenia postępów na siłowni (PAW1, grupa **MBMKF**).

## Środowisko deweloperskie (SQLite + Docker Compose)

Stos Compose uruchamia dwa lekkie kontenery:
- **`php`**: PHP 8.4-FPM z Composerem oraz wymaganymi rozszerzeniami Symfony (`curl`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_sqlite`, `zip`, `opcache`)
- **`nginx`**: serwer WWW dostępny pod adresem `http://localhost:8080`

Baza danych to **SQLite** (`var/data_dev.db`, `var/data_test.db`, ignorowane przez Git), dlatego nie jest potrzebny osobny kontener bazy danych.

### Opcja A: Docker Compose (zalecane dla spójności Linux/Windows)

- **Linux:** Docker Engine + wtyczka Docker Compose (`docker compose`).
  - *Fedora / Podman:* jeśli używasz Podmana zamiast Dockera, zainstaluj `podman-docker` oraz `podman-compose`. W trybie rootless utwórz lokalny plik `compose.override.yaml` (ignorowany przez Git):
    ```yaml
    services:
      php:
        userns_mode: "keep-id:uid=1000,gid=1000"
    ```
- **Windows:** zainstaluj **Docker Desktop** z backendem **WSL 2**.
  Sklonuj repozytorium **wewnątrz WSL 2** (np. `~/projects/paw1-wykresix`), **nie** w `C:\...` (`/mnt/c/...`), ponieważ operacje na plikach zamontowanych z `/mnt/c/` są bardzo wolne.

1. Uruchom środowisko:
   ```bash
   docker compose up -d --build
   ```

2. Zainstaluj zależności i uruchom polecenia wewnątrz kontenera `php`:
   ```bash
   docker compose exec php composer install
   docker compose exec php php bin/console doctrine:migrations:migrate
   docker compose exec php php bin/console doctrine:fixtures:load
   ```

   Lub przez `make`:
   ```bash
   make up
   make sh
   make migrate
   make fixtures
   ```

Aplikacja jest dostępna pod adresem `http://localhost:8080`.

### Opcja B: Natywne PHP (bez Dockera)

Ponieważ projekt używa SQLite, można go uruchomić lokalnie z samym PHP 8.4+ i Composerem. W `php.ini` muszą być włączone rozszerzenia:

```ini
extension=curl
extension=gd
extension=intl
extension=mbstring
extension=openssl
extension=pdo_sqlite
```

Następnie uruchom:
```bash
composer install
php bin/console doctrine:migrations:migrate
php bin/console doctrine:fixtures:load
php -S 127.0.0.1:8000 -t public
```
*(lub `symfony serve`, jeśli masz zainstalowane Symfony CLI.)*

### Uwagi dotyczące pracy między systemami i SQLite

- `.gitattributes` wymusza znaki końca linii **LF** w kodzie, szablonach i konfiguracji Dockera, aby CRLF z Windowsa nie psuł skryptów w kontenerach linuksowych.
- Plik `.env` zawiera wyłącznie bezpieczne wartości domyślne dla środowiska lokalnego (w tym `DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"`). Sekrety i lokalne nadpisania umieszczaj w `.env.local` (ignorowany przez Git).
- **Kaskadowe usuwanie (`MNG-6`):** SQLite wymaga włączenia `PRAGMA foreign_keys = ON;` dla każdego połączenia (oraz/lub konfiguracji Doctrine `cascade: ['remove']` / `orphanRemoval: true`), aby usuwanie konta poprawnie usuwało powiązane dane.
