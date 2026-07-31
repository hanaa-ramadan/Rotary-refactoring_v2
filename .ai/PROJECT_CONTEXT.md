# PROJECT_CONTEXT.md

## 1. Domain
Dental Clinic Management System tailored for the Middle East (Syria/Egypt). The application digitizes patient management, clinical sessions, financial ledgers, and inventory for dental practices operating in environments with unreliable connectivity.

## 2. Tech Stack
- **Backend**: Laravel 12 (PHP 8.2+)
- **Admin Panel**: Filament v4 (Panel Provider architecture)
- **Desktop Runtime**: NativePHP (Windows executable target)
- **Database**: SQLite (WAL mode enabled, UUID primary keys for domain tables)
- **Frontend**: Tailwind CSS + Alpine.js
- **Authorization**: Spatie Laravel-Permission + Filament Shield

## 3. Deployment & Activation Model
- Downloaded via an official website distribution channel.
- **Strictly Offline-First.** Online connectivity is required EXACTLY ONCE during the first-run installation and license activation.
- After successful activation, the license is bound to the device's hardware UUID and the app severs all external web dependencies until the user opts into cloud sync (premium).

## 4. Licensing
- Lifetime, one-time purchase.
- Generated from a central cloud dashboard.
- Locked permanently to a single device (identified by hardware UUID at time of first activation).

## 5. Monetization & Backups
- **Free (built-in)**: Local/offline database and file backups (e.g., automated export to USB or local directory).
- **Premium (paid)**: Cloud synchronization/backup — only utilized when the user explicitly enables and pays for it.

## 6. Localization
- Bilingual UI: Arabic (ar) and English (en).
- Configurable per user profile (stored in DB).
- Filament panel must respect the active user's locale.

## 7. Hardware
- No direct hardware integration (e.g., external X-Ray sensors, intraoral cameras) is required.
- Files (X-rays, attachments) are stored to local disk and referenced by metadata.

## 8. Core Modules
- **Canonical Tooth Catalog**: FDI notation as the default dental numbering system for the region.
- **Smart PatientSessions**: Before/After clinical notes, local file metadata via JSON.
- **Interactive SVG Odontogram**: Custom Filament field tightly linked to the database tooth catalog.
- **Immutable Double-Entry Ledger**: Financial transactions that cannot be edited; corrections require reversal entries.
- **Feature-Flagged Inventory**: Dynamically gated via `config('app.features.inventory')`.

## 9. Relevant Source Files
- `config/database.php`
- `config/app.php` (feature flags, locale defaults)
- `app/Providers/AppServiceProvider.php` (WAL enforcement, first-run interceptor TBD)
- `app/Providers/NativeAppServiceProvider.php` (NativePHP runtime storage paths)
- `config/nativephp.php`
- `.env` / `.env.example`
- `database/migrations/` (UUID domain tables, BIGINT Spatie/ Laravel tables)
