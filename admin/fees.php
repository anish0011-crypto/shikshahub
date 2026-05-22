<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Handle fee payment update
if (isset($_POST['update_payment'])) {
    $fee_id = $_POST['fee_id'];
    $paid_amount = $_POST['paid_amount'];
    $payment_status = $_POST['payment_status'];
    
    mysqli_query($conn, "UPDATE fees SET paid_amount = $paid_amount, payment_status = '$payment_status', payment_date = NOW() WHERE id = $fee_id");
}

// Get all fees
$fees = mysqli_query($conn, "SELECT f.*, s.first_name, s.last_name, s.email, c.class_name, co.course_name 
    FROM fees f 
    JOIN students s ON f.student_id = s.id 
    JOIN classes c ON f.class_id = c.id 
    JOIN courses co ON c.course_id = co.id 
    ORDER BY f.created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fees - ShikshaHub Admin</title>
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
        <a href="classes.php"><i class="fas fa-users"></i> Classes</a>
        <a href="attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="fees.php" class="active"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-rupee-sign"></i> Fee Management</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addFeeModal">
                <i class="fas fa-plus"></i> Add Fee
            </button>
        </div>

        <!-- Fee Summary Cards -->
        <div class="row mb-4">
            <?php
            $total_fees = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(amount) as total FROM fees"))['total'] ?? 0;
            $collected = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(paid_amount) as total FROM fees WHERE payment_status = 'paid'"))['total'] ?? 0;
            $pending = $total_fees - $collected;
            ?>
            <div class="col-md-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    <h3>₹<?php echo number_format($total_fees, 2); ?></h3>
                    <p class="mb-0">Total Fees</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #28a745 0%, #20c997 100%); color: white;">
                    <h3>₹<?php echo number_format($collected, 2); ?></h3>
                    <p class="mb-0">Collected</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card" style="background: linear-gradient(135deg, #dc3545 0%, #e74c3c 100%); color: white;">
                    <h3>₹<?php echo number_format($pending, 2); ?></h3>
                    <p class="mb-0">Pending</p>
                </div>
            </div>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Student</th>
                            <th>Course/Class</th>
                            <th>Total Amount</th>
                            <th>Paid</th>
                            <th>Due Date</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($fee = mysqli_fetch_assoc($fees)): ?>
                        <tr>
                            <td>
                                <strong><?php echo $fee['first_name'] . ' ' . $fee['last_name']; ?></strong><br>
                                <small><?php echo $fee['email']; ?></small>
                            </td>
                            <td><?php echo $fee['course_name']; ?> - <?php echo $fee['class_name']; ?></td>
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
                            <td>
                                <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#paymentModal<?php echo $fee['id']; ?>">
                                    <i class="fas fa-rupee-sign"></i> Pay
                                </button>
                            </td>
                        </tr>

                        <!-- Payment Modal -->
                        <div class="modal fade" id="paymentModal<?php echo $fee['id']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title">Update Payment - <?php echo $fee['first_name'] . ' ' . $fee['last_name']; ?></h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST">
                                        <div class="modal-body">
                                            <input type="hidden" name="fee_id" value="<?php echo $fee['id']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Total Amount</label>
                                                <input type="text" class="form-control" value="₹<?php echo number_format($fee['amount'], 2); ?>" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Paid Amount</label>
                                                <input type="number" class="form-control" name="paid_amount" value="<?php echo $fee['paid_amount']; ?>" step="0.01" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Payment Status</label>
                                                <select class="form-select" name="payment_status">
                                                    <option value="pending" <?php echo $fee['payment_status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                                                    <option value="partial" <?php echo $fee['payment_status'] == 'partial' ? 'selected' : ''; ?>>Partial</option>
                                                    <option value="paid" <?php echo $fee['payment_status'] == 'paid' ? 'selected' : ''; ?>>Paid</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                            <button type="submit" name="update_payment" class="btn btn-primary">Update Payment</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Fee Modal -->
    <div class="modal fade" id="addFeeModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Fee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="add_fee.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Student *</label>
                            <select class="form-select" name="student_id" required>
                                <option value="">Select Student</option>
                                <?php $students = mysqli_query($conn, "SELECT * FROM students ORDER BY first_name"); ?>
                                <?php while ($student = mysqli_fetch_assoc($students)): ?>
                                <option value="<?php echo $student['id']; ?>"><?php echo $student['first_name'] . ' ' . $student['last_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Class *</label>
                            <select class="form-select" name="class_id" required>
                                <option value="">Select Class</option>
                                <?php $classes = mysqli_query($conn, "SELECT c.*, co.course_name FROM classes c JOIN courses co ON c.course_id = co.id"); ?>
                                <?php while ($class = mysqli_fetch_assoc($classes)): ?>
                                <option value="<?php echo $class['id']; ?>"><?php echo $class['course_name'] . ' - ' . $class['class_name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Amount *</label>
                            <input type="number" class="form-control" name="amount" step="0.01" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Due Date</label>
                            <input type="date" class="form-control" name="due_date">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Fee</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

