# AGENTS.md — Wykresix (PAW1 Project)

Guidance for AI agents working on **Wykresix**, a mobile-first gym progress tracking web application built for the PAW1 course (group **MBMKF**).

## Project Overview

- **Goal:** Working prototype lab grading.
- **Core concept:** Users log gym metrics/variables (e.g., bench press, squat, deadlift, body weight) with dated observations, visualize progress on interactive charts, set goals & challenges, track streaks, and optionally share reports to social media.
- **Users:**
  - `UŻ-1` — Logged-in user (primary): full CRUD on own variables, observations, goals, challenges, account settings, and exports.
  - `UŻ-2` — Guest (unauthenticated): access only to the public landing page, privacy policy, cookie banner, login, and registration.
  - `UŻ-3` — Admin: not applicable.
- **Current status:** Planning, documentation, wireframes, and clickable Figma prototype are complete. Application source code (Symfony project) has not been initialized in this directory yet.

## Design & Prototype Assets

- **Google Stitch Project:** `Wykresix Gym Tracker Wireframe`
  - Project ID: `12872988815150337993` (`DESIGN_V2`)
  - Design system spec: `DESIGN.md` inside the Stitch project
  - Active canvas nodes: **44** (1 Design System + 22 Mobile + 21 Desktop screens; 43 HTML screens total)
  - Layout: organized in 5 non-overlapping rows (Design System + Mobile Core, Mobile Forms/Modals/Overlays, Desktop Onboarding/Auth, Desktop Core App, Desktop Forms/Modals/Overlays).
- **Figma Clickable Prototype:**
  - URL: `https://www.figma.com/design/ZXMgrrRULCNLwWOJKOUvhC/Wykresix?node-id=0-1`
  - File Key: `ZXMgrrRULCNLwWOJKOUvhC`
  - **Page 1 (`0:1`) — Mobile:** 22 frames, **152** `ON_CLICK` reactions, flow starting point: `Strona główna (Landing + Cookies)` (`14:2`).
  - **Page 2 (`9:34`) — Desktop:** 21 frames, **119** `ON_CLICK` reactions, flow starting point: `Desktop — Strona główna` (`14:2244`).
  - Total: **271** prototype links (`Dissolve` 180ms for `NAVIGATE`, `BACK` for closing/canceling modals).
  - Be mindful of Figma MCP rate limits; prefer batch `use_figma` scripts over per-node calls.

### Screen Inventory (Mobile & Desktop)

- **Public & Auth:** `Strona główna (Landing + Cookies)`, `Strona główna (bez cookies)`, `Logowanie i rejestracja`, `Rejestracja`, `Polityka prywatności`
- **Core App:** `Panel użytkownika (pusty stan)`, `Panel użytkownika (Dashboard)`, `Panel zmiennej (Szczegóły)`, `Wybrany wykres`, `Panel udostępniania` (`Karta z wykresem` + `Tekst podsumowania`), `Ustawienia i konto`
- **Mobile-only view variants:** `Panel użytkownika (Wariant: Siatka)`, `Panel użytkownika (Wariant: Lista)`
- **Desktop-only overlay:** `Desktop — Porównanie zmiennych`
- **Shared Forms & Modals:** `Szybkie dodawanie obserwacji`, `Dodaj / edytuj zmienną`, `Dodaj / edytuj wyzwanie`, `Dodaj / edytuj cel`, `Filtrowanie i sortowanie`, `Panel dostępności`, `Potwierdzenie usunięcia`, `Potwierdzenie usunięcia konta`

## Planned Tech Stack & Architecture

- **Backend:** PHP 8.x, **Symfony**, **Doctrine ORM**
- **Database:** MySQL / MariaDB (or PostgreSQL) with Doctrine migrations & seeders
- **Frontend:** **MPA + JS** recommended (Symfony Twig + Stimulus; Vanilla JS / optional React or Vue; SPA with Next.js allowed only if agreed with instructor)
- **Web server / Runtime:** Nginx / Apache (optionally Docker)
- **Design approach:** **Mobile-first** responsive layout (390px primary gym-logging viewport, 1440px desktop)

## Functional Requirements & Milestones

### M1: Podstawowa strona
- **Public & RODO (`PUB-1`..`PUB-6`):** landing page, privacy policy, cookie consent banner (remember accept/reject), language (`PL`/`EN`), units (metric/imperial), theme (`Jasny`/`Ciemny`/`Systemowy`).
- **Auth (`AUTH-1`..`AUTH-6`):** registration (name, email, password + validation), login, logout, route protection for authenticated resources.

### M2: Wykresy, zmienne i obserwacje
- **Variables (`VAR-1`..`VAR-7`):** list, add, edit, delete (with confirmation), validation, open detail view, search/filter/sort by date and name, streaks.
- **Observations (`OBS-1`..`OBS-6`):** list per variable (date + numeric value), add, **inline edit**, delete, validation, filter & sort by date and value.
- **Filtering & Sorting (`FIL-1`..`FIL-4`):** sort/filter variables and observations by date, name, and value.
- **Charts (`GRPH-1`..`GRPH-2`):** chart of filtered observations with dynamic updates, zoom/pan, and proper multi-variable unit scaling.
- **Goals & Streaks (`GOAL-1`..`GOAL-5`):** add/edit/delete goals per variable, progress & ETA forecast, per-variable streaks.
- **Challenges (WBS rows 66–70):** display, add, edit, delete challenges.

### M3: Udoskonalenia i finalizacja
- **Social Media Export (`EXP-1`..`EXP-2`):** generate report as image card or summary text; share to platforms.
- **Account Management (`MNG-1`..`MNG-6`):** edit name/email (validated), change password (requires current password + matching new password), permanent account deletion (with confirmation, cascading data removal, session termination, redirect to home).
- **Accessibility (`ACC-1`..`ACC-3`):** larger font (`A-`/`A+`), high contrast, disable animations (`Wyłącz animacje`).

## Working Guidelines for Agents

- Do not mix English button labels into Polish screens (e.g., use `Resetuj` / `Resetuj powiększenie` instead of `Reset` / `Reset Zoom`).
- Never commit secrets or `.env` credentials once the Symfony codebase is initialized.
- Keep commits and changes scoped to the active milestone (`M1` → `M2` → `M3`).
