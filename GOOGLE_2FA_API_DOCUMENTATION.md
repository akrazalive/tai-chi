# Google Authenticator 2FA - API Documentation

## Overview
This document provides complete API documentation for the Google Authenticator Two-Factor Authentication system. All endpoints follow the existing API response structure.

---

## Base URL
```
https://your-domain.com/api/v1
```

---

## Authentication
All endpoints require the `access_token` parameter obtained from the login API.

---

## Response Format
All API responses follow this structure:
```json
{
    "status": "1",  // "1" = success, "0" = error
    "message": "Success message",
    "data": {
        // Response data
    },
    "errors": {
        // Validation errors (if any)
    }
}
```

---

## API Endpoints

### 1. Get 2FA Status

Check if user has 2FA enabled.

**Endpoint:** `POST /api/v1/2fa_status`

**Request:**
```json
{
    "access_token": "user_access_token_here"
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "2FA status retrieved successfully.",
    "data": {
        "two_factor_enabled": "1",  // "1" = enabled, "0" = disabled
        "has_recovery_codes": "1"   // "1" = has codes, "0" = no codes
    },
    "errors": {}
}
```

---

### 2. Enable 2FA

Generate secret key and QR code for Google Authenticator.

**Endpoint:** `POST /api/v1/enable_2fa`

**Request:**
```json
{
    "access_token": "user_access_token_here"
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "Scan the QR code with Google Authenticator app.",
    "data": {
        "qr_code": "data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy...",
        "secret": "JBSWY3DPEHPK3PXP",
        "manual_entry_key": "JBSW Y3DP EHPK 3PXP"
    },
    "errors": {}
}
```

**Response (Already Enabled):**
```json
{
    "status": "0",
    "message": "2FA is already enabled for your account.",
    "data": {},
    "errors": {}
}
```

**Usage:**
1. Display the `qr_code` image in your app
2. User scans with Google Authenticator app
3. Alternatively, user can manually enter the `manual_entry_key`
4. Proceed to confirm 2FA with OTP

---

### 3. Confirm 2FA

Confirm 2FA setup by verifying the first OTP from Google Authenticator.

**Endpoint:** `POST /api/v1/confirm_2fa`

**Request:**
```json
{
    "access_token": "user_access_token_here",
    "code": "123456"  // 6-digit OTP from Google Authenticator
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "2FA enabled successfully. Save these recovery codes in a safe place.",
    "data": {
        "recovery_codes": [
            "ABC123DEF4",
            "GHI789JKL0",
            "MNO345PQR6",
            "STU901VWX2",
            "YZA567BCD8",
            "EFG123HIJ4",
            "KLM789NOP0",
            "QRS345TUV6"
        ],
        "two_factor_enabled": "1"
    },
    "errors": {}
}
```

**Response (Invalid OTP):**
```json
{
    "status": "0",
    "message": "Invalid OTP code. Please try again.",
    "data": {},
    "errors": {}
}
```

**Important:**
- User MUST save the recovery codes
- Recovery codes are one-time use
- They can be used if user loses access to Google Authenticator

---

### 4. Login Flow (Modified)

When user has 2FA enabled, the existing login API will indicate that 2FA is required.

**Endpoint:** `POST /api/v1/login`

**Request:**
```json
{
    "email": "user@example.com",
    "password": "password123",
    "device_type": "android",
    "fcm_token": "fcm_token_here",
    "timezone": "Asia/Kolkata"
}
```

**Response (2FA Enabled):**
```json
{
    "status": "1",
    "message": "Please enter your Google Authenticator code.",
    "data": {
        "user": {
            "id": 123,
            "name": "John Doe",
            "email": "john@example.com",
            "access_token": "temporary_token_here",
            // ... other user data
        },
        "need_two_factor_authentication": "1"
    },
    "errors": {}
}
```

**Response (2FA Not Enabled):**
```json
{
    "status": "1",
    "message": "Login successful.",
    "data": {
        "user": {
            // ... user data with final access_token
        },
        "need_two_factor_authentication": "0"
    },
    "errors": {}
}
```

