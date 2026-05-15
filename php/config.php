<?php
/**
 * Database Configuration File
 * DUMBLEDORE TEQ Training Institute
 * 
 * This file contains all database connection settings
 * and global configuration variables
 */

// Database Connection Settings
define('DB_HOST', 'localhost');          // Database host
define('DB_USER', 'root');               // Database username (XAMPP default)
define('DB_PASS', '');                   // Database password (XAMPP default - empty)
define('DB_NAME', 'dumbledore_teq');     // Database name

// Website Configuration
define('SITE_NAME', 'DUMBLEDORE TEQ');
define('SITE_URL', 'http://localhost/app%20teq');
define('ADMIN_EMAIL', 'admin@dumbledoreteq.com');

// Timezone Setting
date_default_timezone_set('UTC');

// Error Reporting (Development - Set to 0 in Production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Create Database Connection
try {
    $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
    
    // Check connection
    if ($conn->connect_error) {
        throw new Exception("Connection failed: " . $conn->connect_error);
    }
    
    // Set charset to UTF-8
    $conn->set_charset("utf8mb4");
    
    // Enable error mode for mysqli
    mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
    
} catch (Exception $e) {
    // Log error (in production, don't display to user)
    error_log($e->getMessage());
    die("Database connection error. Please try again later.");
}

/**
 * Function to sanitize user input
 * Prevents SQL Injection attacks
 * 
 * @param string $input User input to sanitize
 * @return string Sanitized input
 */
function sanitize_input($input) {
    global $conn;
    return $conn->real_escape_string(trim(htmlspecialchars($input, ENT_QUOTES, 'UTF-8')));
}

/**
 * Function to validate email
 * 
 * @param string $email Email to validate
 * @return boolean True if valid email, False otherwise
 */
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

/**
 * Function to validate phone number
 * Accepts formats: 10 digit number, with dashes, with country code
 * 
 * @param string $phone Phone number to validate
 * @return boolean True if valid phone, False otherwise
 */
function validate_phone($phone) {
    $phone = preg_replace('/[^0-9]/', '', $phone);
    return strlen($phone) >= 10 && strlen($phone) <= 15;
}

/**
 * Function to generate unique certificate number
 * Format: DT-COURSE-DATE-RANDOM
 * 
 * @param string $course_name Course name for certificate
 * @return string Certificate number
 */
function generate_certificate_number($course_name) {
    $course_abbr = strtoupper(substr(str_replace(' ', '', $course_name), 0, 3));
    $date_part = date('Ymd');
    $random_part = strtoupper(substr(uniqid(), -6));
    
    return "DT-{$course_abbr}-{$date_part}-{$random_part}";
}

/**
 * Function to format certificate date
 * 
 * @param string $date Date string
 * @return string Formatted date
 */
function format_certificate_date($date) {
    return date('l, F j, Y', strtotime($date));
}

/**
 * Function to log activity
 * 
 * @param string $activity Activity description
 * @param string $type Activity type (registration, certificate, etc.)
 * @return void
 */
function log_activity($activity, $type = 'general') {
    $log_file = __DIR__ . '/../logs/activity.log';
    
    // Create logs directory if it doesn't exist
    if (!is_dir(__DIR__ . '/../logs')) {
        mkdir(__DIR__ . '/../logs', 0755, true);
    }
    
    $timestamp = date('Y-m-d H:i:s');
    $log_message = "[$timestamp] [$type] $activity\n";
    
    file_put_contents($log_file, $log_message, FILE_APPEND);
}

/**
 * Function to send response in JSON format
 * 
 * @param boolean $success Success status
 * @param string $message Response message
 * @param array $data Additional data (optional)
 * @return void
 */
function send_json_response($success, $message, $data = []) {
    header('Content-Type: application/json');
    
    $response = [
        'success' => $success,
        'message' => $message,
        'data' => $data
    ];
    
    echo json_encode($response);
    exit;
}

?>
