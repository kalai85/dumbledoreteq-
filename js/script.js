/**
 * DUMBLEDORE TEQ - Main JavaScript File
 * Handles interactivity, animations, form validation, and dark mode
 */

// ==================== INITIALIZATION ==================== //
document.addEventListener('DOMContentLoaded', function() {
    initTheme();
    initAnimations();
    initFormHandling();
    initScrollToTop();
    initSmoothScroll();
    initStatCounters();
    initCourseDetails();
    initCertificateSearch();
    console.log('✓ DUMBLEDORE TEQ - All systems initialized');
});

// ==================== DARK MODE / LIGHT MODE ==================== //
/**
 * Initialize theme system
 * Checks localStorage for saved preference
 */
function initTheme() {
    const themeToggle = document.getElementById('themeToggle');
    const savedTheme = localStorage.getItem('theme') || 'dark';
    
    // Apply saved theme
    applyTheme(savedTheme);
    
    // Theme toggle event listener
    themeToggle.addEventListener('click', function() {
        const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        applyTheme(newTheme);
        localStorage.setItem('theme', newTheme);
    });
}

/**
 * Apply theme to the document
 * @param {string} theme - 'dark' or 'light'
 */
function applyTheme(theme) {
    const themeToggle = document.getElementById('themeToggle');
    
    if (theme === 'light') {
        document.documentElement.setAttribute('data-theme', 'light');
        document.body.classList.add('light-mode');
        themeToggle.innerHTML = '<i class="fas fa-sun"></i>';
        themeToggle.title = 'Switch to Dark Mode';
    } else {
        document.documentElement.removeAttribute('data-theme');
        document.body.classList.remove('light-mode');
        themeToggle.innerHTML = '<i class="fas fa-moon"></i>';
        themeToggle.title = 'Switch to Light Mode';
    }
}

// ==================== ANIMATIONS ==================== //
/**
 * Initialize AOS (Animate On Scroll) library
 */
function initAnimations() {
    if (typeof AOS !== 'undefined') {
        AOS.init({
            duration: 800,
            easing: 'ease-in-out-cubic',
            once: true,
            offset: 100
        });
    }
}

// ==================== FORM HANDLING ==================== //
/**
 * Initialize registration form handling
 */
