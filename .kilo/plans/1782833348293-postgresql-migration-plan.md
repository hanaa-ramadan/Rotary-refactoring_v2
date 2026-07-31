# PostgreSQL Migration & Environment Bootstrap — Implementation Plan

## Context

The Rotary Dental project is a **Laravel 12 + Filament v4 + NativePHP** desktop application targeting Windows. It already has:
- Dental domain models, migrations, Filament resources/pages, and seeders
- Spatie Laravel-Permission + Filament Shield integrated  
- `config('app.features.inventory')` feature flag already wired in `AppServiceProvider` and `config/app.php:52`
- Language switcher route at `/language/{locale}` (en/ar)
- NativePHP desktop config in `config/nativephp.php` and `NativeAppServiceProvider`
- X-Ray and export filesystem disks configured

**Current DB driver is SQLite. All domain migrations use `$table->id()` (BIGINT auto-increment).** Task 01 requires switching to PostgreSQL with UUID v4 primary keys per PROJECT_RULES.md Rule 4.

---

## Task 01 Scope Checklist

### 1. Environment Configuration

**Files to modify:**
- `.env` — switch `DB_CONNECTION=sqlite` → `DB_CONNECTION=pgsql`; uncomment/add `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`; add `XRAY_DISK_ROOT` and `EXPORT_DISK_ROOT` paths
- `.env.example` — same changes, keeping commented SQLite block for reference
- `config/database.php:10` — change default connection from `sqlite` to `pgsql` (via env)
- `config/database.php:62` — pgsql connection already exists; verify charset `utf8` is appropriate (consider `utf8mb4` if any emoji/unicode edge cases)

### 2. UUID v4 Primary Key Migration Strategy

**Decision: Fresh UUID migrations, not alterations.**

All 12 domain tables must use `uuid` (UUID v4) as PK. Altering BIGINT PKs to UUIDs in-place on a production data store is destructive. Since this is an early-stage project, the cleanest path is **new UUID-based migrations with renames**.

**Step-by-step:**
1. For each existing table, create a new migration that:
   - Creates a new table with `uuid` PK (`$table->uuid('id')->primary()`)
   - Copies all column definitions (converting data types as needed)
   - `Schema::disableForeignKeyConstraints()` / `enableForeignKeyConstraints()` for the batch
   - `DB::statement('SET session_replication_role = replica')` during copy to skip FK checks
2. Drop old tables (`Schema::dropIfExists`)
3. Migrations must run in strict FK dependency order: users → doctors → patients → teeth → proc_types → patient_sessions → session_attachments → procedures → appointments → transactions → system_settings → materials → material_usages → proc_type_material_defaults
4. Update all Eloquent models: change `$primaryKey = 'id'` stays but add `$keyType = 'string'` and `$incrementing = false`; cast `id` to `string`

**Specific column conversions required by rules:**
- `transactions.amount_minor`: `decimal(10,2)` → `unsignedBigInteger` (Rule 1)
- `procedures.default_fee_minor`: `decimal(10,2)` → `unsignedBigInteger`
- `procedures.charged_amount_minor`: `decimal(10,2)` → `unsignedBigInteger`
- `materials.current_quantity`: `decimal(12,3)` → `unsignedBigInteger`
- `materials.reorder_threshold`: `decimal(12,3)` → `unsignedBigInteger`
- `material_usages.quantity`: `decimal(12,3)` → `unsignedBigInteger`
- `proc_type_material_defaults.quantity`: `decimal(12,3)` → `unsignedBigInteger`

**Column additions:**
- `users.preferred_language` — `string(2)` with `CHECK (preferred_language IN ('en', 'ar'))` — referenced-language column required per PROJECT_RULES.md Rule 3 "configurable per user profile". **This is new — existing `0001_01_01_000000_create_users_table.php` doesn't have it.** Create a migration `add_preferred_language_to_users_table.php` that adds it with default `'en'`.
- `session_attachments.metadata` — `jsonb` nullable column (Rule 2: "Only metadata (utilizing Postgres `jsonb`) is saved in the database")

### 3. Appointment Overlap Prevention Constraint (Rule 4)

PostgreSQL `EXCLUDE` constraint using `gist` is the canonical approach:

```sql
CREATE UNIQUE INDEX appointments_no_overlap 
ON appointments (doctor_id, tstzrange(starts_at, ends_at, '[)'))
WHERE status != 'cancelled';
```

This prevents any two active appointments for the same doctor from occupying the same time range. Requires the `btree_gist` extension to be installed.

**Implementation:** In the appointments table migration, add:
```php
$table->uuid('id')->primary();
// ... other columns ...
\Schema::enableForeignKeyConstraints();
\DB::statement('CREATE EXTENSION IF NOT EXISTS btree_gist');
\DB::statement('CREATE UNIQUE INDEX appointments_no_overlap ON appointments (doctor_id, tstzrange(starts_at, ends_at, \'[)\')) WHERE status != \'cancelled\'');
```

### 4. Filament v4 & Spatie Shield Integration Verification

- `config/permission.php` already exists — verify `column_names.model_morph_key` is `model_id` (matching UUID `id`)
- Verify `FilamentPanelProvider` exists with Shield integration
- Update `config/nativephp.php:storage.database` from `database.sqlite` to appropriate path (since we're moving to PostgreSQL, this may need to be removed or adjusted for the local PostgreSQL socket)

### 5. FDI Teeth Seeder

The existing `TeethSeeder.php` seeds `dentition_type`, `internal_code`, `arch`, `quadrant`, `sort_order`. Verify it already covers all 32 permanent + 20 primary teeth. If FDI notation is the default, confirm `internal_code` maps to FDI (e.g., 11, 12, ..., 48 for permanent).

### 6. NativeAppServiceProvider (CRITICAL RISK)

Current `NativeAppServiceProvider.php` **forces SQLite** when `NATIVEPHP_APP_DATA` env is set:

```php
config([
    'database.default' => 'sqlite',
    'database.connections.sqlite.database' => $databasePath,
    // ...
]);
```

**Options:**
- **A:** Remove the SQLite override entirely; let the app use PostgreSQL (requires PostgreSQL installed on Windows machine)
- **B:** Keep SQLite override for offline-first local mode, add a "sync to PostgreSQL" layer
- **C:** Bundle an embedded PostgreSQL with the app

**Recommendation: Option A for initial development** since the rules mandate PostgreSQL. For production NativePHP deployment, the build process would need to ship a PostgreSQL binary or connect to a local server. This is flagged as a **critical open question** for the production deployment path.

---

## Open Design Decisions

| # | Decision | Impact | Recommendation |
|---|----------|--------|----------------|
| 1 | **NativePHP + PostgreSQL**: How is a PostgreSQL server made available in the offline-first desktop context? | Affects NativeAppServiceProvider and deployment packaging | Option A for dev; production needs embedded/local PgSQL. Ask production ops team. |
| 2 | **Material unit precision**: Should `materials.unit` be free-form (e.g., "ml", "g", "piece") with per-type integer scaling? Or standardize to one base unit (e.g., milligrams)? | Migration data model | Free-form unit string + integer quantity (smallest practical unit per material). This matches the decimal-spirited intent but uses integers. |

---

## Files to Modify

| File | Change |
|------|--------|
| `.env` | Switch DB to pgsql, add PgSQL creds, set XRAY/EXPORT disk roots |
| `.env.example` | Mirror changes, commented PgSQL block |
| `config/database.php` | Default `pgsql` |
| `NativeAppServiceProvider.php` | Remove/update SQLite forcing |
| `config/nativephp.php` | Update storage path for PgSQL |
| **New migrations (12+):** | |
| `database/migrations/xxxx_xx_xx_000001_uuid_users_table.php` | UUID PK, +preferred_language, all existing columns |
| `database/migrations/xxxx_xx_xx_000002_uuid_patients_table.php` | UUID PK, copy all columns |
| `database/migrations/xxxx_xx_xx_000003_uuid_doctors_table.php` | UUID PK, copy all columns |
| `database/migrations/xxxx_xx_xx_000004_uuid_teeth_table.php` | UUID PK, copy all columns |
| `database/migrations/xxxx_xx_xx_000005_uuid_proc_types_table.php` | UUID PK, copy all columns |
| `database/migrations/xxxx_xx_xx_000006_uuid_session_attachments_table.php` | UUID PK, +jsonb metadata column |
| `database/migrations/xxxx_xx_xx_000007_uuid_patient_sessions_table.php` | UUID PK, copy all columns |
| `database/migrations/xxxx_xx_xx_000008_uuid_procedures_table.php` | UUID PK, integer amounts |
| `database/migrations/xxxx_xx_xx_000009_uuid_appointments_table.php` | UUID PK, +EXCLUDE constraint for overlap |
| `database/migrations/xxxx_xx_xx_000010_uuid_transactions_table.php` | UUID PK, integer amount_minor |
| `database/migrations/xxxx_xx_xx_000011_uuid_system_settings_table.php` | UUID PK |
| `database/migrations/xxxx_xx_xx_000012_uuid_materials_table.php` | UUID PK, integer quantities |
| `database/migrations/xxxx_xx_xx_000013_uuid_material_usages_table.php` | UUID PK, integer quantity |
| `database/migrations/xxxx_xx_xx_000014_uuid_proc_type_material_defaults_table.php` | UUID PK, integer quantity |
| `database/migrations/xxxx_xx_xx_000015_uuid_patient_teeth_table.php` | UUID PK, copy all columns |
| Add preferred_language migration (or include in users migration) | `string(2) default 'en'` with CHECK constraint |
| **Model updates:** | |
| `app/Models/User.php` | `$keyType = 'string'`, `$incrementing = false`, fill `preferred_language`, cast `id` → string |
| All other models | Same UUID cast updates; integer cast for amount/quantity columns |

---

## Migration Execution Order (FK-safe)

1. `users` (no FK deps)
2. `doctors` (nullable user_id → users)
3. `patients` (no direct FK to users/doctors)
4. `teeth` (no FK)
5. `proc_types` (no FK)
6. `patient_sessions` (FK: patient_id, doctor_id)
7. `session_attachments` (FK: patient_session_id)
8. `procedures` (FK: patient_session_id, proc_type_id, tooth_id, doctor_id)
9. `appointments` (FK: patient_id, doctor_id)
10. `transactions` (FK: patient_id, patient_session_id, created_by, reversal_of_id)
11. `system_settings` (no FK)
12. `materials` (no FK)
13. `proc_type_material_defaults` (FK: proc_type_id, material_id)
14. `material_usages` (FK: procedure_id, material_id)
15. `patient_teeth` (FK: patient_id, tooth_id)

---

## Risks & Caveats

1. **Data loss**: Old BIGINT-based tables are dropped. If any seed/development data exists, it will be lost. Agent must confirm with user or create a backup migration path.
2. **`btree_gist` extension**: Required for the `EXCLUDE` constraint. Not all PostgreSQL installs have it. Must install via `CREATE EXTENSION btuple_gist` or `CREATE EXTENSION btree_gist` depending on distro.
3. **Spatie Permission tables**: Already use `unsignedBigInteger` keys and will conflict if we switch models to UUID without migrating the permission tables too. **Decision needed:** Keep permission tables as BIGINT or migrate them too. Recommendation: keep as BIGINT (they're managed by Spatie and not domain-critical).
4. **Existing Filament resources**: Hard-coded relationships using `->id` casting may break with UUIDs. All resources need auditing.
5. **NativeAppServiceProvider SQLite force**: Removing it means the desktop app will attempt PgSQL connection. If PostgreSQL isn't running on the target Windows machine, the app will crash on boot.

---

## Validation Plan

1. Run `php artisan migrate:fresh --seed` after all migrations — verify no FK errors
2. Verify EXCLUDE constraint: attempt to create overlapping appointments for same doctor → expect DB error
3. Spot-check one record from each table → verify `id` is UUID format
4. Verify `transactions.amount_minor` type is `bigint`
5. Verify `users.preferred_language` column exists and accepts only `'en'`/`'ar'`
6. Verify `session_attachments.metadata` is `jsonb`
7. Run `php artisan tinker` → `App\Models\User::first()->id` → confirm UUID string returned
8. Verify Filament Shield still detects permissions correctly

---

## Out of Scope (future tasks)

- NativePHP Windows packaging with embedded PostgreSQL (Task N+1)
- Cloud sync implementation (premium feature)
- SVG Odontogram field implementation
- Licensing/activation system
- Backup/restore feature
- Bilingual Filament localization strings
- Filament Shield permission seeding
- Testing (PHPUnit/Pest)
