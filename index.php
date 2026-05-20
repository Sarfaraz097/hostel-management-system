fi 2<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostelium - Web Based Hostel Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        /* PROGRESS BAR */
        .progress-bar {
            position: fixed;
            top: 0;
            left: 0;
            width: 0%;
            height: 3px;
            background: linear-gradient(90deg, #3b82f6, #22c55e);
            z-index: 1001;
            transition:  hrs h study karne ke lwidth 0.2s ease;
        }

        /* PRELOADER */
        .preloader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: #f5f7fa;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            z-index: 9999;
            transition: opacity 0.5s ease, visibility 0.5s ease;
        }

        .preloader.hidden {
            opacity: 0;
            visibility: hidden;
        }

        .spinner {
            width: 50px;
            height: 50px;
            border: 4px solid #e2e8f0;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .preloader-text {
            margin-top: 1rem;
            font-size: 1.2rem;
            color: #0f172a;
            font-weight: 500;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            line-height: 1.6;
            color: #333;
            overflow-x: hidden;
        }

        /* NAVBAR */
        .navbar {
            position: fixed;
            top: 0;
            width: 100%;
            background: rgba(15, 23, 42, 0.95);
            backdrop-filter: blur(10px);
            z-index: 1000;
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 2rem;
        }

        .logo {
            font-size: 1.8rem;
            font-weight: 700;
            color: #3b82f6;
            text-decoration: none;
        }

        .nav-menu {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        .nav-link {
            color: #f5f7fa;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            color: #22c55e;
        }

        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            bottom: -5px;
            left: 0;
            background: #22c55e;
            transition: width 0.3s ease;
        }

        .nav-link:hover::after {
            width: 100%;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            cursor: pointer;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: #f5f7fa;
            margin: 3px 0;
            transition: 0.3s;
        }

        /* HERO SECTION */
        .hero {
            height: 100vh;
            position: relative;
            overflow: hidden;
        }

        .slider {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            background-size: cover;
            background-position: center;
            opacity: 0;
            transition: opacity 1s ease-in-out;
        }

        .slide.active {
            opacity: 1;
        }

        .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7));
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: white;
            padding: 0 2rem;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease;
        }

        .hero h2 {
            font-size: clamp(1.2rem, 3vw, 1.8rem);
            font-weight: 400;
            margin-bottom: 1rem;
            animation: fadeInUp 1s ease 0.2s both;
            border-right: 2px solid transparent;
            overflow: hidden;
            white-space: nowrap;
        }

        .hero h2.typewriter {
            border-right: 0;
            animation: typewriter 3s steps(40) 0.4s 1 forwards;
        }

        @keyframes typewriter {
            from { width: 0; }
            to { width: 100%; }
        }

        /* blink animation removed */

        .hero p {
            font-size: 1.1rem;
            max-width: 600px;
            margin-bottom: 2rem;
            animation: fadeInUp 1s ease 0.4s both;
        }

        .btn-group {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
            justify-content: center;
            animation: fadeInUp 1s ease 0.6s both;
        }

        .btn {
            padding: 1rem 2rem;
            border: none;
            border-radius: 50px;
            font-size: 1rem;
            font-weight: 600;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            cursor: pointer;
            transform: translateY(0);
        }

        .btn-primary {
            background: linear-gradient(45deg, #3b82f6, #1d4ed8);
            color: white;
        }

        .btn-secondary {
            background: transparent;
            color: white;
            border: 2px solid #22c55e;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .btn-secondary:hover {
            background: #22c55e;
        }

        /* STATS SECTION */
        .stats {
            background: #0f172a;
            padding: 5rem 0;
            color: white;
        }

        .stats-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            text-align: center;
        }

        .stat-item h3 {
            font-size: 3rem;
            font-weight: 700;
            color: #3b82f6;
            margin-bottom: 0.5rem;
        }

        .stat-item.counter {
            opacity: 1;
        }

        .stat-item h3.counter {
            font-size: 1.5rem;
        }

        .stat-item p {
            font-size: 1.1rem;
            opacity: 0.9;
        }

        /* FACILITIES SECTION */
        .facilities {
            padding: 5rem 0;
            background: #f5f7fa;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        .section-title {
            text-align: center;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 3rem;
            color: #0f172a;
        }

        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
        }

.facility-card {
            background: white;
            border-radius: 30px 30px 20px 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            transition: all 0.4s ease;
            cursor: pointer;
            position: relative;
        }
        .facility-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #22c55e);
        }

        .facility-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.2);
        }

        .facility-img {
            height: 200px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .facility-img::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(45deg, rgba(59, 130, 246, 0.8), rgba(34, 197, 94, 0.8));
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .facility-card:hover .facility-img::after {
            opacity: 1;
        }

        .facility-content {
            padding: 1.5rem;
        }

        .facility-content h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: #0f172a;
        }

        .facility-content p {
            color: #666;
        }

        /* ABOUT SECTION */
        .about {
            padding: 5rem 0;
            text-align: center;
        }

        .about p {
            max-width: 800px;
            margin: 0 auto;
            font-size: 1.1rem;
            color: #666;
            line-height: 1.8;
        }

        /* CONTACT SECTION */