function initFormHandling() {
    const form = document.getElementById('registrationForm');
    const submitBtn = document.getElementById('submitBtn');
    const formMessage = document.getElementById('formMessage');
    
    if (!form) return;
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        // Disable submit button to prevent duplicate submissions
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
        
        // Get form data
        const formData = new FormData(form);
        
        try {
            // Send form data to backend
            const response = await fetch('php/register.php', {
                method: 'POST',
                body: formData
            });
            
            const data = await response.json();
            
            // Show message
            formMessage.style.display = 'block';
            
            if (data.success) {
                // Success message
                formMessage.className = 'alert alert-success';
                formMessage.innerHTML = `
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Success!</strong> ${data.message}<br>
                    <small class="mt-2 d-block">
                        Your certificate number: <strong>${data.data.certificate_number}</strong>
                    </small>
                `;
                
                // Reset form
                form.reset();
                
                // Auto-redirect to certificate after 2 seconds
                setTimeout(() => {
                    window.location.href = `php/certificate.php?cert=${data.data.certificate_number}`;
                }, 2000);
                
            } else {
                // Error message
                formMessage.className = 'alert alert-danger';
                formMessage.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Error!</strong> ${data.message}
                `;
                
                // Re-enable submit button
                submitBtn.disabled = false;
                submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Register Now';
            }
            
        } catch (error) {
            console.error('Form submission error:', error);
            formMessage.className = 'alert alert-danger';
            formMessage.innerHTML = `
                <i class="fas fa-exclamation-circle me-2"></i>
                <strong>Error!</strong> An error occurred. Please try again.
            `;
            
            // Re-enable submit button
            submitBtn.disabled = false;
            submitBtn.innerHTML = '<i class="fas fa-paper-plane me-2"></i>Register Now';
        }
    });
    
    // Hide message when user starts typing
    form.addEventListener('input', function() {
        formMessage.style.display = 'none';
    });
}

// ==================== SCROLL TO TOP BUTTON ==================== //
/**
 * Initialize scroll to top button
 */
function initScrollToTop() {
    const scrollBtn = document.getElementById('scrollToTopBtn');
    
    // Show button when scrolled down
    window.addEventListener('scroll', function() {
        if (window.scrollY > 500) {
            scrollBtn.classList.add('show');
        } else {
            scrollBtn.classList.remove('show');
        }
    });
}

/**
 * Scroll to top of page
 */
function scrollToTop() {
    window.scrollTo({
        top: 0,
        behavior: 'smooth'
    });
}

// ==================== SMOOTH SCROLL ==================== //
/**
 * Initialize smooth scroll for navigation links
 */
function initSmoothScroll() {
    const smoothScrollLinks = document.querySelectorAll('.smooth-scroll');
    
    smoothScrollLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const target = this.getAttribute('href');
            if (target === '#') return;
            
            const targetElement = document.querySelector(target);
            if (targetElement) {
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Close navbar if open
                const navbarCollapse = document.querySelector('.navbar-collapse');
                if (navbarCollapse && navbarCollapse.classList.contains('show')) {
                    const navbarToggler = document.querySelector('.navbar-toggler');
                    navbarToggler.click();
                }
            }
        });
    });
}

// ==================== STAT COUNTERS ==================== //
/**
 * Initialize animated stat counters
 */
function initStatCounters() {
    const statCounts = document.querySelectorAll('.stat-count');
    const observerOptions = {
        threshold: 0.5
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting && !entry.target.classList.contains('counted')) {
                const target = parseInt(entry.target.getAttribute('data-target'));
                const duration = 2000; // 2 seconds
                const increment = target / (duration / 16);
                let current = 0;
                
                const counter = setInterval(() => {
                    current += increment;
                    if (current >= target) {
                        entry.target.textContent = target;
                        entry.target.classList.add('counted');
                        clearInterval(counter);
                    } else {
                        entry.target.textContent = Math.floor(current);
                    }
                }, 16);
                
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    statCounts.forEach(stat => observer.observe(stat));
}

// ==================== COURSE DETAILS MODAL ==================== //
/**
 * Course data for modal population
 */
const courseData = {
    'Web Development': {
        description: 'Master modern web development with HTML5, CSS3, JavaScript, and popular frameworks.',
        duration: '12 Weeks',
        technologies: ['HTML5', 'CSS3', 'JavaScript', 'Bootstrap', 'PHP', 'MySQL', 'React', 'Node.js'],
        syllabus: [
            'HTML5 & Semantic Web Standards',
            'Advanced CSS3 & Responsive Design',
            'JavaScript ES6+ & DOM Manipulation',
            'Bootstrap Framework & Grid System',
            'PHP Basics & Backend Development',
            'MySQL Database Design & Queries',
            'React.js Fundamentals',
            'Node.js & Express Server',
            'RESTful APIs',
            'Git & Version Control'
        ],
        internship: 'Work on real-world projects with industry partners',
        projects: [
            'Build a complete e-commerce website',
            'Develop a social media platform',
            'Create a SaaS application',
            'Build a portfolio website',
            'Develop a real-time chat application'
        ],
        timings: ['9:00 AM - 12:00 PM', '2:00 PM - 5:00 PM', '6:00 PM - 9:00 PM']
    },
    'Mobile App Development': {
        description: 'Develop native and cross-platform mobile applications for iOS and Android.',
        duration: '10 Weeks',
        technologies: ['Flutter', 'Dart', 'React Native', 'Java', 'Firebase', 'Android Studio'],
        syllabus: [
            'Flutter Fundamentals & Dart Language',
            'UI/UX Design Principles',
            'State Management in Flutter',
            'Firebase Integration & Backend',
            'REST APIs & Data Integration',
            'React Native for Cross-Platform Development',
            'Native Android Development with Java',
            'App Publishing & Distribution',
            'Performance Optimization',
            'App Security & Best Practices'
        ],
        internship: 'Internship with leading mobile app development companies',
        projects: [
            'Develop a weather forecast application',
            'Create a fitness tracking app',
            'Build a food delivery app',
            'Develop a real-time note-taking app',
            'Create a gaming application'
        ],
        timings: ['9:00 AM - 12:00 PM', '2:00 PM - 5:00 PM', '6:00 PM - 9:00 PM']
    },
    'Digital Marketing': {
        description: 'Learn cutting-edge digital marketing strategies including SEO, SEM, and Social Media.',
        duration: '8 Weeks',
        technologies: ['SEO', 'SEM', 'Google Ads', 'Facebook Ads', 'Content Marketing', 'Analytics', 'Copywriting'],
        syllabus: [
            'Digital Marketing Fundamentals',
            'Search Engine Optimization (SEO)',
            'Search Engine Marketing (SEM)',
            'Google Ads & PPC Campaigns',
            'Social Media Marketing Strategy',
            'Facebook & Instagram Advertising',
            'Content Marketing & Copywriting',
            'Email Marketing Strategies',
            'Google Analytics & Data Analysis',
            'Marketing Automation & Tools'
        ],
        internship: 'Real-world marketing campaigns with actual clients',
        projects: [
            'Execute SEO optimization for a website',
            'Run a Google Ads campaign',
            'Create a social media marketing strategy',
            'Develop a content marketing calendar',
            'Analyze and improve website analytics'
        ],
        timings: ['9:00 AM - 12:00 PM', '2:00 PM - 5:00 PM', '6:00 PM - 9:00 PM']
    }
};

/**
 * Initialize course details modal
 */
function initCourseDetails() {
    const courseDetailBtns = document.querySelectorAll('.course-details-btn');
    const courseModal = document.getElementById('courseModal');
    
    courseDetailBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const courseName = this.getAttribute('data-course');
            const course = courseData[courseName];
            
            if (course) {
                populateCourseModal(courseName, course);
            }
        });
    });
}

/**
 * Populate course modal with data
 * @param {string} courseName - Name of the course
 * @param {object} course - Course data object
 */
function populateCourseModal(courseName, course) {
    const modalTitle = document.getElementById('courseModalTitle');
    const modalBody = document.getElementById('courseModalBody');
    
    // Build HTML for modal content
    let technologiesHTML = course.technologies.map(tech => 
        `<span class="badge bg-info text-dark me-2 mb-2">${tech}</span>`
    ).join('');
    
    let syllabusHTML = course.syllabus.map(item => 
        `<li><i class="fas fa-check-circle text-info me-2"></i>${item}</li>`
    ).join('');
    
    let projectsHTML = course.projects.map(project => 
        `<li><i class="fas fa-project-diagram text-info me-2"></i>${project}</li>`
    ).join('');
    
    const htmlContent = `
        <p><strong>Duration:</strong> ${course.duration}</p>
        <p><strong style="color: var(--primary-color);">${course.description}</strong></p>
        
        <h6>🛠️ Technologies Covered</h6>
        <div class="mb-3">${technologiesHTML}</div>
        
        <h6>📚 Course Syllabus</h6>
        <ul class="mb-3">
            ${syllabusHTML}
        </ul>
        
        <h6>📋 Projects</h6>
        <ul class="mb-3">
            ${projectsHTML}
        </ul>
        
        <h6>🤝 Internship Support</h6>
        <p>${course.internship}</p>
        
        <h6>⏰ Available Timings</h6>
        <p>${course.timings.join(' | ')}</p>
    `;
    
    modalTitle.textContent = courseName;
    modalBody.innerHTML = htmlContent;
}

// ==================== CERTIFICATE SEARCH ==================== //
/**
 * Initialize certificate search functionality
 */
function initCertificateSearch() {
    const certSearchBtn = document.getElementById('certSearchBtn');
    const certSearchInput = document.getElementById('certSearchInput');
    
    if (certSearchBtn) {
        certSearchBtn.addEventListener('click', searchCertificate);
    }
    
    if (certSearchInput) {
        certSearchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                searchCertificate();
            }
        });
    }
}

/**
 * Search for certificate by certificate number
 */
function searchCertificate() {
    const certNumber = document.getElementById('certSearchInput').value.trim();
    
    if (!certNumber) {
        alert('Please enter a certificate number');
        return;
    }
    
    // Redirect to certificate page with certificate number
    window.location.href = `php/certificate.php?cert=${encodeURIComponent(certNumber)}`;
}

// ==================== UTILITY FUNCTIONS ==================== //
/**
 * Show notification toast
 * @param {string} message - Message to display
 * @param {string} type - 'success', 'error', 'info', 'warning'
 * @param {number} duration - Duration to show in milliseconds
 */
function showNotification(message, type = 'info', duration = 3000) {
    const toast = document.createElement('div');
    toast.className = `alert alert-${type} position-fixed`;
    toast.style.cssText = 'top: 20px; right: 20px; z-index: 9999; min-width: 300px;';
    toast.innerHTML = message;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        toast.remove();
    }, duration);
}

/**
 * Validate email format
 * @param {string} email - Email to validate
 * @returns {boolean} - True if valid email
 */
function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

/**
 * Validate phone number format
 * @param {string} phone - Phone number to validate
 * @returns {boolean} - True if valid phone
 */
function validatePhone(phone) {
    const phoneRegex = /^[0-9\+\-\s\(\)]+$/;
    const digits = phone.replace(/\D/g, '');
    return phoneRegex.test(phone) && digits.length >= 10 && digits.length <= 15;
}

/**
 * Format date to readable format
 * @param {Date} date - Date object to format
 * @returns {string} - Formatted date string
 */
function formatDate(date) {
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return new Date(date).toLocaleDateString('en-US', options);
}

// ==================== ADVANCED INTERACTIONS ==================== //
/**
 * Add hover effects to cards
 */
function initCardHoverEffects() {
    const cards = document.querySelectorAll('.course-card, .testimonial-card, .stat-box');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.animation = 'none';
            setTimeout(() => {
                this.style.animation = '';
            }, 10);
        });
    });
}

/**
 * Initialize parallax effect on hero section
 */
function initParallaxEffect() {
    const heroSection = document.querySelector('.hero-section');
    
    window.addEventListener('scroll', function() {
        if (heroSection) {
            const scrolled = window.scrollY;
            heroSection.style.backgroundPosition = `0 ${scrolled * 0.5}px`;
        }
    });
}

/**
 * Add ripple effect to buttons
 */
function initRippleEffect() {
    const buttons = document.querySelectorAll('button, .btn, a.btn');
    
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const ripple = document.createElement('span');
            ripple.style.position = 'absolute';
            ripple.style.left = x + 'px';
            ripple.style.top = y + 'px';
            ripple.style.width = '20px';
            ripple.style.height = '20px';
            ripple.style.background = 'rgba(255,255,255,0.6)';
            ripple.style.borderRadius = '50%';
            ripple.style.pointerEvents = 'none';
            ripple.style.animation = 'ripple-animation 0.6s ease-out';
            
            if (this.style.position === 'static') {
                this.style.position = 'relative';
            }
            
            this.appendChild(ripple);
            
            setTimeout(() => ripple.remove(), 600);
        });
    });
}

// ==================== LOAD ADDITIONAL FEATURES ==================== //
document.addEventListener('DOMContentLoaded', function() {
    initCardHoverEffects();
    initParallaxEffect();
    // Removed ripple effect as it may cause issues with certain browsers
});

// ==================== CONSOLE MESSAGES ==================== //
console.log('%c🎓 DUMBLEDORE TEQ Training Institute', 'color: #00d4ff; font-size: 20px; font-weight: bold;');
console.log('%cMaster Technology Today!', 'color: #667eea; font-size: 14px;');
console.log('%c✓ Responsive Design ✓ Modern UI ✓ Full-Stack Development', 'color: #00d4ff; font-size: 12px;');
