<?php
// Database Configuration
define('DB_SERVER', 'localhost');
define('DB_USERNAME', 'root');
define('DB_PASSWORD', '');
define('DB_NAME', 'hms_db');

$runtimeBase = rtrim(sys_get_temp_dir(), DIRECTORY_SEPARATOR) . DIRECTORY_SEPARATOR . 'hms_runtime';
if (!is_dir($runtimeBase)) {
    @mkdir($runtimeBase, 0777, true);
}

// Patient registration notifications
define('PATIENT_REGISTRATION_NOTIFY_ENABLED', false);
define('PATIENT_REGISTRATION_NOTIFY_PROVIDER', 'twilio'); // twilio
define('PATIENT_REGISTRATION_NOTIFY_CHANNEL', 'sms'); // sms, whatsapp, both
define('PATIENT_REGISTRATION_NOTIFY_LOG', $runtimeBase . DIRECTORY_SEPARATOR . 'notification.log');
define('PATIENT_REGISTRATION_NOTIFY_SETTINGS_FILE', $runtimeBase . DIRECTORY_SEPARATOR . 'notification_settings.json');

// Twilio configuration
define('TWILIO_ACCOUNT_SID', '');
define('TWILIO_AUTH_TOKEN', '');
define('TWILIO_SMS_FROM', '');
define('TWILIO_WHATSAPP_FROM', 'whatsapp:+14155238886');
define('EMAIL_FROM_ADDRESS', '');
define('EMAIL_FROM_NAME', 'HMS Notifications');
define('EMAIL_SMTP_HOST', '');
define('EMAIL_SMTP_PORT', 587);
define('EMAIL_SMTP_USERNAME', '');
define('EMAIL_SMTP_PASSWORD', '');
define('EMAIL_SMTP_ENCRYPTION', 'tls');

// SimGate SMS gateway configuration
define('SIM_GATEWAY_URL', 'https://api.simgate.app/v1/sms/send');
define('SIM_GATEWAY_API_KEY', '');
define('SIM_GATEWAY_DEVICE_ID', '');

// Create connection
$conn = new mysqli(DB_SERVER, DB_USERNAME, DB_PASSWORD, DB_NAME);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Use a writable runtime session directory instead of relying on the XAMPP default temp path.
$sessionPath = $runtimeBase . DIRECTORY_SEPARATOR . 'sessions';
if (!is_dir($sessionPath)) {
    @mkdir($sessionPath, 0777, true);
}
session_save_path($sessionPath);

// Session start
session_start();

// Helper function to sanitize input
function sanitize_input($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

// Helper function to check if user is logged in
function is_logged_in() {
    return isset($_SESSION['user_id']) && $_SESSION['user_id'] != '';
}

// Helper function to check if user is admin
function is_admin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin';
}

// Helper function to redirect
function redirect($location) {
    header("Location: " . $location);
    exit();
}

// ========== ENHANCED ADMIN SECURITY FUNCTIONS ==========

// Check session timeout (15 minutes)
function check_session_timeout() {
    $timeout = 15 * 60; // 15 minutes
    if (isset($_SESSION['last_activity'])) {
        if (time() - $_SESSION['last_activity'] > $timeout) {
            session_destroy();
            redirect('login.html?msg=Session expired. Please login again.');
        }
    }
    $_SESSION['last_activity'] = time();
}

// Get client IP address
function get_client_ip() {
    if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
        $ip = $_SERVER['HTTP_CLIENT_IP'];
    } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
        $ip = explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'])[0];
    } else {
        $ip = $_SERVER['REMOTE_ADDR'];
    }
    return sanitize_input($ip);
}

