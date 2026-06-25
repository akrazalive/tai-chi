# Asif Work Log
# Project: Tai Chi (D:\DXB-APPS\tai_chi)

---

## June 25, 2026

---

### ✅ ENTRY 1 — Project Setup & Environment
**Time:** Morning session

**What we did:**
- Installed PHP 8.2.31 (located at D:\php-8.2.31-nts-Win32-vs16-x64)
- Installed PostgreSQL 12.4 (located at D:\pgsql)
- Installed Composer 2.10.1
- Installed Git (PortableGit at D:\Softwares\PortableGit)
- Created a test Laravel 11 project at D:\DXB-APPS\dxb-trial (just for testing)

**Rollback:**
- Nothing to rollback here, these are just installed tools

---

### ✅ ENTRY 2 — Cloned Tai Chi Project
**Time:** Morning session

**What we did:**
- Cloned the project from GitLab: https://gitlab.com/A2solution1/tai_chi
- Saved to: D:\DXB-APPS\tai_chi
- Created a new PostgreSQL database called: tai_chi
- Imported the SQL backup file: D:\DXB-APPS\db_backup(1).sql into tai_chi database
  - This created 80 tables with all existing data
- Ran composer install — installed 157 packages
- Enabled 2 PHP extensions that were missing: sodium, gd (in php.ini)
- Created .env file from .env.example and configured it with:
  - DB: PostgreSQL, database = tai_chi, user = postgres
  - Firebase credentials pointing to the JSON file in project root
- Generated app key with: php artisan key:generate
- Ran database seeders: PermissionSeeder and AdminUserSeeder

**Admin login credentials:**
- URL: http://127.0.0.1:8001/admin
- Email: admin@admin.com
- Password: Hello@1985

**Rollback:**
- To remove everything: just delete D:\DXB-APPS\tai_chi folder
- To remove database: psql -U postgres -c "DROP DATABASE tai_chi;"

---

### ✅ ENTRY 3 — Persian Language Support on Membership Plans Form
**Time:** Afternoon session

**What we did:**
Added support for Persian (Farsi) language on the Membership Plans create/edit form only.
The form is at: http://127.0.0.1:8001/admin/membership_plans/create

**Why:** The app is a mobile backend. Some users view content in Persian, so admin needs to enter data in both English and Persian.

**Database changes:**
- Added 5 new columns to the membership_plans table (all nullable, so existing data is safe):
  - title_fa — Persian version of Title
  - subtitle_fa — Persian version of Subtitle
  - description_fa — Persian version of Description
  - discount_badge_text_fa — Persian version of Discount Badge Text
  - gift_banner_text_fa — Persian version of Gift Banner Text
- Migration file: database/migrations/2026_06_25_091704_add_persian_fields_to_membership_plans.php

**Fields NOT duplicated (stayed as-is):**
- price, no_of_days, trial_days, monthly_price
- status, is_newcomer_gift, icon_image
- offer_end_date, stripe_product_id, stripe_price_id
  (These are numbers, dates, or system fields — no translation needed)

**Files changed:**
1. app/Models/MembershipPlan.php
   - Added 5 new _fa fields to the $fillable array

2. app/Http/Controllers/admin/MembershipPlanController.php
   - Added Persian variables in create() method
   - Added Persian fields to store() validation rules
   - Added Persian fields to the save logic

3. resources/views/admin/membership_plans/form.blade.php
   - Each applicable field now appears twice side by side
   - English field on the left, Persian field on the right
   - Persian fields have dir="rtl" (right-to-left) and Persian placeholder text
   - Description has two separate rich text (Quill) editors — one English, one Persian

**How it looks on the form:**
- Title | Title (Persian)
- Subtitle | Subtitle (Persian)
- Discount Badge Text | Discount Badge Text (Persian)
- Gift Banner Text | Gift Banner Text (Persian)
- Description (English rich text editor)
- Description (Persian rich text editor, RTL)

**Rollback — how to undo this completely:**

