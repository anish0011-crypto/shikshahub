<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $class_name = trim($_POST['class_name']);
    $course_id = $_POST['course_id'];
    $teacher_id = !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null;
    $schedule = trim($_POST['schedule']);
    
    $sql = "INSERT INTO classes (class_name, course_id, teacher_id, schedule) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "siis", $class_name, $course_id, $teacher_id, $schedule);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Class added successfully!";
    } else {
        $_SESSION['error'] = "Error adding class: " . mysqli_error($conn);
    }
}
header("Location: classes.php");
exit();
?>