# Public Notifications System - Implementation Summary

## Overview
A complete public notification system has been implemented for the admin panel that allows administrators to send targeted notifications to managers and employees across companies.

## Database Schema

### Table: `public_notifications`
- `id` - Primary key
- `title` - Notification title (string, required)
- `description` - Notification description (text, required)
- `type` - Notification type (general, announcement, alert, urgent)
- `company_ids` - JSON array of selected company IDs
- `user_ids` - JSON array of selected user IDs (managers + employees)
- `image` - Optional notification image
- `timestamps` - Created at / Updated at

## Features Implemented

### 1. Admin UI
- **List View** (`/admin/public_notifications`)
  - DataTable showing all notifications
  - Type badges with color coding
  - Recipient count display
  - Send and Delete actions
  
- **Create View** (`/admin/public_notifications/create`)
  - Form with title, description, type, and image upload
  - Multi-select dropdown for companies (with "All Companies" option)
  - Dynamic multi-select for managers (loads based on selected companies)
  - Dynamic multi-select for employees (loads based on selected companies)
  - Uses Select2 for enhanced multi-select functionality

### 2. Backend Controller
**File**: `app/Http/Controllers/admin/PublicNotificationController.php`

**Methods**:
- `index()` - Display list page
- `list()` - DataTable AJAX endpoint
- `create()` - Display create form
- `getManagers()` - Get managers for selected companies
- `getEmployees()` - Get employees for selected companies
- `store()` - Save notification with image upload
- `destroy()` - Delete notification and associated image
- `sendNotification()` - Trigger console command to send notification

### 3. Console Command
**File**: `app/Console/Commands/SendPublicNotification.php`

**Command**: `php artisan app:send-public-notification {notification_id}`

**Functionality**:
- Fetches notification details
- Gets all selected users
- Sends Firebase Realtime Database notifications
- Sends push notifications to device tokens
- Includes notification image URL
- Logs success/failure for debugging

**Notification Data Structure**:
```php
[
    "title" => $title,
    "description" => $description,
    "notificationType" => "public_notification_{type}",
    "createdAt" => "dd-mm-YYYY HH:ii:ss",
    "url" => "",
    "public_notification_id" => "id",
    "imageURL" => "image_url",
    "read" => "0",
    "seen" => "0"
]
```

### 4. Routes
All routes are under the admin middleware group:
- `GET /admin/public_notifications` - List view
- `GET /admin/public_notifications/list` - DataTable data
- `GET /admin/public_notifications/create` - Create form
- `POST /admin/public_notifications/store` - Save notification
- `GET /admin/public_notifications/get-managers` - Get managers by company
- `GET /admin/public_notifications/get-employees` - Get employees by company
- `POST /admin/public_notifications/send/{id}` - Send notification
- `DELETE /admin/public_notifications/delete/{id}` - Delete notification

### 5. Model
**File**: `app/Models/PublicNotification.php`

**Features**:
- Fillable fields for mass assignment
- JSON casting for company_ids and user_ids
- Image URL accessor for easy image retrieval

## Usage Flow

1. **Create Notification**:
   - Admin navigates to Public Notifications
   - Clicks "Create Notification"
   - Fills in title, description, type
   - Optionally uploads an image
   - Selects companies (or "All Companies")
   - Selects managers and/or employees
   - Clicks "Create Notification"

2. **Send Notification**:
   - From the list view, click the send button (paper plane icon)
   - Confirms the action
   - System triggers console command in background
   - Notifications are sent via:
     - Firebase Realtime Database (for in-app notifications)
     - Push notifications (for device alerts)

3. **Delete Notification**:
   - Click delete button (trash icon)
   - Confirm deletion
   - Notification and associated image are removed

## Configuration

### Upload Directory
Added to `config/global.php`:
```php
$config['public_notification_upload_dir'] = 'public_notifications/';
```

### Notification Types
- `general` - General information (blue badge)
- `announcement` - Important announcements (cyan badge)
- `alert` - Warnings or alerts (yellow badge)
- `urgent` - Urgent messages (red badge)

## Technical Details

### Dependencies
- **Select2**: For enhanced multi-select dropdowns
- **SweetAlert2**: For confirmation dialogs
- **DataTables**: For list view
- **Firebase SDK**: For push notifications
- **Kreait Firebase**: For multicast messaging

### Image Upload
- Max size: 5MB
- Formats: JPEG, PNG, JPG, GIF
- Stored in S3 bucket (configurable)
- Auto-deleted when notification is removed

### Security
- CSRF protection on all forms
- File validation for image uploads
- User authentication required
- Admin middleware protection

## Testing

To test the system:

1. **Create a notification**:
   ```
   Visit: http://localhost:9000/admin/public_notifications/create
   ```

2. **Send a test notification**:
   ```bash
   php artisan app:send-public-notification 1
   ```

3. **Check Firebase Database**:
   - Verify entries in `Nottifications/{firebase_user_key}/{timestamp}`

## Notes

- Notifications are sent asynchronously via background command
- Users must have `firebase_user_key` for realtime notifications
- Users must have `user_device_token` for push notifications
- The system supports sending to multiple users simultaneously
- Images are optional but enhance notification visibility
