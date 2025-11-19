<?php
require 'config.php';

if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit;
}

if(isset($_GET['type']) && isset($_GET['id'])) {
    $type = $_GET['type'];
    $id = $_GET['id'];

    if($type == 'student') {
        $stmt = $conn->prepare("DELETE FROM students WHERE id=?");
    } else if($type == 'faculty') {
        $stmt = $conn->prepare("DELETE FROM faculty WHERE id=?");
    }

    $stmt->bind_param("i", $id);
    $stmt->execute();
    echo ucfirst($type)." deleted successfully!";
    echo '<br><a href="admin_dashboard.php">Go Back</a>';
}
?>

