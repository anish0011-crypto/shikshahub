<?php
include_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ShikshaHub - Online Learning Platform</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #ec4899;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --dark: #1e1b4b;
            --light: #f8fafc;
            --white: #ffffff;
            --gradient: linear-gradient(135deg, #4f46e5 0%, #7c3aed 50%, #ec4899 100%);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background: #f8fafc;
            color: #334155;
            overflow-x: hidden;
        }
        
        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0f9ff 100%);
        }
        
        .animated-bg::before {
            content: '';
            position: absolute;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(79, 70, 229, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveBackground 30s linear infinite;
        }
        
        @keyframes moveBackground {
            0% { transform: translate(0, 0); }
            100% { transform: translate(-50%, -50%); }
        }
        
        /* Floating Shapes */
        .floating-shapes {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            overflow: hidden;
            pointer-events: none;
        }
        
        .shape {
            position: absolute;
            opacity: 0.1;
            animation: float 20s infinite ease-in-out;
        }
        
        .shape-1 {
            top: 10%;
            left: 10%;
            width: 300px;
            height: 300px;
            background: var(--primary);
            border-radius: 50%;
            animation-delay: 0s;
        }
        
        .shape-2 {
            top: 60%;
            right: 10%;
            width: 200px;
            height: 200px;
            background: var(--secondary);
            border-radius: 30%;
            animation-delay: -5s;
        }
        
        .shape-3 {
            bottom: 10%;
            left: 30%;
            width: 150px;
            height: 150px;
            background: var(--primary-light);
            border-radius: 50%;
            animation-delay: -10s;
        }
        
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0deg); }
            50% { transform: translateY(-50px) rotate(10deg); }
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 15px 0;
            transition: all 0.3s;
        }
        
        .navbar.scrolled {
            padding: 10px 0;
            box-shadow: 0 5px 30px rgba(0,0,0,0.15);
        }
        
        .navbar-brand {
            font-size: 1.8rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        
        .nav-link {
            font-weight: 600;
            color: #334155 !important;
            margin: 0 10px;
            position: relative;
            transition: all 0.3s;
        }
        
        .nav-link::after {
            content: '';
            position: absolute;
            width: 0;
            height: 3px;
            bottom: 0;
            left: 50%;
            background: var(--gradient);
            transition: all 0.3s;
            transform: translateX(-50%);
            border-radius: 2px;
        }
        
        .nav-link:hover::after {
            width: 80%;
        }
        
        .nav-link:hover {
            color: var(--primary) !important;
        }
        
        .btn-primary-custom {
            background: var(--gradient);
            border: none;
            padding: 10px 25px;
            border-radius: 50px;
            font-weight: 600;
            color: white;
            transition: all 0.3s;
        }
        
        .btn-primary-custom:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 30px rgba(79, 70, 229, 0.4);
            color: white;
        }
        
        .btn-outline-custom {
            background: transparent;
            border: 2px solid var(--primary);
            padding: 8px 25px;
            border-radius: 50px;
            font-weight: 600;
            color: var(--primary);
            transition: all 0.3s;
        }
        
        .btn-outline-custom:hover {
            background: var(--primary);
            color: white;
        }
        
        /* Hero Section */
        .hero-section {
            padding: 180px 0 100px;
            text-align: center;
            position: relative;
        }
        
        .hero-title {
            font-size: 4rem;
            font-weight: 800;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
            animation: fadeInUp 1s ease-out;
        }
        
        .hero-subtitle {
            font-size: 1.5rem;
            color: #64748b;
            margin-bottom: 15px;
            animation: fadeInUp 1s ease-out 0.2s both;
        }
        
        .hero-subtitle-2 {
            font-size: 1.1rem;
            color: #94a3b8;
            margin-bottom: 30px;
            animation: fadeInUp 1s ease-out 0.3s both;
        }
        
        .hero-buttons {
            animation: fadeInUp 1s ease-out 0.4s both;
        }
        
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
        
        /* Stats Section */
        .stats-section {
            background: var(--gradient);
            padding: 80px 0;
            position: relative;
            overflow: hidden;
        }
        
        .stats-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            animation: moveBackground 20s linear infinite;
        }
        
        .stat-item {
            text-align: center;
            color: white;
            position: relative;
            z-index: 1;
        }
        
        .stat-number {
            font-size: 3.5rem;
            font-weight: 800;
            margin-bottom: 10px;
        }
        
        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
        }
        
        /* Features Section */
        #features {
            padding: 100px 0;
            background: white;
            position: relative;
        }
        
        .section-title {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e1b4b;
            margin-bottom: 15px;
        }
        
        .section-subtitle {
            font-size: 1.1rem;
            color: #64748b;
            margin-bottom: 50px;
        }
        
        .feature-card {
            background: white;
            border-radius: 24px;
            padding: 40px 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.4s;
            border: 1px solid #e2e8f0;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-15px);
            box-shadow: 0 25px 60px rgba(79, 70, 229, 0.15);
            border-color: var(--primary);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: var(--gradient);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 2rem;
            color: white;
            transition: all 0.3s;
        }
        
        .feature-card:hover .feature-icon {
            transform: scale(1.1) rotate(5deg);
            box-shadow: 0 15px 40px rgba(79, 70, 229, 0.4);
        }
        
        .feature-card h4 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1e1b4b;
            margin-bottom: 15px;
        }
        
        .feature-card p {
            color: #64748b;
            line-height: 1.7;
        }
        
        /* Courses Section */
        #courses {
            padding: 100px 0;
            background: #f8fafc;
        }
        
        .course-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.4s;
            height: 100%;
        }
        
        .course-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 25px 60px rgba(79, 70, 229, 0.2);
        }
        
        .course-image {
            height: 200px;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }
        
        .course-image i {
            font-size: 4rem;
            color: white;
            opacity: 0.8;
        }
        
        .course-badge {
            position: absolute;
            top: 15px;
            right: 15px;
            background: white;
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--primary);
        }
        
        .course-content {
            padding: 25px;
        }
        
        .course-content h4 {
            font-size: 1.3rem;
            font-weight: 600;
            color: #1e1b4b;
            margin-bottom: 10px;
        }
        
        .course-content p {
            color: #64748b;
            font-size: 0.95rem;
            margin-bottom: 20px;
        }
        
        .course-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 1px solid #e2e8f0;
        }
        
        .course-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
        }
        
        .course-price span {
            font-size: 0.9rem;
            color: #94a3b8;
            text-decoration: line-through;
            margin-left: 5px;
        }
        
        .btn-course {
            background: var(--gradient);
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            color: white;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .btn-course:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }
        
        /* How It Works */
        #how-it-works {
            padding: 100px 0;
            background: white;
        }
        
        .step-card {
            text-align: center;
            padding: 30px;
        }
        
        .step-number {
            width: 80px;
            height: 80px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            font-weight: 700;
            color: white;
        }
        
        .step-card h4 {
            font-weight: 600;
            color: #1e1b4b;
            margin-bottom: 10px;
        }
        
        .step-card p {
            color: #64748b;
        }
        
        /* Testimonials */
        #testimonials {
            padding: 100px 0;
            background: #f8fafc;
        }
        
        .testimonial-card {
            background: white;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            margin-bottom: 20px;
        }
        
        .testimonial-card .quote-icon {
            font-size: 3rem;
            color: var(--primary-light);
            opacity: 0.3;
            margin-bottom: 15px;
        }
        
        .testimonial-card p {
            color: #64748b;
            font-style: italic;
            margin-bottom: 20px;
        }
        
        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .testimonial-avatar {
            width: 50px;
            height: 50px;
            background: var(--gradient);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
        }
        
        .testimonial-info h5 {
            font-weight: 600;
            color: #1e1b4b;
            margin-bottom: 2px;
        }
        
        .testimonial-info span {
            font-size: 0.85rem;
            color: #94a3b8;
        }
        
        /* CTA Section */
        .cta-section {
            background: var(--gradient);
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .cta-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        
        .cta-section h2 {
            color: white;
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 15px;
            position: relative;
        }
        
        .cta-section p {
            color: rgba(255,255,255,0.9);
            font-size: 1.1rem;
            margin-bottom: 30px;
            position: relative;
        }
        
        .cta-buttons {
            position: relative;
        }
        
        .btn-cta-white {
            background: white;
            color: var(--primary);
            border: none;
            padding: 15px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .btn-cta-white:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        
        .btn-cta-outline {
            background: transparent;
            border: 2px solid white;
            color: white;
            padding: 13px 40px;
            border-radius: 50px;
            font-weight: 600;
            font-size: 1.1rem;
            transition: all 0.3s;
        }
        
        .btn-cta-outline:hover {
            background: white;
            color: var(--primary);
        }
        
        /* About Section */
        #about {
            padding: 100px 0;
            background: white;
        }
        
        .about-card {
            background: white;
            border-radius: 30px;
            padding: 50px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.08);
        }
        
        .about-list li {
            padding: 12px 0;
            font-size: 1.1rem;
            color: #334155;
            display: flex;
            align-items: center;
        }
        
        .about-list li i {
            color: var(--success);
            margin-right: 15px;
            font-size: 1.2rem;
        }
        
        .about-image {
            border-radius: 30px;
            box-shadow: 0 25px 60px rgba(0,0,0,0.15);
            transition: all 0.3s;
        }
        
        .about-image:hover {
            transform: scale(1.02);
        }
        
        /* Footer */
        .footer {
            background: #1e1b4b;
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-brand {
            font-size: 2rem;
            font-weight: 700;
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            margin-bottom: 20px;
        }
        
        .footer h5 {
            color: white;
            font-weight: 600;
            margin-bottom: 20px;
        }
        
        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            display: block;
            padding: 8px 0;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: white;
            padding-left: 10px;
        }
        
        .footer-social a {
            width: 45px;
            height: 45px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-right: 10px;
            transition: all 0.3s;
        }
        
        .footer-social a:hover {
            background: var(--primary);
            transform: translateY(-5px);
        }
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: rgba(255,255,255,0.5);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2.5rem;
            }
            .hero-subtitle {
                font-size: 1.1rem;
            }
            .section-title {
                font-size: 2rem;
            }
            .stat-number {
                font-size: 2.5rem;
            }
            .about-card, .login-section {
                padding: 30px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>
    <div class="floating-shapes">
        <div class="shape shape-1"></div>
        <div class="shape shape-2"></div>
        <div class="shape shape-3"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light sticky-top" id="navbar">
        <div class="container">
            <a class="navbar-brand" href="index.php">
                <i class="fas fa-graduation-cap"></i> ShikshaHub
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Features</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#courses">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#how-it-works">How It Works</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#testimonials">Testimonials</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#about">About</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="auth/login.php" class="btn btn-outline-custom">Login</a>
                    <a href="register.php" class="btn btn-primary-custom">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Welcome to ShikshaHub</h1>
            <p class="hero-subtitle">Your Complete Online Learning Management System</p>
            <p class="hero-subtitle-2">Join thousands of students learning with Zoom integration, expert teachers, and interactive courses</p>
            <div class="hero-buttons">
                <a href="#courses" class="btn btn-primary-custom me-3">
                    <i class="fas fa-book me-2"></i> Explore Courses
                </a>
                <a href="#how-it-works" class="btn btn-outline-custom">
                    <i class="fas fa-play-circle me-2"></i> Learn More
                </a>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section id="stats" class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">5000+</div>
                        <div class="stat-label">Students</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">200+</div>
                        <div class="stat-label">Teachers</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">50+</div>
                        <div class="stat-label">Courses</div>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stat-item">
                        <div class="stat-number">10000+</div>
                        <div class="stat-label">Classes Conducted</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Amazing Features</h2>
                <p class="section-subtitle">Everything you need for effective online learning</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-video"></i>
                        </div>
                        <h4>Zoom Integration</h4>
                        <p>Conduct live classes with Zoom meeting integration. Schedule and manage online sessions easily.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <h4>Student Management</h4>
                        <p>Complete student profile management with enrollment, attendance tracking, and progress monitoring.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Attendance Tracking</h4>
                        <p>Track student attendance automatically with detailed reports and analytics.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-rupee-sign"></i>
                        </div>
                        <h4>Fee Management</h4>
                        <p>Complete fee management system with online payment tracking and instant status updates.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Course Management</h4>
                        <p>Create and manage courses, classes, schedules, and curriculum effectively.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bullhorn"></i>
                        </div>
                        <h4>Notices & Updates</h4>
                        <p>Stay connected with instant notices and announcements for everyone.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courses Section -->
    <section id="courses">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">Our Popular Courses</h2>
                <p class="section-subtitle">Start learning today with our expert-led courses</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-laptop-code"></i>
                            <span class="course-badge">Popular</span>
                        </div>
                        <div class="course-content">
                            <h4>Web Development</h4>
                            <p>Learn HTML, CSS, JavaScript and modern frameworks to build beautiful websites.</p>
                            <div class="course-meta">
                                <div class="course-price">₹9,999 <span>₹15,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-database"></i>
                            <span class="course-badge">Trending</span>
                        </div>
                        <div class="course-content">
                            <h4>Data Science</h4>
                            <p>Master Python, Machine Learning and Data Analysis with hands-on projects.</p>
                            <div class="course-meta">
                                <div class="course-price">₹14,999 <span>₹25,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="course-content">
                            <h4>Mobile App Development</h4>
                            <p>Build iOS and Android apps using Flutter and React Native frameworks.</p>
                            <div class="course-meta">
                                <div class="course-price">₹12,999 <span>₹20,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <div class="course-content">
                            <h4>Graphic Design</h4>
                            <p>Learn Photoshop, Illustrator and UI/UX design principles.</p>
                            <div class="course-meta">
                                <div class="course-price">₹7,999 <span>₹12,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="course-content">
                            <h4>Mathematics</h4>
                            <p>Complete mathematics from basic to advanced level with expert tutors.</p>
                            <div class="course-meta">
                                <div class="course-price">₹5,999 <span>₹10,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-language"></i>
                        </div>
                        <div class="course-content">
                            <h4>English Communication</h4>
                            <p>Improve your English speaking, writing and presentation skills.</p>
                            <div class="course-meta">
                                <div class="course-price">₹4,999 <span>₹8,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="courses.php" class="btn btn-primary-custom">
                    <i class="fas fa-arrow-right me-2"></i> View All Courses
                </a>
            </div>
        </div>
    </section>

    <!-- How It Works -->
    <section id="how-it-works">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">How It Works</h2>
                <p class="section-subtitle">Get started in three simple steps</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">1</div>
                        <h4>Create Account</h4>
                        <p>Register yourself as a student or teacher and get instant access to the platform.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">2</div>
                        <h4>Choose Course</h4>
                        <p>Browse our courses and enroll in the ones that match your learning goals.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="step-card">
                        <div class="step-number">3</div>
                        <h4>Start Learning</h4>
                        <p>Join live classes, track attendance, and interact with teachers and peers.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section id="testimonials">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="section-title">What Our Students Say</h2>
                <p class="section-subtitle">Hear from our happy learners</p>
            </div>
            <div class="row">
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"ShikshaHub has transformed my learning experience. The Zoom integration is seamless and the teachers are excellent!"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">RK</div>
                            <div class="testimonial-info">
                                <h5>Rahul Kumar</h5>
                                <span>Web Development Student</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"The attendance tracking and fee management features make it so easy to stay organized. Highly recommended!"</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">SP</div>
                            <div class="testimonial-info">
                                <h5>Priya Sharma</h5>
                                <span>Data Science Student</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="testimonial-card">
                        <i class="fas fa-quote-left quote-icon"></i>
                        <p>"As a teacher, this platform has made managing classes so much easier. The interface is intuitive and user-friendly."</p>
                        <div class="testimonial-author">
                            <div class="testimonial-avatar">AK</div>
                            <div class="testimonial-info">
                                <h5>Ajay Singh</h5>
                                <span>Mathematics Teacher</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <h2>Ready to Start Learning?</h2>
            <p>Join thousands of students already learning on ShikshaHub</p>
            <div class="cta-buttons">
                <a href="register.php" class="btn btn-cta-white me-3">Get Started Free</a>
                <a href="contact.php" class="btn btn-cta-outline">Contact Us</a>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-4">
                    <div class="about-card">
                        <h2 class="section-title mb-4">About ShikshaHub</h2>
                        <p style="font-size: 1.1rem; color: #64748b; line-height: 1.8; margin-bottom: 30px;">
                            ShikshaHub is a comprehensive educational management platform designed to streamline the process of managing online learning. With integrated Zoom meeting capabilities, students can attend classes virtually from anywhere in the world.
                        </p>
                        <p style="font-size: 1.1rem; color: #64748b; line-height: 1.8; margin-bottom: 30px;">
                            Our platform provides complete control to administrators over students, teachers, courses, attendance, fees, and online classes.
                        </p>
                        <ul class="about-list">
                            <li><i class="fas fa-check-circle"></i> Easy Course Management</li>
                            <li><i class="fas fa-check-circle"></i> Online Zoom Classes</li>
                            <li><i class="fas fa-check-circle"></i> Attendance Tracking</li>
                            <li><i class="fas fa-check-circle"></i> Fee Management</li>
                            <li><i class="fas fa-check-circle"></i> Notice Board</li>
                            <li><i class="fas fa-check-circle"></i> Real-time Analytics</li>
                        </ul>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=600" alt="Online Learning" class="about-image img-fluid">
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4">
                    <div class="footer-brand">
                        <i class="fas fa-graduation-cap"></i> ShikshaHub
                    </div>
                    <p style="color: rgba(255,255,255,0.7);">Your trusted online learning management system with Zoom integration. Empowering education through technology.</p>
                    <div class="footer-social mt-3">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Quick Links</h5>
                    <div class="footer-links">
                        <a href="#features">Features</a>
                        <a href="#courses">Courses</a>
                        <a href="auth/login.php">Login</a>
                        <a href="register.php">Register</a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Support</h5>
                    <div class="footer-links">
                        <a href="contact.php">Contact Us</a>
                        <a href="#">FAQ</a>
                        <a href="#">Help Center</a>
                        <a href="#">Privacy Policy</a>
                    </div>
                </div>
                <div class="col-lg-4 mb-4">
                    <h5>Contact Info</h5>
                    <div class="footer-links">
                        <a href="#"><i class="fas fa-map-marker-alt me-2"></i>123 Education Street, India</a>
                        <a href="#"><i class="fas fa-envelope me-2"></i>info@shikshahub.com</a>
                        <a href="#"><i class="fas fa-phone me-2"></i>+91 1234567890</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 ShikshaHub. All rights reserved. Made with <i class="fas fa-heart text-danger"></i> for education</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', function() {
            const navbar = document.getElementById('navbar');
            if (window.scrollY > 50) {
                navbar.classList.add('scrolled');
            } else {
                navbar.classList.remove('scrolled');
            }
        });
    </script>
</body>
</html>

