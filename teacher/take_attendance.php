<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../index.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$message = '';

// Get classes for this teacher
$classes = mysqli_query($conn, "SELECT c.*, co.course_name FROM classes c JOIN courses co ON c.course_id = co.id WHERE c.teacher_id = $teacher_id");

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['class_id'])) {
    $class_id = $_POST['class_id'];
    $date = $_POST['date'];
    
    // Get enrolled students
    $students = mysqli_query($conn, "SELECT student_id FROM enrollments WHERE class_id = $class_id AND status = 'active'");
    
    while ($student = mysqli_fetch_assoc($students)) {
        $student_id = $student['student_id'];
        $status = $_POST['status'][$student_id] ?? 'absent';
        
        // Check if attendance already exists
        $check = mysqli_query($conn, "SELECT id FROM attendance WHERE student_id = $student_id AND class_id = $class_id AND date = '$date'");
        
        if (mysqli_num_rows($check) > 0) {
            mysqli_query($conn, "UPDATE attendance SET status = '$status' WHERE student_id = $student_id AND class_id = $class_id AND date = '$date'");
        } else {
            mysqli_query($conn, "INSERT INTO attendance (student_id, class_id, date, status) VALUES ($student_id, $class_id, '$date', '$status')");
        }
    }
    $message = "Attendance saved successfully!";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Take Attendance - ShikshaHub</title>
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
        .table-card { background: white; border-radius: 15px; padding: 20px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); }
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
        <a href="take_attendance.php" class="active"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-calendar-check"></i> Take Attendance</h4>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>

        <div class="table-card mb-4">
            <form method="POST">
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Select Class</label>
                        <select class="form-select" name="class_id" required onchange="this.form.submit()">
                            <option value="">Select Class</option>
                            <?php mysqli_data_seek($classes, 0); ?>
                            <?php while ($class = mysqli_fetch_assoc($classes)): ?>
                            <option value="<?php echo $class['id']; ?>" <?php echo (isset($_POST['class_id']) && $_POST['class_id'] == $class['id']) ? 'selected' : ''; ?>>
                                <?php echo $class['course_name']; ?> - <?php echo $class['class_name']; ?>
                            </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" class="form-control" name="date" value="<?php echo $_POST['date'] ?? date('Y-m-d'); ?>" required>
                    </div>
                </div>
            </form>
        </div>

        <?php if (isset($_POST['class_id']) && $_POST['class_id']): ?>
        <?php 
            $class_id = $_POST['class_id'];
            $date = $_POST['date'] ?? date('Y-m-d');
            $students = mysqli_query($conn, "SELECT s.*, e.student_id FROM students s JOIN enrollments e ON s.id = e.student_id WHERE e.class_id = $class_id AND e.status = 'active'");
        ?>
        <div class="table-card">
            <form method="POST">
                <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                <input type="hidden" name="date" value="<?php echo $date; ?>">
                
                <h5>Students Attendance</h5>
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>Student Name</th>
                                <th>Email</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($student = mysqli_fetch_assoc($students)): ?>
                            <?php 
                                $existing = mysqli_fetch_assoc(mysqli_query($conn, "SELECT status FROM attendance WHERE student_id = {$student['student_id']} AND class_id = $class_id AND date = '$date'"));
                            ?>
                            <tr>
                                <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                                <td><?php echo $student['email']; ?></td>
                                <td>
                                    <select class="form-select" name="status[<?php echo $student['student_id']; ?>]">
                                        <option value="present" <?php echo ($existing['status'] ?? '') == 'present' ? 'selected' : ''; ?>>Present</option>
                                        <option value="absent" <?php echo ($existing['status'] ?? '') == 'absent' ? 'selected' : ''; ?>>Absent</option>
                                        <option value="late" <?php echo ($existing['status'] ?? '') == 'late' ? 'selected' : ''; ?>>Late</option>
                                        <option value="excused" <?php echo ($existing['status'] ?? '') == 'excused' ? 'selected' : ''; ?>>Excused</option>
                                    </select>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
                <button type="submit" class="btn btn-primary mt-3">
                    <i class="fas fa-save"></i> Save Attendance
                </button>
            </form>
        </div>
        <?php endif; ?>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

