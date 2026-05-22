<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$admin_id = $_SESSION['admin_id'];
$admin_name = $_SESSION['admin_name'];

// Get statistics
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM students"))['count'];
$total_teachers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM teachers"))['count'];
$total_courses = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM courses"))['count'];
$total_classes = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM classes"))['count'];

// Get recent students
$recent_students = mysqli_query($conn, "SELECT * FROM students ORDER BY created_at DESC LIMIT 5");

// Get upcoming meetings
$upcoming_meetings = mysqli_query($conn, "SELECT zm.*, c.class_name, t.name as teacher_name 
    FROM zoom_meetings zm 
    LEFT JOIN classes c ON zm.class_id = c.id 
    LEFT JOIN teachers t ON zm.teacher_id = t.id 
    WHERE zm.scheduled_date > NOW() 
    ORDER BY zm.scheduled_date ASC LIMIT 5");

// Get pending fees
$pending_fees = mysqli_query($conn, "SELECT f.*, s.first_name, s.last_name, c.class_name 
    FROM fees f 
    LEFT JOIN students s ON f.student_id = s.id 
    LEFT JOIN classes c ON f.class_id = c.id 
    WHERE f.payment_status = 'pending' 
    ORDER BY f.due_date ASC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - ShikshaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #4f46e5;
            --primary-light: #818cf8;
            --secondary: #ec4899;
            --success: #10b981;
            --danger: #ef4444;
            --warning: #f59e0b;
            --info: #06b6d4;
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
            min-height: 100vh;
        }
        
        /* Sidebar */
        .sidebar {
            background: var(--gradient);
            min-height: 100vh;
            position: fixed;
            width: 270px;
            padding: 20px;
            box-shadow: 4px 0 20px rgba(0,0,0,0.1);
        }
        
        .sidebar .brand {
            color: white;
            font-size: 1.6rem;
            font-weight: 800;
            padding: 15px 0;
            margin-bottom: 20px;
        }
        
        .sidebar .admin-badge {
            color: rgba(255, 255, 255, 0.9);
            font-size: 0.85rem;
            padding: 10px 15px;
            margin-bottom: 25px;
            background: rgba(255, 255, 255, 0.15);
            border-radius: 10px;
            display: inline-block;
            font-weight: 500;
        }
        
        .sidebar a {
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            padding: 14px 18px;
            display: block;
            border-radius: 12px;
            margin-bottom: 8px;
            transition: all 0.3s;
            font-weight: 500;
        }
        
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            transform: translateX(5px);
        }
        
        .sidebar a i {
            margin-right: 12px;
            width: 20px;
        }
        
        /* Main Content */
        .main-content {
            margin-left: 270px;
            padding: 30px;
            min-height: 100vh;
        }
        
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 16px;
            margin-bottom: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
        }
        
        .header h4 {
            color: #1e1b4b;
            font-weight: 600;
            margin: 0;
        }
        
        .header h4 i {
            color: var(--primary);
            margin-right: 10px;
        }
        
        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .user-name {
            color: #334155;
            font-weight: 500;
        }
        
        .btn-logout {
            background: #fef2f2;
            color: #ef4444;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
        }
        
        .btn-logout:hover {
            background: #ef4444;
            color: white;
        }
        
        /* Stats Cards */
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            transition: all 0.3s;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        
        .stat-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15);
        }
        
        .stat-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            margin-bottom: 15px;
        }
        
        .stat-card h3 {
            color: #1e1b4b;
            font-size: 2rem;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-card p {
            color: #64748b;
            font-size: 0.9rem;
            margin: 0;
        }
        
        .bg-primary-gradient { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; }
        .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
        .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
        .bg-info-gradient { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; }
        
        /* Table Cards */
        .table-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        
        .table-card h5 {
            color: #1e1b4b;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .table-card h5 i {
            color: var(--primary);
            margin-right: 10px;
        }
        
        .table {
            color: #334155;
        }
        
        .table thead th {
            border-bottom: 2px solid #e2e8f0;
            color: #64748b;
            font-weight: 600;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .table tbody tr {
            border-bottom: 1px solid #f1f5f9;
            transition: all 0.2s;
        }
        
        .table tbody tr:hover {
            background: #f8fafc;
        }
        
        .table td {
            padding: 15px 10px;
            vertical-align: middle;
        }
        
        .btn-action {
            width: 35px;
            height: 35px;
            border-radius: 10px;
            border: none;
            background: #f1f5f9;
            color: var(--primary);
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        
        .btn-action:hover {
            background: var(--gradient);
            color: white;
        }
        
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 500;
        }
        
        .badge-pending { background: #fef3c7; color: #d97706; }
        .badge-paid { background: #d1fae5; color: #059669; }
        
        /* Quick Actions */
        .quick-actions {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }
        
        .btn-action-main {
            padding: 12px 20px;
            border-radius: 12px;
            border: none;
            font-weight: 500;
            transition: all 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            color: white;
        }
        
        .btn-action-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            color: white;
        }
        
        /* Responsive */
        @media (max-width: 991px) {
            .sidebar {
                width: 70px;
                padding: 15px 10px;
            }
            .sidebar .brand {
                font-size: 1.2rem;
                text-align: center;
            }
            .sidebar .admin-badge, .sidebar a span {
                display: none;
            }
            .sidebar a {
                text-align: center;
                padding: 12px;
            }
            .sidebar a i {
                margin: 0;
            }
            .main-content {
                margin-left: 70px;
            }
        }
        
        @media (max-width: 768px) {
            .sidebar {
                display: none;
            }
            .main-content {
                margin-left: 0;
            }
            .header {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }
            .quick-actions {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand">
            <i class="fas fa-graduation-cap"></i> ShikshaHub
        </div>
        <div class="admin-badge">
            <i class="fas fa-user-shield me-2"></i>Admin Panel
        </div>
        <a href="dashboard.php" class="active">
            <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
        </a>
        <a href="students.php">
            <i class="fas fa-user-graduate"></i> <span>Students</span>
        </a>
        <a href="teachers.php">
            <i class="fas fa-chalkboard-teacher"></i> <span>Teachers</span>
        </a>
        <a href="courses.php">
            <i class="fas fa-book"></i> <span>Courses</span>
        </a>
        <a href="classes.php">
            <i class="fas fa-users"></i> <span>Classes</span>
        </a>
        <a href="attendance.php">
            <i class="fas fa-calendar-check"></i> <span>Attendance</span>
        </a>
        <a href="fees.php">
            <i class="fas fa-rupee-sign"></i> <span>Fees</span>
        </a>
        <a href="meetings.php">
            <i class="fas fa-video"></i> <span>Zoom Meetings</span>
        </a>
        <a href="notices.php">
            <i class="fas fa-bullhorn"></i> <span>Notices</span>
        </a>
        <a href="messages.php">
            <i class="fas fa-envelope"></i> <span>Messages</span>
        </a>
        <a href="../auth/logout.php">
            <i class="fas fa-sign-out-alt"></i> <span>Logout</span>
        </a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Header -->
        <div class="header">
            <h4><i class="fas fa-tachometer-alt"></i> Admin Dashboard</h4>
            <div class="user-info">
                <span class="user-name">Welcome, <strong><?php echo $admin_name; ?></strong></span>
                <a href="../auth/logout.php" class="btn-logout">
                    <i class="fas fa-sign-out-alt me-2"></i>Logout
                </a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4 g-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-primary-gradient">
                        <i class="fas fa-user-graduate"></i>
                    </div>
                    <h3><?php echo $total_students; ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-success-gradient">
                        <i class="fas fa-chalkboard-teacher"></i>
                    </div>
                    <h3><?php echo $total_teachers; ?></h3>
                    <p>Total Teachers</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-warning-gradient">
                        <i class="fas fa-book"></i>
                    </div>
                    <h3><?php echo $total_courses; ?></h3>
                    <p>Total Courses</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-info-gradient">
                        <i class="fas fa-users"></i>
                    </div>
                    <h3><?php echo $total_classes; ?></h3>
                    <p>Total Classes</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="table-card mb-4">
            <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            <div class="quick-actions">
                <a href="add_student.php" class="btn-action-main" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                    <i class="fas fa-user-plus"></i> Add Student
                </a>
                <a href="add_teacher.php" class="btn-action-main" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="fas fa-user-plus"></i> Add Teacher
                </a>
                <a href="add_course.php" class="btn-action-main" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <i class="fas fa-plus"></i> Add Course
                </a>
                <a href="add_class.php" class="btn-action-main" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">
                    <i class="fas fa-plus"></i> Add Class
                </a>
                <a href="add_meeting.php" class="btn-action-main" style="background: linear-gradient(135deg, #ec4899 0%, #be185d 100%);">
                    <i class="fas fa-video"></i> Schedule Meeting
                </a>
                <a href="add_notice.php" class="btn-action-main" style="background: #1e1b4b;">
                    <i class="fas fa-bullhorn"></i> Post Notice
                </a>
            </div>
        </div>

        <div class="row">
            <!-- Recent Students -->
            <div class="col-lg-6">
                <div class="table-card">
                    <h5><i class="fas fa-user-graduate"></i> Recent Students</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($recent_students) > 0): ?>
                                    <?php while ($student = mysqli_fetch_assoc($recent_students)): ?>
                                    <tr>
                                        <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                                        <td><?php echo $student['email']; ?></td>
                                        <td><?php echo $student['phone']; ?></td>
                                        <td>
                                            <a href="#" class="btn-action"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No students found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Upcoming Meetings -->
            <div class="col-lg-6">
                <div class="table-card">
                    <h5><i class="fas fa-video"></i> Upcoming Zoom Meetings</h5>
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Title</th>
                                    <th>Class</th>
                                    <th>Date & Time</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (mysqli_num_rows($upcoming_meetings) > 0): ?>
                                    <?php while ($meeting = mysqli_fetch_assoc($upcoming_meetings)): ?>
                                    <tr>
                                        <td><?php echo $meeting['meeting_title']; ?></td>
                                        <td><?php echo $meeting['class_name']; ?></td>
                                        <td><?php echo date('d M Y, h:i A', strtotime($meeting['scheduled_date'])); ?></td>
                                        <td>
                                            <a href="#" class="btn-action"><i class="fas fa-eye"></i></a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="4" class="text-center text-muted">No upcoming meetings</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Fees -->
        <div class="table-card mt-4">
            <h5><i class="fas fa-rupee-sign"></i> Pending Fee Payments</h5>
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Class</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($pending_fees) > 0): ?>
                            <?php while ($fee = mysqli_fetch_assoc($pending_fees)): ?>
                            <tr>
                                <td><?php echo $fee['first_name'] . ' ' . $fee['last_name']; ?></td>
                                <td><?php echo $fee['class_name']; ?></td>
                                <td>₹<?php echo number_format($fee['amount'], 2); ?></td>
                                <td><?php echo date('d M Y', strtotime($fee['due_date'])); ?></td>
                                <td><span class="badge-status badge-pending">Pending</span></td>
                                <td>
                                    <a href="#" class="btn-action"><i class="fas fa-eye"></i></a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="text-center text-muted">No pending fees</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

