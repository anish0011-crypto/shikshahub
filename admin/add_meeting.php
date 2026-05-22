<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meeting_title = trim($_POST['meeting_title']);
    $class_id = $_POST['class_id'];
    $teacher_id = !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null;
    $scheduled_date = $_POST['scheduled_date'];
    $duration = !empty($_POST['duration']) ? $_POST['duration'] : 60;
    $meeting_url = trim($_POST['meeting_url']);
    $meeting_id = trim($_POST['meeting_id']);
    $meeting_password = trim($_POST['meeting_password']);
    
    $sql = "INSERT INTO zoom_meetings (meeting_title, class_id, teacher_id, scheduled_date, duration, meeting_url, meeting_id, meeting_password) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siisssss", $meeting_title, $class_id, $teacher_id, $scheduled_date, $duration, $meeting_url, $meeting_id, $meeting_password);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Meeting scheduled successfully!";
    } else {
        $_SESSION['error'] = "Error scheduling meeting: " . mysqli_error($conn);
    }
}
header("Location: meetings.php");
exit();
?>