Step 1 — Remove the database columns:
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```

Step 2 — Undo file changes (3 files):
- In MembershipPlan.php: remove title_fa, subtitle_fa, description_fa, discount_badge_text_fa, gift_banner_text_fa from $fillable
- In MembershipPlanController.php: remove all _fa variables and rules
- In form.blade.php: remove all Persian input fields and the second Quill editor

No existing data will be touched. The rollback only removes the new Persian columns.

---

## Future Work (Planned)

- Apply same Persian language support to other admin forms when needed
- Mobile app API should check Accept-Language header and return _fa fields for Persian users
  (fallback to English if Persian field is empty)

---

### ✅ ENTRY 4 — Added Persian Numeral Display Hints (REVERTED)
**Time:** June 25, 2026 - Afternoon session (continued)

**What we did then reverted:**
Added placeholder hints to numeric fields showing Persian numeral equivalents.
This was reverted because the requirement was actual separate Persian input fields, not just hints.

---

### ✅ ENTRY 5 — Added Persian Fields for Numeric Fields
**Time:** June 25, 2026 - Afternoon session (continued)

**What we did:**
Added proper separate Persian input fields for numeric display fields, exactly like title/subtitle.

**New DB columns added to membership_plans (all nullable):**
- price_fa — Persian version of Price e.g. ۳۹۹۹
- no_of_days_fa — Persian version of Duration e.g. ۳۶۵
- trial_days_fa — Persian version of Trial Days e.g. ۱۴
- monthly_price_fa — Persian version of Monthly Price e.g. ۳۳۳.۲۵

**Migration file:**
database/migrations/2026_06_25_093413_add_persian_numeric_fields_to_membership_plans.php

**Files changed:**
1. app/Models/MembershipPlan.php — added 4 new _fa fields to $fillable
2. app/Http/Controllers/admin/MembershipPlanController.php — added to variables, validation, save logic
3. resources/views/admin/membership_plans/form.blade.php — added 4 Persian input fields with RTL and Farsi placeholders

**Rollback:**
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```
Then remove the 4 _fa fields from Model, Controller, and View.

---

*This log is maintained by Asif. Update this file with every change made to the project.*


---

### ✅ ENTRY 6 — Fixed S3 Upload Error (Auto-detect local vs production)
**Time:** June 25, 2026 - Afternoon session (continued)

**Problem:** When saving membership plan, got error: "Something went wrong. Please try later."
**Root cause:** The app was trying to upload icon images to AWS S3 but S3 is not configured in this local dev environment.

**What we did:**
Made upload storage auto-detect based on APP_ENV in .env:
- APP_ENV=local → saves files to local disk (storage/app/)
- APP_ENV=production → uses S3 (as original)

**File changed:**
- config/global.php — changed hardcoded `'s3'` to `env('APP_ENV') === 'local' ? 'local' : 's3'`

**Rollback:**
Change back to `$config['upload_bucket'] = 's3'` in config/global.php to force S3 always.


---

### ✅ ENTRY 7 — Fixed Stripe Error on Save
**Time:** June 25, 2026 - Afternoon session (continued)

**Problem:** Form still gave "Something went wrong" even after S3 fix.
**Root cause:** The store() method tries to create a Stripe Product and Price after saving. No STRIPE_SECRET is configured in local .env, so it crashes.

**What we did:**
Wrapped the entire Stripe sync block in an APP_ENV check — same approach as S3 fix.
- APP_ENV=local → Stripe block is skipped entirely
- APP_ENV=production → Stripe runs as normal (no change to production behaviour)

**File changed:**
- app/Http/Controllers/admin/MembershipPlanController.php — wrapped Stripe block with `if (env('APP_ENV') !== 'local')`

**Rollback:**
Remove the `if (env('APP_ENV') !== 'local')` wrapper and its closing brace to restore original Stripe behaviour on all environments.



---

### ✅ ENTRY 8 — Added Auto-fill Test Data Button
**Time:** June 25, 2026 - Afternoon session (continued)

**What we did:**
Added a blue "Auto-fill Test Data" button on the membership plans form that populates all English and Persian fields with sample data instantly for easy testing.

**File changed:**
- resources/views/admin/membership_plans/form.blade.php
  - Added button next to Submit
  - Added `autoFillTestData()` JavaScript function with sample English and Persian content

**To remove later:**
Comment out or delete:
1. The button: `<button type="button" class="btn btn-info w-sm me-2" onclick="autoFillTestData()" ...>`
2. The function: Everything between `// AUTO-FILL TEST DATA FUNCTION` and `// END AUTO-FILL FUNCTION`


---

### ✅ ENTRY 9 — Persian Fields Added to 13 Master Forms
**Time:** June 25, 2026 - Afternoon session

**What we did:**
Applied Persian language support to all 13 master module forms. Same pattern as membership_plans.

**Database — one migration covers all tables:**
- File: `database/migrations/2026_06_25_105510_add_persian_fields_to_all_master_tables.php`

**Columns added per table:**

