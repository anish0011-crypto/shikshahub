<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['student_id'])) {
    header("Location: ../index.php");
    exit();
}

$student_id = $_SESSION['student_id'];

// Get fee details
$fees = mysqli_query($conn, "SELECT f.*, c.class_name, co.course_name 
    FROM fees f 
    JOIN classes c ON f.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    WHERE f.student_id = $student_id 
    ORDER BY f.created_at DESC");

// Get totals
$totals = mysqli_fetch_assoc(mysqli_query($conn, "SELECT 
    SUM(amount) as total_amount, 
    SUM(paid_amount) as total_paid 
    FROM fees WHERE student_id = $student_id"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Fees - ShikshaHub</title>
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
        <div class="text-white mb-4 pb-2" style="border-bottom: 1px solid rgba(255,255,255,0.2);"><i class="fas fa-user-graduate"></i> Student Panel</div>
        <a href="dashboard.php"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
        <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
        <a href="my_courses.php"><i class="fas fa-book"></i> My Courses</a>
        <a href="classes.php"><i class="fas fa-users"></i> My Classes</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php" class="active"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-rupee-sign"></i> My Fees</h4>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <!-- Fee Summary -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="table-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h3>₹<?php echo number_format($totals['total_amount'] ?? 0, 2); ?></h3>
                    <p class="mb-0">Total Fees</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="table-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white;">
                    <h3>₹<?php echo number_format($totals['total_paid'] ?? 0, 2); ?></h3>
                    <p class="mb-0">Paid</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="table-card" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%); color: white;">
                    <h3>₹<?php echo number_format(($totals['total_amount'] ?? 0) - ($totals['total_paid'] ?? 0), 2); ?></h3>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
        </div>

        <div class="table-card">
            <h5>Fee Details</h5>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Course</th>
                            <th>Class</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Due Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fee = mysqli_fetch_assoc($fees)): ?>
                        <tr>
                            <td><?php echo $fee['course_name']; ?></td>
                            <td><?php echo $fee['class_name']; ?></td>
                            <td>₹<?php echo number_format($fee['amount'], 2); ?></td>
                            <td>₹<?php echo number_format($fee['paid_amount'], 2); ?></td>
                            <td><?php echo $fee['due_date'] ? date('d M Y', strtotime($fee['due_date'])) : 'N/A'; ?></td>
                            <td>
                                <?php if ($fee['payment_status'] == 'paid'): ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php elseif ($fee['payment_status'] == 'partial'): ?>
                                    <span class="badge bg-warning">Partial</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

