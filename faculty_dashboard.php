
<?php
session_start();
require 'config.php';

if(!isset($_SESSION['faculty_id'])) {
    die("Faculty not logged in."); // Or redirect to login
}

$faculty_id = $_SESSION['faculty_id'];

// Fetch faculty info
$stmt = $conn->prepare("SELECT * FROM faculty WHERE id=? LIMIT 1");
$stmt->bind_param("i", $faculty_id);
$stmt->execute();
$faculty = $stmt->get_result()->fetch_assoc();

if(!$faculty) {
    die("Faculty not found in database.");
}


// Session check
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'faculty'){
    header("Location: login.php");
    exit;
}

$faculty_id = $_SESSION['faculty_id'];

// Fetch faculty profile
//$stmt = $conn->prepare("SELECT * FROM faculty WHERE id=?");
//$stmt->bind_param("i", $faculty_id);
//$stmt->execute();
//$faculty = $stmt->get_result()->fetch_assoc();

// Fetch all students once
$students = $conn->query("SELECT * FROM students ORDER BY name ASC")->fetch_all(MYSQLI_ASSOC);

// Fetch day orders & circulars
$day_orders = $conn->query("SELECT * FROM day_orders ORDER BY created_at DESC");
$circulars = $conn->query("SELECT * FROM circulars ORDER BY created_at DESC");

// Notes uploaded by this faculty
$notes_stmt = $conn->prepare("SELECT * FROM notes WHERE faculty_id=? ORDER BY uploaded_at DESC");
$notes_stmt->bind_param("i", $faculty_id);
$notes_stmt->execute();
$notes = $notes_stmt->get_result();

