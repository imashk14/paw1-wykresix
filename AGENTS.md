# AGENTS.md — Wykresix (PAW1 Project)

Guidance for AI agents working on **Wykresix**, a mobile-first gym progress tracking web application built for the PAW1 course (group **MBMKF**).

## Project Overview

- **Goal:** Working prototype for lab grading.
- **Core concept:** Users log gym metrics/variables (e.g., bench press, squat, deadlift, body weight) with dated observations, visualize progress on interactive charts, set goals and challenges, track streaks, and optionally share reports to social media.
- **Users:**
  - `UŻ-1` (Logged-in user, primary): full CRUD on own variables, observations, goals, challenges, account settings, and exports.
  - `UŻ-2` (Guest, unauthenticated): access only to the public landing page, privacy policy, cookie banner, login, and registration.
  - `UŻ-3` (Admin): not applicable.
- **Current status:** Planning, documentation, wireframes, and clickable Figma prototype are complete. Symfony 8.2 is initialized in this repository and runs with SQLite via Docker Compose (`php` + `nginx`).

## Tech Stack & Environment

- **Backend:** PHP >=8.4, **Symfony 8.2**, **Doctrine ORM 3.8**, **Doctrine Migrations 4.0**
- **Database:** **SQLite** (`var/data_dev.db` and `var/data_test.db`, ignored by Git). Configured in `.env` as `DATABASE_URL="sqlite:///%kernel.project_dir%/var/data_%kernel.environment%.db"`.
  - Avoid MySQL- or PostgreSQL-specific SQL functions (such as `DATE_FORMAT`) in Doctrine queries. Compute streaks, ETA forecasts, and chart aggregation in standard Doctrine/PHP.
  - For cascading deletes (`MNG-6` account deletion), enable `PRAGMA foreign_keys = ON;` per connection and/or configure Doctrine `cascade: ['remove']` and `orphanRemoval: true`.
- **Frontend:** MPA with **Twig**, **AssetMapper**, **Stimulus**, and **UX Turbo** (no Node.js build step required).
- **Testing:** PHPUnit 13.5 (`WebTestCase` for HTTP tests, `KernelTestCase` for services).
- **Runtime:** Docker Compose (`compose.yaml`) with `php` (PHP 8.4-FPM + Composer + `curl`, `gd`, `intl`, `mbstring`, `openssl`, `pdo_sqlite`, `zip`, `opcache`) and `nginx` (`http://localhost:8080`).
  - `compose.yaml` uses lowercase `:z` SELinux labels so both `php` and `nginx` can access the bind mount on Fedora/Podman.
  - Rootless Podman users keep a gitignored `compose.override.yaml` with `userns_mode: "keep-id:uid=1000,gid=1000"`.
  - Windows teammates should run Docker Desktop with WSL 2 and clone the repo inside WSL 2 (not `/mnt/c/...`).
  - `.gitattributes` enforces LF line endings.
- **Design approach:** Mobile-first responsive layout (390px primary gym-logging viewport, 1440px desktop).

## Running Commands & Checks

Run Symfony and Composer commands inside the `php` container (or natively if using Option B in `README.md`):

- `docker compose exec php composer install`
- `docker compose exec php php bin/console doctrine:migrations:migrate --no-interaction`
- `docker compose exec php php bin/console doctrine:fixtures:load --no-interaction`
- `docker compose exec php php bin/phpunit`
- Shortcuts exist in `Makefile` (`make up`, `make sh`, `make console cmd="..."`, `make migrate`, `make diff`, `make fixtures`, `make cache-clear`).

Useful inspection and lint commands:

- `bin/console debug:autowiring <keyword>`
- `bin/console debug:config <root key>`
- `bin/console debug:router`, `debug:container --env-vars`
- `bin/console lint:container`, `lint:yaml config/`, `lint:twig templates/`

## Symfony 8.2 Conventions

Check `composer.json` and `symfony.lock` before assuming a package is installed.

- Configure each component at its own root key in `config/packages/` (`messenger:`, `cache:`, `mailer:`, `validation:`, etc.), not under `framework:`.
- Read `config/reference.php` instead of guessing bundle options. Do not set options to their default value.
- Prefer PHP attributes over YAML configuration: `#[Route]`, `#[IsGranted]`, `#[AsCommand]`, `#[AsEventListener]`, `#[Autowire]`, `#[Target]`. Services are autowired and autoconfigured.
- Use `#[MapRequestPayload]` and `#[MapQueryString]` on action arguments to deserialize and validate request data.
- Pass all arguments and `--no-interaction` when running `bin/console make:*`.
- `.env` is committed with safe local defaults only. Put secrets and local overrides in `.env.local` (ignored by Git).
- When something fails, check `var/log/dev.log` and `/_profiler` before changing code. There is no need to clear cache in `dev`.
- In tests, use `$client->loginUser($user)` instead of submitting a login form, and `ClockSensitiveTrait::mockTime()` when testing dates/streaks/ETA forecasts.
- Before writing custom infrastructure code, check whether a Symfony component already exists.

## Design & Prototype Assets

