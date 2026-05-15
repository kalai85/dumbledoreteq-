<?php
/**
 * DUMBLEDORE TEQ - Professional Training Institute Website
 * Main HTML Index File
 * 
 * This file contains the complete structure for the responsive
 * multi-page training institute website with modern design.
 */

require_once 'php/config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DUMBLEDORE TEQ - Professional Training Institute offering Web Development, Mobile App Development, and Digital Marketing courses">
    <meta name="keywords" content="training, courses, web development, mobile app, digital marketing">
    <meta name="author" content="DUMBLEDORE TEQ">
    
    <title>DUMBLEDORE TEQ - Professional Training Institute</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS (Animate On Scroll) Library -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <!-- ==================== NAVBAR SECTION ==================== -->
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="#home">
                <i class="fas fa-wand-magic-sparkles me-2"></i>DUMBLEDORE TEQ
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item"><a class="nav-link smooth-scroll" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link smooth-scroll" href="#about">About</a></li>
                    <li class="nav-item"><a class="nav-link smooth-scroll" href="#courses">Courses</a></li>
                    <li class="nav-item"><a class="nav-link smooth-scroll" href="#stats">Stats</a></li>
                    <li class="nav-item"><a class="nav-link smooth-scroll" href="#register">Register</a></li>
                    <li class="nav-item"><a class="nav-link smooth-scroll" href="#contact">Contact</a></li>
                    <li class="nav-item">
                        <button class="btn btn-theme-toggle" id="themeToggle" title="Toggle Dark/Light Mode">
                            <i class="fas fa-moon"></i>
                        </button>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- ==================== HERO SECTION ==================== -->
    <section id="home" class="hero-section">
        <div class="stars"></div>
        <div class="container">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6 text-white" data-aos="fade-right" data-aos-duration="1000">
                    <h1 class="hero-title">Master Technology Today</h1>
                    <p class="hero-subtitle">Learn from industry experts and transform your career with DUMBLEDORE TEQ</p>
                    <div class="hero-stats">
                        <div class="stat-item">
                            <h3 class="stat-number">500+</h3>
                            <p>Students Trained</p>
                        </div>
                        <div class="stat-item">
                            <h3 class="stat-number">98%</h3>
                            <p>Success Rate</p>
                        </div>
                        <div class="stat-item">
                            <h3 class="stat-number">3</h3>
                            <p>Expert Courses</p>
                        </div>
                    </div>
                    <a href="#register" class="btn btn-primary-custom btn-lg mt-4 smooth-scroll">
                        <i class="fas fa-rocket me-2"></i>Join Now
                    </a>
                </div>
                <div class="col-lg-6" data-aos="fade-left" data-aos-duration="1000">
                    <div class="hero-animation">
                        <div class="floating-card card-1">
                            <i class="fas fa-code"></i>
                            <p>Web Dev</p>
                        </div>
                        <div class="floating-card card-2">
                            <i class="fas fa-mobile-alt"></i>
                            <p>Mobile App</p>
                        </div>
                        <div class="floating-card card-3">
                            <i class="fas fa-chart-line"></i>
                            <p>Digital Marketing</p>
                        </div>
                        <div class="hero-circle"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== ABOUT SECTION ==================== -->
    <section id="about" class="about-section py-5">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">About DUMBLEDORE TEQ</h2>
            <div class="row align-items-center">
                <div class="col-lg-5" data-aos="fade-right">
                    <div class="about-image-container">
                        <img src="https://images.unsplash.com/photo-1552664730-d307ca884978?w=500&h=400&fit=crop" 
                             alt="About DUMBLEDORE TEQ" class="about-image">
                        <div class="image-overlay"></div>
                    </div>
                </div>
                <div class="col-lg-7" data-aos="fade-left">
                    <h3 class="about-subtitle">Professional Training for Future Leaders</h3>
                    <p class="about-text">
                        DUMBLEDORE TEQ is a leading training institute dedicated to providing world-class education 
                        in technology and digital marketing. We believe in empowering students with practical skills 
                        and industry knowledge.
                    </p>
                    
                    <div class="about-features">
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-handshake"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Internship Support</h4>
                                <p>Get hands-on experience with internship opportunities at leading tech companies</p>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-briefcase"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Placement Support</h4>
                                <p>Our placement team helps you secure your dream job with top-tier companies</p>
                            </div>
                        </div>
                        <div class="feature">
                            <div class="feature-icon">
                                <i class="fas fa-certificate"></i>
                            </div>
                            <div class="feature-content">
                                <h4>Certification</h4>
                                <p>Earn recognized certificates that boost your professional credibility</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== COURSES SECTION ==================== -->
    <section id="courses" class="courses-section py-5">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">Our Courses</h2>
            <p class="section-subtitle text-center" data-aos="fade-up">Choose from our range of professional courses</p>
            
            <div class="row g-4 mt-5">
                <!-- Web Development Course -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="course-card">
                        <div class="course-icon">
                            <i class="fas fa-code"></i>
                        </div>
                        <h3>Web Development</h3>
                        <p class="course-description">
                            Master modern web development with HTML5, CSS3, JavaScript, and popular frameworks.
                        </p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> 12 Weeks</span>
                        </div>
                        <div class="course-tech">
                            <span class="tech-badge">HTML5</span>
                            <span class="tech-badge">CSS3</span>
                            <span class="tech-badge">JavaScript</span>
                            <span class="tech-badge">React</span>
                        </div>
                        <button class="btn btn-outline-custom w-100 mt-3 course-details-btn" 
                                data-course="Web Development"
                                data-bs-toggle="modal" data-bs-target="#courseModal">
                            View Details
                        </button>
                    </div>
                </div>

                <!-- Mobile App Development Course -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="course-card">
                        <div class="course-icon">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <h3>Mobile App Development</h3>
                        <p class="course-description">
                            Develop native and cross-platform mobile applications for iOS and Android.
                        </p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> 10 Weeks</span>
                        </div>
                        <div class="course-tech">
                            <span class="tech-badge">Flutter</span>
                            <span class="tech-badge">React Native</span>
                            <span class="tech-badge">Firebase</span>
                            <span class="tech-badge">Java</span>
                        </div>
                        <button class="btn btn-outline-custom w-100 mt-3 course-details-btn" 
                                data-course="Mobile App Development"
                                data-bs-toggle="modal" data-bs-target="#courseModal">
                            View Details
                        </button>
                    </div>
                </div>

                <!-- Digital Marketing Course -->
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="course-card">
                        <div class="course-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h3>Digital Marketing</h3>
                        <p class="course-description">
                            Learn cutting-edge digital marketing strategies including SEO, SEM, and Social Media.
                        </p>
                        <div class="course-meta">
                            <span><i class="fas fa-clock"></i> 8 Weeks</span>
                        </div>
                        <div class="course-tech">
                            <span class="tech-badge">SEO</span>
                            <span class="tech-badge">SEM</span>
                            <span class="tech-badge">Social Media</span>
                            <span class="tech-badge">Analytics</span>
                        </div>
                        <button class="btn btn-outline-custom w-100 mt-3 course-details-btn" 
                                data-course="Digital Marketing"
                                data-bs-toggle="modal" data-bs-target="#courseModal">
                            View Details
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== COURSE DETAILS MODAL ==================== -->
    <div class="modal fade" id="courseModal" tabindex="-1">
        <div class="modal-dialog modal-lg modal-dialog-scrollable">
            <div class="modal-content course-modal-content">
                <div class="modal-header course-modal-header">
                    <h5 class="modal-title" id="courseModalTitle">Course Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body course-modal-body" id="courseModalBody">
                    <!-- Content will be loaded dynamically -->
                </div>
                <div class="modal-footer course-modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <a href="#register" class="btn btn-primary-custom smooth-scroll" data-bs-dismiss="modal">Enroll Now</a>
                </div>
            </div>
        </div>
    </div>

    <!-- ==================== STATISTICS SECTION ==================== -->
    <section id="stats" class="stats-section py-5">
        <div class="container">
            <h2 class="section-title text-white" data-aos="fade-up">Our Impact</h2>
            
            <div class="row text-center text-white mt-5">
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h3 class="stat-count" data-target="500">0</h3>
                        <p>Students Trained</p>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: 85%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3 class="stat-count" data-target="98">0</h3>
                        <p>Success Rate (%)</p>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: 98%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h3 class="stat-count" data-target="3">0</h3>
                        <p>Professional Courses</p>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: 100%"></div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3 mb-4" data-aos="fade-up" data-aos-delay="400">
                    <div class="stat-box">
                        <div class="stat-icon">
                            <i class="fas fa-handshake"></i>
                        </div>
                        <h3 class="stat-count" data-target="50">0</h3>
                        <p>Partner Companies</p>
                        <div class="progress-bar-custom">
                            <div class="progress-fill" style="width: 75%"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== REGISTRATION FORM SECTION ==================== -->
    <section id="register" class="register-section py-5">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 mx-auto" data-aos="fade-up">
                    <div class="form-container">
                        <h2 class="section-title text-center mb-1">Start Your Journey</h2>
                        <p class="text-center text-muted mb-4">Fill the form below to register for your desired course</p>
                        
                       <form id="registrationForm" 
