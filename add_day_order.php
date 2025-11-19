<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin') {
    header("Location: login.php");
    exit;
}

// Insert new Day Order
if(isset($_POST['title'], $_POST['content'])) {
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);

    if($title && $content){
        $stmt = $conn->prepare("INSERT INTO day_orders (title, content, created_at) VALUES (?, ?, NOW())");
        $stmt->bind_param("ss", $title, $content);
        if($stmt->execute()){
            header("Location: admin_dashboard.php");
            exit;
        } else {
            echo "Error: ".$conn->error;
        }
    }
}

// Fetch only the **latest** Day Order
$latest_day_order = $conn->query("SELECT * FROM day_orders ORDER BY created_at DESC LIMIT 1");
$day_order = $latest_day_order ? $latest_day_order->fetch_assoc() : null;
?>