// Log admin activity
function log_admin_activity($action, $details = '', $target_user = null) {
    global $conn;
    
    if (!is_admin()) return;
    
    $user_id = $_SESSION['user_id'] ?? 0;
    $ip_address = get_client_ip();
    $timestamp = date('Y-m-d H:i:s');
    $user_agent = sanitize_input($_SERVER['HTTP_USER_AGENT'] ?? '');
    
    $sql = "INSERT INTO admin_activity_logs (admin_id, action, details, target_user_id, ip_address, user_agent, timestamp) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";
    
    try {
        $stmt = $conn->prepare($sql);
        if ($stmt) {
            $stmt->bind_param("ississs", $user_id, $action, $details, $target_user, $ip_address, $user_agent, $timestamp);
            $stmt->execute();
        }
    } catch (Throwable $e) {
        error_log('Admin activity logging skipped: ' . $e->getMessage());
    }
}

// Rate limiting - prevent brute force attacks
function check_login_attempts($username, $max_attempts = 5) {
    global $conn;
    
    $ip = get_client_ip();
    $time_window = date('Y-m-d H:i:s', time() - 900); // Last 15 minutes
    
    $sql = "SELECT COUNT(*) as attempt_count FROM login_attempts 
            WHERE username = ? AND ip_address = ? AND attempt_time > ?";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sss", $username, $ip, $time_window);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        
        if ($row['attempt_count'] >= $max_attempts) {
            return false; // Too many attempts
        }
    }
    return true;
}

