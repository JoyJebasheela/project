<?php
session_start();
require 'config.php';

if(!isset($_SESSION['user_type']) || $_SESSION['user_type'] != 'admin'){
    header("Location: login.php");
    exit;
}

// Fetch students for dropdown
$students = $conn->query("SELECT * FROM students ORDER BY name ASC");

if(isset($_POST['submit'])){
    $student_id = $_POST['student_id'];
    $semester = $_POST['semester'];

    // Loop through 8 subjects
    for($i=1; $i<=8; $i++){
        $subject = trim($_POST['subject'.$i]);
        $marks = $_POST['marks'.$i];
        $max_marks = $_POST['max_marks'.$i];

        if($subject != '' && $marks != ''){
            // Optional: check duplicate entry for same student + semester + subject
            $check = $conn->prepare("SELECT * FROM semester_marks WHERE student_id=? AND semester=? AND subject=?");
            $check->bind_param("iis", $student_id, $semester, $subject);
            $check->execute();
            $result = $check->get_result();
            if($result->num_rows == 0){
                $stmt = $conn->prepare("INSERT INTO semester_marks (student_id, semester, subject, marks, max_marks) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("iissi", $student_id, $semester, $subject, $marks, $max_marks);
                $stmt->execute();
            }
        }
    }

    echo "<p style='color:green;'>Marks added successfully!</p>";
}
?>

<h2>Add Semester Marks (8 Subjects)</h2>
<form method="post">
    Student: 
    <select name="student_id" required>
        <option value="">--Select Student--</option>
        <?php while($s = $students->fetch_assoc()): ?>
            <option value="<?php echo $s['id']; ?>"><?php echo $s['name']." (".$s['reg_no'].")"; ?></option>
        <?php endwhile; ?>
    </select><br><br>

    Semester: <input type="number" name="semester" required><br><br>

    <?php for($i=1; $i<=8; $i++): ?>
        <strong>Subject <?php echo $i; ?>:</strong><br>
        Name: <input type="text" name="subject<?php echo $i; ?>" required>
        Marks: <input type="number" name="marks<?php echo $i; ?>" required>
        Max Marks: <input type="number" name="max_marks<?php echo $i; ?>" value="100" required><br><br>
    <?php endfor; ?>

    <input type="submit" name="submit" value="Add Marks">
</form>
