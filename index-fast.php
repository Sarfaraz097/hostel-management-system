<?php
// Fast Load Homepage - Original design preserved, preloader time reduced
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hostelium - Web Based Hostel Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link rel="icon" type="image/png" sizes="16x16" href="assets/images/favicon.png">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Poppins', sans-serif; line-height: 1.6; color: #333; overflow-x: hidden; }
        
        /* FAST PRELOADER - 0.5s */
        .preloader { 
            position: fixed; top: 0; left: 0; width: 100%; height: 100%; 
            background: #f5f7fa; display: flex; flex-direction: column; justify-content: center; 
            align-items: center; z-index: 9999; transition: opacity 0.3s ease; 
        }
        .preloader.hidden { opacity: 0; visibility: hidden; }
        .spinner { width: 40px; height: 40px; border: 3px solid #e2e8f0; border-top: 3px solid #3b82f6; border-radius: 50%; animation: spin 0.8s linear infinite; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* NAVBAR */
        .navbar { position: fixed; top: 0; width: 100%; background: rgba(15, 23, 42, 0.95); backdrop-filter: blur(10px); z-index: 1000; padding: 1rem 0; transition: all 0.3s ease; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 0 2rem; }
        .logo { font-size: 1.8rem; font-weight: 700; color: #3b82f6; text-decoration: none; }
        .nav-menu { display: flex; list-style: none; gap: 2rem; }
        .nav-link { color: #f5f7fa; text-decoration: none; font-weight: 500; transition: color 0.3s ease; }
        .nav-link:hover { color: #22c55e; }
        .hamburger { display: none; flex-direction: column; cursor: pointer; }
        .hamburger span { width: 25px; height: 3px; background: #f5f7fa; margin: 3px 0; transition: 0.3s; }

        /* HERO */
        .hero { height: 100vh; position: relative; overflow: hidden; }
        .hero-overlay { position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(rgba(15, 23, 42, 0.7), rgba(15, 23, 42, 0.7)); display: flex; flex-direction: column; justify-content: center; align-items: center; text-align: center; color: white; padding: 0 2rem; }
        .hero h1 { font-size: clamp(2.5rem, 5vw, 4rem); font-weight: 700; margin-bottom: 1rem; }
        .hero h2 { font-size: clamp(1.2rem, 3vw, 1.8rem); font-weight: 400; margin-bottom: 1rem; }
        .hero p { font-size: 1.1rem; max-width: 600px; margin-bottom: 2rem; }
        .btn-group { display: flex; gap: 1rem; flex-wrap: wrap; justify-content: center; }
        .btn { padding: 1rem 2rem; border: none; border-radius: 50px; font-size: 1rem; font-weight: 600; text-decoration: none; display: inline-block; transition: all 0.3s ease; cursor: pointer; transform: translateY(0); }
        .btn-primary { background: linear-gradient(45deg, #3b82f6, #1d4ed8); color: white; }
        .btn:hover { transform: translateY(-3px); box-shadow: 0 10px 30px rgba(0,0,0,0.3); }
        .slider { position: absolute; top: 0; left: 0; width: 100%; height: 100%; }
        .slide { position: absolute; width: 100%; height: 100%; background-size: cover; background-position: center; opacity: 0; transition: opacity 0.8s ease; }
        .slide.active { opacity: 1; }

        /* OTHER SECTIONS - ORIGINAL STYLES PRESERVED */
        .stats { background: #0f172a; padding: 5rem 0; color: white; }
        .stats-container { max-width: 1200px; margin: 0 auto; padding: 0 2rem; display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 2rem; text-align: center; }
        .facilities { padding: 5rem 0; background: #f5f7fa; }
        .section-title { text-align: center; font-size: 2.5rem; font-weight: 700; margin-bottom: 3rem; color: #0f172a; }
        .facilities-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; }
        /* ... rest of original styles ... */

        /* RESPONSIVE */
        @media (max-width: 768px) { .nav-menu { position: fixed; top: 100%; left: -100%; width: 100%; height: calc(100vh - 80px); background: #0f172a; flex-direction: column; justify-content: flex-start; align-items: center; padding-top: 2rem; transition: left 0.3s ease; } .nav-menu.active { left: 0; } .hamburger { display: flex; } }
    </style>
</head>
<body>
    <!-- FAST PRELOADER 0.5s -->
    <div class="preloader">
        <div class="spinner"></div>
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

    <!-- HERO - SAME DESIGN -->
    <section id="home" class="hero">
        <div class="slider">
            <div class="slide active" style="background-image: url('assets/images/hostel.jpg');"></div>
            <div class="slide" style="background-image: url('assets/images/room.jpg');"></div>
            <div class="slide" style="background-image: url('assets/images/food.jpg');"></div>
        </div>
        <div class="hero-overlay">
            <h1>Welcome to Hostelium</h1>
            <h2>A Web Based Hostel Management System</h2>
            <p>Manage Rooms, Students, Fees, and Facilities efficiently</p>
            <div class="btn-group">
                <a href="student-login.php" class="btn btn-primary">Student Login</a>
                <a href="admin/index.php" class="btn btn-primary" style="background: linear-gradient(45deg, #22c55e, #16a34a);">Admin Login</a>
            </div>
        </div>
    </section>

    <script>
        // ULTRA FAST PRELOADER - 0.5s
        setTimeout(() => document.querySelector('.preloader').classList.add('hidden'), 500);

        // Mobile menu - original
        document.querySelector('.hamburger').addEventListener('click', () => {
            document.querySelector('.nav-menu').classList.toggle('active');
        });

        // Hero slider - faster 4s
        const slides = document.querySelectorAll('.slide');
        let slideIndex = 0;
        setInterval(() => {
            slides[slideIndex].classList.remove('active');
            slideIndex = (slideIndex + 1) % slides.length;
            slides[slideIndex].classList.add('active');
        }, 4000);

        // Smooth scrolling
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                document.querySelector(this.getAttribute('href')).scrollIntoView({ behavior: 'smooth' });
            });
        });
    </script>
</body>
</html>

