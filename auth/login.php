<?php
session_start();
include_once '../config/db.php';

$login_error = '';

// Check if database connection is working
if (!isset($conn) || !$conn) {
    $login_error = "Database connection failed. Please <a href='../config/setup.php'>setup the database first</a>.";
} else {
    // Check if tables exist
    $table_check = mysqli_query($conn, "SHOW TABLES LIKE 'admins'");
    if (mysqli_num_rows($table_check) == 0) {
        $login_error = "Database not setup. Please <a href='../config/setup.php'>run the setup first</a>.";
    }
}

if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($login_error)) {
    $role = $_POST['role'];
    
    if ($role == 'admin') {
        $username = trim($_POST['username']);
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM admins WHERE username = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $username);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row['password'])) {
                    $_SESSION['admin_id'] = $row['id'];
                    $_SESSION['admin_name'] = $row['full_name'];
                    $_SESSION['role'] = 'admin';
                    header("Location: ../admin/dashboard.php");
                    exit();
                }
            }
            $login_error = "Invalid username or password";
        } else {
            $login_error = "Database error. Please setup database.";
        }
    }
    elseif ($role == 'teacher') {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM teachers WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row['password'])) {
                    $_SESSION['teacher_id'] = $row['id'];
                    $_SESSION['teacher_name'] = $row['name'];
                    $_SESSION['role'] = 'teacher';
                    header("Location: ../teacher/dashboard.php");
                    exit();
                }
            }
            $login_error = "Invalid email or password";
        } else {
            $login_error = "Database error. Please setup database.";
        }
    }
    else {
        $email = trim($_POST['email']);
        $password = $_POST['password'];
        
        $sql = "SELECT * FROM students WHERE email = ?";
        $stmt = mysqli_prepare($conn, $sql);
        if ($stmt) {
            mysqli_stmt_bind_param($stmt, "s", $email);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            
            if ($row = mysqli_fetch_assoc($result)) {
                if (password_verify($password, $row['password'])) {
                    $_SESSION['student_id'] = $row['id'];
                    $_SESSION['student_name'] = $row['first_name'] . ' ' . $row['last_name'];
                    $_SESSION['role'] = 'student';
                    header("Location: ../student/dashboard.php");
                    exit();
                }
            }
            $login_error = "Invalid email or password";
        } else {
            $login_error = "Database error. Please setup database.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - ShikshaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #ec4899;
            --success: #10b981;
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
            min-height: 100vh;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 50%, #f0f9ff 100%);
            position: relative;
        }
        
        .bg-animation {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }
        
        .bg-animation span {
            position: absolute;
            width: 20px;
            height: 20px;
            background: rgba(79, 70, 229, 0.15);
            border-radius: 50%;
            animation: animate 25s linear infinite;
        }
        
        .bg-animation span:nth-child(1) { left: 25%; width: 80px; height: 80px; animation-delay: 0s; }
        .bg-animation span:nth-child(2) { left: 10%; width: 20px; height: 20px; animation-delay: 2s; animation-duration: 12s; }
        .bg-animation span:nth-child(3) { left: 70%; width: 20px; height: 20px; animation-delay: 4s; }
        .bg-animation span:nth-child(4) { left: 40%; width: 60px; height: 60px; animation-delay: 0s; animation-duration: 18s; }
        .bg-animation span:nth-child(5) { left: 65%; width: 20px; height: 20px; animation-delay: 0s; }
        
        @keyframes animate {
            0% { transform: translateY(0) rotate(0deg); opacity: 1; }
            100% { transform: translateY(-1000px) rotate(720deg); opacity: 0; }
        }
        
        /* Main Container */
        .login-container {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 25px 50px rgba(0, 0, 0, 0.15);
            max-width: 1000px;
            width: 100%;
            animation: slideUp 0.8s ease-out;
        }
        
        @keyframes slideUp {
            from { opacity: 0; transform: translateY(50px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        /* Left Side - Branding */
        .login-brand {
            background: var(--gradient);
            padding: 60px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }
        
        .login-brand::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.15) 1px, transparent 1px);
            background-size: 30px 30px;
            animation: moveBg 20s linear infinite;
        }
        
        @keyframes moveBg {
            0% { transform: translate(0, 0); }
            100% { transform: translate(30px, 30px); }
        }
        
        .login-brand .brand-icon {
            width: 120px;
            height: 120px;
            background: rgba(255, 255, 255, 0.25);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 30px;
            font-size: 3rem;
            color: white;
            backdrop-filter: blur(10px);
            border: 2px solid rgba(255, 255, 255, 0.4);
            animation: pulse 2s infinite;
            position: relative;
        }
        
        @keyframes pulse {
            0%, 100% { transform: scale(1); }
            50% { transform: scale(1.05); }
        }
        
        .login-brand h1 {
            color: white;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 15px;
            position: relative;
        }
        
        .login-brand p {
            color: rgba(255, 255, 255, 0.95);
            font-size: 1.1rem;
            position: relative;
        }
        
        .brand-features {
            margin-top: 40px;
            text-align: left;
            position: relative;
        }
        
        .brand-features li {
            color: white;
            list-style: none;
            padding: 10px 0;
            display: flex;
            align-items: center;
            font-size: 0.95rem;
        }
        
        .brand-features li i {
            margin-right: 15px;
            color: #86efac;
        }
        
        /* Right Side - Form */
        .login-form-section {
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }
        
        .login-form-section h2 {
            color: #1e1b4b;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 10px;
        }
        
        .login-form-section .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }
        
        /* Role Tabs */
        .role-tabs {
            display: flex;
            background: #f1f5f9;
            border-radius: 15px;
            padding: 5px;
            margin-bottom: 30px;
        }
        
        .role-tab {
            flex: 1;
            padding: 15px;
            border: none;
            background: transparent;
            border-radius: 12px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        
        .role-tab.active {
            background: var(--gradient);
            color: white;
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
        }
        
        .role-tab:hover:not(.active) {
            background: rgba(79, 70, 229, 0.1);
            color: var(--primary);
        }
        
        /* Form Styles */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-label {
            font-weight: 500;
            color: #334155;
            margin-bottom: 8px;
            display: block;
        }
        
        .form-control {
            width: 100%;
            padding: 15px 20px;
            border: 2px solid #e2e8f0;
            border-radius: 12px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #f8fafc;
        }
        
        .form-control:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
            background: white;
            outline: none;
        }
        
        .form-control::placeholder {
            color: #94a3b8;
        }
        
        .input-icon {
            position: relative;
        }
        
        .input-icon i {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
        
        .input-icon input {
            padding-left: 50px;
        }
        
        /* Remember & Forgot */
        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        
        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .remember-me input {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
        }
        
        .remember-me label {
            color: #64748b;
            font-size: 0.9rem;
        }
        
        .forgot-link {
            color: var(--primary);
            text-decoration: none;
            font-weight: 500;
            font-size: 0.9rem;
        }
        
        .forgot-link:hover {
            text-decoration: underline;
        }
        
        /* Submit Button */
        .btn-submit {
            width: 100%;
            padding: 16px;
            background: var(--gradient);
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-submit::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 35px rgba(79, 70, 229, 0.4);
        }
        
        .btn-submit:hover::before {
            left: 100%;
        }
        
        /* Error Alert */
        .alert-error {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border: 1px solid #fca5a5;
            color: #dc2626;
            padding: 15px 20px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Register Link */
        .register-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }
        
        .register-link p {
            color: #64748b;
            margin-bottom: 5px;
        }
        
        .register-link a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }
        
        .register-link a:hover {
            text-decoration: underline;
        }
        
        /* Back to Home */
        .back-home {
            position: absolute;
            top: 20px;
            left: 20px;
            color: var(--primary);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            z-index: 10;
            background: white;
            padding: 10px 20px;
            border-radius: 50px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            transition: all 0.3s;
        }
        
        .back-home:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.15);
        }
        
        /* Responsive */
        @media (max-width: 768px) {
            .login-wrapper {
                grid-template-columns: 1fr;
                max-width: 450px;
            }
            
            .login-brand {
                padding: 40px 30px;
            }
            
            .login-brand h1 {
                font-size: 1.8rem;
            }
            
            .login-form-section {
                padding: 40px 30px;
            }
            
            .role-tabs {
                flex-direction: column;
            }
            
            .role-tab {
                padding: 12px;
            }
        }
        
        /* Hidden form sections */
        .login-forms {
            display: none;
        }
        
        .login-forms.active {
            display: block;
            animation: fadeIn 0.3s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>
    <!-- Animated Background -->
    <div class="bg-animation">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <!-- Back to Home -->
    <a href="../index.php" class="back-home">
        <i class="fas fa-arrow-left"></i> Back to Home
    </a>

    <div class="login-container">
        <div class="login-wrapper">
            <!-- Left Side - Branding -->
            <div class="login-brand">
                <div class="brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h1>ShikshaHub</h1>
                <p>Your Gateway to Quality Education</p>
                
                <ul class="brand-features">
                    <li><i class="fas fa-check-circle"></i> Interactive Online Classes</li>
                    <li><i class="fas fa-check-circle"></i> Expert Faculty</li>
                    <li><i class="fas fa-check-circle"></i> Smart Attendance Tracking</li>
                    <li><i class="fas fa-check-circle"></i> Easy Fee Management</li>
                    <li><i class="fas fa-check-circle"></i> Real-time Notifications</li>
                </ul>
            </div>
            
            <!-- Right Side - Login Form -->
            <div class="login-form-section">
                <h2>Welcome Back!</h2>
                <p class="subtitle">Login to access your dashboard</p>
                
                <?php if ($login_error): ?>
                <div class="alert-error">
                    <i class="fas fa-exclamation-circle"></i>
                    <?php echo $login_error; ?>
                </div>
                <?php endif; ?>
                
                <!-- Role Selection Tabs -->
                <div class="role-tabs">
                    <button class="role-tab active" data-role="student">
                        <i class="fas fa-user-graduate"></i> Student
                    </button>
                    <button class="role-tab" data-role="teacher">
                        <i class="fas fa-chalkboard-teacher"></i> Teacher
                    </button>
                    <button class="role-tab" data-role="admin">
                        <i class="fas fa-user-shield"></i> Admin
                    </button>
                </div>
                
                <!-- Student Login Form -->
                <form action="" method="POST" class="login-forms active" id="student-form">
                    <input type="hidden" name="role" value="student">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember-student">
                            <label for="remember-student">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-sign-in-alt me-2"></i> Login as Student
                    </button>
                </form>
                
                <!-- Teacher Login Form -->
                <form action="" method="POST" class="login-forms" id="teacher-form">
                    <input type="hidden" name="role" value="teacher">
                    <div class="form-group">
                        <label class="form-label">Email Address</label>
                        <div class="input-icon">
                            <i class="fas fa-envelope"></i>
                            <input type="email" class="form-control" name="email" placeholder="Enter your email" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" name="password" placeholder="Enter your password" required>
                        </div>
                    </div>
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember-teacher">
                            <label for="remember-teacher">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-sign-in-alt me-2"></i> Login as Teacher
                    </button>
                </form>
                
                <!-- Admin Login Form -->
                <form action="" method="POST" class="login-forms" id="admin-form">
                    <input type="hidden" name="role" value="admin">
                    <div class="form-group">
                        <label class="form-label">Username</label>
                        <div class="input-icon">
                            <i class="fas fa-user"></i>
                            <input type="text" class="form-control" name="username" placeholder="Enter username" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Password</label>
                        <div class="input-icon">
                            <i class="fas fa-lock"></i>
                            <input type="password" class="form-control" name="password" placeholder="Enter password" required>
                        </div>
                    </div>
                    <div class="form-options">
                        <div class="remember-me">
                            <input type="checkbox" id="remember-admin">
                            <label for="remember-admin">Remember me</label>
                        </div>
                        <a href="#" class="forgot-link">Forgot Password?</a>
                    </div>
                    <button type="submit" class="btn-submit">
                        <i class="fas fa-sign-in-alt me-2"></i> Login as Admin
                    </button>
                </form>
                
                <!-- Register Links -->
                <div class="register-link">
                    <p>Don't have an account?</p>
                    <a href="../register.php">Register as Student</a> | 
                    <a href="../register_teacher.php">Register as Teacher</a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Role Tab Switching
        const roleTabs = document.querySelectorAll('.role-tab');
        const loginForms = document.querySelectorAll('.login-forms');
        
        roleTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const role = tab.dataset.role;
                
                // Update tabs
                roleTabs.forEach(t => t.classList.remove('active'));
                tab.classList.add('active');
                
                // Update forms
                loginForms.forEach(form => form.classList.remove('active'));
                document.getElementById(role + '-form').classList.add('active');
            });
        });
    </script>
</body>
</html>

