<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$class_id = $_GET['class_id'] ?? 0;
$message = '';
$error = '';

// Handle enrollment
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $class_id = $_POST['class_id'];
    
    // Check if already enrolled
    $check = mysqli_query($conn, "SELECT id FROM enrollments WHERE student_id = $student_id AND class_id = $class_id");
    if (mysqli_num_rows($check) > 0) {
        $error = "Student is already enrolled in this class";
    } else {
        // Enroll student
        mysqli_query($conn, "INSERT INTO enrollments (student_id, class_id) VALUES ($student_id, $class_id)");
        
        // Create fee entry
        $class = mysqli_fetch_assoc(mysqli_query($conn, "SELECT c.*, co.fees FROM classes c JOIN courses co ON c.course_id = co.id WHERE c.id = $class_id"));
        $fees = $class['fees'];
        mysqli_query($conn, "INSERT INTO fees (student_id, class_id, amount, due_date) VALUES ($student_id, $class_id, $fees, DATE_ADD(NOW(), INTERVAL 30 DAY))");
        
        $message = "Student enrolled successfully!";
    }
}

// Get class info
$class = mysqli_fetch_assoc(mysqli_query($conn, "SELECT c.*, co.course_name FROM classes c JOIN courses co ON c.course_id = co.id WHERE c.id = $class_id"));

// Get enrolled students
$enrolled = mysqli_query($conn, "SELECT s.* FROM students s JOIN enrollments e ON s.id = e.student_id WHERE e.class_id = $class_id AND e.status = 'active'");

// Get available students
$available = mysqli_query($conn, "SELECT * FROM students WHERE id NOT IN (SELECT student_id FROM enrollments WHERE class_id = $class_id) ORDER BY first_name");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enroll Student - ShikshaHub Admin</title>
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
        <a href="classes.php" class="active"><i class="fas fa-users"></i> Classes</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-user-plus"></i> Enroll Student - <?php echo $class['course_name']; ?> (<?php echo $class['class_name']; ?>)</h4>
            <a href="classes.php" class="btn btn-secondary">Back</a>
        </div>

        <?php if ($message): ?>
            <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>

        <div class="row">
            <div class="col-md-6">
                <div class="table-card">
                    <h5>Enroll New Student</h5>
                    <form method="POST">
                        <input type="hidden" name="class_id" value="<?php echo $class_id; ?>">
                        <div class="mb-3">
                            <label class="form-label">Select Student</label>
                            <select class="form-select" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php while ($student = mysqli_fetch_assoc($available)): ?>
                                <option value="<?php echo $student['id']; ?>">
                                    <?php echo $student['first_name'] . ' ' . $student['last_name']; ?> (<?php echo $student['email']; ?>)
                                </option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-user-plus"></i> Enroll Student
                        </button>
                    </form>
                </div>
            </div>

            <div class="col-md-6">
                <div class="table-card">
                    <h5>Enrolled Students (<?php echo mysqli_num_rows($enrolled); ?>)</h5>
                    <?php if (mysqli_num_rows($enrolled) > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-sm">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Email</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($student = mysqli_fetch_assoc($enrolled)): ?>
                                    <tr>
                                        <td><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></td>
                                        <td><?php echo $student['email']; ?></td>
                                        <td>
                                            <a href="?unenroll=<?php echo $student['id']; ?>&class_id=<?php echo $class_id; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')">
                                                <i class="fas fa-times"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted">No students enrolled yet</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// Handle unenroll
if (isset($_GET['unenroll']) && isset($_GET['class_id'])) {
    $student_id = $_GET['unenroll'];
    $class_id = $_GET['class_id'];
    mysqli_query($conn, "UPDATE enrollments SET status = 'dropped' WHERE student_id = $student_id AND class_id = $class_id");
    header("Location: enroll_student.php?class_id=$class_id");
    exit();
}
?>

