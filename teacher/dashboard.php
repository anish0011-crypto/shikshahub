<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../index.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$teacher_name = $_SESSION['teacher_name'];

// Get teacher info
$teacher_sql = "SELECT * FROM teachers WHERE id = ?";
$stmt = mysqli_prepare($conn, $teacher_sql);
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$teacher_result = mysqli_stmt_get_result($stmt);
$teacher = mysqli_fetch_assoc($teacher_result);

// Get my classes
$classes_sql = "SELECT c.*, co.course_name, co.description, 
    (SELECT COUNT(*) FROM enrollments WHERE class_id = c.id AND status = 'active') as student_count
    FROM classes c 
    JOIN courses co ON c.course_id = co.id 
    WHERE c.teacher_id = ?";
$stmt = mysqli_prepare($conn, $classes_sql);
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$my_classes = mysqli_stmt_get_result($stmt);

// Get upcoming meetings
$meetings_sql = "SELECT zm.*, c.class_name, co.course_name 
    FROM zoom_meetings zm 
    JOIN classes c ON zm.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    WHERE zm.teacher_id = ? AND zm.scheduled_date > NOW() AND zm.status = 'scheduled'
    ORDER BY zm.scheduled_date ASC LIMIT 5";
$stmt = mysqli_prepare($conn, $meetings_sql);
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$upcoming_meetings = mysqli_stmt_get_result($stmt);

