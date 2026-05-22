<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get upcoming meetings for enrolled classes
$upcoming = mysqli_query($conn, "SELECT zm.*, c.class_name, co.course_name 
    FROM zoom_meetings zm 
    JOIN classes c ON zm.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    JOIN enrollments e ON c.id = e.class_id 
    WHERE e.student_id = $student_id AND zm.scheduled_date > NOW() AND zm.status = 'scheduled'
    ORDER BY zm.scheduled_date ASC");

// Get past meetings
$past = mysqli_query($conn, "SELECT zm.*, c.class_name, co.course_name 
    FROM zoom_meetings zm 
    JOIN classes c ON zm.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    JOIN enrollments e ON c.id = e.class_id 
    WHERE e.student_id = $student_id AND (zm.scheduled_date <= NOW() OR zm.status = 'completed')
    ORDER BY zm.scheduled_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoom Meetings - ShikshaHub</title>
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
        .table-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .header { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
        .meeting-card { border-left: 4px solid var(--success); }
        .zoom-btn { background: #2D8CFF; color: white; padding: 10px 20px; border-radius: 8px; text-decoration: none; display: inline-flex; align-items: center; gap: 8px; }
        .zoom-btn:hover { background: #1a7ae0; color: white; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> ShikshaHub</div>
        <div class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);"><i class="fas fa-user-graduate"></i> Student Panel</div>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="my_courses.php"><i class="fas fa-book"></i> My Courses</a>
        <a href="classes.php"><i class="fas fa-users"></i> My Classes</a>
        <a href="meetings.php" class="active"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-video"></i> Zoom Meetings</h4>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <div class="table-card">
            <h5><i class="fas fa-clock text-success"></i> Upcoming Meetings</h5>
            <?php if (mysqli_num_rows($upcoming) > 0): ?>
                <?php while ($meeting = mysqli_fetch_assoc($upcoming)): ?>
                <div class="meeting-card table-card mb-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h6><?php echo $meeting['meeting_title']; ?></h6>
                            <p class="mb-1 text-muted">
                                <i class="fas fa-book me-1"></i><?php echo $meeting['course_name']; ?> - <?php echo $meeting['class_name']; ?>
                            </p>
                            <p class="mb-0">
                                <i class="fas fa-calendar me-1"></i><?php echo date('d M Y, h:i A', strtotime($meeting['scheduled_date'])); ?>
                                <span class="badge bg-info ms-2"><?php echo $meeting['duration']; ?> min</span>
                            </p>
                        </div>
                        <a href="<?php echo $meeting['meeting_url']; ?>" target="_blank" class="zoom-btn">
                            <i class="fas fa-video"></i> Join Meeting
                        </a>
                    </div>
                </div>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-muted text-center py-4">No upcoming meetings</p>
            <?php endif; ?>
        </div>

        <div class="table-card">
            <h5><i class="fas fa-history text-muted"></i> Past Meetings</h5>
            <?php if (mysqli_num_rows($past) > 0): ?>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Title</th>
                                <th>Course</th>
                                <th>Date & Time</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($meeting = mysqli_fetch_assoc($past)): ?>
                            <tr>
                                <td><?php echo $meeting['meeting_title']; ?></td>
                                <td><?php echo $meeting['course_name']; ?></td>
                                <td><?php echo date('d M Y, h:i A', strtotime($meeting['scheduled_date'])); ?></td>
                                <td>
                                    <span class="badge bg-secondary">Completed</span>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            <?php else: ?>
                <p class="text-muted text-center py-4">No past meetings</p>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

