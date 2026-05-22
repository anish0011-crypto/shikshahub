<?php
session_start();
include_once '../config/db.php';

if (!isset($_SESSION['admin_id'])) {
    header("Location: ../index.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    $notice_type = $_POST['notice_type'];
    $admin_id = $_SESSION['admin_id'];
    
    $sql = "INSERT INTO notices (title, content, posted_by, notice_type) VALUES (?, ?, ?, ?)";
    $stmt = mysqli_prepare($conn, $sql);
    mysqli_stmt_bind_param($stmt, "ssis", $title, $content, $admin_id, $notice_type);
    
    if (mysqli_stmt_execute($stmt)) {
        $_SESSION['success'] = "Notice posted successfully!";
    } else {
        $_SESSION['error'] = "Error posting notice: " . mysqli_error($conn);
    }
}
header("Location: notices.php");
exit();
?>