| Table | New Persian columns |
|---|---|
| body_types | title_fa |
| bothering_issues | title_fa |
| main_goals | title_fa |
| best_shapes | title_fa |
| weight_changes | title_fa |
| tai_chi_familiarities | title_fa |
| workout_preferences | title_fa |
| training_frequencies | title_fa |
| water_intakes | title_fa |
| energy_levels | title_fa |
| special_occasions | title_fa |
| workout_durations | title_fa, duration_mins_fa |
| sleep_hours | title_fa, min_hours_fa, max_hours_fa |

All columns are nullable — fully optional, no impact on existing data.

**Files changed per module (x13):**
- Model → added `_fa` fields to `$fillable`
- Controller → added variables, validation rules, save logic, compact()
- View → added Persian input field(s) with `dir="rtl"` and Farsi placeholders

**NOT duplicated:** sort_order, status, gender, image (not text fields)

**Rollback:**
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```
Then revert the 3 files (model, controller, view) for each of the 13 modules.


---

### ✅ ENTRY 10 — Persian Fields Added to Workouts Form
**Time:** June 25, 2026 - Afternoon session (continued)

**What we did:**
Applied Persian language support to the Workouts create/edit form at `/admin/workouts/create`.

**Database changes:**
- Migration: `database/migrations/2026_06_25_123312_add_persian_fields_to_workouts.php`
- Added 3 nullable columns to `workouts` table:
  - `title_fa` (VARCHAR 255) — Persian title
  - `subtitle_fa` (VARCHAR 255) — Persian subtitle
  - `description_fa` (TEXT) — Persian description

**Fields NOT duplicated:** duration_seconds, calories_burn_estimate, difficulty_level, phase, intensity, thumbnail_image, video_url, is_premium, status, checkboxes (not text fields)

**Files changed:**
1. `app/Models/Workout.php` — added 3 `_fa` fields to `$fillable`
2. `app/Http/Controllers/admin/WorkoutController.php`
   - Added `title_fa`, `subtitle_fa`, `description_fa` variables in `create()`
   - Added Persian validation rules (all `nullable|string`)
   - Added Persian fields to save logic in `store()`
   - Updated `compact()` to pass Persian vars to view
3. `resources/views/admin/workouts/form.blade.php`
   - Title → Title (Persian) side by side
   - Subtitle → Subtitle (Persian) side by side
   - Description (Persian) textarea with `dir="rtl"` below English description

**Rollback:**
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```
Then revert the 3 files listed above.


---

### ✅ ENTRY 11 — Persian Fields Added to Exercises (Group Name & Instructions)
**Time:** June 25, 2026 - Afternoon session (continued)

**What we did:**
Extended Persian support to the exercises section inside the Workout form — group name, exercise title, and instructions now all have Persian versions.

**Database:**
- Migration: `database/migrations/2026_06_25_124114_add_persian_fields_to_exercises.php`
- Added 3 nullable columns to `exercises` table:
  - `group_name_fa` (VARCHAR 255) — Persian group name
  - `title_fa` (VARCHAR 255) — Persian exercise title
  - `instructions_fa` (JSON) — Persian instructions array (same structure as English)

**Files changed:**
1. `app/Models/Exercise.php`
   - Added `group_name_fa`, `title_fa`, `instructions_fa` to `$fillable`
   - Added `instructions_fa` to `$casts` as `array`
2. `app/Http/Controllers/admin/WorkoutController.php`
   - `store()` now saves `group_name_fa`, `title_fa`, and `instructions_fa` per exercise
3. `resources/views/admin/workouts/form.blade.php`
   - Group header now has English + Persian group name inputs side by side
   - Each exercise block has English Title + Title (Persian) side by side
   - Each exercise has English Instructions section + separate Persian Instructions section
   - JS templates for new groups/exercises include all Persian fields
   - Added JS handlers for add/remove Persian instruction rows

**Rollback:**
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```
Then revert Exercise.php, WorkoutController.php, and workouts/form.blade.php.


---

### ✅ ENTRY 12 — Persian Fields Added to FAQs Form
**Time:** June 25, 2026 - Afternoon session (continued)

**What we did:**
Added optional Persian fields for Question and Answer on the FAQ create/edit form at `/admin/faqs/create`.

**Database:**
- Migration: `database/migrations/2026_06_25_130108_add_persian_fields_to_faqs.php`
- Added 2 nullable columns to `faqs` table:
  - `question_fa` (TEXT) — Persian question
  - `answer_fa` (TEXT) — Persian answer

**Files changed:**
1. `app/Models/Faq.php` — added `question_fa`, `answer_fa` to `$fillable`
2. `app/Http/Controllers/admin/FaqController.php`
   - Added `question_fa` and `answer_fa` to validation rules (both `nullable|string`)
   - Added both fields to the `$data` array in `store()`
3. `resources/views/admin/faqs/create.blade.php`
   - Question (Persian) input with `dir="rtl"` after the English question
   - Answer (Persian) textarea with `dir="rtl"` after the English answer

**Rollback:**
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```
Then revert Faq.php, FaqController.php, and faqs/create.blade.php.


