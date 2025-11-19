<?php
session_start();
require 'config.php';

// Only faculty can send messages
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'faculty') {
    header("Location: login.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] == 'POST') {
    $faculty_id = $_SESSION['faculty_id'];
    $receiver_id = $_POST['receiver_id'];
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);

    // Basic validation
    if(empty($receiver_id) || empty($subject) || empty($message)) {
        $_SESSION['error'] = "All fields are required!";
        header("Location: faculty_dashboard.php");
        exit;
    }

    // Insert message into database with sender_type and receiver_type
    $stmt = $conn->prepare("
        INSERT INTO messages (sender_type, sender_id, receiver_type, receiver_id, subject, message, created_at) 
        VALUES ('faculty', ?, 'student', ?, ?, ?, NOW())
    ");
    $stmt->bind_param("iiss", $faculty_id, $receiver_id, $subject, $message);

    if($stmt->execute()) {
        $_SESSION['success'] = "Message sent successfully!";
    } else {
        $_SESSION['error'] = "Failed to send message.";
    }

    header("Location: faculty_dashboard.php");
    exit;
} else {
    // Invalid access
    header("Location: faculty_dashboard.php");
    exit;
}
