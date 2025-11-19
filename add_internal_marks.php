<?php
require 'config.php';
session_start();

if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'faculty') {
    header("Location: login.php");
    exit;
}

$faculty_id = $_SESSION['faculty_id'];

// Fetch students
$students = $conn->query("SELECT * FROM students ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

if(isset($_POST['submit'])) {
    $student_id = $_POST['student_id'] ?? null;
    if(!$student_id) die("Student ID missing.");

    $subject = $_POST['subject'];
    $marks = $_POST['marks'];
    $max_marks = $_POST['max_marks'];
    
    $stmt = $conn->prepare("INSERT INTO internal_marks (student_id, faculty_id, subject, marks, max_marks) VALUES (?,?,?,?,?)");
    $stmt->bind_param("iisii", $student_id, $faculty_id, $subject, $marks, $max_marks);
    $stmt->execute();

    header("Location: faculty_dashboard.php");
    exit;
}
?>

<form method="post">
    Student:
    <select name="student_id" required>
        <option value="">Select a student</option>
        <?php foreach($students as $s): ?>
            <option value="<?php echo $s['id']; ?>"><?php echo $s['name'] . " (" . $s['reg_no'] . ")"; ?></option>
        <?php endforeach; ?>
    </select><br>
    Subject: <input type="text" name="subject" required><br>
    Marks: <input type="number" name="marks" required><br>
    Max Marks: <input type="number" name="max_marks" value="100" required><br>
    <input type="submit" name="submit" value="Add Marks">
</form>
