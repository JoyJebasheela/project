<?php
session_start();
require 'config.php';

// Only admin access
if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin'){
    header("Location: login.php");
    exit;
}
// Handle Semester Marks submission
if(isset($_POST['submit_marks'])){
    $student_id = $_POST['student_id'];
    $semester = $_POST['semester'];

    for($i=1; $i<=8; $i++){
        $subject = trim($_POST['subject'.$i]);
        $marks = $_POST['marks'.$i];
        $max_marks = $_POST['max_marks'.$i];

        if($subject != '' && $marks != ''){
            $check = $conn->prepare("SELECT * FROM semester_marks WHERE student_id=? AND semester=? AND subject=?");
            $check->bind_param("iis",$student_id,$semester,$subject);
            $check->execute();
            $result = $check->get_result();
            if($result && $result->num_rows == 0){
                $stmt = $conn->prepare("INSERT INTO semester_marks (student_id, semester, subject, marks, max_marks) VALUES (?,?,?,?,?)");
                $stmt->bind_param("iissi",$student_id,$semester,$subject,$marks,$max_marks);
                $stmt->execute();
            }
        }
    }
    $marks_success = "Marks added successfully!";
}

// Handle Circular submission
if(isset($_POST['submit_circular'])){
    $title = trim($_POST['title']);
    $content = trim($_POST['content']);
    if($title && $content){
        $stmt = $conn->prepare("INSERT INTO circulars (title, content) VALUES (?,?)");
        $stmt->bind_param("ss",$title,$content);
        $stmt->execute();
        $circular_success = "Circular added successfully!";
    }
}

// Handle Day Order submission
if(isset($_POST['submit_day_order'])){
    $title = trim($_POST['title']);
$admin_name = $_SESSION['admin_user'];


    $content = trim($_POST['content']);
    if($title && $content){
        $stmt = $conn->prepare("INSERT INTO day_orders (title, content) VALUES (?,?)");
        $stmt->bind_param("ss",$title,$content);
        $stmt->execute();
        $dayorder_success = "Day Order added successfully!";
    }
}

