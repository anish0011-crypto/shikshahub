<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    header("Location: meetings.php");
    exit();
}

$message = '';
$error = '';

// Get meeting details
$stmt = mysqli_prepare($conn, "SELECT * FROM zoom_meetings WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$meeting = mysqli_fetch_assoc($result);

if (!$meeting) {
    header("Location: meetings.php");
    exit();
}

// Get all classes for dropdown
$classes = mysqli_query($conn, "SELECT c.*, co.course_name FROM classes c JOIN courses co ON c.course_id = co.id");
// Get all teachers for dropdown
$teachers = mysqli_query($conn, "SELECT id, name FROM teachers ORDER BY name ASC");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meeting_title = trim($_POST['meeting_title']);
    $class_id = $_POST['class_id'];
    $teacher_id = !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null;
    $scheduled_date = $_POST['scheduled_date'];
    $duration = $_POST['duration'];
    $status = $_POST['status'];
    $meeting_url = trim($_POST['meeting_url']);
    $meeting_id = trim($_POST['meeting_id']);
    $meeting_password = trim($_POST['meeting_password']);
    
    $sql = "UPDATE zoom_meetings SET meeting_title=?, class_id=?, teacher_id=?, scheduled_date=?, duration=?, status=?, meeting_url=?, meeting_id=?, meeting_password=? WHERE id=?";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siissssssi", $meeting_title, $class_id, $teacher_id, $scheduled_date, $duration, $status, $meeting_url, $meeting_id, $meeting_password, $id);
    
    if (mysqli_stmt_execute($stmt)) {
        $message = "Meeting updated successfully!";
        // Refresh meeting data
        $stmt = mysqli_prepare($conn, "SELECT * FROM zoom_meetings WHERE id = ?");
        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);
        $meeting = mysqli_fetch_assoc($result);
    } else {
        $error = "Error updating meeting";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Meeting - ShikshaHub Admin</title>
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
        <div class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);"><i class="fas fa-user-shield"></i> Admin Panel</div>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="students.php"><i class="fas fa-user-graduate"></i> Students</a>
        <a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
        <a href="courses.php"><i class="fas fa-book"></i> Courses</a>
        <a href="classes.php"><i class="fas fa-users"></i> Classes</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="meetings.php" class="active"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-edit"></i> Edit Meeting: <?php echo $meeting['meeting_title']; ?></h4>
            <a href="meetings.php" class="btn btn-secondary">Back to Meetings</a>
        </div>

        <div class="form-card" style="max-width: 800px;">
            <?php if ($message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="mb-3">
                    <label class="form-label">Meeting Title *</label>
                    <input type="text" class="form-control" name="meeting_title" value="<?php echo $meeting['meeting_title']; ?>" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Class *</label>
                        <select class="form-select" name="class_id" required>
                            <option value="">Select Class</option>
                            <?php while ($class = mysqli_fetch_assoc($classes)): ?>
                            <option value="<?php echo $class['id']; ?>" <?php echo $meeting['class_id'] == $class['id'] ? 'selected' : ''; ?>>
                                <?php echo $class['course_name'] . ' - ' . $class['class_name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Teacher</label>
                        <select class="form-select" name="teacher_id">
                            <option value="">Select Teacher</option>
                            <?php while ($teacher = mysqli_fetch_assoc($teachers)): ?>
                            <option value="<?php echo $teacher['id']; ?>" <?php echo $meeting['teacher_id'] == $teacher['id'] ? 'selected' : ''; ?>>
                                <?php echo $teacher['name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Scheduled Date & Time *</label>
                        <input type="datetime-local" class="form-control" name="scheduled_date" value="<?php echo date('Y-m-d\TH:i', strtotime($meeting['scheduled_date'])); ?>" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Duration (min)</label>
                        <input type="number" class="form-control" name="duration" value="<?php echo $meeting['duration']; ?>">
                    </div>
                    <div class="col-md-3 mb-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" name="status">
                            <option value="scheduled" <?php echo $meeting['status'] == 'scheduled' ? 'selected' : ''; ?>>Scheduled</option>
                            <option value="started" <?php echo $meeting['status'] == 'started' ? 'selected' : ''; ?>>Live</option>
                            <option value="completed" <?php echo $meeting['status'] == 'completed' ? 'selected' : ''; ?>>Completed</option>
                            <option value="cancelled" <?php echo $meeting['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Meeting URL</label>
                    <input type="url" class="form-control" name="meeting_url" value="<?php echo $meeting['meeting_url']; ?>">
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meeting ID</label>
                        <input type="text" class="form-control" name="meeting_id" value="<?php echo $meeting['meeting_id']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Meeting Password</label>
                        <input type="text" class="form-control" name="meeting_password" value="<?php echo $meeting['meeting_password']; ?>">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-save"></i> Update Meeting
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>