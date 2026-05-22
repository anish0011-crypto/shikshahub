<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['teacher_id'])) {
    header("Location: ../index.php");
    exit();
}

$teacher_id = $_SESSION['teacher_id'];
$message = '';
$error = '';

// Get teacher details
$stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE id = ?");
mysqli_stmt_bind_param($stmt, "i", $teacher_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$teacher = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $qualification = trim($_POST['qualification']);
    $subject = trim($_POST['subject']);
    $password = $_POST['password'];
    
    // Check if email exists for other teachers
    $check = mysqli_prepare($conn, "SELECT id FROM teachers WHERE email = ? AND id != ?");
    mysqli_stmt_bind_param($check, "si", $email, $teacher_id);
    mysqli_stmt_execute($check);
    mysqli_stmt_store_result($check);
    
    if (mysqli_stmt_num_rows($check) > 0) {
        $error = "Email already exists for another account";
    } else {
        $sql = "UPDATE teachers SET name=?, email=?, phone=?, qualification=?, subject=? WHERE id=?";
        $stmt = mysqli_prepare($conn, $sql);
        mysqli_stmt_bind_param($stmt, "sssssi", $name, $email, $phone, $qualification, $subject, $teacher_id);
        
        if (mysqli_stmt_execute($stmt)) {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt_pw = mysqli_prepare($conn, "UPDATE teachers SET password = ? WHERE id = ?");
                mysqli_stmt_bind_param($stmt_pw, "si", $hashed_password, $teacher_id);
                mysqli_stmt_execute($stmt_pw);
            }
            $message = "Profile updated successfully!";
            // Refresh data
            $_SESSION['teacher_name'] = $name;
            $stmt = mysqli_prepare($conn, "SELECT * FROM teachers WHERE id = ?");
            mysqli_stmt_bind_param($stmt, "i", $teacher_id);
            mysqli_stmt_execute($stmt);
            $result = mysqli_stmt_get_result($stmt);
            $teacher = mysqli_fetch_assoc($result);
        } else {
            $error = "Error updating profile";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile - ShikshaHub</title>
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
        <a href="profile.php" class="active"><i class="fas fa-user"></i> My Profile</a>
        <a href="my_classes.php"><i class="fas fa-users"></i> My Classes</a>
        <a href="take_attendance.php"><i class="fas fa-calendar-check"></i> Attendance</a>
        <a href="meetings.php"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-user"></i> My Profile</h4>
            <a href="dashboard.php" class="btn btn-secondary">Back</a>
        </div>

        <div class="form-card" style="max-width: 800px;">
            <?php if ($message): ?>
                <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?php echo $message; ?></div>
            <?php endif; ?>
            <?php if ($error): ?>
                <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Full Name *</label>
                        <input type="text" class="form-control" name="name" value="<?php echo $teacher['name']; ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Email *</label>
                        <input type="email" class="form-control" name="email" value="<?php echo $teacher['email']; ?>" required>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Phone Number</label>
                        <input type="tel" class="form-control" name="phone" value="<?php echo $teacher['phone']; ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Qualification</label>
                        <input type="text" class="form-control" name="qualification" value="<?php echo $teacher['qualification']; ?>">
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label">Subject Specialization</label>
                    <input type="text" class="form-control" name="subject" value="<?php echo $teacher['subject']; ?>">
                </div>
                <div class="mb-4">
                    <label class="form-label">New Password (leave blank to keep current)</label>
                    <input type="password" class="form-control" name="password">
                </div>
                <button type="submit" class="btn btn-primary btn-lg w-100">
                    <i class="fas fa-save"></i> Update Profile
                </button>
            </form>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>