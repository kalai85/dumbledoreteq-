# 🎓 DUMBLEDORE TEQ - Professional Training Institute Website

A modern, fully responsive, full-stack training institute website with HTML, CSS, JavaScript, Bootstrap 5, PHP, and MySQL.

## 📋 Table of Contents
- [Features](#features)
- [Prerequisites](#prerequisites)
- [Installation](#installation)
- [Project Structure](#project-structure)
- [Configuration](#configuration)
- [Usage](#usage)
- [Database Setup](#database-setup)
- [Features in Detail](#features-in-detail)
- [Technologies Used](#technologies-used)
- [Troubleshooting](#troubleshooting)
- [License](#license)

## ✨ Features

### Frontend Features
- ✅ Fully responsive design (Mobile, Tablet, Desktop)
- ✅ Modern glassmorphism UI design
- ✅ Dark mode / Light mode toggle
- ✅ Smooth scrolling animations
- ✅ AOS (Animate On Scroll) library integration
- ✅ Bootstrap 5 responsive components
- ✅ Interactive course cards with modal popups
- ✅ Hover effects and transitions
- ✅ Professional navbar with hamburger menu
- ✅ Scroll-to-top button

### Courses Offered
1. **Web Development** - 12 weeks
   - HTML5, CSS3, JavaScript, Bootstrap, React, Node.js, PHP, MySQL
   
2. **Mobile App Development** - 10 weeks
   - Flutter, Dart, React Native, Firebase, Android Development
   
3. **Digital Marketing** - 8 weeks
   - SEO, SEM, Google Ads, Social Media Marketing, Analytics

### Backend Features
- ✅ PHP form validation and processing
- ✅ MySQL database integration
- ✅ Student registration system
- ✅ Certificate generation and tracking
- ✅ Input sanitization to prevent SQL injection
- ✅ Email validation
- ✅ Phone number validation
- ✅ Error handling and logging
- ✅ JSON response API

### Additional Features
- ✅ Professional certificate page with printing capability
- ✅ Certificate search and verification
- ✅ Student statistics with animated counters
- ✅ Testimonials section
- ✅ Contact information section
- ✅ Newsletter subscription form
- ✅ Social media links
- ✅ Professional footer

## 📋 Prerequisites

Before you begin, ensure you have the following installed:

1. **XAMPP** (or similar local server)
   - Download: https://www.apachefriends.org/
   - Apache Server
   - MySQL Database
   - PHP (version 7.4 or higher)

2. **Web Browser** (Chrome, Firefox, Safari, Edge)

3. **Code Editor** (VS Code, Sublime Text, etc.)

## 🚀 Installation

### Step 1: Download/Clone Project
Place the project files in your XAMPP htdocs directory:
```
C:\xampp\htdocs\app teq\
```

### Step 2: Start XAMPP Services
1. Open XAMPP Control Panel
2. Click "Start" for Apache
3. Click "Start" for MySQL

### Step 3: Create Database
1. Open phpMyAdmin: http://localhost/phpmyadmin
2. Create a new database named: `dumbledore_teq`
3. Import the database.sql file:
   - Go to the `dumbledore_teq` database
   - Click "Import" tab
   - Select `database/database.sql` file
   - Click "Go"

### Step 4: Access the Website
Open your browser and navigate to:
```
http://localhost/app%20teq
```
Or if the space doesn't work:
```
http://localhost/appteq
```

## 📁 Project Structure

```
app teq/
├── index.php                 # Main HTML file (home page)
├── css/
│   └── style.css            # Main stylesheet (responsive design)
├── js/
│   └── script.js            # JavaScript interactivity
├── php/
│   ├── config.php           # Database configuration
│   ├── register.php         # Registration form handler
│   └── certificate.php      # Certificate generation
├── database/
│   └── database.sql         # Database structure and data
├── images/                  # Image assets folder
├── logs/                    # Activity logs (auto-created)
└── README.md               # This file
```

## ⚙️ Configuration

### PHP Configuration (php/config.php)

The database configuration is set to XAMPP defaults:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');           // Empty password (XAMPP default)
define('DB_NAME', 'dumbledore_teq');
```

If you have a different database setup, modify these values accordingly.

### Site Configuration

Update the following if needed:
```php
define('SITE_NAME', 'DUMBLEDORE TEQ');
define('SITE_URL', 'http://localhost/app%20teq');
define('ADMIN_EMAIL', 'admin@dumbledoreteq.com');
```

## 📖 Usage

### Accessing Sections

1. **Home** - Hero section with call-to-action
2. **About** - Company introduction and features
3. **Courses** - Browse available courses
4. **Statistics** - View animated counters
5. **Registration** - Enroll in courses
6. **Certificates** - View or search certificates
7. **Contact** - Get in touch information

### Student Registration

1. Navigate to the Registration section
2. Fill in all required fields:
   - Full Name
   - Email Address
   - Phone Number
   - Select Course
   - Select Course Duration/Timing
3. Check the terms and conditions
4. Click "Register Now"
5. Upon success, you'll receive a certificate number
6. Automatic redirect to certificate page (optional)

### View Certificate

**Method 1: Direct Access**
- Use the certificate number provided after registration
- Go to certificate search section
- Enter certificate number and click "Verify"

**Method 2: Certificate URL**
```
http://localhost/app%20teq/php/certificate.php?cert=DT-WEB-20240513-XXXXX
```

**Print Certificate**
- Click "Print Certificate" button
- Use browser print function (Ctrl+P or Cmd+P)

## 🗄️ Database Setup

### Database Tables Created

1. **student_registrations** - Stores all student registrations
   - Full name, email, phone
   - Course details
   - Certificate information
   - Registration status

2. **courses** - Course information
   - Course name and description
   - Duration and technologies
   - Internship support info
   - Available timings

3. **certificates** - Certificate tracking
   - Student and certificate mapping
   - Completion information

4. **feedback** - Student feedback (optional)
   - Course ratings and reviews

### Database Indexes

The database includes indexes on:
- Email (unique)
- Phone number
- Course name
- Status
- Certificate number (unique)

These ensure optimal query performance.

## 🎨 Customization

### Change Theme Colors

Edit `css/style.css` CSS variables:
```css
:root {
    --primary-color: #00d4ff;      /* Cyan */
    --secondary-color: #667eea;    /* Blue */
    --dark-bg: #0f0f23;           /* Dark background */
    /* ... more variables */
}
```

### Add New Courses

1. Add course to database:
```sql
INSERT INTO courses (course_name, description, duration_weeks, technologies, ...)
VALUES ('New Course', 'Description', 8, '["Tech1", "Tech2"]', ...);
```

2. Update `courseData` object in `js/script.js`

3. Add course card in `index.php`

### Modify Images

Replace images in the `images/` folder and update paths in HTML/CSS.

## 🐛 Troubleshooting

### Issue: 404 Error on Access
**Solution:**
- Check if Apache is running
- Verify folder name in htdocs
- Try: `http://localhost/appteq` (without space)

### Issue: Database Connection Error
**Solution:**
1. Verify MySQL is running
2. Check database name in config.php
3. Ensure database.sql was imported
4. Check file permissions

### Issue: Form Submission Not Working
**Solution:**
1. Check browser console for errors (F12)
2. Verify PHP is enabled
3. Check file permissions on php/ folder
4. Ensure register.php is accessible

### Issue: Certificate Not Found
**Solution:**
1. Verify certificate number is correct
2. Check database has student record
3. Ensure certificate.php has read permissions
4. Check browser console for errors

### Issue: Styling Not Loading
**Solution:**
1. Hard refresh page (Ctrl+F5 or Cmd+Shift+R)
2. Clear browser cache
3. Check if style.css file exists
4. Verify CSS file path in index.php

## 🔒 Security Features

- ✅ Input sanitization with mysqli_real_escape_string()
- ✅ Email validation using filter_var()
- ✅ Phone number format validation
- ✅ SQL injection prevention
- ✅ XSS (Cross-Site Scripting) prevention with htmlspecialchars()
- ✅ Error logging without exposing sensitive information
- ✅ Password hashing ready (can be implemented)
- ✅ CSRF token ready (can be implemented)

## 📱 Responsive Breakpoints

- **Desktop**: 1200px and above
- **Tablet**: 768px - 1199px
- **Mobile**: Below 768px
- **Small Mobile**: Below 480px

## 🌐 Browser Support

- ✅ Chrome (Latest)
- ✅ Firefox (Latest)
- ✅ Safari (Latest)
- ✅ Edge (Latest)
- ✅ Opera (Latest)

## 📚 Technologies Used

### Frontend
- **HTML5** - Semantic markup
- **CSS3** - Modern styling with gradients, animations
- **JavaScript ES6+** - Interactivity and validation
- **Bootstrap 5** - Responsive grid and components
- **AOS Library** - Scroll animations
- **Font Awesome 6** - Icon library

### Backend
- **PHP 7.4+** - Server-side scripting
- **MySQL 5.7+** - Database management
- **XAMPP** - Local development server

### Tools
- **Git** - Version control
- **VS Code** - Code editor
- **phpMyAdmin** - Database management GUI

## 📄 License

This project is open source and available under the MIT License.

## 👨‍💼 Support

For issues or questions:
1. Check this README file
2. Check browser console (F12)
3. Check PHP error logs in XAMPP folder
4. Contact: admin@dumbledoreteq.com

## 🎯 Future Enhancements

- [ ] User authentication system
- [ ] Payment gateway integration
- [ ] Email notifications
- [ ] Admin dashboard
- [ ] Course progress tracking
- [ ] Student portal
- [ ] Video embedding
- [ ] Quiz system
- [ ] Two-factor authentication
- [ ] API documentation

## 🙏 Credits

Created with ❤️ for DUMBLEDORE TEQ Training Institute

---

**Happy Learning! 🚀**

Last Updated: May 2024
Version: 1.0.0
