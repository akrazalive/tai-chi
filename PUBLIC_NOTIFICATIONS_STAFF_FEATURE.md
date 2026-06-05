# Public Notifications - Sensys Staff Feature

## Overview
Added the ability to send public notifications to Sensys staff members (Help Desk Staff and Field Staff) in addition to company managers and employees.

## Changes Made

### 1. Backend Controller
**File**: `app/Http/Controllers/admin/PublicNotificationController.php`

#### New Method: `getStaff()`
```php
public function getStaff(Request $request)
{
    // Role 4 = Help Desk Staff, Role 5 = Field Staff
    $staff = User::whereIn('role', [4, 5])
        ->where('status', 1)
        ->get(['id', 'name', 'email', 'role']);

    return response()->json($staff);
}
```

#### Updated `store()` Method
- Added `staff_ids` to validation rules
- Added logic to handle "all_staff" selection
- Merges staff IDs with manager and employee IDs

```php
// Handle staff IDs
$staffIds = $request->staff_ids ?? [];

if (in_array('all_staff', $staffIds)) {
    $staffIds = User::whereIn('role', [4, 5])->where('status', 1)->pluck('id')->toArray();
}

// Merge manager, employee, and staff IDs
$userIds = array_merge($managerIds, $employeeIds, $staffIds);
$notification->user_ids = array_unique($userIds);
```

### 2. Routes
**File**: `routes/web.php`

Added new route:
```php
Route::get('public_notifications/get-staff', 'PublicNotificationController@getStaff')
    ->name('admin.public_notifications.get_staff');
```

### 3. Frontend View
**File**: `resources/views/admin/public_notifications/create.blade.php`

#### New Dropdown
Added Sensys Staff dropdown after Employees:
```html
<div class="mb-3">
    <label for="staff" class="form-label">Sensys Staff</label>
    <select class="form-control select2-multiple" id="staff" name="staff_ids[]" multiple="multiple">
        <option value="">Loading...</option>
    </select>
    <small class="text-muted">Select Help Desk or Field Staff members</small>
</div>
```

#### JavaScript Features
1. **Auto-load staff on page load**:
   - Fetches all active Help Desk and Field Staff
   - Displays role label (Help Desk or Field Staff) next to name
   - Adds "All Staff" option at the top

2. **"All Staff" selection handler**:
   - When "All Staff" is selected, deselects individual staff
   - When individual staff is selected while "All Staff" is selected, removes "All Staff"
   - Prevents mixing "All Staff" with individual selections

## User Roles

- **Role 2**: Managers (Company)
- **Role 3**: Employees (Company)
- **Role 4**: Help Desk Staff (Sensys)
- **Role 5**: Field Staff (Sensys)
- **Role 6**: Companies

## Usage

### Scenario 1: Notify All Staff
1. Go to Create Public Notification
2. Select "All Staff" from the Sensys Staff dropdown
3. Submit → All Help Desk and Field Staff receive notification

### Scenario 2: Notify Specific Staff
1. Go to Create Public Notification
2. Select individual staff members from the dropdown
3. Submit → Only selected staff receive notification

### Scenario 3: Notify Companies + Staff
1. Select companies (or "All Companies")
2. Select managers/employees
3. Select staff members
4. Submit → All selected users receive notification

## Features

✅ **Independent Selection**: Staff selection is independent of company selection
✅ **Role Labels**: Staff members show their role (Help Desk or Field Staff)
✅ **All Staff Option**: Quick select all staff with one click
✅ **Smart Selection**: Prevents mixing "All Staff" with individual selections
✅ **Auto-load**: Staff list loads automatically on page load

## Testing

### Test Case 1: All Staff
1. Create notification
2. Select "All Staff"
3. Verify only "All Staff" is selected
4. Submit and check all staff receive notification

### Test Case 2: Specific Staff
1. Create notification
2. Select 2-3 individual staff members
3. Submit and verify only selected staff receive notification

### Test Case 3: Mixed Recipients
1. Create notification
2. Select companies
3. Select managers/employees
4. Select staff members
5. Submit and verify all selected users receive notification

## Files Modified

1. `app/Http/Controllers/admin/PublicNotificationController.php`
   - Added `getStaff()` method
   - Updated `store()` method to handle staff_ids

2. `routes/web.php`
   - Added `get-staff` route

3. `resources/views/admin/public_notifications/create.blade.php`
   - Added staff dropdown
   - Added JavaScript to load and handle staff selection

## Notes

- Staff members are fetched based on roles 4 and 5
- Only active staff (status = 1) are shown
- Staff selection is independent of company selection
- "All Staff" option works similarly to "All Managers" and "All Employees"