// Attendance uploaded by this faculty
$attendance_stmt = $conn->prepare("
    SELECT a.*, s.name AS student_name 
    FROM attendance a
    JOIN students s ON a.student_id = s.id
    WHERE a.faculty_id = ?
    ORDER BY a.date DESC
");
$attendance_stmt->bind_param("i", $faculty_id);
$attendance_stmt->execute();
$attendance = $attendance_stmt->get_result();

// Internal marks uploaded by this faculty
$internal_marks_stmt = $conn->prepare("
    SELECT im.*, s.name AS student_name
    FROM internal_marks im
    JOIN students s ON s.id = im.student_id
    WHERE im.faculty_id = ?
");
$internal_marks_stmt->bind_param("i", $faculty_id);
$internal_marks_stmt->execute();
$internal_marks = $internal_marks_stmt->get_result();

// Handle adding internal marks inline
if(isset($_POST['add_marks'])) {
    $student_id = $_POST['student_id'] ?? null;
    $subject = $_POST['subject'] ?? '';
    $marks = $_POST['marks'] ?? 0;
    $max_marks = $_POST['max_marks'] ?? 100;

    if($student_id && $subject) {
        $stmt = $conn->prepare("INSERT INTO internal_marks (student_id, faculty_id, subject, marks, max_marks) VALUES (?,?,?,?,?)");
        $stmt->bind_param("iisii", $student_id, $faculty_id, $subject, $marks, $max_marks);
        $stmt->execute();
        $stmt->close();

        // Refresh internal marks list
        $internal_marks_stmt = $conn->prepare("
            SELECT im.*, s.name AS student_name
            FROM internal_marks im
            JOIN students s ON s.id = im.student_id
            WHERE im.faculty_id = ?
        ");
        $internal_marks_stmt->bind_param("i", $faculty_id);
        $internal_marks_stmt->execute();
        $internal_marks = $internal_marks_stmt->get_result();

        $success_message = "Marks added successfully!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Faculty Dashboard</title>
<style>
/* General Body */
body {
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    background: #f4f6f9;
    margin: 0;
    padding: 0;
    color: #333;
}

/* Header */
header {
    background: #4B0082;
    color: white;
    padding: 20px 10px;
    text-align: center;
    box-shadow: 0 3px 6px rgba(0,0,0,0.1);
}

header h2 {
    margin: 0;
    font-size: 28px;
}

header a {
    color: #FFD700;
    text-decoration: none;
    font-weight: 500;
    margin-left: 20px;
    font-size: 16px;
}

header a:hover {
    color: #fff;
}

/* Container */
.container {
    padding: 30px 20px;
    max-width: 1200px;
    margin: auto;
}

/* Section Boxes */
.section {
    background: #fff;
    padding: 25px 20px;
    margin-bottom: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    transition: transform 0.2s;
}

.section:hover {
    transform: translateY(-2px);
}

/* Section Titles */
.section h3 {
    font-size: 22px;
    margin-bottom: 15px;
    color: #4B0082;
    border-bottom: 2px solid #e0e0e0;
    padding-bottom: 5px;
}

/* Forms */
form input[type="text"],
form input[type="number"],
form input[type="date"],
form textarea,
form select {
    width: 100%;
    padding: 8px 10px;
    margin: 6px 0 12px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    box-sizing: border-box;
    transition: border 0.2s;
}

form input:focus,
form textarea:focus,
form select:focus {
    border-color: #4B0082;
    outline: none;
}

/* Buttons */
form input[type="submit"] {
    background-color: #4B0082;
    color: white;
    padding: 10px 18px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s, transform 0.2s;
}

form input[type="submit"]:hover {
    background-color: #6a0dad;
    transform: translateY(-2px);
}

/* Tables */
table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    font-size: 14px;
}

th, td {
    text-align: left;
    padding: 10px;
    border-bottom: 1px solid #e0e0e0;
}

th {
    background: #f1f1f1;
    color: #333;
    font-weight: 600;
}

tr:hover {
    background-color: #f9f9f9;
}

/* Lists */
ul {
    list-style-type: disc;
    padding-left: 20px;
}

ul li {
    padding: 6px 0;
}

/* Success Message */
.success {
    color: green;
    font-weight: bold;
    margin-bottom: 10px;
}

/* Small Text */
small {
    color: #555;
}

/* Responsive */
@media screen and (max-width: 768px) {
    .section {
        padding: 20px 15px;
    }
    header h2 {
        font-size: 22px;
    }
    form input[type="submit"] {
        width: 100%;
    }
}
</style>

</head>
<body>

<header>
<h2>Welcome, <?php echo htmlspecialchars($faculty['name']); ?></h2>
<a href="logout.php" style="color:white;">Logout</a>
</header>

<div class="container">

<!-- Profile -->
<div class="section">
<h3>Profile</h3>
<ul>
<li>Name: <?php echo htmlspecialchars($faculty['name']); ?></li>
<li>Faculty ID: <?php echo htmlspecialchars($faculty['faculty_id']); ?></li>
<li>Department: <?php echo htmlspecialchars($faculty['department']); ?></li>
<li>College: <?php echo htmlspecialchars($faculty['college']); ?></li>
<li>Gender: <?php echo htmlspecialchars($faculty['gender']); ?></li>
</ul>
</div>

<!-- Latest Day Orders -->
<div class="section">
<h3>📅 Latest Day Orders</h3>
<?php if($day_orders->num_rows > 0): ?>
    <?php while($row = $day_orders->fetch_assoc()): ?>
        <p><strong><?php echo htmlspecialchars($row['title']); ?></strong>: <?php echo htmlspecialchars($row['content']); ?> 
        <small>(<?php echo $row['created_at']; ?>)</small></p>
    <?php endwhile; ?>
<?php else: ?>
    <p>No day orders yet.</p>
<?php endif; ?>
</div>

<!-- Circulars -->
<div class="section">
<h3>📢 Circulars</h3>
<?php if($circulars->num_rows > 0): ?>
    <?php while($row = $circulars->fetch_assoc()): ?>
        <p><strong><?php echo htmlspecialchars($row['title']); ?></strong>: <?php echo htmlspecialchars($row['content']); ?> 
        <small>(<?php echo $row['created_at']; ?>)</small></p>
    <?php endwhile; ?>
<?php else: ?>
    <p>No circulars yet.</p>
<?php endif; ?>
</div>

<!-- Notes -->
<div class="section">
<h3>Upload Notes</h3>
<form method="post" action="add_notes.php" enctype="multipart/form-data">
Title: <input type="text" name="title" required><br>
Description: <textarea name="description"></textarea><br>
File: <input type="file" name="file" required><br>
<input type="submit" value="Upload Note">
</form>

<h4>Notes Uploaded</h4>
<ul>
<?php while($row = $notes->fetch_assoc()): ?>
<li><?php echo htmlspecialchars($row['title']); ?> - 
 
    <a href="uploads/notes/<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">View</a>
</li>
<?php endwhile; ?>
</ul>

</li>
</div>

<!-- Internal Marks -->
<div class="section">
<h3>Add Internal Marks</h3>

<?php if(isset($success_message)): ?>
<p class="success"><?php echo $success_message; ?></p>
<?php endif; ?>

<form method="post">
Student:
<select name="student_id" required>
<?php foreach($students as $s): ?>
<option value="<?php echo $s['id']; ?>"><?php echo $s['name']." (".$s['reg_no'].")"; ?></option>
<?php endforeach; ?>
</select><br>
Subject: <input type="text" name="subject" required><br>
Marks: <input type="number" name="marks" required><br>
Max Marks: <input type="number" name="max_marks" value="100"><br>
<input type="submit" name="add_marks" value="Add Marks">
</form>

<h4>Internal Marks Uploaded</h4>
<table>
<tr><th>Student</th><th>Subject</th><th>Marks</th><th>Max Marks</th></tr>
<?php while($row = $internal_marks->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['student_name']); ?></td>
<td><?php echo htmlspecialchars($row['subject']); ?></td>
<td><?php echo htmlspecialchars($row['marks']); ?></td>
<td><?php echo htmlspecialchars($row['max_marks']); ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- Attendance -->
<div class="section">
<h3>Add Attendance</h3>
<form method="post" action="add_attendance.php">
Student:
<select name="student_id" required>
<?php foreach($students as $s): ?>
<option value="<?php echo $s['id']; ?>"><?php echo $s['name']." (".$s['reg_no'].")"; ?></option>
<?php endforeach; ?>
</select><br>
Date: <input type="date" name="date" required><br>
Percentage: <input type="number" step="0.01" name="percentage" required><br>
Remarks: <input type="text" name="remarks"><br>
<input type="submit" value="Add Attendance">
</form>

<h4>Attendance Records</h4>
<table>
<tr><th>Student</th><th>Date</th><th>Percentage</th><th>Remarks</th></tr>
<?php while($row = $attendance->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($row['student_name']); ?></td>
<td><?php echo htmlspecialchars($row['date']); ?></td>
<td><?php echo htmlspecialchars($row['percentage']); ?>%</td>
<td><?php echo htmlspecialchars($row['remarks']); ?></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- Send Messages -->
<div class="section">
<h3>Send Message to Student</h3>
<form method="post" action="send_message.php">
Student:
<select name="receiver_id" required>
<?php foreach($students as $s): ?>
<option value="<?php echo $s['id']; ?>"><?php echo $s['name']." (".$s['reg_no'].")"; ?></option>
<?php endforeach; ?>
</select><br>
Subject: <input type="text" name="subject" required><br>
Message: <textarea name="message" required></textarea><br>
<input type="submit" value="Send Message">
</form>
</div>

</div>
</body>
</html>