---

### ✅ ENTRY 13 — Persian Fields Added to Public Notifications Form
**Time:** June 25, 2026 - Evening session

**What we did:**
Added optional Persian fields for Title and Description on the Public Notifications form at `/admin/public_notifications/create`.

**Database:**
- Migration: `database/migrations/2026_06_25_135913_add_persian_fields_to_public_notifications.php`
- Added 2 nullable columns to `public_notifications` table:
  - `title_fa` (VARCHAR 255) — Persian title
  - `description_fa` (TEXT) — Persian description

**Files changed:**
1. `app/Models/PublicNotification.php` — added `title_fa`, `description_fa` to `$fillable`
2. `app/Http/Controllers/admin/PublicNotificationController.php`
   - Added `title_fa` and `description_fa` to validation rules (both nullable)
   - Added both fields to the save logic in `store()`
3. `resources/views/admin/public_notifications/create.blade.php`
   - Title and Title (Persian) now side by side in a row
   - Description and Description (Persian) now side by side in a row
   - Both Persian fields have `dir="rtl"` and Farsi placeholder text

**Rollback:**
```
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1
```
Then revert PublicNotification.php, PublicNotificationController.php, and public_notifications/create.blade.php.


---

### ✅ ENTRY 14 — Persian Fields Added to CMS Pages Form + Add New Button on List
**Time:** June 25, 2026 - Evening session

**What we did:**
Added optional Persian fields for Title and Description on the CMS Pages create/edit form at `/admin/cms_pages/create`.
Also added an "Add New" button on the CMS Pages list page at `/admin/cms_pages/`.

**Database:**
- Migration: `database/migrations/2026_06_25_150000_add_persian_fields_to_cms_pages.php`
- Added 2 nullable columns to `cms_pages` table:
  - `title_fa` (VARCHAR 255) — Persian title
  - `description_fa` (LONGTEXT) — Persian description (rich text)

**Files changed:**
1. `app/Models/CmsPage.php`
   - Added `title_fa` and `description_fa` to `$fillable`

2. `app/Http/Controllers/admin/CmsPageController.php`
   - Added `title_fa` and `description_fa` variables in `create()` method
   - Added `title_fa` (nullable|string|max:255) and `description_fa` (nullable|string) to validation rules in `store()`
   - Added both fields to the save logic in `store()`
   - Updated `compact()` to pass Persian vars to the view

3. `resources/views/admin/cms_pages/form.blade.php`
   - Title and Title (Persian) now side by side (col-xl-6 each)
   - Persian title input has `dir="rtl"` and Farsi placeholder: "عنوان صفحه را وارد کنید"
   - Description (Persian) is a second Quill rich text editor below the English one
   - Persian Quill editor has `dir="rtl"` and `font-family: 'Tahoma','Arial',sans-serif` applied — same font as other Persian fields in the project
   - Persian description is optional — if left empty it is saved as empty string (not required)

4. `resources/views/admin/cms_pages/list.blade.php`
   - Added "Add New" button (primary, small) in the card header aligned to the right
   - Button links to `route('admin.cms_pages.create')`

**How it looks on the form:**
- Title | Title (Persian)
- Slug (full width, unchanged)
- Description (English rich text editor)
- Description (Persian rich text editor, RTL, Tahoma font)

**Rollback — how to undo this completely:**

Step 1 — Remove the database columns:
```
cd E:\DXB-APPS\tai_chi
D:\wamp\bin\php\php8.2.29\php.exe artisan migrate:rollback --step=1
```

Step 2 — Undo file changes (4 files):
- In `CmsPage.php`: remove `title_fa` and `description_fa` from `$fillable`
- In `CmsPageController.php`: remove `title_fa`/`description_fa` variables, rules, and save logic
- In `form.blade.php`: revert to single-column title, remove Persian Quill editor
- In `list.blade.php`: remove the "Add New" button from the card header

No existing data will be touched. The rollback only removes the new Persian columns.
