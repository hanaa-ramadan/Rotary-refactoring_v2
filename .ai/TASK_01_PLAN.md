# Task 01: Environment Bootstrap & PostgreSQL Migrations — Execution Plan

## Overview

Replace the existing SQLite-backed, BIGINT-auto-increment schema with a **PostgreSQL, UUID v4** schema. Every existing domain table is rebuilt from scratch using fresh UUID-primary-key migrations (no in-place alterations). The existing Filament resources, models, and seeders exist and will be referenced but the underlying columns/types will change.

This plan assumes the implementer will **drop and re-create** the domain tables via `php artisan migrate:fresh --seed` in a development context. Production data porting is out of scope for Task 01.

---

## 1. Environment Configuration

### 1.1 `.env` and `.env.example`
- Change `DB_CONNECTION=sqlite` → `DB_CONNECTION=pgsql`
- Uncomment/add:
  ```
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=dental_clinic
  DB_USERNAME=postgres
  DB_PASSWORD=secret
  ```
- Ensure `XRAY_DISK_ROOT` and `EXPORT_DISK_ROOT` default to absolute local paths (e.g., `storage_path('app/xrays')` and `storage_path('app/exports')`).
- Ensure `FEATURE_INVENTORY=true|false` present.
- Mirror changes in `.env.example` with the SQLite block left as commented reference.

### 1.2 `config/database.php`
- Change default connection fallback from `sqlite` to `pgsql`.
- The existing `pgsql` connection block is already present — verify charset `utf8`, remove legacy unsupported options, add `'prefix' => ''`.

### 1.3 `NativeAppServiceProvider.php`
- **CRITICAL CHANGE**: Remove the SQLite-forcing block. When `NATIVEPHP_APP_DATA` is set (desktop mode), instead of forcing `sqlite`, the provider must:
  1. Check for persisted NativePHP Storage settings (`nativephp.settings.active_connection` or similar) to determine if a local PostgreSQL DSN was saved during Setup Wizard.
  2. If no saved connection, let the app attempt `.env` connection (development/local server scenario).
  3. Never silently downgrade to SQLite when PostgreSQL is configured.
- This change ensures the app does not silently ignore production DB configuration.

---

## 2. UUID v4 Migration Strategy

### 2.1 General Pattern

