<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../index.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$class_id = $_GET['class_id'] ?? '';

$message = '';
$error = '';

// Get teacher's classes
$classes = mysqli_query($conn, "SELECT c.*, co.course_name FROM classes c JOIN courses co ON c.course_id = co.id WHERE c.teacher_id = $teacher_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meeting_title = trim($_POST['meeting_title']);
    $class_id = $_POST['class_id'];
    $scheduled_date = $_POST['scheduled_date'];
    $duration = $_POST['duration'] ?? 60;
    $meeting_url = trim($_POST['meeting_url']);
    $meeting_id = trim($_POST['meeting_id']);
    $meeting_password = trim($_POST['meeting_password']);
    
    $sql = "INSERT INTO zoom_meetings (meeting_title, class_id, teacher_id, scheduled_date, duration, meeting_url, meeting_id, meeting_password) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siisssss", $meeting_title, $class_id, $teacher_id, $scheduled_date, $duration, $meeting_url, $meeting_id, $meeting_password);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Meeting scheduled successfully!";
    } else {
        $error = "Error scheduling meeting: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Meeting - ShikshaHub</title>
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
        .form-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
        .header { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> ShikshaHub</div>
        <div class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);"><i class="fas fa-chalkboard-teacher"></i> Teacher Panel</div>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="my_classes.php"><i class="fas fa-users"></i> My Classes</a>
        <a href="take_attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="meetings.php" class="active"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-video"></i> Schedule Meeting</h4>
            <a href="meetings.php" class="btn btn-secondary">Back to Meetings</a>
        </div>

        <div class="form-card" style="max-width: 800px;">
            <?php if ($message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="mb-3">
                    <label class="form-label">Meeting Title *</label>
                    <input type="text" class="form-control" name="meeting_title" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Select Class *</label>
                    <select class="form-select" name="class_id" required>
                        <option value="">Select Class</option>
                        <?php mysqli_data_seek($classes, 0); ?>
                        <?php while ($class = mysqli_fetch_assoc($classes)): ?>
                        <option value="<?php echo $class['id']; ?>" <?php echo $class_id == $class['id'] ? 'selected' : ''; ?>>
                            <?php echo $class['course_name'] . ' - ' . $class['class_name']; ?>
                        </option>
                        <?php endwhile; ?>
                    </select>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Scheduled Date & Time *</label>
                        <input type="datetime-local" class="form-control" name="scheduled_date" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Duration (minutes)</label>
                        <input type="number" class="form-control" name="duration" value="60">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meeting URL</label>
                    <input type="url" class="form-control" name="meeting_url" placeholder="https://zoom.us/j/...">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meeting ID</label>
                        <input type="text" class="form-control" name="meeting_id">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meeting Password</label>
                        <input type="text" class="form-control" name="meeting_password">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-video"></i> Schedule Meeting
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>