**App Flow:**
1. Call login API
2. Check `need_two_factor_authentication`
3. If "1", show OTP input screen
4. If "0", proceed to home screen

---

### 5. Verify Google Authenticator OTP

Verify OTP during login when 2FA is enabled.

**Endpoint:** `POST /api/v1/verify_google_authenticator`

**Request:**
```json
{
    "access_token": "temporary_token_from_login",
    "code": "123456",  // 6-digit OTP from Google Authenticator
    "device_type": "android",
    "fcm_token": "fcm_token_here",
    "timezone": "Asia/Kolkata"
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "Login successful.",
    "data": {
        "user": {
            "id": 123,
            "name": "John Doe",
            "email": "john@example.com",
            "access_token": "final_access_token_here",
            // ... other user data
        },
        "need_two_factor_authentication": "0"
    },
    "errors": {}
}
```

**Response (Invalid OTP):**
```json
{
    "status": "0",
    "message": "Invalid OTP code. Please try again.",
    "data": {},
    "errors": {}
}
```

---

### 6. Verify Recovery Code

Use recovery code to login when user doesn't have access to Google Authenticator.

**Endpoint:** `POST /api/v1/verify_recovery_code`

**Request:**
```json
{
    "access_token": "temporary_token_from_login",
    "recovery_code": "ABC123DEF4",
    "device_type": "android",
    "fcm_token": "fcm_token_here",
    "timezone": "Asia/Kolkata"
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "Login successful. This recovery code has been used and is no longer valid.",
    "data": {
        "user": {
            "id": 123,
            "name": "John Doe",
            "email": "john@example.com",
            "access_token": "final_access_token_here",
            // ... other user data
        },
        "need_two_factor_authentication": "0",
        "remaining_recovery_codes": 7
    },
    "errors": {}
}
```

**Response (Invalid Code):**
```json
{
    "status": "0",
    "message": "Invalid recovery code.",
    "data": {},
    "errors": {}
}
```

**Important:**
- Each recovery code can only be used once
- After use, the code is invalidated
- User should regenerate codes if running low

---

### 7. Disable 2FA

Disable Two-Factor Authentication for the user.

**Endpoint:** `POST /api/v1/disable_2fa`

**Request:**
```json
{
    "access_token": "user_access_token_here",
    "code": "123456"  // Current OTP from Google Authenticator
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "2FA disabled successfully.",
    "data": {
        "two_factor_enabled": "0"
    },
    "errors": {}
}
```

**Response (Invalid OTP):**
```json
{
    "status": "0",
    "message": "Invalid OTP code. Please try again.",
    "data": {},
    "errors": {}
}
```

---

### 8. Regenerate Recovery Codes

Generate new set of recovery codes (invalidates old ones).

**Endpoint:** `POST /api/v1/regenerate_recovery_codes`

**Request:**
```json
{
    "access_token": "user_access_token_here",
    "code": "123456"  // Current OTP from Google Authenticator
}
```

**Response (Success):**
```json
{
    "status": "1",
    "message": "Recovery codes regenerated successfully.",
    "data": {
        "recovery_codes": [
            "NEW1234ABC",
            "NEW5678DEF",
            "NEW9012GHI",
            "NEW3456JKL",
            "NEW7890MNO",
            "NEW1357PQR",
            "NEW2468STU",
            "NEW9753VWX"
        ]
    },
    "errors": {}
}
```

**Important:**
- Old recovery codes are invalidated
- User must save new codes

---

## Complete User Flow Examples

### Enable 2FA Flow

```
1. User taps "Enable 2FA" in app
   ↓
2. App calls POST /api/v1/enable_2fa
   ↓
3. App receives QR code and displays it
   ↓
4. User opens Google Authenticator app
   ↓
5. User scans QR code (or enters manual key)
   ↓
6. Google Authenticator shows 6-digit code
   ↓
7. User enters code in your app
   ↓
8. App calls POST /api/v1/confirm_2fa with code
   ↓
9. App receives recovery codes
   ↓
10. App shows recovery codes screen
    ↓
11. User saves recovery codes
    ↓
12. 2FA is now enabled ✓
```

