<?php
session_start();
require 'config.php';

$message = '';

if (isset($_POST['login'])) {
    $role = $_POST['role'];

    // ---------------- Student Login ----------------
    if ($role == 'student') {
        $reg_no = trim($_POST['reg_no']);
        $dob = trim($_POST['dob']);

        $stmt = $conn->prepare("SELECT id, name FROM students WHERE TRIM(reg_no)=? AND TRIM(dob)=?");
        $stmt->bind_param("ss", $reg_no, $dob);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['student_id'] = $row['id'];
            $_SESSION['student_name'] = $row['name'];
            $_SESSION['user_type'] = 'student';
            header("Location: student_dashboard.php");
            exit;
        } else {
            $message = "Invalid Student Reg. No or DOB.";
        }
    }

    // ---------------- Faculty Login ----------------
    if ($role == 'faculty') {
        $faculty_id = trim($_POST['faculty_id']);
        $faculty_name = trim($_POST['faculty_name']);

        $stmt = $conn->prepare("SELECT id, name FROM faculty WHERE TRIM(faculty_id)=? AND TRIM(name)=?");
        $stmt->bind_param("ss", $faculty_id, $faculty_name);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result && $result->num_rows == 1) {
            $row = $result->fetch_assoc();
            $_SESSION['faculty_id'] = $row['id'];
            $_SESSION['faculty_name'] = $row['name'];
            $_SESSION['user_type'] = 'faculty';
            header("Location: faculty_dashboard.php");
            exit;
        } else {
            $message = "Invalid Faculty ID or Name.";
        }
    }

    // ---------------- Admin Login ----------------
    if ($role == 'admin') {
        $username = trim($_POST['username']);
        $password = trim($_POST['password']);

        $default_user = "admin2006";
        $default_pass = "2006";

        if ($username === $default_user && $password === $default_pass) {
            $_SESSION['admin_user'] = $username;
            $_SESSION['user_type'] = 'admin';
            $_SESSION['user_id'] = 1;
            header("Location: admin_dashboard.php");
            exit;
        } else {
            $message = "Invalid Admin credentials.";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login Portal</title>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&family=Orbitron:wght@600&display=swap" rel="stylesheet">
  <style>
    * { margin: 0; padding: 0; box-sizing: border-box; }

    body, html {
        height: 100%;
        font-family: 'Poppins', sans-serif;
        overflow: hidden;
    }

    /* Background Video */
    .video-bg {
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        object-fit: cover;
        z-index: -1;
    }

    /* Logo - bigger without box */
    .logo-box {
        position: absolute;
        top: 20px; left: 20px;
    }
    .logo-box img { 
        height: 150px;   /* bigger logo */
    }

    /* Animation */
    @keyframes fadeSlide {
        from { opacity: 0; transform: translate(-50%, -40%); }
        to   { opacity: 1; transform: translate(-50%, -50%); }
    }

    /* Login Container */
    .login-container {
        position: absolute;
        top: 50%; left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(255, 255, 255, 0.12);
        padding: 60px;   /* bigger */
        border-radius: 20px;
        backdrop-filter: blur(15px);
        -webkit-backdrop-filter: blur(15px);
        width: 420px;   /* bigger box */
        text-align: center;
        box-shadow: 0 8px 25px rgba(0,0,0,0.4);
        animation: fadeSlide 1s ease forwards;
    }

    /* Heading */
    .login-container h2 {
        font-size: 30px;
        margin-bottom: 25px;
        font-family: 'Orbitron', sans-serif;
        background: linear-gradient(45deg, #ff4b1f, #1fddff);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    label {
        display: block;
        text-align: left;
        margin-bottom: 6px;
        font-weight: 600;
        color: #fff;
    }

    input, select {
        width: 100%;
        padding: 12px;
        margin-bottom: 15px;
        border: none;
        border-radius: 10px;
        outline: none;
        font-size: 14px;
        background: rgba(255,255,255,0.25);
        color: white;
    }
    input:focus, select:focus {
        border: 1px solid #9d4edd;
        box-shadow: 0 0 8px #9d4edd;
    }
    option { color: black; }

    /* Button - Dark Violet */
    button {
        width: 100%;
        padding: 14px;
        background: #5a189a; /* Dark violet */
        color: #fff;
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: bold;
        cursor: pointer;
        transition: 0.3s;
        letter-spacing: 1px;
    }
    button:hover {
        background: #9d4edd; /* Lighter violet on hover */
        color: #fff;
        box-shadow: 0 0 12px #9d4edd, 0 0 20px #9d4edd;
    }

    /* Error */
    p {
        color: #ffbe0b;
        font-weight: bold;
        margin-bottom: 10px;
    }
  </style>
  <script>
    function showFields() {
        let role = document.getElementById("role").value;
        document.getElementById("student_fields").style.display = (role === "student") ? "block" : "none";
        document.getElementById("faculty_fields").style.display = (role === "faculty") ? "block" : "none";
        document.getElementById("admin_fields").style.display = (role === "admin") ? "block" : "none";
    }
  </script>
</head>
<body>

  <!-- Background Video -->
  <video autoplay muted loop class="video-bg">
    <source src="pro image/video1.mp4" type="video/mp4">
  </video>

  <!-- Logo -->
  <div class="logo-box">
    <img src="pro image/logo (3).png" alt="Logo">
  </div>

  <!-- Login Form -->
  <div class="login-container">
    <h2>Login to the Portal</h2>
    <?php if($message != '') { echo "<p>$message</p>"; } ?>

    <form method="post">
        <label>Select Role:</label>
        <select name="role" id="role" onchange="showFields()" required>
            <option value="">-- Select --</option>
            <option value="student">Student</option>
            <option value="faculty">Faculty</option>
            <option value="admin">Admin</option>
        </select>

        <!-- Student -->
        <div id="student_fields" style="display:none;">
            <label>Registration Number:</label>
            <input type="text" name="reg_no">
            <label>Date of Birth:</label>
            <input type="date" name="dob">
        </div>

        <!-- Faculty -->
        <div id="faculty_fields" style="display:none;">
            <label>Faculty ID:</label>
            <input type="text" name="faculty_id">
            <label>Name:</label>
            <input type="text" name="faculty_name">
        </div>

        <!-- Admin -->
        <div id="admin_fields" style="display:none;">
            <label>Username:</label>
            <input type="text" name="username">
            <label>Password:</label>
            <input type="password" name="password">
        </div>

        <button type="submit" name="login">LOGIN</button>
    </form>
  </div>

</body>
</html>