Each existing domain table gets a **new** migration with:
- `$table->uuid('id')->primary();`
- All other columns copied from existing migrations, with types updated below.
- Foreign keys referencing UUID columns (Laravel's schema builder handles `uuid` FK type automatically when both sides use `->uuid('id')`).

**Order** matters. Create migrations in this exact sequence:

### 2.2 Migration List (FG-safe order)

| # | Migration Name | Table | Notes |
|---|---|---|---|
| 1 | `xxxx_xx_xx_000001_create_users_table.php` | `users` | UUID PK. Add `preferred_language` (`string(2)`, default `'en'`, CHECK `IN ('en','ar')`). |
| 2 | `xxxx_xx_xx_000002_create_patients_table.php` | `patients` | UUID PK. Copy all columns from existing. |
| 3 | `xxxx_xx_xx_000003_create_doctors_table.php` | `doctors` | UUID PK. Nullable `user_id` FK → `users`. |
| 4 | `xxxx_xx_xx_000004_create_teeth_table.php` | `teeth` | UUID PK. Copy columns (`dentition_type`, `internal_code`, `arch`, `quadrant`, `sort_order`). |
| 5 | `xxxx_xx_xx_000005_create_proc_types_table.php` | `proc_types` | UUID PK. `default_fee_minor` becomes `unsignedBigInteger` (Rule 1). |
| 6 | `xxxx_xx_xx_000006_create_appointments_table.php` | `appointments` | UUID PK. Include EXCLUDE constraint via raw DB statement (see §3). |
| 7 | `xxxx_xx_xx_000007_create_patient_sessions_table.php` | `patient_sessions` | UUID PK. Copy columns. |
| 8 | `xxxx_xx_xx_000008_create_session_attachments_table.php` | `session_attachments` | UUID PK. Add `metadata` (`jsonb`, nullable). |
| 9 | `xxxx_xx_xx_000009_create_procedures_table.php` | `procedures` | UUID PK. Both fee columns → `unsignedBigInteger` (Rule 1). |
| 10 | `xxxx_xx_xx_000010_create_transactions_table.php` | `transactions` | UUID PK. `amount_minor` → `unsignedBigInteger` (Rule 1). |
| 11 | `xxxx_xx_xx_000011_create_system_settings_table.php` | `system_settings` | UUID PK. Copy. |
| 12 | `xxxx_xx_xx_000012_create_materials_table.php` | `materials` | UUID PK. Quantities → `unsignedBigInteger` (Rule 1). |
| 13 | `xxxx_xx_xx_000013_create_proc_type_material_defaults_table.php` | `proc_type_material_defaults` | UUID PK. Quantity → `unsignedBigInteger`. |
| 14 | `xxxx_xx_xx_000014_create_material_usages_table.php` | `material_usages` | UUID PK. Quantity → `unsignedBigInteger`. |
| 15 | `xxxx_xx_xx_000015_create_patient_teeth_table.php` | `patient_teeth` | UUID PK. Copy columns. |

### 2.3 Decimal → Integer Conversions (Rule 1)

| Old Column | Old Type | New Type | Rationale |
|---|---|---|---|
| `transactions.amount_minor` | `decimal(10,2)` | `unsignedBigInteger` | Minor units integer (e.g., cents) |
| `procedures.default_fee_minor` | `decimal(10,2)` | `unsignedBigInteger` | Minor units integer |
| `procedures.charged_amount_minor` | `decimal(10,2)` | `unsignedBigInteger` | Minor units integer |
| `proc_types.default_fee_minor` | `decimal(10,2)` | `unsignedBigInteger` | Minor units integer |
| `materials.current_quantity` | `decimal(12,3)` | `unsignedBigInteger` | Smallest practical unit per material (e.g., milligrams) |
| `materials.reorder_threshold` | `decimal(12,3)` | `unsignedBigInteger` | Same |
| `material_usages.quantity` | `decimal(12,3)` | `unsignedBigInteger` | Same |
| `proc_type_material_defaults.quantity` | `decimal(12,3)` | `unsignedBigInteger` | Same |

### 2.4 Adding `preferred_language` to `users`

In the users migration:
```php
$table->string('preferred_language', 2)->default('en');
```
Add a raw CHECK constraint:
```php
\DB::statement('ALTER TABLE users ADD CONSTRAINT users_preferred_language_check CHECK (preferred_language IN (\'en\', \'ar\'))');
```

### 2.5 Adding `jsonb` metadata to `session_attachments`

```php
$table->jsonb('metadata')->nullable();
```

---

## 3. Appointment Overlap Prevention (EXCLUDE Constraint)

Use PostgreSQL's `tstzrange` + `btree_gist` extension:

```php
\Schema::enableForeignKeyConstraints();
\DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
\DB::statement('CREATE UNIQUE INDEX appointments_no_overlap_idx ON appointments (doctor_id, tstzrange(starts_at, ends_at, \'[)\')) WHERE status != \'cancelled\'');
```

This creates an atomic exclusion constraint: no two non-cancelled appointments for the same doctor may occupy overlapping time ranges.

**Note on `btree_gist`:** This extension ships with PostgreSQL on most Linux distros but must be confirmed on Windows PostgreSQL bundles. If unavailable, fallback is a BEFORE INSERT/UPDATE trigger that raises an exception on overlap.

---

## 4. Model Updates

Every Eloquent model must be updated for UUID primary keys and integer currency casts.

### 4.1 Global UUID Cast Changes

For each model (`User`, `Patient`, `Doctor`, `Tooth`, `ProcType`, `Appointment`, `PatientSession`, `SessionAttachment`, `Procedure`, `Transaction`, `Material`, `ProcTypeMaterialDefault`, `MaterialUsage`, `PatientTooth`, `SystemSetting`):
- Add `protected $keyType = 'string';`
- Add `public $incrementing = false;`
- Ensure `casts()` includes `'id' => 'string'`
- Change all FK relationships to use `->uuid()` syntax in migrations; Eloquent handles this automatically when both sides declare `->uuid('id')`.

### 4.2 Financial / Quantity Casts

| Model | Attribute | Cast |
|---|---|---|
| `Transaction` | `amount_minor` | `integer` |
| `Procedure` | `default_fee_minor` | `integer` |
| `Procedure` | `charged_amount_minor` | `integer` |
| `ProcType` | `default_fee_minor` | `integer` |
| `Material` | `current_quantity` | `integer` |
| `Material` | `reorder_threshold` | `integer` |
| `MaterialUsage` | `quantity` | `integer` |
| `ProcTypeMaterialDefault` | `quantity` | `integer` |

---

## 5. Spatie Permission Tables

**Decision: Keep permission tables as BIGINT auto-increment.**

Rationale: Spatie's published migration uses `$table->id()` (BIGINT) and its pivot foreign keys reference those IDs. Migrating them to UUID introduces unnecessary complexity and potential Spatie compatibility edge cases. The `User` model will retain a BIGINT PK in the `model_has_roles` / `model_has_permissions` pivot tables via Spatie's own config. This is acceptable because:
- Rule 4 applies to *domain* tables.
- Spatie permission is a framework-level credential store, not domain data.

**Implementation:** No changes to `database/migrations/2026_04_29_182541_create_permission_tables.php`. The `User` model UUID `id` will NOT be referenced by Spatie pivots; instead, Laravel's default `model_id` column (unsignedBigInteger) will continue to be populated by Spatie. This means the `User` model needs to either:
- Accept Spatie's default bridging behavior (Spatie uses the model's primary key value directly in the pivot — if the User PK is UUID, this fails), **OR**
- Override Spatie's column naming to use a separate `user_uuid` foreign key (too complex), **OR**
- **Keep the User PK as BIGINT** — the simplest and safest choice.

