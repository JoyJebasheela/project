<?php
session_start();

$role = $_SESSION['user_type'] ?? '';

session_unset();
session_destroy();

if ($role === 'admin') {
    header("Location: login.php?msg=admin_logged_out");
} elseif ($role === 'student') {
    header("Location: login.php?msg=student_logged_out");
} elseif ($role === 'faculty') {
    header("Location: login.php?msg=faculty_logged_out");
} else {
    header("Location: login.php");
}
exit;
?>
