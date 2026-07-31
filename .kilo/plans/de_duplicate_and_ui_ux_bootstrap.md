# De-Duplication & UI/UX Bootstrap — Master Plan

## Executive Summary

Task 01 (SQLite + UUID) is **90% complete** — migrations need FK fixes for SQLite UUID compatibility. Task 02 consolidates scattered odontogram components into a unified `OdontogramField` and restructures `PatientResource` into a multi-tab tactical dashboard.

---

## Task 01: SQLite Configuration & UUID Migration Fixes (COMPLETION)

### Status: Partial

### Issue Identified
The `patient_teeth` and `transactions` migrations use `foreignId()` which creates BIGINT columns, but they reference tables with UUID primary keys. This causes foreign key constraint failures.

### Actions Required

1. **Fix `patient_teeth` migration FK types**:
   - Change `foreignId('patient_id')` → `foreignUuid('patient_id')`
   - Change `foreignId('tooth_id')` → `foreignUuid('tooth_id')`

2. **Fix `transactions` migration FK types**:
   - Change `foreignId('patient_id')` → `foreignUuid('patient_id')`
   - Change `foreignId('patient_session_id')` → `foreignUuid('patient_session_id')`
   - Change `foreignId('created_by')` → `foreignUuid('created_by')` (only if User model uses UUID; otherwise keep BIGINT for Spatie compatibility)
   - Change `foreignId('reversal_of_id')` → `foreignUuid('reversal_of_id')`

3. **Decision Required: User PK Strategy**
   - Current: User uses `$table->id()` (BIGINT) + `'id' => 'string'` cast — this is inconsistent
   - Option A: Keep User as BIGINT (Spatie-compatible), change User model casts to remove `'id' => 'string'`
   - Option B: Convert User to UUID — requires Spatie Permission table migration (complex)

   **Recommendation**: Keep User as BIGINT for Spatie compatibility. Update User model to remove the incorrect `'id' => 'string'` cast.

---

## Task 02: Unified OdontogramField & PatientResource Multi-Tab Layout

### 2.1 Odontogram Consolidation

**Remove Redundant Files:**
- `resources/views/components/clinical-root-chart.blade.php`
- `resources/views/components/arch-tooth-map.blade.php`
- `resources/views/components/tooth-svg.blade.php`
- `resources/views/filament/pages/tooth.blade.php`

**Enhance OdontogramField:**

Current limitations fixed:
1. Only renders SVG for upper arch (maxilla) — missing lower arch rendering for pediatric teeth
2. Pediatric teeth SVG uses incorrect jaw detection logic
3. No integration with `patient_teeth` state for persisted status

**Required Changes:**
- `app/Filament/Forms/Components/OdontogramField.php`:
  - Add method to get patient's current tooth states
  - Return structured status data for each tooth (present/missing/extracted/restored)
  - Support both Adult (Universal 1-32) and Pediatric (Universal A-T) SVG rendering
  - Display FDI notation as primary label when system is FDI

- `resources/views/filament/forms/components/odontogram-field.blade.php`:
  - Split SVG renders: maxilla (upper) and mandible (lower) jaws
  - For pediatric teeth: detect jaw from `arch` column, render inverted for mandible
  - Integrate with `patient_teeth` status for visual locked/hidden states
  - Add click handlers for status transitions

**Directory Structure:**
```
app/Filament/Forms/Components/
└── OdontogramField.php          # Enhanced component (status-aware)

resources/views/filament/forms/components/
└── odontogram-field.blade.php   # Enhanced template (dual-arch, status-aware)
```

**Status Legend Mapping (ToothStatus enum):**
- `present` → Healthy (default styling)
- `missing` → Hidden (X overlay, 40% opacity)
- `extracted` → Hidden (X overlay, 40% opacity)
- `caries` → Red border/fill
- `restored` → Green styling

### 2.2 PatientResource Multi-Tab Restructure

**Current Structure:**
- ViewPatient shows infolist (basic patient info) + RelationManagers (Sessions, Appointments, Transactions)

**Target Structure:**
Single patient dashboard with 3 tabs:

#### Tab 1: Clinical Chart
- Embed `OdontogramField` as interactive infolist component
- Display current tooth status from `patient_teeth` relationship
- Allow inline status updates via modal action

#### Tab 2: Medical History & Visits
- Timeline view of `patient_sessions`
- Inline file attachment upload for X-Rays
- Before/After markdown note editing per session
- Status change actions (Draft → In Progress → Completed)

#### Tab 3: Financial Ledger
- Read-only view of `transactions` table
- Running balance display
- Credit/debit color coding
- Source linking (appointment/session/payment)

**Required Changes:**
- `app/Filament/Resources/Patients/Pages/ViewPatient.php`:
  - Replace infolist with Tabs schema
  - Each tab contains appropriate Infolist components

- `app/Filament/Resources/Patients/Pages/EditPatient.php`:
  - Retain current form; add odontogram integration

**Directory Structure:**
```
app/Filament/Resources/Patients/Pages/
├── ViewPatient.php           # Refactored to Tabs layout
├── EditPatient.php           # Retains form
└── CreatePatient.php         # Unchanged

app/Filament/Resources/Patients/Schemas/
├── PatientInfolist.php       # Tab 1: Clinical chart infolist
├── PatientForm.php           # Already exists (basic info)
└── PatientViewTabs.php       # NEW: Tab orchestration

app/Filament/Resources/Patients/RelationManagers/
├── SessionsRelationManager.php # Enhanced: file uploads, status actions
└── TransactionsRelationManager.php # Enhanced: running balance
```

### 2.3 Domain Services Verification (No Changes Required)

Services already exist and are properly isolated:
- `AppointmentBookingService` — handles appointment creation with overlap prevention
- `CompleteSessionService` — coordinates procedure completion and ledger posting
- `PostLedgerEntriesService` — creates immutable ledger entries

---

## Directory Placement Summary

```
app/
├── Filament/
│   ├── Forms/Components/
│   │   └── OdontogramField.php (enhance)
│   └── Resources/
│       └── Patients/
│           ├── Pages/
│           │   ├── ViewPatient.php (refactor tabs)
│           │   └── EditPatient.php (integrate odontogram)
│           └── Schemas/
│               ├── PatientForm.php (exists)
│               ├── PatientInfolist.php (create)
│               └── PatientViewTabs.php (create)
└── Services/ (verified, no changes)
    ├── AppointmentBookingService.php
    ├── CompleteSessionService.php
    └── PostLedgerEntriesService.php

resources/views/filament/forms/components/
└── odontogram-field.blade.php (enhance)

database/migrations/
├── patient_teeth_table.php (fix FK types)
└── transactions_table.php (fix FK types)
```

---

## Validation Plan

1. Run `php artisan migrate:fresh --seed`
2. Verify all FK constraints pass
3. Load patient view → confirm multi-tab layout renders
4. Click odontogram teeth → verify state updates
5. Create session with X-ray upload → verify attachment persists
6. Complete session → verify ledger entries appear in financial tab
7. Run existing tests: `php artisan test`