action="php/register.php" 
method="POST"
class="registration-form">
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="fullName" class="form-label">
                                        <i class="fas fa-user me-2"></i>Full Name
                                    </label>
                                    <input type="text" class="form-control" id="fullName" name="fullName" 
                                           placeholder="John Doe" required>
                                    <small class="form-text text-muted">Enter your full name</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-2"></i>Email Address
                                    </label>
                                    <input type="email" class="form-control" id="email" name="email" 
                                           placeholder="john@example.com" required>
                                    <small class="form-text text-muted">We'll never share your email</small>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phoneNumber" class="form-label">
                                        <i class="fas fa-phone me-2"></i>Phone Number
                                    </label>
                                    <input type="tel" class="form-control" id="phoneNumber" name="phoneNumber" 
                                           placeholder="+1 (555) 000-0000" required>
                                    <small class="form-text text-muted">10-15 digits</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="course" class="form-label">
                                        <i class="fas fa-graduation-cap me-2"></i>Select Course
                                    </label>
                                    <select class="form-select" id="course" name="course" required>
                                        <option value="">-- Choose a Course --</option>
                                        <option value="Web Development">Web Development</option>
                                        <option value="Mobile App Development">Mobile App Development</option>
                                        <option value="Digital Marketing">Digital Marketing</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12 mb-3">
                                    <label for="duration" class="form-label">
                                        <i class="fas fa-hourglass-half me-2"></i>Course Duration
                                    </label>
                                    <select class="form-select" id="duration" name="duration" required>
                                        <option value="">-- Select Duration --</option>
                                        <option value="9:00 AM - 12:00 PM">9:00 AM - 12:00 PM (Morning)</option>
                                        <option value="2:00 PM - 5:00 PM">2:00 PM - 5:00 PM (Afternoon)</option>
                                        <option value="6:00 PM - 9:00 PM">6:00 PM - 9:00 PM (Evening)</option>
                                    </select>
                                </div>
                            </div>

                            <div class="form-check mb-4">
                                <input class="form-check-input" type="checkbox" id="terms" name="terms" required>
                                <label class="form-check-label" for="terms">
                                    I agree to the terms and conditions
                                </label>
                            </div>

                            <button type="submit" class="btn btn-primary-custom btn-lg w-100" id="submitBtn">
                                <i class="fas fa-paper-plane me-2"></i>Register Now
                            </button>
                            
                            <div id="formMessage" class="alert mt-3" style="display: none;"></div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== TESTIMONIALS SECTION ==================== -->
    <section class="testimonials-section py-5">
        <div class="container">
            <h2 class="section-title" data-aos="fade-up">What Our Students Say</h2>
            
            <div class="row g-4 mt-5">
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="testimonial-card">
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"DUMBLEDORE TEQ transformed my career. The instructors are highly experienced and the curriculum is industry-focused."</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">AJ</div>
                            <div>
                                <h5 class="mb-0">Ajay Kumar</h5>
                                <small>Web Developer at TechCorp</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="testimonial-card">
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"The placement support was amazing. I got a job offer within 2 weeks of completing the course. Highly recommended!"</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">PS</div>
                            <div>
                                <h5 class="mb-0">Priya Singh</h5>
                                <small>Digital Marketing Manager</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="testimonial-card">
                        <div class="stars mb-3">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <p class="testimonial-text">"The mobile app development course was comprehensive and hands-on. I built 3 apps by the end of it. Worth every penny!"</p>
                        <div class="testimonial-author">
                            <div class="author-avatar">RK</div>
                            <div>
                                <h5 class="mb-0">Rohan Khan</h5>
                                <small>Mobile Developer at StartupXYZ</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CERTIFICATE SECTION ==================== -->
    <section class="certificate-section py-5">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="certificate-showcase">
                        <div class="certificate-card">
                            <div class="cert-header">CERTIFICATE</div>
                            <div class="cert-name">Professional Training</div>
                            <div class="cert-divider"></div>
                            <div class="cert-text">
                                <p style="font-size: 12px; margin: 10px 0;">This is to certify that</p>
                                <p style="font-size: 18px; font-weight: bold; margin: 10px 0;">Student Name</p>
                                <p style="font-size: 12px; margin: 10px 0;">has successfully completed</p>
                                <p style="font-size: 14px; font-weight: 600; margin: 10px 0;">Course Name</p>
                                <p style="font-size: 11px; color: #999; margin-top: 20px;">Certificate No: DT-XXX-20240513-XXXXX</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <h2 class="section-title mb-4">Professional Certificates</h2>
                    <p class="section-text mb-4">
                        Upon successful completion of your course, you'll receive a professional certificate 
                        that validates your expertise and is recognized by leading companies.
                    </p>
                    <div class="certificate-features">
                        <div class="cert-feature mb-3">
                            <i class="fas fa-check-circle"></i>
                            <span>Industry-Recognized Certification</span>
                        </div>
                        <div class="cert-feature mb-3">
                            <i class="fas fa-check-circle"></i>
                            <span>Digital & Physical Copies Available</span>
                        </div>
                        <div class="cert-feature mb-3">
                            <i class="fas fa-check-circle"></i>
                            <span>Unique Certificate Number Tracking</span>
                        </div>
                        <div class="cert-feature mb-3">
                            <i class="fas fa-check-circle"></i>
                            <span>Printable Certificate with Watermark</span>
                        </div>
                    </div>
                    <a href="#" class="btn btn-primary-custom btn-lg mt-4" onclick="document.getElementById('certSearchInput').focus()">
                        <i class="fas fa-search me-2"></i>Check Your Certificate
                    </a>
                </div>
            </div>

            <!-- Certificate Search Box -->
            <div class="row mt-5">
                <div class="col-lg-8 mx-auto">
                    <div class="certificate-search">
                        <h4 class="text-center mb-3">Verify Your Certificate</h4>
                        <div class="input-group">
                            <input type="text" class="form-control" id="certSearchInput" 
                                   placeholder="Enter your certificate number (e.g., DT-WEB-20240513-XXXXX)">
                            <button class="btn btn-primary-custom" type="button" id="certSearchBtn">
                                <i class="fas fa-search me-2"></i>Verify
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== CONTACT SECTION ==================== -->
    <section id="contact" class="contact-section py-5">
        <div class="container">
            <h2 class="section-title text-white" data-aos="fade-up">Get In Touch</h2>
            
            <div class="row g-4 mt-5">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-card text-center text-white">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Address</h4>
                        <p>123 Tech Street<br>Innovation City, TC 12345<br>India</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-card text-center text-white">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Phone</h4>
                        <p>+91 (555) 123-4567<br>+91 (555) 765-4321<br>Available 24/7</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                    <div class="contact-card text-center text-white">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email</h4>
                        <p>info@dumbledoreteq.com<br>support@dumbledoreteq.com<br>careers@dumbledoreteq.com</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ==================== FOOTER SECTION ==================== -->
    <footer class="footer-section">
        <div class="container">
            <div class="row mb-5">
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">DUMBLEDORE TEQ</h5>
                    <p class="footer-text">Professional training institute dedicated to excellence in technology education.</p>
                    <div class="social-links mt-3">
                        <a href="#" title="Facebook"><i class="fab fa-facebook"></i></a>
                        <a href="#" title="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" title="LinkedIn"><i class="fab fa-linkedin"></i></a>
                        <a href="#" title="Instagram"><i class="fab fa-instagram"></i></a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Courses</h5>
                    <ul class="footer-links">
                        <li><a href="#courses">Web Development</a></li>
                        <li><a href="#courses">Mobile App Dev</a></li>
                        <li><a href="#courses">Digital Marketing</a></li>
                        <li><a href="#register">Register Now</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Company</h5>
                    <ul class="footer-links">
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                        <li><a href="#">Privacy Policy</a></li>
                        <li><a href="#">Terms & Conditions</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-md-6 mb-4">
                    <h5 class="footer-title">Newsletter</h5>
                    <p class="footer-text">Subscribe to get updates about new courses</p>
                    <form class="newsletter-form">
                        <input type="email" placeholder="Your email" required>
                        <button type="submit"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            <div class="footer-divider"></div>
            <div class="row mt-4">
                <div class="col-md-6">
                    <p class="footer-copy">&copy; 2024 DUMBLEDORE TEQ. All Rights Reserved.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <p class="footer-copy">Made with <i class="fas fa-heart" style="color: #ff4757;"></i> by DUMBLEDORE TEQ</p>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scroll to Top Button -->
    <button id="scrollToTopBtn" class="scroll-to-top" onclick="scrollToTop()">
        <i class="fas fa-arrow-up"></i>
    </button>

    <!-- Bootstrap 5 JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS (Animate On Scroll) Library -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
    
    <!-- Custom JavaScript -->
    <script src="js/script.js"></script>
</body>
</html>
