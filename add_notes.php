<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'faculty') {
    header("Location: login.php");
    exit;
}

// Faculty ID
$faculty_id = $_SESSION['faculty_id'];  // instead of $_SESSION['user_id']

if(isset($_POST['submit'])) {
    $title = $_POST['title'];
    $description = $_POST['description'];

    $file_path = '';
    if(isset($_FILES['file']) && $_FILES['file']['error'] == 0) {
        $file_name = time().'_'.basename($_FILES['file']['name']);
        $allowed = ['pdf','doc','docx'];
        $ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

        if(!in_array($ext, $allowed)){
            die("❌ Only PDF, DOC, or DOCX files are allowed.");
        }

        $target = 'uploads/notes/'.$file_name;

        if(move_uploaded_file($_FILES['file']['tmp_name'], $target)){
            $file_path = $file_name; 
        } else {
            die("❌ Failed to move uploaded file. Check if 'uploads/notes' folder exists and has write permission.");
        }
    } else {
        die("❌ File not uploaded OR some error in \$_FILES. Error code: ".$_FILES['file']['error']);
    }

    $stmt = $conn->prepare("INSERT INTO notes (faculty_id, title, description, file_path) VALUES (?,?,?,?)");
    if(!$stmt){
        die("❌ SQL Prepare failed: ".$conn->error);
    }
    $stmt->bind_param("isss", $faculty_id, $title, $description, $file_path);

    if($stmt->execute()){
        echo "✅ Notes uploaded successfully!";
    } else {
        echo "❌ DB Error: ".$stmt->error;
    }
    $stmt->close();
}
?>

<h3>Upload Notes</h3>
<form method="post" enctype="multipart/form-data">
    Title: <input type="text" name="title" required><br>
    Description: <textarea name="description"></textarea><br>
    File: <input type="file" name="file" required><br>
    <input type="submit" name="submit" value="Upload Notes">
</form>
