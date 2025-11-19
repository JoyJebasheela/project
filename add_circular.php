<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit;
}

if(isset($_POST['title'], $_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    $stmt = $conn->prepare("INSERT INTO circulars (title, content, created_at) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $title, $content);
    if($stmt->execute()){
        header("Location: admin_dashboard.php");
        exit;
    } else {
        echo "Error: ".$conn->error;
    }
}
?>