.contact {
            padding: 3rem 0;
            background: #f5f7fa;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 2rem;
            align-items: start;
        }

        .contact-info h3 {
            font-size: 1.5rem;
            color: #0f172a;
            margin-bottom: 1.5rem;
        }

        .contact-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .contact-icon {
            width: 50px;
            height: 50px;
            background: #3b82f6;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 1rem;
            font-size: 1.2rem;
        }

        .contact-details h4 {
            color: #0f172a;
            margin-bottom: 0.25rem;
        }

.contact-form {
            background: white;
            padding: 1.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #0f172a;
            font-weight: 500;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-family: inherit;
            transition: border-color 0.3s ease;
            font-size: 1rem;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #3b82f6;
        }

        .form-group textarea {
            height: 120px;
            resize: vertical;
        }

        /* FOOTER */
        .footer {
            background: #0f172a;
            color: #f5f7fa;
            text-align: center;
            padding: 2rem 0;
        }

        /* ANIMATIONS */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .hamburger {
                display: flex;
            }

            .nav-menu {
                position: fixed;
                top: 100%;
                left: -100%;
                width: 100%;
                height: calc(100vh - 80px);
                background: #0f172a;
                flex-direction: column;
                justify-content: flex-start;
                align-items: center;
                padding-top: 2rem;
                transition: left 0.3s ease;
            }

            .nav-menu.active {
                left: 0;
            }

            .nav-link {
                font-size: 1.2rem;
                padding: 1rem;
            }

            .btn-group {
                flex-direction: column;
                align-items: center;
            }

            .stats-container {
                grid-template-columns: repeat(2, 1fr);
            }

            .facilities-grid {
                grid-template-columns: 1fr;
            }

            .contact-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
        }

        @media (max-width: 480px) {
            .stats-container {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- PROGRESS BAR -->
    <div class="progress-bar"></div>

    <!-- PRELOADER -->
    <div class="preloader">
        <div class="spinner"></div>
        <div class="preloader-text">Loading Hostelium...</div>
    </div>
    <!-- NAVBAR -->
    <nav class="navbar">
        <div class="nav-container">
            <a href="#" class="logo">Hostelium</a>
            <ul class="nav-menu">
                <li><a href="#home" class="nav-link">Home</a></li>
                <li><a href="#facilities" class="nav-link">Facilities</a></li>
                <li><a href="#about" class="nav-link">About</a></li>
                <li><a href="#contact" class="nav-link">Contact</a></li>
            </ul>
            <div class="hamburger">
                <span></span>
                <span></span>
                <span></span>
            </div>
        </div>
    </nav>

    <!-- HERO SECTION -->
    <section id="home" class="hero">
        <div class="slider">
            <div class="slide active" style="background-image: url('assets/images/hostel.jpg');"></div>
            <div class="slide" style="background-image: url('assets/images/room.jpg');"></div>
            <div class="slide" style="background-image: url('assets/images/food.jpg');"></div>
            <div class="slide" style="background-image: url('assets/images/dining.jpg');"></div>
            <div class="slide" style="background-image: url('assets/images/corridor.jpg');"></div>
        </div>
    <div class="hero-overlay">
            <h1>Welcome to Hostelium</h1>
            <h2 class="typewriter">A Web Based Hostel Management System</h2>
            <p>Manage Rooms, Students, Fees, and Facilities efficiently with a smart system</p>
            <div class="btn-group">
                <a href="student-login.php" class="btn btn-primary">Student Login</a>
                <a href="admin/index.php" class="btn btn-primary" style="background: linear-gradient(45deg, #22c55e, #16a34a);">Admin Login</a>
            </div>
        </div>
    </section>

    <!-- STATISTICS SECTION -->


    <!-- FACILITIES SECTION -->
    <section id="facilities" class="facilities">
        <div class="container">
            <h2 class="section-title">Our Facilities</h2>
            <div class="facilities-grid">
                <div class="facility-card">
                    <div class="facility-img" style="background-image: url('assets/images/room.jpg');"></div>
                    <div class="facility-content">
                        <h3>Comfortable Rooms</h3>
                        <p>Clean and spacious rooms with modern amenities for comfortable living.</p>
                    </div>
                </div>
                <div class="facility-card">
                    <div class="facility-img" style="background-image: url('assets/images/food.jpg');"></div>
                    <div class="facility-content">
                        <h3>Mess / Food</h3>
                        <p>Nutritious and hygienic meals served daily with variety menu.</p>
                    </div>
                </div>
                <div class="facility-card">
                    <div class="facility-img" style="background-image: url('assets/images/dining.jpg');"></div>
                    <div class="facility-content">
                        <h3>Dining Hall</h3>
                        <p>Spacious dining area for group meals and social gatherings.</p>
                    </div>
                </div>
                <div class="facility-card">
                    <div class="facility-img" style="background-image: url('assets/images/study.jpg');"></div>
                    <div class="facility-content">
                        <h3>Study Room</h3>
                        <p>Quiet study rooms with good lighting and comfortable seating.</p>
                    </div>
                </div>
                <div class="facility-card">
                    <div class="facility-img" style="background-image: url('assets/images/corridor.jpg');"></div>
                    <div class="facility-content">
                        <h3>Clean Corridors</h3>
                        <p>Well-maintained corridors and common areas for safety.</p>
                    </div>
                </div>

                <div class="facility-card">
                    <div class="facility-img" style="background-image: url('assets/images/security.jpeg');"></div>
                    <div class="facility-content">
                        <h3>24/7 Security</h3>
                        <p>Round-the-clock surveillance and security personnel for complete safety.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ABOUT SECTION -->
    <section id="about" class="about">
        <div class="container">
            <h2 class="section-title">About Hostelium</h2>
            <p>Hostelium is a comprehensive web-based hostel management system designed to streamline hostel operations. From room allocation and student management to fee collection and maintenance requests, our smart system handles everything efficiently. Enjoy 24/7 high-speed WiFi available daily for study, 24/7 digital access, real-time availability checks, and seamless communication between students, wardens, and administration.</p>
        </div>
    </section>

    <!-- CONTACT SECTION -->
    <section id="contact" class="contact">
        <div class="container">
            <div class="contact-grid">
                <div class="contact-info">
                    <h3>Get In Touch</h3>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Address</h4>
                            <p>TACT Hostel, Bhubaneswar, Odisha</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Phone</h4>
                            <p>+91 1234567890</p>
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="contact-details">
                            <h4>Email</h4>
                            <p>info@hostelium.com</p>
                        </div>
                    </div>
                </div>
                <form class="contact-form" id="contactForm">
                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" id="name" required>
                    </div>
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" id="email" required>
                    </div>
                    <div class="form-group">
                        <label>Message</label>
                        <textarea id="message" required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
                </form>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <p>&copy; 2026 Hostelium - All Rights Reserved</p>
        </div>
    </footer>

    <script>
        // Mobile menu toggle
        const hamburger = document.querySelector('.hamburger');
        const navMenu = document.querySelector('.nav-menu');

        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
        });

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
                navMenu.classList.remove('active');
            });
        });

        // Hero slider
        const slides = document.querySelectorAll('.slide');
        let currentSlide = 0;

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(nextSlide, 5000);

        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.background = 'rgba(15, 23, 42, 0.98)';
                navbar.style.padding = '0.5rem 0';
            } else {
                navbar.style.background = 'rgba(15, 23, 42, 0.95)';
                navbar.style.padding = '1rem 0';
            }
        });

        // Contact form
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            alert('Thank you for your message! We will get back to you soon.');
            this.reset();
        });

        // Intersection Observer for animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animation = 'fadeInUp 1s ease both';
                }
            });
        }, observerOptions);

        // Observe elements
        document.querySelectorAll('.stat-item, .facility-card, .about, .contact-info').forEach(el => {
            observer.observe(el);
        });

        // Stats counter animation
        const counters = document.querySelectorAll('.counter');
const statsObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const h3 = entry.target.querySelector('h3.counter');
                    if (h3) {
                        const target = parseInt(h3.getAttribute('data-target'));
                        let current = 0;
                        const increment = target / 50;
                        const timer = setInterval(() => {
                            current += increment;
                            if (current >= target) {
if (h3.classList.contains('percent')) {
                                    h3.textContent = target + '%';
                                } else {
                                    h3.textContent = target + '+';
                                }
                                clearInterval(timer);
                            } else {
                                h3.textContent = Math.floor(current);
                            }
                        }, 30);
                    }
                    statsObserver.unobserve(entry.target);
                }
            });
        });
        document.querySelectorAll('.stat-item[data-target]').forEach(el => {
            statsObserver.observe(el);
        });

        // Typewriter effect
        const typewriterEl = document.querySelector('.typewriter');
        setTimeout(() => {
            typewriterEl.classList.add('typewriter');
        }, 1000);

        // Preloader
        window.addEventListener('load', () => {
            const preloader = document.querySelector('.preloader');
            setTimeout(() => {
                preloader.classList.add('hidden');
            }, 1000);
        });

        // Scroll progress
        window.addEventListener('scroll', () => {
            const scrollTop = window.pageYOffset;
            const docHeight = document.body.offsetHeight - window.innerHeight;
            const scrollPercent = (scrollTop / docHeight) * 100;
            document.querySelector('.progress-bar').style.width = scrollPercent + '%';
        });
    </script>
</body>
</html>
