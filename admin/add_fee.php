<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $student_id = $_POST['student_id'];
    $class_id = $_POST['class_id'];
    $amount = $_POST['amount'];
    $due_date = $_POST['due_date'];
    
    $sql = "INSERT INTO fees (student_id, class_id, amount, due_date, payment_status) VALUES (?, ?, ?, ?, 'pending')";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "iids", $student_id, $class_id, $amount, $due_date);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Fee record added successfully!";
    } else {
        $_SESSION['error'] = "Error adding fee record: " . mysqli_error($conn);
    }
}
header("Location: fees.php");
exit();
?>