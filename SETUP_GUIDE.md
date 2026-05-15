# 🎓 DUMBLEDORE TEQ - Detailed Setup Guide

Complete step-by-step instructions to get the training institute website up and running.

## Table of Contents
1. [Prerequisites Installation](#prerequisites-installation)
2. [Project Setup](#project-setup)
3. [Database Configuration](#database-configuration)
4. [Testing](#testing)
5. [Troubleshooting](#troubleshooting)

---

## Prerequisites Installation

### Step 1: Install XAMPP

#### Windows:
1. Download XAMPP from: https://www.apachefriends.org/download.html
2. Choose the latest version with PHP 7.4+
3. Run the installer (.exe file)
4. Follow the installation wizard
5. Select components: Apache, MySQL, PHP
6. Choose installation directory (e.g., C:\xampp)
7. Complete the installation

#### macOS:
1. Download XAMPP for Mac
2. Open the downloaded .dmg file
3. Drag XAMPP icon to Applications folder
4. Follow the installation steps

#### Linux:
```bash
# Download and run installer
chmod +x xampp-linux-installer.run
sudo ./xampp-linux-installer.run
```

### Step 2: Verify XAMPP Installation

1. Open XAMPP Control Panel
2. Look for Apache and MySQL modules
3. Note the installation location

### Step 3: Install Code Editor (Optional)

Download Visual Studio Code or your preferred editor:
- https://code.visualstudio.com/

---

## Project Setup

### Step 1: Download Project Files

The project should already be placed in:
```
C:\xampp\htdocs\app teq\
```

Verify the folder contains:
- index.php
- css/ folder
- js/ folder
- php/ folder
- database/ folder
- images/ folder
- README.md

### Step 2: Start XAMPP Services

#### Windows:
1. Open XAMPP Control Panel
2. Click "Start" button next to Apache
   - Status should show GREEN
3. Click "Start" button next to MySQL
   - Status should show GREEN

#### macOS/Linux:
```bash
# If using command line
sudo /Applications/XAMPP/xamppfiles/xampp start
# or access through GUI if available
```

### Step 3: Verify Services

#### Check Apache:
1. Open browser
2. Go to http://localhost
3. Should see XAMPP welcome page with "Apache is running"

#### Check MySQL:
1. Go to http://localhost/phpmyadmin
2. Should see phpMyAdmin interface
3. No errors should appear

---

## Database Configuration

### Step 1: Create Database

1. Open http://localhost/phpmyadmin in your browser
2. Look for "Create database" section
3. Database name: `dumbledore_teq`
4. Collation: `utf8mb4_unicode_ci`
5. Click "Create"

You should see a success message.

### Step 2: Import Database Structure

1. In phpMyAdmin, click on the `dumbledore_teq` database
2. Click "Import" tab
3. Click "Choose File"
4. Navigate to: `app teq\database\database.sql`
5. Click "Go" or "Import"
6. Wait for the import to complete
7. You should see success message

### Step 3: Verify Database Tables

1. In phpMyAdmin, expand `dumbledore_teq` database
2. You should see these tables:
   - student_registrations
   - courses
   - certificates
   - feedback

If all tables are present, database setup is complete! ✓

### Step 4: Verify PHP Connection

1. Open notepad and create a test file
2. Save as: `C:\xampp\htdocs\app teq\test.php`
3. Add this code:
```php
<?php
require_once 'php/config.php';

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

echo "Database connection successful!";
$conn->close();
?>
```

4. Open http://localhost/app%20teq/test.php
5. Should see: "Database connection successful!"
6. Delete test.php after verification

---

## Testing

### Step 1: Access the Website

Open your browser and go to:
```
http://localhost/app%20teq
```

Or if the space causes issues:
```
http://localhost/appteq
```

You should see the DUMBLEDORE TEQ homepage with:
- Navigation bar with logo
- Hero section
- Course cards
- Registration form
- Footer

### Step 2: Test Navigation

1. Click on navigation links (Home, About, Courses, etc.)
2. Page should scroll smoothly to each section
3. Click on hamburger menu (mobile view)
4. Menu should expand/collapse

### Step 3: Test Dark Mode

1. Click moon icon in top-right navbar
2. Page should switch to light mode
3. Click sun icon to switch back to dark mode

### Step 4: Test Course Details

1. Go to "Courses" section
2. Click "View Details" on any course card
3. Modal popup should appear with course information
4. Click "Close" to close modal

### Step 5: Test Registration Form

1. Go to "Register" section
2. Fill in all fields:
   - Full Name: John Doe
   - Email: john@example.com
   - Phone: 9876543210
   - Course: Web Development
   - Duration: 9:00 AM - 12:00 PM
3. Check "I agree to terms and conditions"
4. Click "Register Now"
5. Should see success message with certificate number
6. You should be redirected to certificate page

### Step 6: Test Certificate Verification

1. From the previous registration, note the certificate number
2. Go to Certificate section
3. Enter the certificate number
4. Click "Verify"
5. You should see your certificate

### Step 7: Test Print Certificate

1. On the certificate page
2. Click "Print Certificate"
3. Browser print dialog should open
4. You can print to PDF or physical printer

### Step 8: Check Database

1. Go to http://localhost/phpmyadmin
2. Select `dumbledore_teq` database
3. Click `student_registrations` table
4. You should see your registration record

---

## Troubleshooting

### Issue 1: Can't Access Website

**Symptom:** Page shows 404 or "not found"

**Solutions:**
```
a) Check if Apache is running (green status in XAMPP)
b) Try different URLs:
   - http://localhost/app%20teq
   - http://localhost/appteq
   - http://127.0.0.1/app%20teq
c) Check folder name - must be exactly "app teq" with space
d) Verify files are in C:\xampp\htdocs\app teq\
```

### Issue 2: Database Connection Error

**Symptom:** "Connection failed" or "Cannot connect to database"

**Solutions:**
```
a) Verify MySQL is running (green status in XAMPP)
b) Open phpMyAdmin and check if it loads
c) Check if database "dumbledore_teq" exists
d) Verify php/config.php settings:
   - DB_HOST: localhost
   - DB_USER: root
   - DB_PASS: (empty for XAMPP)
   - DB_NAME: dumbledore_teq
```

### Issue 3: Form Submission Fails

**Symptom:** Form shows error or nothing happens

**Solutions:**
```
a) Open browser console (F12)
b) Check for JavaScript errors
c) Verify php/register.php exists
d) Check browser console Network tab to see the request
e) Try a fresh browser reload (Ctrl+F5)
f) Ensure all form fields are filled
```

### Issue 4: Styling Looks Wrong

**Symptom:** Colors look off or no styling

**Solutions:**
```
a) Hard refresh page (Ctrl+F5 or Cmd+Shift+R)
b) Clear browser cache
c) Verify css/style.css exists
d) Check file permissions
e) Try different browser
```

### Issue 5: Bootstrap Elements Not Working

**Symptom:** Modals, dropdowns, or buttons not working

**Solutions:**
```
a) Check internet connection (Bootstrap CDN requires internet)
b) Verify Bootstrap version in index.php
c) Check if JavaScript is enabled
d) Check browser console for jQuery errors
```

### Issue 6: Certificate Not Found

**Symptom:** "Certificate not found" error

**Solutions:**
```
a) Verify certificate number is correct
b) Check student record exists in database
c) Use exact certificate number from registration
d) Try searching for a different certificate
```

### Issue 7: Slow Performance

**Symptom:** Website loads slowly or lags

**Solutions:**
```
a) Close other applications to free up RAM
b) Check if XAMPP is using CPU heavily
c) Try clearing browser cache
d) Restart XAMPP services
e) Close other browser tabs
```

### Issue 8: Mobile View Not Responsive

**Symptom:** Website doesn't scale properly on mobile

**Solutions:**
```
a) Verify viewport meta tag in index.php head
b) Check Bootstrap CSS is loaded
c) Try different device sizes
d) Clear browser cache
e) Restart browser
```

### Issue 9: Certificate Page Blank

**Symptom:** Certificate page shows nothing or errors

**Solutions:**
```
a) Verify certificate.php exists in php/ folder
b) Check if certificate number is in database
c) Try direct URL: php/certificate.php?cert=YOUR-CERT-NUMBER
d) Check browser console for errors
e) Verify config.php is accessible
```

### Issue 10: Database Import Failed

**Symptom:** "Error importing SQL file"

**Solutions:**
```
a) Download latest database.sql file
b) Check file is not corrupted
c) Try importing line by line
d) Create tables manually if needed
e) Check phpMyAdmin file size limits
```

---

## Additional Tips

### 1. Accessing from Another Computer

Replace `localhost` with your computer's IP address:
```
http://192.168.x.x/app%20teq
```

Find your IP:
- Windows: Open CMD, type `ipconfig`, find IPv4 Address
- Mac/Linux: Open Terminal, type `ifconfig`

### 2. Enable Error Display (Development Only)

Edit `php/config.php`:
```php
ini_set('display_errors', 1);
error_reporting(E_ALL);
```

### 3. Check Error Logs

Location: `C:\xampp\apache\logs\error.log`

### 4. Database Backup

1. Go to phpMyAdmin
2. Select database
3. Click "Export"
4. Click "Go"
5. Save SQL file

### 5. Reset Database

1. Drop dumbledore_teq database
2. Create new database
3. Import database.sql again

---

## Success Checklist

- [ ] XAMPP installed
- [ ] Apache running (green)
- [ ] MySQL running (green)
- [ ] Project in C:\xampp\htdocs\app teq\
- [ ] Database created
- [ ] database.sql imported
- [ ] Can access http://localhost/app%20teq
- [ ] Can access phpMyAdmin
- [ ] Form submission works
- [ ] Certificate generated
- [ ] Dark mode toggle works
- [ ] Mobile responsive works

---

## Next Steps

Once everything is working:

1. **Customize Content**
   - Update company information
   - Add your own images
   - Modify course details

2. **Add Security**
   - Add login system
   - Add admin panel
   - Add email verification

3. **Enhance Features**
   - Add payment integration
   - Add email notifications
   - Add student dashboard

4. **Deploy to Production**
   - Get web hosting
   - Deploy files via FTP
   - Configure production database

---

## Support

If you encounter issues:
1. Check this guide
2. Check README.md
3. Check browser console (F12)
4. Check XAMPP error logs
5. Restart XAMPP services
6. Try on different browser
7. Contact support

---

**Happy Coding! 🚀**

Last Updated: May 2024
Version: 1.0.0
