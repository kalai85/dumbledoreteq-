<?php
/**
 * Student Registration Handler
 * DUMBLEDORE TEQ Training Institute
 * 
 * Handles form submission, validation, and database storage
 * Generates certificates for registered students
 */

header('Content-Type: application/json');

// Include database configuration
require_once 'config.php';

// Check if form is submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    try {
        // Get and sanitize form data
        $full_name = sanitize_input($_POST['fullName'] ?? '');
        $email = sanitize_input($_POST['email'] ?? '');
        $phone_number = sanitize_input($_POST['phoneNumber'] ?? '');
        $course_name = sanitize_input($_POST['course'] ?? '');
        $course_duration = sanitize_input($_POST['duration'] ?? '');
        
        // Validate required fields
        if (empty($full_name) || empty($email) || empty($phone_number) || empty($course_name) || empty($course_duration)) {
            send_json_response(false, 'All fields are required.');
        }
        
        // Validate name (letters and spaces only)
        if (!preg_match('/^[a-zA-Z\s]+$/', $full_name)) {
            send_json_response(false, 'Full name can only contain letters and spaces.');
        }
        
        // Validate email format
        if (!validate_email($email)) {
            send_json_response(false, 'Invalid email format. Please enter a valid email address.');
        }
        
        // Validate phone number
        if (!validate_phone($phone_number)) {
            send_json_response(false, 'Invalid phone number. Please enter a valid phone number (10-15 digits).');
        }
        
        // Check if email already exists
        $check_email_sql = "SELECT id FROM student_registrations WHERE email = ?";
        $stmt = $conn->prepare($check_email_sql);
        
        if (!$stmt) {
            throw new Exception('Database prepare error: ' . $conn->error);
        }
        
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            send_json_response(false, 'This email is already registered. Please use a different email address.');
        }
        
        $stmt->close();
        
        // Validate course name exists in courses table
        $check_course_sql = "SELECT id FROM courses WHERE course_name = ?";
        $stmt = $conn->prepare($check_course_sql);
        
        if (!$stmt) {
            throw new Exception('Database prepare error: ' . $conn->error);
        }
        
        $stmt->bind_param('s', $course_name);
        $stmt->execute();
        $course_result = $stmt->get_result();
        
        if ($course_result->num_rows === 0) {
            send_json_response(false, 'Invalid course selected. Please select a valid course.');
        }
        
        $stmt->close();
        
        // Generate unique certificate number
        $certificate_number = generate_certificate_number($course_name);
        
        // Insert registration data into database
        $insert_sql = "INSERT INTO student_registrations 
                      (full_name, email, phone_number, course_name, course_duration, certificate_number, status)
                      VALUES (?, ?, ?, ?, ?, ?, 'registered')";
        
        $stmt = $conn->prepare($insert_sql);
        
        if (!$stmt) {
            throw new Exception('Database prepare error: ' . $conn->error);
        }
        
        $stmt->bind_param('ssssss', $full_name, $email, $phone_number, $course_name, $course_duration, $certificate_number);
        
        if (!$stmt->execute()) {
            throw new Exception('Error executing insert statement: ' . $stmt->error);
        }
        
        $student_id = $stmt->insert_id;
        $stmt->close();
        
        // Log the registration activity
        log_activity("New registration: $full_name ($email) for $course_name", 'registration');
        
        // Prepare success response with student details
        $response_data = [
            'student_id' => $student_id,
            'certificate_number' => $certificate_number,
            'course_name' => $course_name,
            'student_name' => $full_name
        ];
        
        send_json_response(true, 'Registration successful! Your certificate number is: ' . $certificate_number, $response_data);
        
    } catch (Exception $e) {
        // Log error
        error_log('Registration Error: ' . $e->getMessage());
        
        // Send error response
        send_json_response(false, 'An error occurred during registration. Please try again later.');
    }
    
} else if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    
    // Handle certificate retrieval request
    try {
        $certificate_number = sanitize_input($_GET['cert'] ?? '');
        
        if (empty($certificate_number)) {
            send_json_response(false, 'Certificate number is required.');
        }
        
        // Fetch certificate data
        $cert_sql = "SELECT * FROM student_registrations WHERE certificate_number = ?";
        $stmt = $conn->prepare($cert_sql);
        
        if (!$stmt) {
            throw new Exception('Database prepare error: ' . $conn->error);
        }
        
        $stmt->bind_param('s', $certificate_number);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            send_json_response(false, 'Certificate not found. Please check the certificate number.');
        }
        
        $certificate_data = $result->fetch_assoc();
        $stmt->close();
        
        send_json_response(true, 'Certificate found', $certificate_data);
        
    } catch (Exception $e) {
        error_log('Certificate Retrieval Error: ' . $e->getMessage());
        send_json_response(false, 'An error occurred while retrieving the certificate.');
    }
    
} else {
    send_json_response(false, 'Invalid request method. Please use POST or GET.');
}

?>