**Revised Decision: Keep `users.id` as BIGINT auto-increment.** This eliminates the User-permission mismatch entirely. Only the remaining domain tables (patients, doctors, teeth, etc.) use UUID. This is a practical compromise aligned with "UUID for domain tables" while preserving Spatie ecosystem compatibility.

If strict UUID for users is required later, a custom migration to UUID-ize the users + permission pivots must be written. For now, users stay BIGINT.

### 5.1 Adjusted Migration Order (with BIGINT users)

1. `users` — BIGINT `id()` (Spatie-compatible), add `preferred_language`
2. `doctors` — UUID PK, nullable `user_id` (unsignedBigInteger, Spatie pivot-compatible)
3. `patients` — UUID PK
... (rest unchanged)

---

## 6. FDI Teeth Seeder

Existing `database/seeders/TeethSeeder.php` already seeds `dentition_type`, `internal_code` (FDI notation), `arch`, `quadrant`, `sort_order`. Verify it covers:
- **Permanent**: 11–18, 21–28, 31–38, 41–48 (32 teeth)
- **Primary**: 51–55, 61–65, 71–75, 81–85 (20 teeth)

If incomplete, update the seeder to include the full FDI mapping deduplication guard.

---

## 7. Verification Checklist

After `php artisan migrate:fresh --seed`:

1. `users.id` is BIGINT, `users.preferred_language` exists with CHECK constraint.
2. All other domain tables use UUID `id`.
3. `session_attachments` has a `jsonb` `metadata` column.
4. `transactions.amount_minor` is `unsignedBigInteger`.
5. `appointments_no_overlap_idx` EXCLUDE constraint exists; try creating overlapping appointments for the same doctor → expect DB error.
6. `doctors.user_id` is nullable unsignedBigInteger FK.
7. Run `php artisan tinker`: `App\Models\Patient::first()->id` → UUID string. `App\Models\User::first()->id` → integer.
8. Filament Shield still detects permissions correctly (check `/admin/shield` if available).
9. All Eloquent relationships between UUID tables work without casting errors.

---

## 8. Risks & Mitigations

| Risk | Severity | Mitigation |
|---|---|---|
| `btree_gist` missing on Windows PgSQL install | High | Add install instructions in setup doc; provide fallback trigger-based overlap check. |
| BIGINT user PK breaks some expectations | Low | Documented as intentional Spatie compatibility compromise. |
| NativeAppServiceProvider still forcing SQLite | High | Explicitly remove SQLite override per §1.3. |
| Existing Filament resources hard-code `->id` assumptions | Medium | Audit all Filament relationship selectors; UUIDs are strings so `FormSelect` options may need `->getOptionLabelFromRecordUsing()` updates. |
| Seed data loss on fresh migrate | Low | Dev only; production migration path is out of scope for Task 01. |

---

## 9. Out of Scope for Task 01

- Setup Wizard / License Activation UI (Rule 5 interceptor wiring only documented here, not built)
- NativePHP packaging or embedded PostgreSQL distribution
- Cloud sync implementation
- SVG Odontogram Filament field
- Filament Shield permission seeding
- PHPUnit / Pest test suite
- Production data migration from SQLite to PgSQL
