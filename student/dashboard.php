<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];
$student_name = $_SESSION['student_name'];

// Get student info
$student_sql = "SELECT * FROM students WHERE id = ?";
$stmt = mysqli_prepare($conn, $student_sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$student_result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($student_result);

// Get enrolled classes
$enrolled_sql = "SELECT c.*, co.course_name, co.description, co.fees, t.name as teacher_name 
    FROM enrollments e 
    JOIN classes c ON e.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    LEFT JOIN teachers t ON c.teacher_id = t.id 
    WHERE e.student_id = ? AND e.status = 'active'";
$stmt = mysqli_prepare($conn, $enrolled_sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$enrolled_classes = mysqli_stmt_get_result($stmt);

// Get upcoming meetings
$meetings_sql = "SELECT zm.*, c.class_name, co.course_name 
    FROM zoom_meetings zm 
    JOIN classes c ON zm.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    JOIN enrollments e ON c.id = e.class_id 
    WHERE e.student_id = ? AND zm.scheduled_date > NOW() AND zm.status = 'scheduled'
    ORDER BY zm.scheduled_date ASC LIMIT 5";
$stmt = mysqli_prepare($conn, $meetings_sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$upcoming_meetings = mysqli_stmt_get_result($stmt);

// Get attendance stats
$attendance_sql = "SELECT 
    COUNT(*) as total,
    SUM(CASE WHEN status = 'present' THEN 1 ELSE 0 END) as present,
    SUM(CASE WHEN status = 'absent' THEN 1 ELSE 0 END) as absent
    FROM attendance WHERE student_id = ?";
$stmt = mysqli_prepare($conn, $attendance_sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$attendance_stats = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));

// Get fees
$fees_sql = "SELECT f.*, c.class_name, co.course_name 
    FROM fees f 
    JOIN classes c ON f.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    WHERE f.student_id = ? 
    ORDER BY f.created_at DESC LIMIT 5";
$stmt = mysqli_prepare($conn, $fees_sql);
mysqli_stmt_bind_param($stmt, "i", $student_id);
mysqli_stmt_execute($stmt);
$fees = mysqli_stmt_get_result($stmt);

// Get notices
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Dashboard - ShikshaHub</title>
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
        
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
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
        
        .sidebar .student-badge {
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
        
        .sidebar a i { margin-right: 12px; width: 20px; }
        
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
        
        .header h4 { color: #1e1b4b; font-weight: 600; margin: 0; }
        .header h4 i { color: var(--primary); margin-right: 10px; }
        
        .user-info { display: flex; align-items: center; gap: 15px; }
        .user-name { color: #334155; font-weight: 500; }
        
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
        
        .btn-logout:hover { background: #ef4444; color: white; }
        
        .profile-card {
            background: white;
            border-radius: 20px;
            padding: 30px;
            text-align: center;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
            margin-bottom: 25px;
        }
        
        .profile-avatar {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: var(--gradient);
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2.5rem;
            color: white;
        }
        
        .profile-card h4 { color: #1e1b4b; font-weight: 600; margin-bottom: 5px; }
        .profile-card p { color: #64748b; margin-bottom: 5px; }
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        
        .stat-card h5 { color: #1e1b4b; font-weight: 600; margin-bottom: 20px; }
        .stat-card h5 i { color: var(--primary); margin-right: 10px; }
        
        .attendance-circle {
            width: 140px;
            height: 140px;
            border-radius: 50%;
            background: conic-gradient(var(--primary) 0deg, var(--primary) var(--percent), #e2e8f0 var(--percent));
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            position: relative;
        }
        
        .attendance-circle::before {
            content: '';
            position: absolute;
            width: 110px;
            height: 110px;
            background: white;
            border-radius: 50%;
        }
        
        .attendance-circle span {
            position: relative;
            z-index: 1;
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e1b4b;
        }
        
        .stat-numbers { display: flex; justify-content: space-around; }
        .stat-number { text-align: center; }
        .stat-number h6 { color: #1e1b4b; font-weight: 600; margin-bottom: 3px; }
        .stat-number small { color: #64748b; font-size: 0.8rem; }
        
        .content-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        
        .content-card h5 {
            color: #1e1b4b;
            font-weight: 600;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 1px solid #e2e8f0;
        }
        
        .content-card h5 i { color: var(--primary); margin-right: 10px; }
        
        .meeting-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid var(--success);
        }
        
        .meeting-card h6 { color: #1e1b4b; font-weight: 600; margin-bottom: 8px; }
        .meeting-card p { color: #64748b; font-size: 0.9rem; margin-bottom: 5px; }
        
        .zoom-btn {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            font-weight: 500;
            transition: all 0.3s;
        }
        
        .zoom-btn:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4); color: white; }
        
        .table { color: #334155; }
        .table thead th { border-bottom: 2px solid #e2e8f0; color: #64748b; font-weight: 600; font-size: 0.85rem; }
        .table tbody tr { border-bottom: 1px solid #f1f5f9; }
        .table tbody tr:hover { background: #f8fafc; }
        .table td { padding: 15px 10px; vertical-align: middle; }
        
        .notice-card {
            background: #f8fafc;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 12px;
            border-left: 4px solid var(--primary);
        }
        
        .notice-card.urgent { border-left-color: var(--danger); }
        .notice-card h6 { color: #1e1b4b; font-weight: 600; font-size: 0.95rem; margin-bottom: 5px; }
        .notice-card p { color: #64748b; font-size: 0.85rem; margin-bottom: 5px; }
        .notice-card small { color: #94a3b8; font-size: 0.8rem; }
        
        .badge-status {
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
        }
        
        .badge-success { background: #d1fae5; color: #059669; }
        .badge-warning { background: #fef3c7; color: #d97706; }
        .badge-danger { background: #fee2e2; color: #dc2626; }
        
        .btn-action {
            background: #f1f5f9;
            color: var(--primary);
            border: none;
            width: 35px;
            height: 35px;
            border-radius: 10px;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
        }
        
        .btn-action:hover { background: var(--gradient); color: white; }
        
        .btn-view {
            background: var(--gradient);
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            display: inline-block;
        }
        
        .btn-view:hover { transform: translateY(-2px); box-shadow: 0 10px 25px rgba(79, 70, 229, 0.4); color: white; }
        
        .text-muted { color: #94a3b8 !important; }
        
        @media (max-width: 991px) {
            .sidebar { width: 70px; padding: 15px 10px; }
            .sidebar .brand { font-size: 1.2rem; text-align: center; }
            .sidebar .student-badge, .sidebar a span { display: none; }
            .sidebar a { text-align: center; padding: 12px; }
            .sidebar a i { margin: 0; }
            .main-content { margin-left: 70px; }
        }
        
        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-content { margin-left: 0; }
            .header { flex-direction: column; gap: 15px; text-align: center; }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> ShikshaHub</div>
        <div class="student-badge"><i class="fas fa-user-graduate me-2"></i>Student Panel</div>
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
        <a href="profile.php"><i class="fas fa-user"></i> <span>My Profile</span></a>
        <a href="my_courses.php"><i class="fas fa-book"></i> <span>My Courses</span></a>
        <a href="classes.php"><i class="fas fa-users"></i> <span>My Classes</span></a>
        <a href="meetings.php"><i class="fas fa-video"></i> <span>Zoom Meetings</span></a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> <span>Attendance</span></a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> <span>Fees</span></a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> <span>Notices</span></a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-tachometer-alt"></i> Student Dashboard</h4>
            <div class="user-info">
                <span class="user-name">Welcome, <strong><?php echo $student_name; ?></strong></span>
                <a href="../auth/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            </div>
        </div>

        <div class="row">
            <!-- Left Sidebar -->
            <div class="col-md-4">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-avatar"><i class="fas fa-user"></i></div>
                    <h4><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></h4>
                    <p><?php echo $student['email']; ?></p>
                    <p><i class="fas fa-phone me-2"></i><?php echo $student['phone']; ?></p>
                    <a href="profile.php" class="btn-view mt-3"><i class="fas fa-edit me-2"></i>Edit Profile</a>
                </div>

                <!-- Attendance Stats -->
                <div class="stat-card">
                    <h5><i class="fas fa-chart-pie"></i>Attendance Overview</h5>
                    <?php 
                        $total = $attendance_stats['total'] ?? 0;
                        $present = $attendance_stats['present'] ?? 0;
                        $percentage = $total > 0 ? round(($present / $total) * 100) : 0;
                    ?>
                    <div class="attendance-circle" style="--percent: <?php echo $percentage * 3.6; ?>deg;">
                        <span><?php echo $percentage; ?>%</span>
                    </div>
                    <div class="stat-numbers">
                        <div class="stat-number">
                            <h6 class="text-success"><?php echo $present; ?></h6>
                            <small>Present</small>
                        </div>
                        <div class="stat-number">
                            <h6 class="text-danger"><?php echo $attendance_stats['absent']; ?></h6>
                            <small>Absent</small>
                        </div>
                        <div class="stat-number">
                            <h6><?php echo $total; ?></h6>
                            <small>Total</small>
                        </div>
                    </div>
                    <a href="attendance.php" class="btn-view w-100 mt-3" style="text-align: center; justify-content: center; display: flex;">View Details</a>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-8">
                <!-- Upcoming Meetings -->
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-video"></i> Upcoming Zoom Classes</h5>
                        <a href="meetings.php" class="btn-view" style="padding: 8px 15px; font-size: 0.85rem;">View All</a>
                    </div>
                    
                    <?php if (mysqli_num_rows($upcoming_meetings) > 0): ?>
                        <?php while ($meeting = mysqli_fetch_assoc($upcoming_meetings)): ?>
                        <div class="meeting-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6><?php echo $meeting['meeting_title']; ?></h6>
                                    <p><i class="fas fa-book me-1"></i><?php echo $meeting['course_name']; ?> - <?php echo $meeting['class_name']; ?></p>
                                    <p><i class="fas fa-clock me-1"></i><?php echo date('d M Y, h:i A', strtotime($meeting['scheduled_date'])); ?>
                                    <span class="badge-status badge-warning" style="margin-left: 10px;"><?php echo $meeting['duration']; ?> min</span></p>
                                </div>
                                <a href="<?php echo $meeting['meeting_url']; ?>" target="_blank" class="zoom-btn"><i class="fas fa-video"></i> Join</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-video-slash fa-3x mb-3"></i>
                            <p>No upcoming meetings</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- My Enrolled Courses -->
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-book"></i> My Enrolled Courses</h5>
                        <a href="classes.php" class="btn-view" style="padding: 8px 15px; font-size: 0.85rem;">View All</a>
                    </div>
                    
                    <?php if (mysqli_num_rows($enrolled_classes) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Class</th>
                                        <th>Teacher</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($class = mysqli_fetch_assoc($enrolled_classes)): ?>
                                    <tr>
                                        <td><?php echo $class['course_name']; ?></td>
                                        <td><?php echo $class['class_name']; ?></td>
                                        <td><?php echo $class['teacher_name']; ?></td>
                                        <td><a href="#" class="btn-action"><i class="fas fa-eye"></i></a></td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-book-open fa-3x mb-3"></i>
                            <p>No courses enrolled yet</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Fee Status -->
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-rupee-sign"></i> Fee Status</h5>
                        <a href="fees.php" class="btn-view" style="padding: 8px 15px; font-size: 0.85rem;">View All</a>
                    </div>
                    
                    <?php if (mysqli_num_rows($fees) > 0): ?>
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Course</th>
                                        <th>Amount</th>
                                        <th>Paid</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($fee = mysqli_fetch_assoc($fees)): ?>
                                    <tr>
                                        <td><?php echo $fee['course_name']; ?></td>
                                        <td>₹<?php echo number_format($fee['amount'], 2); ?></td>
                                        <td>₹<?php echo number_format($fee['paid_amount'], 2); ?></td>
                                        <td>
                                            <?php if ($fee['payment_status'] == 'paid'): ?>
                                                <span class="badge-status badge-success">Paid</span>
                                            <?php elseif ($fee['payment_status'] == 'partial'): ?>
                                                <span class="badge-status badge-warning">Partial</span>
                                            <?php else: ?>
                                                <span class="badge-status badge-danger">Pending</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-receipt fa-3x mb-3"></i>
                            <p>No fee records</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Notices -->
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-bullhorn"></i> Latest Notices</h5>
                        <a href="notices.php" class="btn-view" style="padding: 8px 15px; font-size: 0.85rem;">View All</a>
                    </div>
                    
                    <?php if (mysqli_num_rows($notices) > 0): ?>
                        <?php while ($notice = mysqli_fetch_assoc($notices)): ?>
                        <div class="notice-card <?php echo $notice['notice_type']; ?>">
                            <h6><?php echo $notice['title']; ?></h6>
                            <p><?php echo substr($notice['content'], 0, 80); ?>...</p>
                            <small><i class="fas fa-clock"></i> <?php echo date('d M Y, h:i A', strtotime($notice['created_at'])); ?></small>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-bullhorn fa-3x mb-3"></i>
                            <p>No notices</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