// Get total students
$total_students = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(DISTINCT student_id) as count FROM enrollments e 
    JOIN classes c ON e.class_id = c.id 
    WHERE c.teacher_id = $teacher_id AND e.status = 'active'"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Teacher Dashboard - ShikshaHub</title>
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
        
        .sidebar .teacher-badge {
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
        
        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            transition: all 0.3s;
            height: 100%;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        
        .stat-card:hover { transform: translateY(-8px); box-shadow: 0 20px 40px rgba(79, 70, 229, 0.15); }
        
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
        
        .stat-card h3 { color: #1e1b4b; font-size: 2rem; font-weight: 700; margin-bottom: 5px; }
        .stat-card p { color: #64748b; font-size: 0.9rem; margin: 0; }
        
        .bg-primary-gradient { background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%); color: white; }
        .bg-success-gradient { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: white; }
        .bg-warning-gradient { background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); color: white; }
        .bg-info-gradient { background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%); color: white; }
        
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
        
        .class-card, .meeting-card {
            background: #f8fafc;
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 15px;
            border-left: 4px solid var(--primary);
        }
        
        .meeting-card { border-left-color: var(--success); }
        
        .class-card h6, .meeting-card h6 { color: #1e1b4b; font-weight: 600; margin-bottom: 8px; }
        .class-card p, .meeting-card p { color: #64748b; font-size: 0.9rem; margin-bottom: 5px; }
        
        .badge-custom {
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 500;
            background: #e0e7ff;
            color: #4f46e5;
        }
        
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
        
        .btn-action-main:hover { transform: translateY(-3px); box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2); color: white; }
        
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
        
        .text-muted { color: #94a3b8 !important; }
        
        @media (max-width: 991px) {
            .sidebar { width: 70px; padding: 15px 10px; }
            .sidebar .brand { font-size: 1.2rem; text-align: center; }
            .sidebar .teacher-badge, .sidebar a span { display: none; }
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
        <div class="teacher-badge"><i class="fas fa-chalkboard-teacher me-2"></i>Teacher Panel</div>
        <a href="dashboard.php" class="active"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a>
        <a href="profile.php"><i class="fas fa-user"></i> <span>My Profile</span></a>
        <a href="my_classes.php"><i class="fas fa-users"></i> <span>My Classes</span></a>
        <a href="take_attendance.php"><i class="fas fa-calendar-check"></i> <span>Attendance</span></a>
        <a href="meetings.php"><i class="fas fa-video"></i> <span>Zoom Meetings</span></a>
        <a href="create_meeting.php"><i class="fas fa-video"></i> <span>Create Meeting</span></a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> <span>Notices</span></a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-tachometer-alt"></i> Teacher Dashboard</h4>
            <div class="user-info">
                <span class="user-name">Welcome, <strong><?php echo $teacher_name; ?></strong></span>
                <a href="../auth/logout.php" class="btn-logout"><i class="fas fa-sign-out-alt me-2"></i>Logout</a>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="row mb-4 g-4">
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-primary-gradient"><i class="fas fa-user-graduate"></i></div>
                    <h3><?php echo $total_students; ?></h3>
                    <p>Total Students</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-success-gradient"><i class="fas fa-users"></i></div>
                    <h3><?php echo mysqli_num_rows($my_classes); ?></h3>
                    <p>My Classes</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-warning-gradient"><i class="fas fa-video"></i></div>
                    <h3><?php echo mysqli_num_rows($upcoming_meetings); ?></h3>
                    <p>Upcoming Meetings</p>
                </div>
            </div>
            <div class="col-md-3">
                <div class="stat-card">
                    <div class="icon bg-info-gradient"><i class="fas fa-book"></i></div>
                    <h3><?php echo $teacher['subject']; ?></h3>
                    <p>Subject</p>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="content-card mb-4">
            <h5><i class="fas fa-bolt"></i> Quick Actions</h5>
            <div class="d-flex gap-3 flex-wrap">
                <a href="take_attendance.php" class="btn-action-main" style="background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);">
                    <i class="fas fa-calendar-check"></i> Take Attendance
                </a>
                <a href="create_meeting.php" class="btn-action-main" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%);">
                    <i class="fas fa-video"></i> Create Meeting
                </a>
                <a href="my_classes.php" class="btn-action-main" style="background: linear-gradient(135deg, #06b6d4 0%, #0891b2 100%);">
                    <i class="fas fa-users"></i> View Students
                </a>
                <a href="notices.php" class="btn-action-main" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);">
                    <i class="fas fa-bullhorn"></i> Post Notice
                </a>
            </div>
        </div>

        <div class="row">
            <!-- My Classes -->
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-users"></i> My Classes</h5>
                    </div>
                    
                    <?php if (mysqli_num_rows($my_classes) > 0): ?>
                        <?php mysqli_data_seek($my_classes, 0); ?>
                        <?php while ($class = mysqli_fetch_assoc($my_classes)): ?>
                        <div class="class-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6><?php echo $class['class_name']; ?></h6>
                                    <p><i class="fas fa-book me-1"></i><?php echo $class['course_name']; ?></p>
                                    <p><i class="fas fa-clock me-1"></i><?php echo $class['schedule']; ?>
                                    <span class="badge-custom" style="margin-left: 10px;"><i class="fas fa-user-graduate"></i> <?php echo $class['student_count']; ?> Students</span></p>
                                </div>
                                <a href="#" class="btn-action"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-users fa-3x mb-3"></i>
                            <p>No classes assigned yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Upcoming Meetings -->
            <div class="col-lg-6">
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5><i class="fas fa-video"></i> Upcoming Zoom Meetings</h5>
                    </div>
                    
                    <?php if (mysqli_num_rows($upcoming_meetings) > 0): ?>
                        <?php while ($meeting = mysqli_fetch_assoc($upcoming_meetings)): ?>
                        <div class="meeting-card">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <h6><?php echo $meeting['meeting_title']; ?></h6>
                                    <p><i class="fas fa-book me-1"></i><?php echo $meeting['course_name']; ?> - <?php echo $meeting['class_name']; ?></p>
                                    <p><i class="fas fa-clock me-1"></i><?php echo date('d M Y, h:i A', strtotime($meeting['scheduled_date'])); ?>
                                    <span class="badge-custom" style="margin-left: 10px; background: #d1fae5; color: #059669;"><?php echo $meeting['duration']; ?> min</span></p>
                                </div>
                                <a href="<?php echo $meeting['meeting_url']; ?>" target="_blank" class="zoom-btn"><i class="fas fa-video"></i> Start</a>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="text-center text-muted py-4">
                            <i class="fas fa-video-slash fa-3x mb-3"></i>
                            <p>No upcoming meetings</p>
                            <a href="create_meeting.php" class="btn-action-main" style="background: var(--gradient); color: white; padding: 10px 20px; border-radius: 10px; text-decoration: none;">Create Meeting</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

