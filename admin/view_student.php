<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$id = $_GET['id'] ?? '';
if (empty($id)) {
    header("Location: students.php");
    exit();
}

// Get student details
$stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$student = mysqli_fetch_assoc($result);

if (!$student) {
    header("Location: students.php");
    exit();
}

// Get enrolled classes
$enrolled_sql = "SELECT c.*, co.course_name, t.name as teacher_name, e.status as enrollment_status, e.enrollment_date 
    FROM enrollments e 
    JOIN classes c ON e.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    LEFT JOIN teachers t ON c.teacher_id = t.id 
    WHERE e.student_id = ?";
$stmt = mysqli_prepare($conn, $enrolled_sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$enrollments = mysqli_stmt_get_result($stmt);

// Get attendance summary
$attendance_sql = "SELECT status, COUNT(*) as count FROM attendance WHERE student_id = ? GROUP BY status";
$stmt = mysqli_prepare($conn, $attendance_sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$attendance_res = mysqli_stmt_get_result($stmt);
$attendance_stats = [];
while ($row = mysqli_fetch_assoc($attendance_res)) {
    $attendance_stats[$row['status']] = $row['count'];
}

// Get fees history
$fees_sql = "SELECT f.*, c.class_name, co.course_name 
    FROM fees f 
    JOIN classes c ON f.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    WHERE f.student_id = ? 
    ORDER BY f.created_at DESC";
$stmt = mysqli_prepare($conn, $fees_sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$fees = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Student - ShikshaHub Admin</title>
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
        .profile-card { background: white; border-radius: 15px; padding: 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; }
        .header { background: white; padding: 15px 30px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); margin-bottom: 20px; display: flex; justify-content: space-between; align-items: center; }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="brand"><i class="fas fa-graduation-cap"></i> ShikshaHub</div>
        <div class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);"><i class="fas fa-user-shield"></i> Admin Panel</div>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="students.php" class="active"><i class="fas fa-user-graduate"></i> Students</a>
        <a href="teachers.php"><i class="fas fa-chalkboard-teacher"></i> Teachers</a>
        <a href="courses.php"><i class="fas fa-book"></i> Courses</a>
        <a href="classes.php"><i class="fas fa-users"></i> Classes</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-user"></i> Student Profile: <?php echo $student['first_name'] . ' ' . $student['last_name']; ?></h4>
            <div>
                <a href="edit_student.php?id=<?php echo $id; ?>" class="btn btn-warning"><i class="fas fa-edit"></i> Edit</a>
                <a href="students.php" class="btn btn-secondary">Back</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="profile-card text-center">
                    <img src="<?php echo !empty($student['profile_image']) ? '../uploads/' . $student['profile_image'] : 'https://via.placeholder.com/150'; ?>" class="rounded-circle mb-3" style="width: 150px; height: 150px; object-fit: cover;">
                    <h3><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></h3>
                    <p class="text-muted">Student ID: #<?php echo $student['id']; ?></p>
                    <hr>
                    <div class="text-start">
                        <p><strong><i class="fas fa-envelope"></i> Email:</strong> <?php echo $student['email']; ?></p>
                        <p><strong><i class="fas fa-phone"></i> Phone:</strong> <?php echo $student['phone']; ?></p>
                        <p><strong><i class="fas fa-calendar-alt"></i> DOB:</strong> <?php echo $student['date_of_birth']; ?></p>
                        <p><strong><i class="fas fa-venus-mars"></i> Gender:</strong> <?php echo ucfirst($student['gender']); ?></p>
                    </div>
                </div>
            </div>
            <div class="col-md-8">
                <div class="profile-card">
                    <h5><i class="fas fa-info-circle"></i> Other Information</h5>
                    <div class="row mt-3">
                        <div class="col-md-6">
                            <p><strong>Parent Name:</strong> <?php echo $student['parent_name']; ?></p>
                            <p><strong>Parent Phone:</strong> <?php echo $student['parent_phone']; ?></p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Address:</strong> <?php echo $student['address']; ?></p>
                            <p><strong>Registered:</strong> <?php echo date('d M Y', strtotime($student['created_at'])); ?></p>
                        </div>
                    </div>
                </div>

                <div class="profile-card">
                    <h5><i class="fas fa-book"></i> Enrolled Classes</h5>
                    <div class="table-responsive mt-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Course</th>
                                    <th>Teacher</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($enroll = mysqli_fetch_assoc($enrollments)): ?>
                                <tr>
                                    <td><?php echo $enroll['class_name']; ?></td>
                                    <td><?php echo $enroll['course_name']; ?></td>
                                    <td><?php echo $enroll['teacher_name']; ?></td>
                                    <td><span class="badge bg-primary"><?php echo ucfirst($enroll['enrollment_status']); ?></span></td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if (mysqli_num_rows($enrollments) == 0): ?>
                                <tr><td colspan="4" class="text-center">No enrollments found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="profile-card">
                    <h5><i class="fas fa-rupee-sign"></i> Fee Status</h5>
                    <div class="table-responsive mt-3">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Class</th>
                                    <th>Amount</th>
                                    <th>Paid</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ($fee = mysqli_fetch_assoc($fees)): ?>
                                <tr>
                                    <td><?php echo $fee['class_name']; ?></td>
                                    <td>₹<?php echo $fee['amount']; ?></td>
                                    <td>₹<?php echo $fee['paid_amount']; ?></td>
                                    <td>
                                        <span class="badge bg-<?php echo $fee['payment_status'] == 'paid' ? 'success' : ($fee['payment_status'] == 'partial' ? 'warning' : 'danger'); ?>">
                                            <?php echo ucfirst($fee['payment_status']); ?>
                                        </span>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                                <?php if (mysqli_num_rows($fees) == 0): ?>
                                <tr><td colspan="4" class="text-center">No fee records found</td></tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>