### Login with 2FA Flow

```
1. User enters email/password
   ↓
2. App calls POST /api/v1/login
   ↓
3. API returns need_two_factor_authentication: "1"
   ↓
4. App shows OTP input screen
   ↓
5. User opens Google Authenticator
   ↓
6. User enters 6-digit code
   ↓
7. App calls POST /api/v1/verify_google_authenticator
   ↓
8. API returns final access_token
   ↓
9. User is logged in ✓
```

### Recovery Code Flow

```
1. User enters email/password
   ↓
2. App calls POST /api/v1/login
   ↓
3. API returns need_two_factor_authentication: "1"
   ↓
4. App shows OTP input screen
   ↓
5. User taps "Use Recovery Code"
   ↓
6. App shows recovery code input
   ↓
7. User enters recovery code
   ↓
8. App calls POST /api/v1/verify_recovery_code
   ↓
9. API returns final access_token
   ↓
10. User is logged in ✓
    (Recovery code is now invalid)
```

---

## Error Codes

| Status | Message | Meaning |
|--------|---------|---------|
| "0" | "Please fix the form errors." | Validation failed |
| "0" | "User not found." | Invalid access token |
| "0" | "2FA is already enabled for your account." | Cannot enable again |
| "0" | "Please enable 2FA first." | Must call enable_2fa first |
| "0" | "Invalid OTP code. Please try again." | Wrong OTP entered |
| "0" | "Invalid recovery code." | Wrong or used recovery code |
| "0" | "2FA is not enabled for your account." | Cannot disable/verify if not enabled |

---

## Testing with Postman

### 1. Enable 2FA
```
POST {{base_url}}/api/v1/enable_2fa
Body: {
    "access_token": "your_token"
}
```

### 2. Scan QR Code
- Copy the `qr_code` value
- Open in browser to see QR code
- Scan with Google Authenticator app

### 3. Confirm 2FA
```
POST {{base_url}}/api/v1/confirm_2fa
Body: {
    "access_token": "your_token",
    "code": "123456"  // From Google Authenticator
}
```

### 4. Test Login
```
POST {{base_url}}/api/v1/login
Body: {
    "email": "user@example.com",
    "password": "password",
    "device_type": "android",
    "fcm_token": "test_token",
    "timezone": "Asia/Kolkata"
}
```

### 5. Verify OTP
```
POST {{base_url}}/api/v1/verify_google_authenticator
Body: {
    "access_token": "temp_token_from_login",
    "code": "123456",
    "device_type": "android",
    "fcm_token": "test_token",
    "timezone": "Asia/Kolkata"
}
```

---

## Mobile App Requirements

### Required Screens
1. **Security Settings** - Toggle for 2FA
2. **Enable 2FA** - Display QR code
3. **OTP Input** - 6-digit code input
4. **Recovery Codes** - Display and save codes

### Required Libraries
- QR code display library
- OTP input component (6 digits)
- Clipboard library (for copying codes)

### User Experience Tips
1. Show clear instructions for scanning QR code
2. Provide "Open Google Authenticator" button (deep link)
3. Allow copying manual entry key
4. Show countdown timer for OTP (30 seconds)
5. Provide "Use Recovery Code" option on login
6. Warn users to save recovery codes
7. Show remaining recovery codes count

---

## Security Notes

1. **OTP Validity**: OTP codes change every 30 seconds
2. **Recovery Codes**: One-time use, encrypted in database
3. **Secret Storage**: Encrypted in database
4. **QR Code**: Only shown once during setup
5. **Rate Limiting**: Consider adding rate limiting for OTP verification
6. **Session**: Clear temp session after successful verification

---

## Support

For issues or questions, contact the backend development team.
