<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

// Handle delete meeting
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM zoom_meetings WHERE id = $delete_id");
    header("Location: meetings.php");
    exit();
}

// Get all meetings
$meetings = mysqli_query($conn, "SELECT zm.*, c.class_name, co.course_name, t.name as teacher_name 
    FROM zoom_meetings zm 
    LEFT JOIN classes c ON zm.class_id = c.id 
    LEFT JOIN courses co ON c.course_id = co.id 
    LEFT JOIN teachers t ON zm.teacher_id = t.id 
    ORDER BY zm.scheduled_date DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Zoom Meetings - ShikshaHub Admin</title>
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
        <a href="fees.php"><i class="fas fa-rupee-sign"></i> Fees</a>
        <a href="meetings.php" class="active"><i class="fas fa-video"></i> Zoom Meetings</a>
        <a href="notices.php"><i class="fas fa-bullhorn"></i> Notices</a>
        <a href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
    </div>

    <div class="main-content">
        <div class="header">
            <h4><i class="fas fa-video"></i> Zoom Meetings</h4>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addMeetingModal">
                <i class="fas fa-plus"></i> Schedule Meeting
            </button>
        </div>

        <div class="table-card">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Class</th>
                            <th>Teacher</th>
                            <th>Date & Time</th>
                            <th>Duration</th>
                            <th>Status</th>
                            <th>Meeting Link</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while ($meeting = mysqli_fetch_assoc($meetings)): ?>
                        <tr>
                            <td><?php echo $meeting['meeting_title']; ?></td>
                            <td><?php echo $meeting['class_name']; ?></td>
                            <td><?php echo $meeting['teacher_name']; ?></td>
                            <td><?php echo date('d M Y, h:i A', strtotime($meeting['scheduled_date'])); ?></td>
                            <td><?php echo $meeting['duration']; ?> min</td>
                            <td>
                                <?php if ($meeting['status'] == 'scheduled'): ?>
                                    <span class="badge bg-primary">Scheduled</span>
                                <?php elseif ($meeting['status'] == 'started'): ?>
                                    <span class="badge bg-success">Live</span>
                                <?php elseif ($meeting['status'] == 'completed'): ?>
                                    <span class="badge bg-secondary">Completed</span>
                                <?php else: ?>
                                    <span class="badge bg-danger">Cancelled</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if ($meeting['meeting_url']): ?>
                                    <a href="<?php echo $meeting['meeting_url']; ?>" target="_blank" class="btn btn-sm btn-info">
                                        <i class="fas fa-external-link-alt"></i> Join
                                    </a>
                                <?php else: ?>
                                    <span class="text-muted">N/A</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <a href="edit_meeting.php?id=<?php echo $meeting['id']; ?>" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i></a>
                                <a href="?delete=<?php echo $meeting['id']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')"><i class="fas fa-trash"></i></a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Add Meeting Modal -->
    <div class="modal fade" id="addMeetingModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Schedule Zoom Meeting</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="add_meeting.php">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Meeting Title *</label>
                            <input type="text" class="form-control" name="meeting_title" required>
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
                            <label class="form-label">Teacher</label>
                            <select class="form-select" name="teacher_id">
                                <option value="">Select Teacher</option>
                                <?php $teachers = mysqli_query($conn, "SELECT * FROM teachers ORDER BY name"); ?>
                                <?php while ($teacher = mysqli_fetch_assoc($teachers)): ?>
                                <option value="<?php echo $teacher['id']; ?>"><?php echo $teacher['name']; ?></option>
                                <?php endwhile; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Scheduled Date & Time *</label>
                            <input type="datetime-local" class="form-control" name="scheduled_date" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Duration (minutes)</label>
                            <input type="number" class="form-control" name="duration" value="60">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meeting URL</label>
                            <input type="url" class="form-control" name="meeting_url" placeholder="https://zoom.us/j/...">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meeting ID</label>
                            <input type="text" class="form-control" name="meeting_id">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Meeting Password</label>
                            <input type="text" class="form-control" name="meeting_password">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Schedule Meeting</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

