# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Application Overview

**SIMETRISS TRANS** — A Hospital Information Management System (SIMRS) for blood bank/transfusion services, built for RSUP Dr. Sardjito (Yogyakarta, Indonesia) under the Ministry of Health (Kemenkes RI).

- **Framework**: CodeIgniter 3.x with HMVC (Hierarchical MVC) extension
- **Language**: PHP 5.2+ compatible
- **Database**: PostgreSQL
- **Frontend**: jQuery + Bootstrap (legacy, no build step)
- **Web Server**: Apache with mod_rewrite

## Running the Application

Serve via Apache from the web root (already at `/Library/WebServer/Documents/simuptd/`). Access at:
```
http://localhost/simuptd/
```

The app requires PostgreSQL at `172.16.19.39`, database `SIM_UPTD_DEV`. Configure in [application/config/database.php](application/config/database.php).

Environment is set to `development` in [index.php](index.php) (line ~105).

Enable profiler by appending `?profiling=1` to any URL.

Session files stored in `application/sessions/` (must be writable). Run `cleanup_sessions.sh` to prune stale sessions (intended for cron).

## Architecture

### HMVC Module Structure

All feature code lives in `application/modules/`. Each module follows the standard CodeIgniter MVC pattern:

```
application/modules/<module>/
├── controllers/
├── models/
└── views/
```

Key modules:
- `main/` — Login, dashboard, authorization
- `administrasi/` — Queues and institutional data
- `registrasi/` — Patient registration and scheduling
- `pelayanan/` — Service delivery and patient care
- `api/` — REST API endpoints for external integration
- `sdm/` — Human resources
- `uptd/` — Work unit (UPTD) management
- `master/` — Master data management
- `sys/` — System administration

URL pattern: `http://host/simuptd/index.php/[module]/[controller]/[method]`

Default route → `main/login` (configured in [application/config/routes.php](application/config/routes.php)).

### Core Extensions

All custom CodeIgniter overrides are in `application/core/`:

- **MY_Controller** (1,708 lines) — Base for all controllers. Handles session auth checks, permission/privilege loading (`modul_privileges`), common model loading, and request routing. Every controller that requires authentication extends this.
- **MY_Model** — Base model with shared DB patterns.
- **MY_Router** — Enables HMVC module routing.
- **MY_Loader** — Extends resource loading for HMVC.

Read `MY_Controller` before modifying any authentication or permission logic.

### Authentication & Sessions

- Session-based auth; key session vars: `userid`, `username`, `usergroupid`
- Permission check per module/action: `modul_privileges` (add, edit, delete, view)
- Keycloak OIDC integration configured in [application/config/keycloak.php](application/config/keycloak.php)
- OTP (TOTP) support available; configured via `LOGIN_OTP_TIPE` constant
- CSRF protection enabled **only** for login/OTP pages

### Database

Multiple PostgreSQL connection aliases defined in `database.php`:

| Alias | Schema/Purpose |
|-------|---------------|
| `postgre` | Primary (default) |
| `uptd` | Work unit data |
| `rekam_medik` | Medical records |
| `farmasi` | Pharmacy |
| `pelayanan` | Services |
| `sdm` | Human resources |
| `pembayaran` | Payments |
| `gizi`, `homecare`, `penunjang` | Additional services |

Database migrations are **disabled** (`migration_enabled = FALSE`). Schema is managed externally; do not rely on CI migrations.

### Key Configuration Files

| File | Purpose |
|------|---------|
| [application/config/config.php](application/config/config.php) | Base URL, encryption, sessions, API credentials |
| [application/config/database.php](application/config/database.php) | PostgreSQL connections |
| [application/config/constants.php](application/config/constants.php) | App-wide constants (`APP_NAME`, `RS_NAMA`, etc.) |
| [application/config/autoload.php](application/config/autoload.php) | Auto-loaded libraries, helpers, models |
| [application/config/routes.php](application/config/routes.php) | Custom route aliases (APM kiosks, antrian, etc.) |
| [application/config/rest.php](application/config/rest.php) | REST API settings |

### Third-Party Libraries (application/libraries/)

Notable libraries used throughout the codebase:
- **TCPDF** — PDF generation for reports and documents
- **PHPExcel / PHPWord** — Excel/Word export
- **php-jwt** — JWT token handling
- **REST_Controller** — REST API base class
- **QR Code** — QR code generation
- **EscPos** — Thermal printer (receipts)
- **Digisign** — Digital signatures
- **BigBlueButton** (vendor/) — Video conferencing

### Frontend

No build process. Static assets in `assets/` are pre-compiled. The codebase uses:
- jQuery (primary DOM/AJAX)
- Bootstrap (layout/components)
- Select2 (dropdowns)
- DataTables (tabular data)
- HandsonTable (spreadsheet views)
- Service Worker (`sw-simrs.js`) for offline caching

## Important Notes

- **XSS filtering is globally disabled** (`$config['global_xss_filtering'] = FALSE`) — be careful when outputting user data in views.
- Credentials (DB password, encryption key, JWT key, API credentials) are hardcoded in `config.php`. Env var fallbacks exist (`getenv()`), but defaults are plain text.
- The app targets PHP 5.2+ compatibility; avoid modern PHP syntax (e.g., short closures, typed properties, nullsafe operator) when editing existing modules.
- Indonesian language is used throughout comments, variable names, and UI strings.
