# 👨‍💻 DUMBLEDORE TEQ - Developer Reference Guide

Complete reference for customizing and extending the project.

## Table of Contents
1. [HTML Structure](#html-structure)
2. [CSS Customization](#css-customization)
3. [JavaScript Functions](#javascript-functions)
4. [PHP Backend](#php-backend)
5. [Database Operations](#database-operations)
6. [Adding Features](#adding-features)
7. [Best Practices](#best-practices)

---

## HTML Structure

### Main Page Structure (index.php)

```
index.php
├── Navbar Section
├── Hero Section
├── About Section
├── Courses Section
├── Course Modal (Bootstrap)
├── Statistics Section
├── Registration Form Section
├── Testimonials Section
├── Certificate Section
├── Contact Section
├── Footer Section
└── Scroll to Top Button
```

### Key HTML Classes & IDs

**Navbar:**
```html
#themeToggle          - Dark/Light mode toggle button
.navbar               - Main navigation bar
.nav-link            - Navigation links
```

**Sections:**
```html
#home                - Hero section
#about               - About company
#courses             - Courses listing
#stats               - Statistics
#register            - Registration form
#contact             - Contact information
```

**Forms:**
```html
#registrationForm    - Main registration form
#fullName           - Student full name input
#email              - Email input
#phoneNumber        - Phone input
#course             - Course selection dropdown
#duration           - Duration/Timing selection
#formMessage        - Form response message
```

---

## CSS Customization

### CSS Variables (Global Theme)

Located in `css/style.css`:

```css
:root {
    --primary-color: #00d4ff;        /* Cyan - Main accent */
    --secondary-color: #667eea;      /* Purple - Secondary accent */
    --dark-bg: #0f0f23;             /* Main dark background */
    --darker-bg: #0a0a1a;           /* Darker background */
    --light-bg: #ffffff;             /* Light background */
    --light-text: #ffffff;           /* Light text */
    --dark-text: #1a1a1a;           /* Dark text */
    --border-color: rgba(0, 212, 255, 0.1);  /* Border color */
    --shadow: 0 10px 40px rgba(0, 212, 255, 0.2);  /* Shadow */
}
```

### Change Theme Colors

**Example: To change primary color from cyan to green:**

```css
:root {
    --primary-color: #00ff00;        /* Change to green */
}
```

This will automatically update all elements using `var(--primary-color)`.

### Change for Light Mode

```css
[data-theme="light"] {
    --primary-color: #667eea;
    --dark-text: #333333;
    /* ... other variables */
}
```

### Responsive Breakpoints

```css
/* Large Desktop */
@media (min-width: 1200px) { }

/* Tablet */
@media (max-width: 768px) { }

/* Mobile */
@media (max-width: 480px) { }
```

### Useful CSS Classes

```css
.btn-primary-custom      - Primary button styling
.btn-outline-custom      - Outline button styling
.course-card            - Course card styling
.form-container         - Form wrapper styling
.hero-title             - Large heading styling
.section-title          - Section heading styling
```

---

## JavaScript Functions

### Core Functions

#### Theme Management

```javascript
// Initialize theme system
initTheme()

// Apply theme (light/dark)
applyTheme('light')  // or 'dark'
```

#### Animations

```javascript
// Initialize AOS (Animate On Scroll)
initAnimations()

// Available animations:
// data-aos="fade-up"
// data-aos="fade-down"
// data-aos="fade-left"
// data-aos="fade-right"
// data-aos="zoom-in"
// data-aos-duration="800"
// data-aos-delay="100"
```

#### Form Handling

```javascript
// Initialize form validation and submission
initFormHandling()

// Manual form submission
document.getElementById('registrationForm').submit()
```

#### Scroll Functions

```javascript
// Scroll to top of page
scrollToTop()

// Smooth scroll to element
element.scrollIntoView({ behavior: 'smooth' })
```

### Utility Functions

```javascript
// Validate email
validateEmail('user@example.com')

// Validate phone number
validatePhone('9876543210')

// Format date
formatDate(new Date())

// Show notification
showNotification('Message', 'success', 3000)
```

### Custom Functions

#### Add New Animation

```javascript
// In index.html, add to element:
<div data-aos="fade-up" data-aos-delay="100">Content</div>

// In js/script.js, no additional code needed
// AOS library handles it automatically
```

#### Add Form Validation

```javascript
// In js/script.js, add to initFormHandling():
if (!/^[0-9]{10}$/.test(phoneNumber)) {
    showNotification('Invalid phone number', 'error');
    return;
}
```

---

## PHP Backend

### Configuration File (php/config.php)

**Database Connection:**
```php
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
```

**Helper Functions:**
```php
sanitize_input($input)           // Prevent SQL injection
validate_email($email)           // Email validation
validate_phone($phone)           // Phone validation
generate_certificate_number()    // Generate unique cert
send_json_response()             // Return JSON response
log_activity($message, $type)    // Log activities
```

### Registration Handler (php/register.php)

**Form Processing:**
```php
// Receives: POST request with form data
// Returns: JSON response with success/error

// Input data:
$_POST['fullName']
$_POST['email']
$_POST['phoneNumber']
$_POST['course']
$_POST['duration']

// Output:
{
    "success": true/false,
    "message": "Message text",
    "data": {
        "student_id": 1,
        "certificate_number": "DT-WEB-20240513-XXXXX"
    }
}
```

**Validation:**
- All fields required
- Name: letters and spaces only
- Email: valid email format
- Phone: 10-15 digits
- No duplicate emails
- Course must exist

### Certificate Page (php/certificate.php)

**Parameters:**
```
GET ?cert=CERTIFICATE-NUMBER

// Example:
http://localhost/app%20teq/php/certificate.php?cert=DT-WEB-20240513-XXXXX
```

**Output:**
- Professional certificate HTML
- Printable format
- Student details
- Course information

---

## Database Operations

### Adding a Course

```sql
INSERT INTO courses (
    course_name, 
    description, 
    duration_weeks, 
    technologies, 
    internship_support, 
    project_details, 
    available_timings
) VALUES (
    'New Course',
    'Description of course',
    8,
    '["Tech1", "Tech2"]',
    TRUE,
    'Project details',
    '["9:00 AM - 12:00 PM", "6:00 PM - 9:00 PM"]'
);
```

### Update Student Status

```php
$student_id = 1;
$new_status = 'completed';  // registered, in_progress, completed

$sql = "UPDATE student_registrations 
        SET status = ? 
        WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('si', $new_status, $student_id);
$stmt->execute();
```

### Get Student Registrations

```php
$sql = "SELECT * FROM student_registrations 
        WHERE course_name = ? 
        ORDER BY registration_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $course_name);
$stmt->execute();
$result = $stmt->get_result();
```

### Export Data

```php
$sql = "SELECT * FROM student_registrations";
$result = $conn->query($sql);

$filename = "registrations_" . date('Y-m-d') . ".csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename=' . $filename);

$output = fopen('php://output', 'w');
while($row = $result->fetch_assoc()) {
    fputcsv($output, $row);
}
fclose($output);
```

---

## Adding Features

### Add New Course

**Step 1:** Update database

```sql
INSERT INTO courses (...) VALUES (...);
```

**Step 2:** Update courseData in js/script.js

```javascript
'New Course': {
    description: '...',
    duration: '...',
    technologies: [...],
    syllabus: [...],
    internship: '...',
    projects: [...],
    timings: [...]
}
```

**Step 3:** Add course card in index.php

```html
<div class="col-md-6 col-lg-4" data-aos="fade-up">
    <div class="course-card">
        <div class="course-icon">
            <i class="fas fa-icon-name"></i>
        </div>
        <h3>New Course</h3>
        <!-- ... -->
    </div>
</div>
```

### Add New Section

**Step 1:** Add ID and HTML in index.php

```html
<section id="newsection" class="new-section py-5">
    <div class="container">
        <!-- Content -->
    </div>
</section>
```

**Step 2:** Add CSS in style.css

```css
.new-section {
    background: var(--darker-bg);
    padding: 5rem 0;
}

.new-section .title {
    color: var(--primary-color);
}
```

**Step 3:** Add navigation link

```html
<li class="nav-item">
    <a class="nav-link smooth-scroll" href="#newsection">New Section</a>
</li>
```

### Add Email Notifications

**Step 1:** Install PHPMailer

```bash
composer require phpmailer/phpmailer
```

**Step 2:** Add to register.php

```php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);
$mail->addAddress($email);
$mail->Subject = 'Registration Successful';
$mail->Body = 'Your certificate: ' . $certificate_number;
$mail->send();
```

### Add Student Dashboard

**Step 1:** Create student portal file

```php
// php/student_portal.php
<?php
require_once 'config.php';

// Get student by certificate number
$cert = $_GET['cert'];
$sql = "SELECT * FROM student_registrations WHERE certificate_number = ?";
// ... fetch and display
```

**Step 2:** Add login functionality

```php
// Add authentication check
if (!isset($_GET['cert']) || empty($_GET['cert'])) {
    die("Access denied");
}
```

### Add Admin Panel

**Step 1:** Create admin folder

```
admin/
├── index.php          (admin dashboard)
├── students.php       (manage students)
├── courses.php        (manage courses)
├── certificates.php   (manage certificates)
└── css/
```

**Step 2:** Add login

```php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
}
```

---

## Best Practices

### 1. Security

```php
// ✓ Good - Use prepared statements
$stmt = $conn->prepare("SELECT * FROM table WHERE email = ?");
$stmt->bind_param('s', $email);

// ✗ Bad - Direct query with user input
$sql = "SELECT * FROM table WHERE email = '$email'";
```

### 2. Input Validation

```php
// ✓ Good - Validate and sanitize
$input = sanitize_input($_POST['name']);
if (empty($input)) {
    send_json_response(false, 'Field required');
}

// ✗ Bad - No validation
$input = $_POST['name'];
```

### 3. Error Handling

```php
// ✓ Good - Try-catch blocks
try {
    $result = $conn->query($sql);
} catch (Exception $e) {
    error_log($e->getMessage());
    send_json_response(false, 'Error occurred');
}

// ✗ Bad - No error handling
$result = $conn->query($sql);
```

### 4. Code Organization

```
✓ Good structure:
- Separate concerns (HTML, CSS, JS, PHP)
- Reusable functions
- Clear naming conventions
- Comments for complex logic

✗ Bad structure:
- Mixed code in single file
- Duplicate functions
- Unclear variable names
- No comments
```

### 5. Database Design

```sql
-- ✓ Good - Proper indexes
CREATE INDEX idx_email ON student_registrations(email);

-- ✗ Bad - No indexes
CREATE TABLE student_registrations (...);
```

### 6. Performance

```javascript
// ✓ Good - Event delegation
document.addEventListener('click', function(e) {
    if (e.target.matches('.button-class')) {
        // Handle click
    }
});

// ✗ Bad - Multiple listeners
document.querySelectorAll('.button-class').forEach(btn => {
    btn.addEventListener('click', handler);
});
```

### 7. Code Comments

```php
/**
 * Process student registration
 * 
 * @param array $data Registration data
 * @return array Response array
 */
function processRegistration($data) {
    // Validation logic
    // Database operations
    // Return response
}
```

---

## Useful Resources

- **Bootstrap 5:** https://getbootstrap.com/docs/5.0
- **Font Awesome:** https://fontawesome.com/icons
- **AOS Library:** https://michalsnik.github.io/aos/
- **PHP Manual:** https://www.php.net/manual/
- **MySQL Reference:** https://dev.mysql.com/doc/
- **JavaScript ES6:** https://developer.mozilla.org/en-US/docs/Web/JavaScript

---

## Common Tasks

### Change Site Title

```html
<!-- In index.php head section -->
<title>New Site Title</title>
```

### Change Logo Text

```html
<!-- In navbar -->
<a class="navbar-brand fw-bold" href="#home">
    Your Logo Text
</a>
```

### Add Social Media Links

```html
<!-- In footer -->
<a href="https://facebook.com/yourpage" title="Facebook">
    <i class="fab fa-facebook"></i>
</a>
```

### Change Contact Information

```html
<!-- In contact section -->
<p>+91 Your Phone Number</p>
<p>your.email@example.com</p>
```

---

## Debugging Tips

### Check Browser Console
```
F12 → Console tab → Look for JavaScript errors
```

### Check PHP Errors
```
Look in: C:\xampp\apache\logs\error.log
```

### Debug PHP Variables
```php
echo "<pre>";
var_dump($variable);
echo "</pre>";
```

### Check Database
```
1. Open phpMyAdmin
2. Select database
3. Browse tables
4. Check data integrity
```

### Network Debugging
```
F12 → Network tab → Look for failed requests
Check response details for API errors
```

---

## Version Info

- **Version:** 1.0.0
- **Created:** May 2024
- **PHP Version:** 7.4+
- **MySQL Version:** 5.7+
- **Bootstrap Version:** 5.3.0

---

**Happy Development! 🎓**

For questions or support, refer to README.md or SETUP_GUIDE.md
