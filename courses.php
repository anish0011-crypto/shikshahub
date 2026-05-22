<?php
include_once 'config/db.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Courses - ShikshaHub</title>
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
        }
        
        /* Animated Background */
        .animated-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
        }
        
        /* Navbar */
        .navbar {
            background: rgba(255, 255, 255, 0.95) !important;
            backdrop-filter: blur(20px);
            box-shadow: 0 2px 20px rgba(0,0,0,0.08);
            padding: 15px 0;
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
        }
        
        .nav-link:hover::after {
            width: 80%;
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
        
        /* Hero Section */
        .hero-section {
            background: var(--gradient);
            padding: 80px 0;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
        }
        
        .hero-title {
            color: white;
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
        }
        
        .hero-subtitle {
            color: rgba(255,255,255,0.9);
            font-size: 1.2rem;
            position: relative;
        }
        
        /* Search Bar */
        .search-container {
            max-width: 600px;
            margin: -30px auto 50px;
            position: relative;
            z-index: 10;
        }
        
        .search-box {
            background: white;
            border-radius: 50px;
            padding: 10px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.15);
            display: flex;
            align-items: center;
        }
        
        .search-box input {
            border: none;
            padding: 15px 20px;
            font-size: 1rem;
            flex: 1;
            outline: none;
        }
        
        .search-box button {
            background: var(--gradient);
            border: none;
            padding: 15px 30px;
            border-radius: 40px;
            color: white;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .search-box button:hover {
            transform: scale(1.05);
        }
        
        /* Filter Section */
        .filter-section {
            padding: 30px 0;
        }
        
        .filter-btn {
            background: white;
            border: 2px solid #e2e8f0;
            padding: 10px 20px;
            border-radius: 50px;
            margin: 5px;
            font-weight: 500;
            color: #64748b;
            transition: all 0.3s;
            cursor: pointer;
        }
        
        .filter-btn.active, .filter-btn:hover {
            background: var(--gradient);
            border-color: transparent;
            color: white;
        }
        
        /* Course Card */
        .courses-section {
            padding: 50px 0 100px;
        }
        
        .course-card {
            background: white;
            border-radius: 24px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.08);
            transition: all 0.4s;
            height: 100%;
            border: 1px solid #e2e8f0;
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
            text-decoration: none;
            display: inline-block;
        }
        
        .btn-course:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4);
            color: white;
        }
        
        .course-info {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            color: #64748b;
        }
        
        .course-info i {
            color: var(--primary);
            margin-right: 5px;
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
        
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.1);
            padding-top: 20px;
            margin-top: 40px;
            text-align: center;
            color: rgba(255,255,255,0.5);
        }
        
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            .search-container {
                margin: -30px 15px 50px;
            }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg"></div>

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-light">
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
                        <a class="nav-link" href="index.php">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="courses.php">Courses</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.php">Contact</a>
                    </li>
                </ul>
                <div class="d-flex gap-2">
                    <a href="auth/login.php" class="btn btn-outline-primary rounded-pill px-4">Login</a>
                    <a href="register.php" class="btn btn-primary-custom">Register</a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero-section">
        <div class="container">
            <h1 class="hero-title">Explore Our Courses</h1>
            <p class="hero-subtitle">Learn from the best instructors with our comprehensive online courses</p>
        </div>
    </section>

    <!-- Search Bar -->
    <div class="search-container">
        <div class="search-box">
            <input type="text" placeholder="Search for courses...">
            <button><i class="fas fa-search me-2"></i> Search</button>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="filter-section">
        <div class="container text-center">
            <button class="filter-btn active">All</button>
            <button class="filter-btn">Programming</button>
            <button class="filter-btn">Design</button>
            <button class="filter-btn">Business</button>
            <button class="filter-btn">Mathematics</button>
            <button class="filter-btn">Language</button>
        </div>
    </div>

    <!-- Courses Section -->
    <section class="courses-section">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-laptop-code"></i>
                            <span class="course-badge">Popular</span>
                        </div>
                        <div class="course-content">
                            <h4>Web Development</h4>
                            <p>Learn HTML, CSS, JavaScript and modern frameworks to build beautiful websites.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 3 Months</span>
                                <span><i class="fas fa-user"></i> 500+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹9,999 <span>₹15,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-database"></i>
                            <span class="course-badge">Trending</span>
                        </div>
                        <div class="course-content">
                            <h4>Data Science</h4>
                            <p>Master Python, Machine Learning and Data Analysis with hands-on projects.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 6 Months</span>
                                <span><i class="fas fa-user"></i> 300+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹14,999 <span>₹25,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-mobile-alt"></i>
                        </div>
                        <div class="course-content">
                            <h4>Mobile App Development</h4>
                            <p>Build iOS and Android apps using Flutter and React Native frameworks.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 4 Months</span>
                                <span><i class="fas fa-user"></i> 250+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹12,999 <span>₹20,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-paint-brush"></i>
                        </div>
                        <div class="course-content">
                            <h4>Graphic Design</h4>
                            <p>Learn Photoshop, Illustrator and UI/UX design principles.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 3 Months</span>
                                <span><i class="fas fa-user"></i> 400+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹7,999 <span>₹12,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-calculator"></i>
                        </div>
                        <div class="course-content">
                            <h4>Mathematics</h4>
                            <p>Complete mathematics from basic to advanced level with expert tutors.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 6 Months</span>
                                <span><i class="fas fa-user"></i> 600+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹5,999 <span>₹10,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-language"></i>
                        </div>
                        <div class="course-content">
                            <h4>English Communication</h4>
                            <p>Improve your English speaking, writing and presentation skills.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 3 Months</span>
                                <span><i class="fas fa-user"></i> 450+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹4,999 <span>₹8,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        <div class="course-content">
                            <h4>Digital Marketing</h4>
                            <p>Learn SEO, Social Media Marketing and Google Ads strategies.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 2 Months</span>
                                <span><i class="fas fa-user"></i> 350+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹8,999 <span>₹15,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-robot"></i>
                        </div>
                        <div class="course-content">
                            <h4>Artificial Intelligence</h4>
                            <p>Deep Learning, Neural Networks and AI implementation with Python.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 6 Months</span>
                                <span><i class="fas fa-user"></i> 200+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹19,999 <span>₹35,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="course-card">
                        <div class="course-image">
                            <i class="fas fa-cloud"></i>
                        </div>
                        <div class="course-content">
                            <h4>Cloud Computing</h4>
                            <p>AWS, Azure and Google Cloud Platform certification preparation.</p>
                            <div class="course-info">
                                <span><i class="fas fa-clock"></i> 4 Months</span>
                                <span><i class="fas fa-user"></i> 180+ Students</span>
                            </div>
                            <div class="course-meta">
                                <div class="course-price">₹11,999 <span>₹18,000</span></div>
                                <a href="auth/login.php" class="btn btn-course">Enroll Now</a>
                            </div>
                        </div>
                    </div>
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
                    <p style="color: rgba(255,255,255,0.7);">Your trusted online learning management system. Empowering education through technology.</p>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Quick Links</h5>
                    <div class="footer-links">
                        <a href="index.php">Home</a>
                        <a href="courses.php">Courses</a>
                        <a href="auth/login.php">Login</a>
                        <a href="register.php">Register</a>
                    </div>
                </div>
                <div class="col-lg-2 mb-4">
                    <h5>Support</h5>
                    <div class="footer-links">
                        <a href="contact.php">Contact Us</a>
                        <a href="#">FAQ</a>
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
                <p>&copy; 2024 ShikshaHub. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

