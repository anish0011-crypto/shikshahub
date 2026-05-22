<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

// Get all notices
$notices = mysqli_query($conn, "SELECT * FROM notices ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notices - ShikshaHub</title>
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
        .notice-card { border-left: 4px solid var(--primary); background: white; padding: 20px; margin-bottom: 15px; border-radius: 0 10px 10px 0; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .notice-card.urgent { border-left-color: var(--danger); }
        .notice-card.exam { border-left-color: var(--warning); }
        .notice-card.event { border-left-color: var(--info); }
        .notice-card.fee { border-left-color: var(--primary); }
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
        <a href="classes.php"><i class="fas fa-users"></i> My Classes</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="notices.php" class="active"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-bullhorn"></i> Notices & Announcements</h4>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <?php if (mysqli_num_rows($notices) > 0): ?>
            <?php while ($notice = mysqli_fetch_assoc($notices)): ?>
            <div class="notice-card <?php echo $notice['notice_type']; ?>">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <h5><?php echo $notice['title']; ?></h5>
                    <?php if ($notice['notice_type'] == 'urgent'): ?>
                        <span class="badge bg-danger">Urgent</span>
                    <?php elseif ($notice['notice_type'] == 'exam'): ?>
                        <span class="badge bg-warning">Exam</span>
                    <?php elseif ($notice['notice_type'] == 'event'): ?>
                        <span class="badge bg-info">Event</span>
                    <?php elseif ($notice['notice_type'] == 'fee'): ?>
                        <span class="badge bg-primary">Fee</span>
                    <?php endif; ?>
                </div>
                <p><?php echo nl2br($notice['content']); ?></p>
                <small class="text-muted">
                    <i class="fas fa-clock"></i> <?php echo date('d M Y, h:i A', strtotime($notice['created_at'])); ?>
                </small>
            </div>
            <?php endwhile; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-bullhorn fa-3x text-muted mb-3"></i>
                <p class="text-muted">No notices available</p>
            </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