// Fetch data
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");
$faculty = $conn->query("SELECT * FROM faculty ORDER BY name ASC");
$circulars = $conn->query("SELECT * FROM circulars ORDER BY created_at DESC");
$day_orders = $conn->query("SELECT * FROM day_orders ORDER BY created_at DESC");
$fees = $conn->query("SELECT f.*, s.name, s.reg_no FROM fees f JOIN students s ON f.student_id=s.id ORDER BY f.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;700&family=Orbitron:wght@600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
body {
    font-family: 'Poppins', sans-serif;
    background: #f4f4f9;
    margin: 0;
    padding: 0;
}
.container {
    width: 90%;
    max-width: 1200px;
    margin: 30px auto;
}
h2 {
    font-family: 'Orbitron', sans-serif;
    color: #4b0082;
}
table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 30px;
}
table th, table td {
    border: 1px solid #ddd;
    padding: 10px;
    text-align: left;
}
table th {
    background: #4b0082;
    color: #fff;
}
table tr:nth-child(even){background: #f9f9f9;}
form {
    background: #fff;
    padding: 20px;
    margin-bottom: 30px;
    border-radius: 12px;
    box-shadow: 0 4px 15px rgba(0,0,0,0.1);
}
input, select, textarea {
    width: 100%;
    padding: 10px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
}
input[type="submit"], button {
    background: #4b0082;
    color: #fff;
    font-weight: bold;
    cursor: pointer;
    border: none;
    transition: 0.3s;
}
input[type="submit"]:hover, button:hover {
    background: #6a0dad;
}
.success {
    color: green;
    font-weight: bold;
}
.logout-btn {
    display: inline-block;
    padding: 10px 20px;
    background: #4b0082;
    color: #fff;
    border-radius: 8px;
    text-decoration: none;
    margin-bottom: 30px;
}
.logout-btn:hover { background: #6a0dad; }

/* Toggle Sections */
.section-header {
    display: flex;
    align-items: center;
    cursor: pointer;
    background: #4B0082;
    color: white;
    padding: 10px 15px;
    border-radius: 8px;
    margin-top: 10px;
    font-weight: bold;
}
.section-header:hover { background: #6A0DAD; }
.section-header i { margin-right: 10px; }
.section-content {
    display: none;
    padding: 15px;
    border: 1px solid #ddd;
    margin-bottom: 10px;
    border-radius: 8px;
    background: #fff;
}
</style>
<script>
function toggleSection(id){
    const sections = document.querySelectorAll('.section-content');
    sections.forEach(sec => sec.style.display='none');
    const sec = document.getElementById(id);
    if(sec) sec.style.display = 'block';
}
</script>
</head>
<body>
<div class="container">
<!--<h2>Welcome, <?php echo htmlspecialchars($admin_name); ?></h2>-->
<a href="logout.php" class="logout-btn">Logout</a>

<!-- Students -->
<div class="section-header" onclick="toggleSection('students_section')"><i class="fa fa-user-graduate"></i> Students</div>
<div class="section-content" id="students_section">
<table>
<tr><th>Name</th><th>Reg No</th><th>Dept</th><th>Year</th><th>Gender</th><th>Actions</th></tr>
<?php if($students && $students->num_rows>0) while($s=$students->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($s['name']); ?></td>
<td><?php echo htmlspecialchars($s['reg_no']); ?></td>
<td><?php echo htmlspecialchars($s['department']); ?></td>
<td><?php echo htmlspecialchars($s['year']); ?></td>
<td><?php echo htmlspecialchars($s['gender']); ?></td>
<td><a href="delete_user.php?type=student&id=<?php echo $s['id']; ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- Faculty -->
<div class="section-header" onclick="toggleSection('faculty_section')"><i class="fa fa-chalkboard-teacher"></i> Faculty</div>
<div class="section-content" id="faculty_section">
<table>
<tr><th>Name</th><th>Faculty ID</th><th>Dept</th><th>Gender</th><th>Actions</th></tr>
<?php if($faculty && $faculty->num_rows>0) while($f=$faculty->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($f['name']); ?></td>
<td><?php echo htmlspecialchars($f['faculty_id']); ?></td>
<td><?php echo htmlspecialchars($f['department']); ?></td>
<td><?php echo htmlspecialchars($f['gender']); ?></td>
<td><a href="delete_user.php?type=faculty&id=<?php echo $f['id']; ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>

<!-- Circulars -->
<div class="section-header" onclick="toggleSection('circulars_section')"><i class="fa fa-bullhorn"></i> Circulars</div>
<div class="section-content" id="circulars_section">
<?php if(isset($circular_success)) echo "<p class='success'>$circular_success</p>"; ?>
<form method="post">
Title: <input type="text" name="title" required>
Content: <textarea name="content" required></textarea>
<input type="submit" name="submit_circular" value="Add Circular">
</form>
<ul>
<?php if($circulars && $circulars->num_rows>0) while($c=$circulars->fetch_assoc()): ?>
<li><?php echo htmlspecialchars($c['title'].": ".$c['content']); ?></li>
<?php endwhile; ?>
</ul>
</div>

<!-- Day Orders -->
<div class="section-header" onclick="toggleSection('day_orders_section')"><i class="fa fa-calendar-day"></i> Day Orders</div>
<div class="section-content" id="day_orders_section">
<?php if(isset($dayorder_success)) echo "<p class='success'>$dayorder_success</p>"; ?>
<form method="post">
Title: <input type="text" name="title" required>
Content: <textarea name="content" required></textarea>
<input type="submit" name="submit_day_order" value="Add Day Order">
</form>
<ul>
<?php if($day_orders && $day_orders->num_rows>0) while($d=$day_orders->fetch_assoc()): ?>
<li><?php echo htmlspecialchars($d['title'].": ".$d['content']); ?></li>
<?php endwhile; ?>
</ul>
</div>

<!-- Semester Marks -->
<div class="section-header" onclick="toggleSection('marks_section')"><i class="fa fa-book"></i> Semester Marks</div>
<div class="section-content" id="marks_section">
<?php if(isset($marks_success)) echo "<p class='success'>$marks_success</p>"; ?>
<form method="post">
Student:
<select name="student_id" required>
<option value="">--Select Student--</option>
<?php
$students2 = $conn->query("SELECT * FROM students ORDER BY name ASC");
if($students2 && $students2->num_rows>0) while($s2=$students2->fetch_assoc()):
?>
<option value="<?php echo $s2['id']; ?>"><?php echo htmlspecialchars($s2['name']." (".$s2['reg_no'].")"); ?></option>
<?php endwhile; ?>
</select>
Semester: <input type="number" name="semester" required>
<?php for($i=1;$i<=8;$i++): ?>
<strong>Subject <?php echo $i; ?>:</strong>
Name: <input type="text" name="subject<?php echo $i; ?>" required>
Marks: <input type="number" name="marks<?php echo $i; ?>" required>
Max Marks: <input type="number" name="max_marks<?php echo $i; ?>" value="100" required>
<?php endfor; ?>
<input type="submit" name="submit_marks" value="Add Marks">
</form>
</div>

<!-- Fees -->
<div class="section-header" onclick="toggleSection('fees_section')"><i class="fa fa-money-bill"></i> Fees</div>
<div class="section-content" id="fees_section">
<h4>Add Fee</h4>
<form method="post" action="add_fee.php" enctype="multipart/form-data">
Student:
<select name="student_id" required>
<option value="">--Select Student--</option>
<?php
$students3 = $conn->query("SELECT * FROM students ORDER BY name ASC");
if($students3 && $students3->num_rows>0) while($s3=$students3->fetch_assoc()):
?>
<option value="<?php echo $s3['id']; ?>"><?php echo htmlspecialchars($s3['name']." (".$s3['reg_no'].")"); ?></option>
<?php endwhile; ?>
</select>
Amount: <input type="number" name="amount" step="0.01" required>
Status:
<select name="status" required>
<option value="Paid">Paid</option>
<option value="Unpaid">Unpaid</option>
<option value="Partial">Partial</option>
</select>
Receipt: <input type="file" name="receipt">
<input type="submit" value="Add Fee">
</form>

<h4>All Fees</h4>
<table>
<tr><th>Student</th><th>Reg No</th><th>Amount</th><th>Status</th><th>Receipt</th><th>Actions</th></tr>
<?php if($fees && $fees->num_rows>0) while($f=$fees->fetch_assoc()): ?>
<tr>
<td><?php echo htmlspecialchars($f['name']); ?></td>
<td><?php echo htmlspecialchars($f['reg_no']); ?></td>
<td><?php echo htmlspecialchars($f['amount']); ?></td>
<td><?php echo htmlspecialchars($f['status']); ?></td>
<td><?php echo $f['receipt'] ? '<a href="uploads/'.htmlspecialchars($f['receipt']).'" target="_blank">View</a>' : 'N/A'; ?></td>
<td><a href="delete_fee.php?id=<?php echo $f['id']; ?>">Delete</a></td>
</tr>
<?php endwhile; ?>
</table>
</div>
<!-- Student Documents Section -->
<div class="section-box">
    <h3>📄 Student Uploaded Documents</h3>
    <?php
    $docs = $conn->query("SELECT s.name, d.file_type, d.file_path, d.uploaded_at 
                          FROM student_files d
                          JOIN students s ON d.student_id = s.id
                          ORDER BY d.student_id, d.file_type");

    if($docs && $docs->num_rows > 0){
        echo "<table>
                <tr><th>Student Name</th><th>Document Type</th><th>File</th><th>Uploaded At</th></tr>";
        while($doc = $docs->fetch_assoc()){
            echo "<tr>
                    <td>{$doc['name']}</td>
                    <td>".ucfirst($doc['file_type'])."</td>
                    <td><a href='student_files/{$doc['file_path']}' target='_blank' style='color:#007BFF;text-decoration:none;'>View</a></td>
                    <td>{$doc['uploaded_at']}</td>
                  </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No documents uploaded yet.</p>";
    }
    ?>
</div>



</div>
</body>
</html>