// Record login attempt
function record_login_attempt($username, $success) {
    global $conn;
    
    $ip = get_client_ip();
    $timestamp = date('Y-m-d H:i:s');
    $user_agent = sanitize_input($_SERVER['HTTP_USER_AGENT'] ?? '');
    $status = $success ? 'success' : 'failed';
    
    $sql = "INSERT INTO login_attempts (username, ip_address, user_agent, attempt_time, status) 
            VALUES (?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    if ($stmt) {
        $stmt->bind_param("sssss", $username, $ip, $user_agent, $timestamp, $status);
        $stmt->execute();
    }
    
    // Clean old attempts
    $old_time = date('Y-m-d H:i:s', time() - 86400); // Keep 24 hours
    $sql_clean = "DELETE FROM login_attempts WHERE attempt_time < ?";
    $stmt_clean = $conn->prepare($sql_clean);
    if ($stmt_clean) {
        $stmt_clean->bind_param("s", $old_time);
        $stmt_clean->execute();
    }
}

// Verify session with multiple checks
function verify_admin_session() {
    check_session_timeout();
    
    if (!is_admin()) {
        return false;
    }
    
    // Verify session hasn't been tampered with
    if (!isset($_SESSION['ip_address'])) {
        $_SESSION['ip_address'] = get_client_ip();
    } else if ($_SESSION['ip_address'] !== get_client_ip()) {
        session_destroy();
        return false;
    }
    
    return true;
}

function is_local_request() {
    $ip = get_client_ip();
    return in_array($ip, ['127.0.0.1', '::1', 'localhost'], true);
}

// Generate CSRF token
function generate_csrf_token() {
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf_token($token) {
    if (empty($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function log_notification_event($message) {
    $timestamp = date('Y-m-d H:i:s');
    @file_put_contents(PATIENT_REGISTRATION_NOTIFY_LOG, '[' . $timestamp . '] ' . $message . PHP_EOL, FILE_APPEND);
}

function normalize_phone_number($phone) {
    $phone = preg_replace('/[^0-9+]/', '', (string)$phone);
    if ($phone === '') {
        return '';
    }

    if ($phone[0] !== '+') {
        if (strlen($phone) === 10) {
            $phone = '+91' . $phone;
        } else {
            $phone = '+' . ltrim($phone, '0');
        }
    }

    return $phone;
}

function build_patient_registration_message($patient) {
    $full_name = trim(($patient['first_name'] ?? '') . ' ' . ($patient['last_name'] ?? ''));
    return "Hello {$full_name}, your registration with HMS is complete. "
        . "Patient ID: " . ($patient['patient_id'] ?? 'N/A')
        . ". We will contact you for appointments and updates.";
}

function get_notification_settings() {
    $defaults = [
        'enabled' => PATIENT_REGISTRATION_NOTIFY_ENABLED,
        'provider' => PATIENT_REGISTRATION_NOTIFY_PROVIDER,
        'channel' => PATIENT_REGISTRATION_NOTIFY_CHANNEL,
        'twilio_account_sid' => TWILIO_ACCOUNT_SID,
        'twilio_auth_token' => TWILIO_AUTH_TOKEN,
        'twilio_sms_from' => TWILIO_SMS_FROM,
        'twilio_whatsapp_from' => TWILIO_WHATSAPP_FROM,
        'email_enabled' => false,
        'email_from_address' => EMAIL_FROM_ADDRESS,
        'email_from_name' => EMAIL_FROM_NAME,
        'email_smtp_host' => EMAIL_SMTP_HOST,
        'email_smtp_port' => EMAIL_SMTP_PORT,
        'email_smtp_username' => EMAIL_SMTP_USERNAME,
        'email_smtp_password' => EMAIL_SMTP_PASSWORD,
        'email_smtp_encryption' => EMAIL_SMTP_ENCRYPTION,
        'sim_gateway_url' => SIM_GATEWAY_URL,
        'sim_gateway_api_key' => SIM_GATEWAY_API_KEY,
        'sim_gateway_device_id' => SIM_GATEWAY_DEVICE_ID
    ];

    if (!file_exists(PATIENT_REGISTRATION_NOTIFY_SETTINGS_FILE)) {
        return $defaults;
    }

    $raw = @file_get_contents(PATIENT_REGISTRATION_NOTIFY_SETTINGS_FILE);
    if ($raw === false) {
        return $defaults;
    }

    $decoded = json_decode($raw, true);
    if (!is_array($decoded)) {
        return $defaults;
    }

    return array_merge($defaults, $decoded);
}

function save_notification_settings($settings) {
    $payload = json_encode($settings, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($payload === false) {
        return false;
    }

    return @file_put_contents(PATIENT_REGISTRATION_NOTIFY_SETTINGS_FILE, $payload) !== false;
}

function get_public_notification_settings() {
    $settings = get_notification_settings();
    return [
        'enabled' => !empty($settings['enabled']),
        'provider' => $settings['provider'] ?? 'twilio',
        'channel' => $settings['channel'] ?? 'sms',
        'twilio_account_sid' => $settings['twilio_account_sid'] ?? '',
        'twilio_sms_from' => $settings['twilio_sms_from'] ?? '',
        'twilio_whatsapp_from' => $settings['twilio_whatsapp_from'] ?? '',
        'email_enabled' => !empty($settings['email_enabled']),
        'email_from_address' => $settings['email_from_address'] ?? '',
        'email_from_name' => $settings['email_from_name'] ?? EMAIL_FROM_NAME,
        'email_smtp_host' => $settings['email_smtp_host'] ?? '',
        'email_smtp_port' => (int)($settings['email_smtp_port'] ?? EMAIL_SMTP_PORT),
        'email_smtp_username' => $settings['email_smtp_username'] ?? '',
        'has_email_smtp_password' => !empty($settings['email_smtp_password']),
        'email_smtp_encryption' => $settings['email_smtp_encryption'] ?? EMAIL_SMTP_ENCRYPTION,
        'has_auth_token' => !empty($settings['twilio_auth_token']),
        'sim_gateway_url' => $settings['sim_gateway_url'] ?? SIM_GATEWAY_URL,
        'sim_gateway_device_id' => $settings['sim_gateway_device_id'] ?? '',
        'has_sim_gateway_api_key' => !empty($settings['sim_gateway_api_key'])
    ];
}

function smtp_read_response($socket) {
    $response = '';
    while (!feof($socket)) {
        $line = fgets($socket, 515);
        if ($line === false) {
            break;
        }
        $response .= $line;
        if (preg_match('/^\d{3}\s/', $line)) {
            break;
        }
    }

    return $response;
}

function smtp_send_command($socket, $command, array $expectedCodes) {
    fwrite($socket, $command . "\r\n");
    $response = smtp_read_response($socket);
    $code = (int)substr($response, 0, 3);

    if (!in_array($code, $expectedCodes, true)) {
        throw new Exception(trim($response) !== '' ? trim($response) : ('SMTP command failed: ' . $command));
    }

    return $response;
}

function send_email_via_smtp($to, $subject, $body, $settings) {
    if (!function_exists('stream_socket_client')) {
        return ['success' => false, 'message' => 'SMTP is unavailable because stream sockets are not enabled'];
    }

    $host = trim($settings['email_smtp_host'] ?? '');
    $port = (int)($settings['email_smtp_port'] ?? 0);
    $username = trim($settings['email_smtp_username'] ?? '');
    $password = trim($settings['email_smtp_password'] ?? '');
    $encryption = strtolower(trim($settings['email_smtp_encryption'] ?? 'tls'));
    $fromAddress = trim($settings['email_from_address'] ?? '');
    $fromName = trim($settings['email_from_name'] ?? EMAIL_FROM_NAME);

    if ($host === '' || $port <= 0) {
        return ['success' => false, 'message' => 'SMTP host and port are required'];
    }

    $remoteHost = $encryption === 'ssl' ? ('ssl://' . $host) : $host;
    $socket = @stream_socket_client($remoteHost . ':' . $port, $errno, $errstr, 20, STREAM_CLIENT_CONNECT);
    if (!$socket) {
        return ['success' => false, 'message' => 'SMTP connection failed: ' . $errstr];
    }

    stream_set_timeout($socket, 20);

    try {
        $greeting = smtp_read_response($socket);
        $greetingCode = (int)substr($greeting, 0, 3);
        if ($greetingCode !== 220) {
            throw new Exception(trim($greeting) !== '' ? trim($greeting) : 'SMTP server rejected the connection');
        }

        smtp_send_command($socket, 'EHLO localhost', [250]);

        if ($encryption === 'tls') {
            smtp_send_command($socket, 'STARTTLS', [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new Exception('Failed to enable TLS encryption for SMTP');
            }
            smtp_send_command($socket, 'EHLO localhost', [250]);
        }

        if ($username !== '' || $password !== '') {
            smtp_send_command($socket, 'AUTH LOGIN', [334]);
            smtp_send_command($socket, base64_encode($username), [334]);
            smtp_send_command($socket, base64_encode($password), [235]);
        }

        smtp_send_command($socket, 'MAIL FROM:<' . $fromAddress . '>', [250]);
        smtp_send_command($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
        smtp_send_command($socket, 'DATA', [354]);

        $headers = [
            'Date: ' . date('r'),
            'From: ' . ($fromName !== '' ? ($fromName . ' <' . $fromAddress . '>') : $fromAddress),
            'To: ' . $to,
            'Subject: ' . $subject,
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit'
        ];
        $messageData = implode("\r\n", $headers) . "\r\n\r\n" . str_replace(["\r\n.", "\n."], ["\r\n..", "\n.."], $body) . "\r\n.";
        smtp_send_command($socket, $messageData, [250]);
        smtp_send_command($socket, 'QUIT', [221]);
    } catch (Exception $e) {
        fclose($socket);
        return ['success' => false, 'message' => $e->getMessage()];
    }

    fclose($socket);
    return ['success' => true];
}

function send_email_message($to, $subject, $body) {
    $settings = get_notification_settings();
    $fromAddress = trim($settings['email_from_address'] ?? '');
    $fromName = trim($settings['email_from_name'] ?? EMAIL_FROM_NAME);

    if ($to === '' || !filter_var($to, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Patient email address is missing or invalid'];
    }

    if ($fromAddress === '' || !filter_var($fromAddress, FILTER_VALIDATE_EMAIL)) {
        return ['success' => false, 'message' => 'Email sender address is missing or invalid'];
    }

    if (trim($settings['email_smtp_host'] ?? '') !== '') {
        return send_email_via_smtp($to, $subject, $body, $settings);
    }

    $encodedName = str_replace(["\r", "\n"], '', $fromName !== '' ? $fromName : EMAIL_FROM_NAME);
    $safeSubject = str_replace(["\r", "\n"], '', trim($subject));
    $headers = [
        'MIME-Version: 1.0',
        'Content-Type: text/plain; charset=UTF-8',
        'From: ' . ($encodedName !== '' ? ($encodedName . ' <' . $fromAddress . '>') : $fromAddress),
        'Reply-To: ' . $fromAddress,
        'X-Mailer: PHP/' . phpversion()
    ];

    $sent = @mail($to, $safeSubject, $body, implode("\r\n", $headers));
    if (!$sent) {
        return ['success' => false, 'message' => 'PHP mail() failed. Configure mail delivery on the server.'];
    }

    return ['success' => true];
}

function send_twilio_message($to, $body, $channel = 'sms') {
    $settings = get_notification_settings();

    if (!function_exists('curl_init')) {
        return ['success' => false, 'message' => 'cURL is not enabled'];
    }

    if (empty($settings['twilio_account_sid']) || empty($settings['twilio_auth_token'])) {
        return ['success' => false, 'message' => 'Twilio credentials are missing'];
    }

    $from = $channel === 'whatsapp' ? ($settings['twilio_whatsapp_from'] ?? '') : ($settings['twilio_sms_from'] ?? '');
    if (!$from) {
        return ['success' => false, 'message' => 'Twilio sender is missing for ' . $channel];
    }

    $formattedTo = $to;
    if ($channel === 'whatsapp') {
        $formattedTo = strpos($to, 'whatsapp:') === 0 ? $to : 'whatsapp:' . $to;
    }

    $url = 'https://api.twilio.com/2010-04-01/Accounts/' . $settings['twilio_account_sid'] . '/Messages.json';
    $payload = http_build_query([
        'To' => $formattedTo,
        'From' => $from,
        'Body' => $body
    ]);

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POSTFIELDS => $payload,
        CURLOPT_USERPWD => $settings['twilio_account_sid'] . ':' . $settings['twilio_auth_token'],
        CURLOPT_HTTPAUTH => CURLAUTH_BASIC,
        CURLOPT_TIMEOUT => 20
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['success' => false, 'message' => $error];
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        $message = 'Twilio request failed';
        $decodedResponse = json_decode($response, true);
        if (is_array($decodedResponse)) {
            $twilioMessage = trim($decodedResponse['message'] ?? '');
            $twilioCode = isset($decodedResponse['code']) ? (string) $decodedResponse['code'] : '';
            if ($twilioMessage !== '') {
                $message = $twilioCode !== '' ? ('Twilio error ' . $twilioCode . ': ' . $twilioMessage) : $twilioMessage;
            }
        }

        return ['success' => false, 'message' => $message, 'response' => $response];
    }

    return ['success' => true, 'response' => $response];
}

function send_sim_gateway_message($to, $body) {
    $settings = get_notification_settings();

    if (!function_exists('curl_init')) {
        return ['success' => false, 'message' => 'cURL is not enabled'];
    }

    $gatewayUrl = trim($settings['sim_gateway_url'] ?? '');
    if ($gatewayUrl === '') {
        return ['success' => false, 'message' => 'SIM gateway URL is missing'];
    }

    $payload = [
        'deviceId' => trim($settings['sim_gateway_device_id'] ?? ''),
        'phoneNumber' => $to,
        'message' => $body
    ];

    if ($payload['deviceId'] === '') {
        return ['success' => false, 'message' => 'SimGate device ID is missing'];
    }

    $headers = ['Content-Type: application/json'];
    $apiKey = trim($settings['sim_gateway_api_key'] ?? '');
    if ($apiKey !== '') {
        $headers[] = 'x-api-key: ' . $apiKey;
    } else {
        return ['success' => false, 'message' => 'SimGate API key is missing'];
    }

    $ch = curl_init($gatewayUrl);
    curl_setopt_array($ch, [
        CURLOPT_POST => true,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_TIMEOUT => 20
    ]);

    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $contentType = (string) curl_getinfo($ch, CURLINFO_CONTENT_TYPE);
    $error = curl_error($ch);
    curl_close($ch);

    if ($error) {
        return ['success' => false, 'message' => $error];
    }

    if ($httpCode < 200 || $httpCode >= 300) {
        return ['success' => false, 'message' => 'SIM gateway request failed', 'response' => $response];
    }

    $trimmedResponse = ltrim((string) $response);
    if (stripos($contentType, 'text/html') !== false || stripos($trimmedResponse, '<!DOCTYPE html') === 0 || stripos($trimmedResponse, '<html') === 0) {
        return [
            'success' => false,
            'message' => 'SIM gateway returned an HTML page instead of an SMS API response. Use the send-message API endpoint, not the device registration link.',
            'response' => $response
        ];
    }

    if (stripos($contentType, 'application/json') !== false) {
        $decoded = json_decode($response, true);
        if (is_array($decoded)) {
            if (isset($decoded['success']) && !$decoded['success']) {
                return ['success' => false, 'message' => trim((string) ($decoded['message'] ?? 'SimGate rejected the request')), 'response' => $response];
            }

            $status = strtolower(trim((string) ($decoded['status'] ?? '')));
            if (in_array($status, ['error', 'failed', 'rejected'], true)) {
                return ['success' => false, 'message' => trim((string) ($decoded['message'] ?? 'SimGate rejected the request')), 'response' => $response];
            }
        }
    }

    return ['success' => true, 'response' => $response];
}

function send_patient_registration_notification($patient) {
    $settings = get_notification_settings();

    if (empty($settings['enabled'])) {
        return ['success' => false, 'message' => 'Notifications disabled'];
    }

    $phone = normalize_phone_number($patient['phone'] ?? '');
    if (!$phone) {
        return ['success' => false, 'message' => 'Patient phone number is missing'];
    }

    $message = build_patient_registration_message($patient);
    $channelSetting = strtolower($settings['channel'] ?? 'sms');
    $channels = $channelSetting === 'both' ? ['sms', 'whatsapp'] : [$channelSetting];
    $results = [];
    $sentCount = 0;

    foreach ($channels as $channel) {
        if (($settings['provider'] ?? 'twilio') === 'twilio') {
            $result = send_twilio_message($phone, $message, $channel);
        } else if (($settings['provider'] ?? '') === 'sim_gateway') {
            if ($channel !== 'sms') {
                $result = ['success' => false, 'message' => 'SIM gateway supports SMS only'];
            } else {
                $result = send_sim_gateway_message($phone, $message);
            }
        } else {
            $result = ['success' => false, 'message' => 'Unsupported notification provider'];
        }

        $results[$channel] = $result;
        if (!empty($result['success'])) {
            $sentCount++;
        }
    }

    if (!empty($settings['email_enabled'])) {
        $emailResult = send_email_message(
            trim((string)($patient['email'] ?? '')),
            'HMS Registration Confirmation',
            $message
        );
        $results['email'] = $emailResult;
        if (!empty($emailResult['success'])) {
            $sentCount++;
        }
    }

    log_notification_event('Patient ' . ($patient['patient_id'] ?? 'N/A') . ' notification result: ' . json_encode($results));

    return [
        'success' => $sentCount > 0,
        'message' => $sentCount > 0 ? 'Notification sent' : 'Notification not sent',
        'error_message' => $sentCount > 0 ? '' : collect_notification_error_message($results),
        'results' => $results
    ];
}

function get_patient_notification_contact($patient_id) {
    global $conn;

    $patient_id = (int) $patient_id;
    if ($patient_id <= 0) {
        return null;
    }

    $sql = "SELECT patient_id, first_name, last_name, phone, email FROM patients WHERE patient_id = ?";
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return null;
    }

    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows === 0) {
        return null;
    }

    return $result->fetch_assoc();
}

function send_patient_event_notification($patient_id, $message) {
    $settings = get_notification_settings();
    if (empty($settings['enabled'])) {
        return ['success' => false, 'message' => 'Notifications disabled', 'error_message' => ''];
    }

    $patient = get_patient_notification_contact($patient_id);
    if (!$patient) {
        return ['success' => false, 'message' => 'Patient not found for notification', 'error_message' => 'Patient not found for notification'];
    }

    $phone = normalize_phone_number($patient['phone'] ?? '');
    if ($phone === '') {
        return ['success' => false, 'message' => 'Patient phone number is missing', 'error_message' => 'Patient phone number is missing'];
    }

    $channelSetting = strtolower($settings['channel'] ?? 'sms');
    $channels = $channelSetting === 'both' ? ['sms', 'whatsapp'] : [$channelSetting];
    $results = [];
    $sentCount = 0;

    foreach ($channels as $channel) {
        if (($settings['provider'] ?? 'twilio') === 'twilio') {
            $result = send_twilio_message($phone, $message, $channel);
        } else if (($settings['provider'] ?? '') === 'sim_gateway') {
            if ($channel !== 'sms') {
                $result = ['success' => false, 'message' => 'SIM gateway supports SMS only'];
            } else {
                $result = send_sim_gateway_message($phone, $message);
            }
        } else {
            $result = ['success' => false, 'message' => 'Unsupported notification provider'];
        }

        $results[$channel] = $result;
        if (!empty($result['success'])) {
            $sentCount++;
        }
    }

    if (!empty($settings['email_enabled'])) {
        $emailResult = send_email_message(
            trim((string)($patient['email'] ?? '')),
            'HMS Patient Update',
            $message
        );
        $results['email'] = $emailResult;
        if (!empty($emailResult['success'])) {
            $sentCount++;
        }
    }

    log_notification_event('Patient ' . $patient_id . ' event notification result: ' . json_encode($results));

    return [
        'success' => $sentCount > 0,
        'message' => $sentCount > 0 ? 'Notification sent' : 'Notification not sent',
        'error_message' => $sentCount > 0 ? '' : collect_notification_error_message($results),
        'results' => $results
    ];
}

function build_notification_aware_message($baseMessage, $notification) {
    $settings = get_notification_settings();
    if (empty($settings['enabled']) || !is_array($notification)) {
        return $baseMessage;
    }

    if (!empty($notification['success'])) {
        $channels = [];
        foreach (($notification['results'] ?? []) as $channel => $result) {
            if (!empty($result['success'])) {
                $channels[] = strtoupper(str_replace('_', ' ', $channel));
            }
        }

        if (!empty($channels)) {
            return $baseMessage . ' and notification sent via ' . implode(' + ', $channels);
        }

        return $baseMessage . ' and notification sent';
    }

    $message = $baseMessage . ' but notification failed';
    if (!empty($notification['error_message'])) {
        $message .= ': ' . $notification['error_message'];
    }

    return $message;
}

function collect_notification_error_message($results) {
    if (!is_array($results)) {
        return '';
    }

    foreach ($results as $channel => $result) {
        if (!empty($result['success'])) {
            continue;
        }

        $message = trim($result['message'] ?? '');
        if ($message !== '') {
            return strtoupper($channel) . ': ' . $message;
        }
    }

    return '';
}
?>
