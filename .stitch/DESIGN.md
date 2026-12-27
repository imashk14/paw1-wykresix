---
name: "Wykresix — Sport Editorial (Volt + Orange)"
description: "Finalized high-energy Sport Editorial design system for Wykresix, a mobile-first Polish gym progress tracking web application."
---

## Overview

Wykresix uses a bold **Sport Editorial** visual language inspired by Nike Run Club and track-and-field poster typography: oversized condensed/italic stat numerals, generous breathing room, crisp thin progress bars, and punchy **Volt (`#D9FF00`) + Orange (`#FF5C1C` / `#FF6B2B`)** energy accents against stark neutral off-white (Light Mode) or true black / dark charcoal gray (Dark Mode) surfaces.

## Colors

Dark Mode strictly uses **neutral true black and dark charcoal gray** backgrounds (no green tint, no harsh white offset shadows). Error red is reserved exclusively for destructive actions (delete confirmations) and validation errors.

```yaml
colors:
  light:
    primary: "#FF5C1C"
    on-primary: "#111113"
    accent-volt: "#D9FF00"
    on-accent-volt: "#111113"
    background: "#FAFAFA"
    surface: "#FFFFFF"
    surface-container: "#F1F2F4"
    on-surface: "#111113"
    on-surface-variant: "#52525B"
    outline: "#D4D4D8"
    outline-variant: "#E4E4E7"
    error: "#DC2626"
    error-container: "#FEE2E2"
    on-error-container: "#991B1B"
  dark:
    primary: "#FF6B2B"
    on-primary: "#111113"
    accent-volt: "#D9FF00"
    on-accent-volt: "#0C0C0E"
    background: "#0C0C0E"
    surface: "#151518"
    surface-container: "#1E1E22"
    surface-container-high: "#222228"
    on-surface: "#F7F7F8"
    on-surface-variant: "#A1A1AA"
    outline: "#2A2A30"
    outline-variant: "#27272C"
    error: "#EF4444"
    error-container: "#7F1D1D"
    on-error-container: "#FEE2E2"
```

## Typography

- **Display / Headings / Hero Stat Numerals:** `Barlow Condensed` (700, 800, 800 italic) — bold, condensed, energetic numerals (`85 KG`, `110 KG`, `140 KG`, `82,4 KG`, `12 DNI`).
- **Body / UI Controls / Labels:** `Inter` (500, 600, 700) with `tabular-nums` for weights, percentages, and dates.
- **Icons:** `Material Symbols Outlined`.

## Gym-Ergonomic Sizing

- **Primary quick-add `+` FAB (Mobile):** `72px × 72px` (`w-[72px] h-[72px]`), positioned bottom-right above the bottom navigation bar with safe bottom padding so it never overlaps the last card.
- **Per-variable card quick-add `+` button:** `52px × 52px` (`w-[52px] h-[52px]`) solid filled button.
- **Desktop primary CTA (`+ Szybka obserwacja`):** `56px+` height.
- **All other interactive controls** (buttons, search, filter/sort chips, bottom nav): minimum `48px` height (`min-h-[48px]`).

## Motion & Accessibility

- Crisp, fast transitions (`100–180ms` ease-out); must respect the user's **`Wyłącz animacje`** toggle (WBS row 87 / `ACC-3`).
- High contrast: always use dark ink (`#111113` / `#0C0C0E`) on Volt (`#D9FF00`) and bright Orange surfaces.
- Font-size scaling (`A-` / `A+`) and High Contrast mode must be supported alongside Light/Dark/System themes.

## Voice & Content Strategy

- Natural, concise **Polish** UI copy in sentence case with verb-first CTAs (`Zaloguj się`, `Dodaj zmienną`, `Zapisz zmiany`, `Resetuj powiększenie`).
- No English button labels on Polish screens.
- Lowercase Polish month names in sentences (`100 kg na ławce w grudniu`).
- Polish decimal and date formats (`82,4 kg`, `18.12.2026`, `85%`).
