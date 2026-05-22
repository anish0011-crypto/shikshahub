<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get enrolled classes
$enrolled = mysqli_query($conn, "SELECT c.*, co.course_name, co.description, co.fees, t.name as teacher_name 
    FROM enrollments e 
    JOIN classes c ON e.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    LEFT JOIN teachers t ON c.teacher_id = t.id 
    WHERE e.student_id = $student_id AND e.status = 'active'");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Classes - ShikshaHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background: #f5f6fa; }
        .sidebar { background: linear-gradient(180deg, #667eea 0%, #764ba2 100%); min-height: 100vh; position: fixed; width: 250px; padding: 20px; }
        .sidebar .brand { color: white; font-size: 1.5rem; font-weight: bold; padding: 15px 0; border-bottom: 1px solid rgba(255,255,255,0.2); margin-bottom: 20px; }
        .sidebar a { color: rgba(255,255,255,0.8); text-decoration: none; padding: 12px 15px; display: block; border-radius: 8px; margin-bottom: 5px; transition: all 0.3s; }
        .sidebar a:hover, .sidebar a.active { background: rgba(255,255,255,0.2); color: white; }
        .sidebar a i { margin-right: 10px; width: 20px; }
        .main-content { margin-left: 250px; padding: 20px; }
        .class-card { background: white; border-radius: 15px; padding: 25px; margin-bottom: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); border-left: 4px solid var(--primary); }
        .header { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> ShikshaHub</div>
        <div class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);"><i class="fas fa-user-graduate"></i> Student Panel</div>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="my_courses.php"><i class="fas fa-book"></i> My Courses</a>
        <a href="classes.php" class="active"><i class="fas fa-users"></i> My Classes</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-users"></i> My Classes</h4>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <?php if (mysqli_num_rows($enrolled) > 0): ?>
            <?php while ($class = mysqli_fetch_assoc($enrolled)): ?>
            <div class="class-card">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <h5><?php echo $class['class_name']; ?></h5>
                        <p class="text-muted mb-1">
                            <i class="fas fa-book me-1"></i><?php echo $class['course_name']; ?>
                        </p>
                        <p class="text-muted mb-1">
                            <i class="fas fa-user me-1"></i>Teacher: <?php echo $class['teacher_name']; ?>
                        </p>
                        <p class="text-muted mb-0">
                            <i class="fas fa-clock me-1"></i><?php echo $class['schedule']; ?>
                        </p>
                    </div>
                    <div class="text-end">
                        <span class="badge bg-success">Enrolled</span>
                    </div>
                </div>
                <hr>
                <p><?php echo $class['description']; ?></p>
                <div class="d-flex gap-2">
                    <a href="attendance.php?class_id=<?php echo $class['id']; ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-calendar-check"></i> View Attendance
                    </a>
                    <a href="meetings.php" class="btn btn-sm btn-success">
                        <i class="fas fa-video"></i> Join Classes
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-users fa-3x text-muted mb-3"></i>
                <p class="text-muted">You haven't enrolled in any classes yet</p>
                <a href="courses.php" class="btn btn-primary">Browse Courses</a>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

