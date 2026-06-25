# Persian Language Support - Change Log

## Overview
Added Persian (Farsi) language support to `membership_plans` table and admin form.

## Database Changes

### Migration: `add_persian_fields_to_membership_plans`
- **File**: `database/migrations/YYYY_MM_DD_HHMMSS_add_persian_fields_to_membership_plans.php`
- **Rollback command**: `php artisan migrate:rollback --step=1`

#### Added Columns to `membership_plans`:
- `title_fa` (VARCHAR 255) - Persian title
- `subtitle_fa` (VARCHAR 255) - Persian subtitle  
- `description_fa` (TEXT) - Persian description
- `discount_badge_text_fa` (VARCHAR 255) - Persian discount badge
- `gift_banner_text_fa` (VARCHAR 255) - Persian gift banner text

**Note**: Numeric fields (price, days, status, etc.) remain shared - no Persian version needed.

## Application Changes

### Modified Files:
1. **Model**: `app/Models/MembershipPlan.php`
   - Added `_fa` fields to `$fillable` array
   
2. **Controller**: `app/Http/Controllers/admin/MembershipPlanController.php`
   - Added Persian fields to `create()` method variables
   - Added Persian fields to `store()` validation and save logic
   
3. **View**: `resources/views/admin/membership_plans/form.blade.php`
   - Added Persian input fields with RTL support
   - English labels with "(Persian)" suffix
   - Separate Quill editor instance for Persian description

## Rollback Instructions

To completely remove Persian support:

```bash
# 1. Rollback database migration
cd D:\DXB-APPS\tai_chi
php artisan migrate:rollback --step=1

# 2. Restore backed-up files (if backups were created)
# OR manually remove Persian-related code sections
```

## API/Mobile App Integration Notes
When mobile app requests data, check user's language preference and return appropriate fields:
- English user → use `title`, `subtitle`, `description`
- Persian user → use `title_fa`, `subtitle_fa`, `description_fa` (fallback to English if empty)

---
**Date Added**: {{ date }}
**Status**: Active