- **Finalized Design System (`Sport Editorial — Volt + Orange`):**
  - Local copy: `.stitch/DESIGN.md` (synced with `DESIGN.md` inside the `Wykresix` Stitch project).
  - **Light Mode:** `#FAFAFA` background, `#FFFFFF` surface, `#111113` ink, **Orange `#FF5C1C`** primary, **Volt `#D9FF00`** accent (with `#111113` dark ink), `#DC2626` error/delete only.
  - **Dark Mode:** `#0C0C0E` background, `#151518` / `#1E1E22` surfaces, `#F7F7F8` ink, **Orange `#FF6B2B`** primary, **Volt `#D9FF00`** accent (with `#0C0C0E` dark ink), `#EF4444` error/delete only.
  - **Typography & icons:** `Barlow Condensed` (700/800/800i) for display/headings/hero stat numerals, `Inter` (500/600/700, `tabular-nums`) for UI & metrics, `Material Symbols Outlined` for icons.
  - **Gym-ergonomic sizing:** `72×72px` mobile quick-add `+` FAB, `52×52px` solid filled per-variable card `+` button, `56px+` desktop primary CTA, `48px` minimum height on all other controls (`60px` mobile bottom nav items).
- **Google Stitch Project:** `Wykresix`
  - Project ID: `12872988815150337993` (`DESIGN_V2`)
  - Design system spec: `DESIGN.md` inside the Stitch project (applied across all 43 screens)
  - Active canvas nodes: **44** (1 Design System + 22 Mobile + 21 Desktop screens; 43 HTML screens total)
  - Navigation: `Panel` (`home`) / `Wykresy` (`charts`) / `Ustawienia` (`settings`) consistently across mobile and desktop authenticated views.
- **Figma Clickable Prototype (initial wireframe):**
  - URL: `https://www.figma.com/design/ZXMgrrRULCNLwWOJKOUvhC/Wykresix?node-id=0-1`
  - File Key: `ZXMgrrRULCNLwWOJKOUvhC`
  - **Page 1 (`0:1`) Mobile:** 22 frames, flow starting point: `Strona główna (Landing + Cookies)` (`14:2`).
  - **Page 2 (`9:34`) Desktop:** 21 frames, flow starting point: `Desktop — Strona główna` (`14:2244`).
  - Prefer batch `use_figma` scripts over per-node calls to respect Figma MCP rate limits.

### Screen Inventory (Mobile & Desktop)

- **Public & Auth:** `Strona główna (Landing + Cookies)`, `Strona główna (bez cookies)`, `Logowanie i rejestracja`, `Rejestracja`, `Polityka prywatności`
- **Core App:** `Panel użytkownika (pusty stan)`, `Panel użytkownika (Dashboard)`, `Panel zmiennej (Szczegóły)`, `Wybrany wykres`, `Panel udostępniania` (`Karta z wykresem` + `Tekst podsumowania`), `Ustawienia i konto`
- **Mobile-only view variants:** `Panel użytkownika (Wariant: Siatka)`, `Panel użytkownika (Wariant: Lista)`
- **Desktop-only overlay:** `Desktop — Porównanie zmiennych`
- **Shared Forms & Modals:** `Szybkie dodawanie obserwacji`, `Dodaj / edytuj zmienną`, `Dodaj / edytuj wyzwanie`, `Dodaj / edytuj cel`, `Filtrowanie i sortowanie`, `Panel dostępności`, `Potwierdzenie usunięcia`, `Potwierdzenie usunięcia konta`

## Functional Requirements & Milestones

### M1: Podstawowa strona
- **Public & RODO (`PUB-1`..`PUB-6`):** landing page, privacy policy, cookie consent banner (remember accept/reject), language (`PL`/`EN`), units (metric/imperial), theme (`Jasny`/`Ciemny`/`Systemowy`).
- **Auth (`AUTH-1`..`AUTH-6`):** registration (name, email, password + validation), login, logout, route protection for authenticated resources.

### M2: Wykresy, zmienne i obserwacje
- **Variables (`VAR-1`..`VAR-7`):** list, add, edit, delete (with confirmation), validation, open detail view, search/filter/sort by date and name, streaks.
- **Observations (`OBS-1`..`OBS-6`):** list per variable (date + numeric value), add, **inline edit**, delete, validation, filter and sort by date and value.
- **Filtering & Sorting (`FIL-1`..`FIL-4`):** sort/filter variables and observations by date, name, and value.
- **Charts (`GRPH-1`..`GRPH-2`):** chart of filtered observations with dynamic updates, zoom/pan, and proper multi-variable unit scaling.
- **Goals & Streaks (`GOAL-1`..`GOAL-5`):** add/edit/delete goals per variable, progress and ETA forecast, per-variable streaks.
- **Challenges (WBS rows 66-70):** display, add, edit, delete challenges.

### M3: Udoskonalenia i finalizacja
- **Social Media Export (`EXP-1`..`EXP-2`):** generate report as image card or summary text; share to platforms.
- **Account Management (`MNG-1`..`MNG-6`):** edit name/email (validated), change password (requires current password + matching new password), permanent account deletion (with confirmation, cascading data removal, session termination, redirect to home).
- **Accessibility (`ACC-1`..`ACC-3`):** larger font (`A-`/`A+`), high contrast, disable animations (`Wyłącz animacje`).

## Working Guidelines

- Keep changes scoped to the active milestone (`M1` -> `M2` -> `M3`) with no unrelated renames or refactors.
- Do not mix English button labels into Polish screens (use `Resetuj` / `Resetuj powiększenie` instead of `Reset` / `Reset Zoom`).
- Never commit secrets or `.env.local`.
- Write plain, factual comments, commit messages, and docs. Comment only non-obvious reasons or constraints.
- Reproduce a bug with a failing test before fixing it.
