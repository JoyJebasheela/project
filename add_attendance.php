<?php
session_start();
require 'config.php';

// check faculty login
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'faculty') {
    header("Location: login.php");
    exit;
}

$faculty_id = $_SESSION['faculty_id']; // faculty session id
$student_id = $_POST['student_id'];
$date = $_POST['date'];
$percentage = $_POST['percentage'];
$remarks = $_POST['remarks'];

$stmt = $conn->prepare("INSERT INTO attendance (student_id, date, percentage, remarks, faculty_id) 
                        VALUES (?, ?, ?, ?, ?)");
$stmt->bind_param("isdsi", $student_id, $date, $percentage, $remarks, $faculty_id);

if($stmt->execute()) {
    header("Location: faculty_dashboard.php");
    exit;
} else {
    echo "Error: " . $stmt->error;
}
?>
