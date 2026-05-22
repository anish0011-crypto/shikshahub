<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

$message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $course_name = trim($_POST['course_name']);
    $description = trim($_POST['description']);
    $duration = trim($_POST['duration']);
    $fees = $_POST['fees'];
    $teacher_id = !empty($_POST['teacher_id']) ? $_POST['teacher_id'] : null;
    
    $sql = "INSERT INTO courses (course_name, description, duration, fees, teacher_id) VALUES (?, ?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "sssdi", $course_name, $description, $duration, $fees, $teacher_id);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Course added successfully!";
    } else {
        $_SESSION['error'] = "Error adding course: " . mysqli_error($conn);
    }
}

header("Location: courses.php");
exit();
?>

