# HMS API Security Endpoints Documentation

## Security API Endpoints

### 1. Get Security Dashboard
**Endpoint:** `GET /php/api.php?action=get_security_dashboard`

**Requirements:**
- Admin session must be verified
- IP verification required

**Response:**
```json
{
  "success": true,
  "data": {
    "failed_logins": 2,
    "admin_actions": 15,
    "unique_ips": 3,
    "blocked_ips": 1
  }
}
```

**Metrics:**
- `failed_logins`: Failed login attempts in last 24 hours
- `admin_actions`: Total admin operations in last 24 hours
- `unique_ips`: Number of different IP addresses accessing system
- `blocked_ips`: IPs blocked due to excessive failed attempts

---

### 2. Get Admin Activity Logs
**Endpoint:** `GET /php/api.php?action=get_admin_activity_logs&limit=50&offset=0`

**Parameters:**
- `limit` (optional): Number of records to return (default: 50)
- `offset` (optional): Pagination offset (default: 0)

**Requirements:**
- Admin session must be verified
- IP verification required

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "activity_id": 1,
      "admin_id": 1,
      "action": "DELETE_STAFF",
      "details": "Deleted staff member ID: 5",
      "target_user_id": 5,
      "ip_address": "192.168.1.100",
      "user_agent": "Mozilla/5.0...",
      "timestamp": "2026-03-18 14:30:45"
    }
  ]
}
```

**Log Fields:**
- `admin_id`: User who performed the action
- `action`: Type of action (CREATE, UPDATE, DELETE, etc.)
- `details`: Description of what was changed
- `target_user_id`: ID of affected user/record
- `ip_address`: IP address of admin
- `user_agent`: Browser/device information
- `timestamp`: When the action occurred

---

### 3. Get Login Attempts
**Endpoint:** `GET /php/api.php?action=get_login_attempts&limit=50&offset=0`

**Parameters:**
- `limit` (optional): Number of records to return (default: 50)
- `offset` (optional): Pagination offset (default: 0)

**Requirements:**
- Admin session must be verified
- IP verification required

**Response:**
```json
{
  "success": true,
  "data": [
    {
      "attempt_id": 1,
      "username": "admin",
      "ip_address": "192.168.1.100",
      "user_agent": "Mozilla/5.0...",
      "attempt_time": "2026-03-18 14:25:30",
      "status": "success"
    },
    {
      "attempt_id": 2,
      "username": "admin",
      "ip_address": "192.168.1.101",
      "user_agent": "Mozilla/5.0...",
      "attempt_time": "2026-03-18 14:24:15",
      "status": "failed"
    }
  ]
}
```

**Status Values:**
- `success`: Successful login
- `failed`: Incorrect credentials
- `blocked`: IP temporarily blocked due to rate limiting

---

## Security Functions (Backend)

### Session Management Functions

#### `check_session_timeout()`
Verifies session hasn't exceeded 15-minute inactivity timeout
```php
check_session_timeout();
// Auto-redirects to login if timeout exceeded
```

#### `verify_admin_session()`
Multi-layer verification of admin session
```php
if (!verify_admin_session()) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    return;
}
// Returns true if session is valid
```

#### `get_client_ip()`
Securely retrieves client IP address
```php
$ip = get_client_ip();
// Handles proxies, X-Forwarded-For headers, etc.
```

### Activity Logging Functions

#### `log_admin_activity($action, $details, $target_user)`
Logs admin actions for audit trail
```php
log_admin_activity('UPDATE_STAFF', 'Changed department for staff ID 5', 5);
// Automatically records IP, user agent, timestamp
```

### Rate Limiting Functions

#### `check_login_attempts($username, $max_attempts)`
Checks if user has exceeded failed login attempts
```php
if (!check_login_attempts($username, 5)) {
    // User is temporarily blocked
}
```

#### `record_login_attempt($username, $success)`
Records each login attempt
```php
record_login_attempt('admin', true);  // Successful login
record_login_attempt('admin', false); // Failed login
// Automatically records IP, user agent, timestamp, status
```

### CSRF Protection Functions

#### `generate_csrf_token()`
Generates CSRF token for forms
```php
$token = generate_csrf_token();
// Stores in $_SESSION['csrf_token']
```

#### `verify_csrf_token($token)`
Validates CSRF token from form submission
```php
if (!verify_csrf_token($_POST['csrf_token'])) {
    // CSRF attack detected
}
```

---

## Security Workflows

### Admin Operation Example
```php
// 1. Verify session with all checks
if (!verify_admin_session()) {
    http_response_code(401);
    return;
}

// 2. Perform the operation (update, delete, etc.)
$sql = "UPDATE staff SET name = ? WHERE staff_id = ?";
// ... execute query

// 3. Log the action
log_admin_activity('UPDATE_STAFF', 'Updated name for staff ID 5', 5);

// 4. Return success response
echo json_encode(['success' => true]);
```

### Login Flow Example
```php
// 1. Check rate limiting
if (!check_login_attempts($username, 5)) {
    // Block login attempt
    record_login_attempt($username, false);
    return ['success' => false, 'message' => 'Too many attempts. Try again later.'];
}

// 2. Verify credentials
if ($password_match) {
    // 3. Record successful attempt
    record_login_attempt($username, true);
    
    // 4. Create session
    $_SESSION['user_id'] = $user_id;
    $_SESSION['ip_address'] = get_client_ip();
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    
    return ['success' => true];
} else {
    // 5. Record failed attempt
    record_login_attempt($username, false);
    return ['success' => false];
}
```

---

## Security Configuration

### Session Timeout
```php
$timeout = 15 * 60; // 15 minutes
// Checked on every API call via check_session_timeout()
```

### Rate Limiting
```php
$max_attempts = 5;           // Max failed login attempts
$time_window = 15 * 60;      // Within 15 minutes
// After exceeding: IP/username is blocked
```

### Database Retention
```php
// Login attempts: Keep last 24 hours
// Activity logs: Keep last 30 days (configurable)
// Cleanup runs automatically on login record
```

---

## Error Codes

| Code | Message | Cause |
|------|---------|-------|
| 401 | Unauthorized access | Session expired or invalid |
| 403 | Forbidden | User lacks admin privileges |
| 429 | Too many requests | Rate limit exceeded |
| 500 | Database error | Query failed |

---

## Best Practices

1. **Always verify admin session** before sensitive operations
2. **Log all admin actions** for audit compliance
3. **Check rate limiting** on login endpoints
4. **Rotate CSRF tokens** after each form submission
5. **Monitor activity logs** for suspicious patterns
6. **Clean up old logs** regularly (24hr for attempts, 30d for activity)
7. **Use HTTPS** in production for all admin operations
8. **Rotate session tokens** periodically

---

## Monitoring Dashboard

Access the security dashboard at `/admin-panel.html` for:
- Real-time security metrics
- Admin activity history
- Login attempt tracking
- Security action controls

The dashboard auto-refreshes every 30 seconds with latest data.

---

## Implementation Notes

- All security functions in `php/config.php`
- All API endpoints in `php/api.php`
- Database tables: `admin_activity_logs`, `login_attempts`
- Dark mode supported on admin panel
- Mobile responsive design included
- Glassmorphism UI with animations

---

**Last Updated:** March 18, 2026  
**Version:** 5.0  
**Status:** Production Ready
